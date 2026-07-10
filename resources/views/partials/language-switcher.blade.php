@php
    $appleLocale = in_array(app()->getLocale(), ['vi', 'en'], true)
        ? app()->getLocale()
        : 'vi';

    $appleViPath = lang_path('vi.json');
    $appleEnPath = lang_path('en.json');

    $appleViTranslations = file_exists($appleViPath)
        ? json_decode(file_get_contents($appleViPath), true)
        : [];

    $appleEnTranslations = file_exists($appleEnPath)
        ? json_decode(file_get_contents($appleEnPath), true)
        : [];

    $appleI18nAsset = public_path('js/apple-i18n.js');
@endphp

<link rel="stylesheet" href="{{ asset('assets/split-css/partials/language-switcher.blade-style-1-f1b9deaa.css') }}?v=1">

<script>
window.AppI18nConfig = {
    current: @json($appleLocale),
    switchUrl: @json(route('locale.switch', ['locale' => '__LOCALE__'])),
    csrf: @json(csrf_token()),
    translations: {
        vi: @json($appleViTranslations),
        en: @json($appleEnTranslations)
    }
};
</script>
<script src="{{ asset('js/apple-i18n.js') }}?v={{ file_exists($appleI18nAsset) ? filemtime($appleI18nAsset) : time() }}"></script>
