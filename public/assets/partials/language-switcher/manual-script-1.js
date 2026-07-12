// Tách thủ công từ resources/views/partials/language-switcher.blade.php - script 1
const __apple_cfg_partials_language_switcher_blade_php_1 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: partials/language-switcher.blade.php#1', error);
        return {};
    }
})();

window.AppI18nConfig = {
    current: __apple_cfg_partials_language_switcher_blade_php_1.e0,
    switchUrl: __apple_cfg_partials_language_switcher_blade_php_1.e1,
    csrf: __apple_cfg_partials_language_switcher_blade_php_1.e2,
    translations: {
        vi: __apple_cfg_partials_language_switcher_blade_php_1.e3,
        en: __apple_cfg_partials_language_switcher_blade_php_1.e4
    }
};
