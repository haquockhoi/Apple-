<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
           'user' => $request->user(),
            'activities' => \App\Models\UserActivity::where('user_id', $request->user()->id)->latest()->take(50)->get(),
            'orders' => \App\Models\Order::where('user_id', $request->user()->id)->latest()->take(50)->get(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
   public function update(ProfileUpdateRequest $request)
    {
        $user = $request->user();
        $user->fill($request->validated());

        if ($request->hasFile('avatar')) {
            $request->validate(['avatar' => ['image', 'max:2048']]);
            if ($user->avatar) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($user->avatar);
            }
            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        }
        $activityLabels = ['name' => 'Tên hiển thị', 'email' => 'Email', 'phone' => 'Số điện thoại', 'avatar' => 'Ảnh đại diện', 'business_type' => 'Loại hình kinh doanh', 'representative' => 'Người đại diện', 'birthday' => 'Ngày sinh', 'gender' => 'Giới tính', 'id_number' => 'CCCD/Hộ chiếu', 'id_issue_date' => 'Ngày cấp', 'id_issue_place' => 'Nơi cấp', 'address' => 'Địa chỉ', 'shop_name' => 'Tên gian hàng', 'business_field' => 'Ngành hàng', 'branch_count' => 'Số chi nhánh'];
        $activityChanged = array_values(array_intersect_key($activityLabels, $user->getDirty()));

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

       $request->user()->save();

        if (!empty($activityChanged)) {
            $newActivity = \App\Models\UserActivity::create([
                'user_id' => $user->id,
                'action' => 'Cập nhật thông tin tài khoản',
                'detail' => 'Đã đổi: ' . implode(', ', $activityChanged),
            ]);
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'message' => 'Đã lưu thay đổi',
                'activity' => isset($newActivity) ? [
                    'action' => $newActivity->action,
                    'detail' => $newActivity->detail,
                    'time' => $newActivity->created_at->format('d/m/Y H:i'),
                ] : null,
            ]);
        }
        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
