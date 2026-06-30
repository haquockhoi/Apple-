<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccountLoginSession;
use App\Models\AccountProvince;
use App\Models\AccountWard;
use App\Services\AccountDeviceService;
use App\Services\TotpService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function __construct(
        private readonly AccountDeviceService $deviceService,
        private readonly TotpService $totpService,
    ) {
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        $currentSessionId = $request->session()->getId();

        $confirmed = AccountLoginSession::query()
            ->where('user_id', $user->id)
            ->pluck('confirmed_at', 'session_id');

        $sessions = collect();
        if (Schema::hasTable('sessions')) {
            $sessions = DB::table('sessions')
                ->where('user_id', $user->id)
                ->orderByDesc('last_activity')
                ->get()
                ->map(function ($session) use ($currentSessionId, $confirmed) {
                    $details = $this->deviceService->describe(
                        $session->user_agent ?? null,
                        $session->ip_address ?? null,
                        $session->last_activity ?? null,
                    );

                    return (object) array_merge((array) $session, $details, [
                        'is_current' => hash_equals((string) $currentSessionId, (string) $session->id),
                        'is_confirmed' => $confirmed->has((string) $session->id),
                    ]);
                });
        }

        $province = $user->account_province_code
            ? AccountProvince::query()->where('code', $user->account_province_code)->first()
            : null;
        $ward = $user->account_ward_code
            ? AccountWard::query()->where('code', $user->account_ward_code)->first()
            : null;

        return view('admin.account.index', [
            'user' => $user,
            'sessions' => $sessions,
            'currentSessionId' => $currentSessionId,
            'province' => $province,
            'ward' => $ward,
            'roleLabel' => match ($user->role) {
                'admin' => 'Admin',
                'staff' => 'Nhân viên',
                'customer' => 'Khách hàng',
                default => ucfirst((string) $user->role),
            },
            'addressDataReady' => AccountProvince::query()->exists() && AccountWard::query()->exists(),
        ]);
    }

    public function updateProfile(Request $request): JsonResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['nullable', 'string', 'max:255', Rule::unique('users', 'username')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'birthday' => ['nullable', 'date', 'before_or_equal:today'],
            'account_province_code' => ['nullable', 'string', Rule::exists('account_provinces', 'code')],
            'account_ward_code' => ['nullable', 'string', Rule::exists('account_wards', 'code')],
            'address' => ['nullable', 'string', 'max:500'],
            'profile_note' => ['nullable', 'string', 'max:1000'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        if (!empty($validated['account_ward_code'])) {
            $validWard = AccountWard::query()
                ->where('code', $validated['account_ward_code'])
                ->where('province_code', $validated['account_province_code'] ?? '')
                ->exists();

            if (!$validWard) {
                return response()->json([
                    'message' => 'Phường/xã không thuộc tỉnh/thành phố đã chọn.',
                    'errors' => ['account_ward_code' => ['Phường/xã không hợp lệ.']],
                ], 422);
            }
        }

        $originalEmail = $user->email;
        $user->fill(collect($validated)->except('avatar')->all());

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        }

        if ($originalEmail !== $user->email) {
            $user->email_verified_at = null;
        }

        $changed = array_keys($user->getDirty());
        $user->save();

        if (class_exists(\App\Models\UserActivity::class) && Schema::hasTable('user_activities') && $changed) {
            \App\Models\UserActivity::create([
                'user_id' => $user->id,
                'action' => 'Cập nhật hồ sơ tài khoản',
                'detail' => 'Đã cập nhật: ' . implode(', ', $changed),
            ]);
        }

        return response()->json([
            'ok' => true,
            'message' => 'Đã lưu thông tin tài khoản.',
            'user' => [
                'name' => $user->name,
                'username' => $user->username,
                'phone' => $user->phone,
                'email' => $user->email,
                'birthday' => optional($user->birthday)->format('d/m/Y'),
                'address' => $user->address,
                'profile_note' => $user->profile_note,
                'avatar_url' => $user->avatar ? asset('storage/' . $user->avatar) : null,
            ],
        ]);
    }

    public function changePassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'logout_other_devices' => ['nullable', 'boolean'],
        ]);

        $user = $request->user();
        $user->password = Hash::make($validated['password']);
        $user->save();

        if (($validated['logout_other_devices'] ?? false) && Schema::hasTable('sessions')) {
            DB::table('sessions')
                ->where('user_id', $user->id)
                ->where('id', '!=', $request->session()->getId())
                ->delete();
            AccountLoginSession::query()
                ->where('user_id', $user->id)
                ->where('session_id', '!=', $request->session()->getId())
                ->delete();
        }

        $request->session()->put('account_two_factor_verified_at', now()->timestamp);

        return response()->json(['ok' => true, 'message' => 'Đổi mật khẩu thành công.']);
    }

    public function prepareTwoFactor(Request $request): JsonResponse
    {
        $secret = $this->totpService->generateSecret();
        $request->session()->put('account_two_factor_pending_secret', $secret);

        return response()->json([
            'ok' => true,
            'secret' => $secret,
            'otpauth_url' => $this->totpService->otpauthUrl(
                $secret,
                $request->user()->email ?: ($request->user()->username ?: $request->user()->name),
                config('app.name', 'Apple Admin'),
            ),
        ]);
    }

    public function enableTwoFactor(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $secret = (string) $request->session()->get('account_two_factor_pending_secret', '');
        if ($secret === '' || !$this->totpService->verify($secret, $validated['code'])) {
            return response()->json([
                'message' => 'Mã xác thực không đúng hoặc đã hết hạn.',
                'errors' => ['code' => ['Mã xác thực không hợp lệ.']],
            ], 422);
        }

        $recoveryCodes = collect(range(1, 8))
            ->map(fn () => Str::upper(Str::random(5) . '-' . Str::random(5)))
            ->all();

        $user = $request->user();
        $user->forceFill([
            'two_factor_enabled' => true,
            'two_factor_secret' => Crypt::encryptString($secret),
            'two_factor_recovery_codes' => Crypt::encryptString(json_encode($recoveryCodes, JSON_THROW_ON_ERROR)),
            'two_factor_confirmed_at' => now(),
        ])->save();

        $request->session()->forget('account_two_factor_pending_secret');
        $request->session()->put('account_two_factor_verified_at', now()->timestamp);

        return response()->json([
            'ok' => true,
            'message' => 'Đã bật xác thực hai lớp.',
            'recovery_codes' => $recoveryCodes,
        ]);
    }

    public function disableTwoFactor(Request $request): JsonResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
        ]);

        $request->user()->forceFill([
            'two_factor_enabled' => false,
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ])->save();

        $request->session()->forget([
            'account_two_factor_pending_secret',
            'account_two_factor_verified_at',
        ]);

        return response()->json(['ok' => true, 'message' => 'Đã tắt xác thực hai lớp.']);
    }

    public function confirmSession(Request $request, string $session): JsonResponse
    {
        $exists = Schema::hasTable('sessions') && DB::table('sessions')
            ->where('id', $session)
            ->where('user_id', $request->user()->id)
            ->exists();

        abort_unless($exists, 404);

        AccountLoginSession::query()->updateOrCreate(
            ['session_id' => $session],
            ['user_id' => $request->user()->id, 'confirmed_at' => now()],
        );

        return response()->json(['ok' => true, 'message' => 'Đã xác nhận hoạt động đăng nhập.']);
    }

    public function revokeSession(Request $request, string $session): JsonResponse|RedirectResponse
    {
        abort_unless(Schema::hasTable('sessions'), 404);

        $owned = DB::table('sessions')
            ->where('id', $session)
            ->where('user_id', $request->user()->id)
            ->exists();
        abort_unless($owned, 404);

        $isCurrent = hash_equals($request->session()->getId(), $session);
        DB::table('sessions')->where('id', $session)->delete();
        AccountLoginSession::query()->where('session_id', $session)->delete();

        if ($isCurrent) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return response()->json([
                'ok' => true,
                'message' => 'Đã đăng xuất thiết bị hiện tại.',
                'redirect' => route('login'),
            ]);
        }

        return response()->json(['ok' => true, 'message' => 'Đã ngừng phiên đăng nhập trên thiết bị.']);
    }

    public function revokeOtherSessions(Request $request): JsonResponse
    {
        if (Schema::hasTable('sessions')) {
            DB::table('sessions')
                ->where('user_id', $request->user()->id)
                ->where('id', '!=', $request->session()->getId())
                ->delete();
        }

        AccountLoginSession::query()
            ->where('user_id', $request->user()->id)
            ->where('session_id', '!=', $request->session()->getId())
            ->delete();

        return response()->json(['ok' => true, 'message' => 'Đã đăng xuất tất cả thiết bị khác.']);
    }
}
