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

<style>
.apple-lang-original-hidden{display:none!important}
.apple-lang-button{appearance:none;border:0;background:transparent;color:inherit;height:38px;padding:0 8px;display:inline-flex;align-items:center;gap:7px;border-radius:7px;cursor:pointer;font:inherit;white-space:nowrap}
.apple-lang-button:hover,.apple-lang-button[aria-expanded="true"]{background:rgba(13,117,237,.08)}
.apple-lang-button.apple-lang-fallback{position:fixed;right:96px;top:10px;z-index:10020;background:#fff;border:1px solid #d9e1ea;box-shadow:0 4px 18px rgba(15,23,42,.12)}
.apple-lang-flag{width:20px;height:14px;flex:0 0 20px;display:inline-block;border-radius:2px;overflow:hidden;box-shadow:0 0 0 1px rgba(15,23,42,.12)}
.apple-lang-code{color:#64748b;font-size:11px;font-weight:700;letter-spacing:.02em}
.apple-lang-label{font-weight:600}
.apple-lang-caret{width:13px;height:13px;transition:transform .15s ease}
.apple-lang-button[aria-expanded="true"] .apple-lang-caret{transform:rotate(180deg)}
.apple-lang-menu{position:fixed;z-index:10030;width:174px;padding:7px;display:none;background:#fff;border:1px solid #e2e8f0;border-radius:9px;box-shadow:0 14px 34px rgba(15,23,42,.18)}
.apple-lang-menu.show{display:block}
.apple-lang-option{width:100%;border:0;background:#fff;min-height:39px;padding:8px 10px;border-radius:7px;display:grid;grid-template-columns:22px 1fr 18px;align-items:center;gap:8px;text-align:left;color:#334155;cursor:pointer;font:inherit}
.apple-lang-option:hover,.apple-lang-option.active{background:#f0f6ff;color:#0d75ed}
.apple-lang-option .check{opacity:0;color:#0d75ed;font-weight:800;text-align:center}
.apple-lang-option.active .check{opacity:1}
.apple-lang-saving{pointer-events:none;opacity:.62}
</style>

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
