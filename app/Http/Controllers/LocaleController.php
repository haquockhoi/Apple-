<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class LocaleController extends Controller
{
    private const SUPPORTED = ['vi', 'en'];

    public function switch(Request $request, string $locale): JsonResponse|RedirectResponse
    {
        abort_unless(in_array($locale, self::SUPPORTED, true), 404);

        $request->session()->put('locale', $locale);
        App::setLocale($locale);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'locale' => $locale,
                'label' => $locale === 'en' ? 'English' : 'Tiếng Việt',
            ]);
        }

        return back();
    }
}
