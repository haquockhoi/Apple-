(() => {
'use strict';

const config = window.AppI18nConfig || {};
const dictionaries = config.translations || {vi:{},en:{}};
const supported = ['vi','en'];
let currentLocale = supported.includes(config.current) ? config.current : 'vi';
let observer = null;
let translating = false;
let switchButton = null;
let switchMenu = null;

const enMap = dictionaries.en || {};
const reverseEnMap = Object.entries(enMap).reduce((result,[vi,en]) => {
    if (typeof en === 'string' && !(en in result)) result[en] = vi;
    return result;
},{});

const MONTHS_EN = ['January','February','March','April','May','June','July','August','September','October','November','December'];
const normalize = value => String(value ?? '').replace(/\s+/g,' ').trim();

function translateDynamic(value, locale) {
    const text = normalize(value);
    let match;

    if (locale === 'en') {
        match = text.match(/^Tổng:\s*([\d.,]+)\s*sản phẩm$/i);
        if (match) return `Total: ${match[1]} products`;

        match = text.match(/^([\d.,]+)\s*sản phẩm$/i);
        if (match) return `${match[1]} products`;

        match = text.match(/^(\d+)-(\d+)\s+trong\s+([\d.,]+)\s+sản phẩm$/i);
        if (match) return `${match[1]}-${match[2]} of ${match[3]} products`;

        match = text.match(/^Hiển thị\s+(\d+)$/i);
        if (match) return `Show ${match[1]}`;

        match = text.match(/^(\d+)-(\d+) trong (\d+) phiếu thu chi$/i);
        if (match) return `${match[1]}-${match[2]} of ${match[3]} transactions`;

        match = text.match(/^(\d+) phiếu thu chi$/i);
        if (match) return `${match[1]} transactions`;

        match = text.match(/^Tháng\s+(\d{1,2})\s+(\d{4})$/i);
        if (match) {
            const month = Number(match[1]);
            return `${MONTHS_EN[month-1] || `Month ${month}`} ${match[2]}`;
        }

        match = text.match(/^Từ ngày:\s*(.+?)\s*-\s*Đến ngày:\s*(.+)$/i);
        if (match) return `From date: ${match[1]} - To date: ${match[2]}`;

        match = text.match(/^Trang\s+(\d+)$/i);
        if (match) return `Page ${match[1]}`;
    } else {
        match = text.match(/^Total:\s*([\d.,]+)\s*products$/i);
        if (match) return `Tổng: ${match[1]} sản phẩm`;

        match = text.match(/^([\d.,]+)\s*products$/i);
        if (match) return `${match[1]} sản phẩm`;

        match = text.match(/^(\d+)-(\d+)\s+of\s+([\d.,]+)\s+products$/i);
        if (match) return `${match[1]}-${match[2]} trong ${match[3]} sản phẩm`;

        match = text.match(/^Show\s+(\d+)$/i);
        if (match) return `Hiển thị ${match[1]}`;

        match = text.match(/^(\d+)-(\d+) of (\d+) transactions$/i);
        if (match) return `${match[1]}-${match[2]} trong ${match[3]} phiếu thu chi`;

        match = text.match(/^(\d+) transactions$/i);
        if (match) return `${match[1]} phiếu thu chi`;

        match = text.match(new RegExp(`^(${MONTHS_EN.join('|')})\\s+(\\d{4})$`,'i'));
        if (match) {
            const month = MONTHS_EN.findIndex(name => name.toLowerCase() === match[1].toLowerCase()) + 1;
            return `Tháng ${month} ${match[2]}`;
        }

        match = text.match(/^From date:\s*(.+?)\s*-\s*To date:\s*(.+)$/i);
        if (match) return `Từ ngày: ${match[1]} - Đến ngày: ${match[2]}`;

        match = text.match(/^Page\s+(\d+)$/i);
        if (match) return `Trang ${match[1]}`;
    }

    return null;
}

function t(value, locale = currentLocale) {
    const text = normalize(value);
    if (!text) return value;

    const dynamic = translateDynamic(text, locale);
    if (dynamic !== null) return dynamic;

    return locale === 'en'
        ? (enMap[text] ?? text)
        : (reverseEnMap[text] ?? text);
}

function preserveWhitespace(original, translated) {
    const leading = String(original).match(/^\s*/)?.[0] || '';
    const trailing = String(original).match(/\s*$/)?.[0] || '';
    return `${leading}${translated}${trailing}`;
}

function shouldSkip(element) {
    if (!element) return true;
    if (element.closest('script,style,noscript,code,pre,[data-i18n-skip]')) return true;
    if (element.closest('.apple-lang-menu,.apple-lang-button')) return true;
    return false;
}

function translateTextNode(node) {
    if (!node || node.nodeType !== Node.TEXT_NODE || shouldSkip(node.parentElement)) return;
    const original = node.nodeValue;
    const trimmed = normalize(original);
    if (!trimmed) return;

    const translated = t(trimmed);
    if (translated !== trimmed) node.nodeValue = preserveWhitespace(original, translated);
}

function translateAttributes(element) {
    if (!(element instanceof Element) || shouldSkip(element)) return;

    ['placeholder','title','aria-label','data-original-title'].forEach(attribute => {
        if (!element.hasAttribute(attribute)) return;
        const original = element.getAttribute(attribute);
        const translated = t(original);
        if (translated !== original) element.setAttribute(attribute, translated);
    });

    if (element instanceof HTMLInputElement &&
        ['button','submit','reset'].includes(element.type) &&
        element.value) {
        element.value = t(element.value);
    }
}

function translateElement(root) {
    if (!root) return;
    if (root.nodeType === Node.TEXT_NODE) {
        translateTextNode(root);
        return;
    }
    if (!(root instanceof Element) && root !== document) return;

    if (root instanceof Element) translateAttributes(root);

    const walker = document.createTreeWalker(
        root,
        NodeFilter.SHOW_TEXT | NodeFilter.SHOW_ELEMENT,
        {
            acceptNode(node) {
                if (node.nodeType === Node.ELEMENT_NODE && shouldSkip(node)) {
                    return NodeFilter.FILTER_REJECT;
                }
                return NodeFilter.FILTER_ACCEPT;
            }
        }
    );

    let node;
    while ((node = walker.nextNode())) {
        if (node.nodeType === Node.TEXT_NODE) translateTextNode(node);
        else translateAttributes(node);
    }
}

function observeDocument() {
    if (!document.body) return;

    if (!observer) {
        observer = new MutationObserver(mutations => {
            if (translating) return;
            translating = true;
            observer.disconnect();

            try {
                for (const mutation of mutations) {
                    if (mutation.type === 'characterData') {
                        translateTextNode(mutation.target);
                    } else if (mutation.type === 'attributes') {
                        translateAttributes(mutation.target);
                    } else {
                        mutation.addedNodes.forEach(node => translateElement(node));
                    }
                }
            } finally {
                translating = false;
                observeDocument();
            }
        });
    }

    observer.observe(document.body,{
        subtree:true,
        childList:true,
        characterData:true,
        attributes:true,
        attributeFilter:['placeholder','title','aria-label','data-original-title']
    });
}

function translateDocument(root = document) {
    if (translating) return;
    translating = true;
    observer?.disconnect();

    try {
        document.documentElement.lang = currentLocale;
        translateElement(root);
        if (document.title) {
            document.title = document.title.split(' - ').map(part => t(part)).join(' - ');
        }
    } finally {
        translating = false;
        observeDocument();
    }
}

function flagSvg(locale) {
    if (locale === 'en') {
        return `<svg class="apple-lang-flag" viewBox="0 0 24 16" aria-hidden="true">
            <rect width="24" height="16" fill="#21468B"/>
            <path d="M0 0L24 16M24 0L0 16" stroke="#fff" stroke-width="4"/>
            <path d="M0 0L24 16M24 0L0 16" stroke="#CF142B" stroke-width="1.6"/>
            <path d="M12 0V16M0 8H24" stroke="#fff" stroke-width="5"/>
            <path d="M12 0V16M0 8H24" stroke="#CF142B" stroke-width="2.8"/>
        </svg>`;
    }

    return `<svg class="apple-lang-flag" viewBox="0 0 24 16" aria-hidden="true">
        <rect width="24" height="16" fill="#DA251D"/>
        <polygon points="12,3 13.2,6.3 16.7,6.3 13.9,8.3 15,11.7 12,9.6 9,11.7 10.1,8.3 7.3,6.3 10.8,6.3" fill="#FFCD00"/>
    </svg>`;
}

const languageLabel = locale => locale === 'en' ? 'English' : 'Tiếng Việt';
const languageCode = locale => locale === 'en' ? 'GB' : 'VN';

function buttonContent(locale) {
    return `${flagSvg(locale)}
        <span class="apple-lang-code">${languageCode(locale)}</span>
        <span class="apple-lang-label">${languageLabel(locale)}</span>
        <svg class="apple-lang-caret" viewBox="0 0 20 20" fill="none" aria-hidden="true">
            <path d="M5.5 7.5L10 12l4.5-4.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>`;
}

function createMenu() {
    const menu = document.createElement('div');
    menu.className = 'apple-lang-menu';
    menu.innerHTML = supported.map(locale => `
        <button type="button" class="apple-lang-option" data-locale="${locale}">
            ${flagSvg(locale)}
            <span>${languageLabel(locale)}</span>
            <span class="check">✓</span>
        </button>
    `).join('');

    document.body.appendChild(menu);
    menu.querySelectorAll('[data-locale]').forEach(option => {
        option.addEventListener('click',() => setLocale(option.dataset.locale));
    });
    return menu;
}

function findLanguageElement() {
    return document.querySelector('.kiot-language');
}

function positionMenu() {
    if (!switchButton || !switchMenu?.classList.contains('show')) return;
    const rect = switchButton.getBoundingClientRect();
    const width = switchMenu.offsetWidth || 174;
    let left = rect.right - width;
    let top = rect.bottom + 7;

    if (left < 10) left = 10;
    if (left + width > window.innerWidth - 10) left = window.innerWidth - width - 10;

    const height = switchMenu.offsetHeight || 96;
    if (top + height > window.innerHeight - 10) {
        top = Math.max(10,rect.top - height - 7);
    }

    switchMenu.style.left = `${left}px`;
    switchMenu.style.top = `${top}px`;
}

function updateSwitcher() {
    if (!switchButton || !switchMenu) return;
    switchButton.innerHTML = buttonContent(currentLocale);
    switchButton.setAttribute('aria-label',currentLocale === 'en' ? 'Change language' : 'Đổi ngôn ngữ');
    switchMenu.querySelectorAll('[data-locale]').forEach(option => {
        option.classList.toggle('active',option.dataset.locale === currentLocale);
    });
}

function closeMenu() {
    switchMenu?.classList.remove('show');
    switchButton?.setAttribute('aria-expanded','false');
}

function toggleMenu() {
    const willShow = !switchMenu?.classList.contains('show');
    closeMenu();
    if (willShow) {
        switchMenu.classList.add('show');
        switchButton.setAttribute('aria-expanded','true');
        positionMenu();
    }
}

async function setLocale(locale) {
    if (!supported.includes(locale)) return;
    if (locale === currentLocale) {
        closeMenu();
        return;
    }

    switchButton?.classList.add('apple-lang-saving');
    switchMenu?.classList.add('apple-lang-saving');

    try {
        const url = String(config.switchUrl || '').replace('__LOCALE__',locale);
        const response = await fetch(url,{
            method:'POST',
            headers:{
                'Accept':'application/json',
                'X-CSRF-TOKEN':config.csrf || document.querySelector('meta[name="csrf-token"]')?.content || '',
                'X-Requested-With':'XMLHttpRequest'
            }
        });

        if (!response.ok) throw new Error(`Unable to change language (${response.status}).`);

        currentLocale = locale;
        window.localStorage.setItem('apple_locale',locale);
        updateSwitcher();
        translateDocument(document);

        window.dispatchEvent(new CustomEvent('apple:locale-changed',{detail:{locale}}));
    } catch (error) {
        console.error(error);
        window.alert(currentLocale === 'en' ? 'Unable to change language.' : 'Không thể đổi ngôn ngữ.');
    } finally {
        switchButton?.classList.remove('apple-lang-saving');
        switchMenu?.classList.remove('apple-lang-saving');
        closeMenu();
    }
}

function installSwitcher() {
    const original = findLanguageElement();
    const topActions = document.querySelector('.kiot-top-actions');
    const userBox = topActions?.querySelector('.kiot-user-box');

    switchButton = document.createElement('button');
    switchButton.type = 'button';
    switchButton.className = 'apple-lang-button';
    switchButton.setAttribute('aria-haspopup', 'menu');
    switchButton.setAttribute('aria-expanded', 'false');

    /*
     * Đặt nút mới đúng vị trí nút Tiếng Việt cũ,
     * sau đó xóa nút cũ để không bị trùng.
     */
    if (original?.parentNode) {
        original.parentNode.insertBefore(switchButton, original);
        original.remove();
    } else if (topActions) {
        topActions.insertBefore(switchButton, userBox || null);
    } else {
        document.body.appendChild(switchButton);
    }

    switchMenu = createMenu();
    updateSwitcher();

    switchButton.addEventListener('click', event => {
        event.preventDefault();
        event.stopPropagation();
        toggleMenu();
    });

    document.addEventListener('click', event => {
        if (!event.target.closest('.apple-lang-menu, .apple-lang-button')) {
            closeMenu();
        }
    });

    window.addEventListener('resize', positionMenu);
    window.addEventListener('scroll', positionMenu, true);
}

function init() {
    if (!document.body) return;
    installSwitcher();
    translateDocument(document);

    window.AppI18n = {
        t,
        translateDocument,
        get locale(){return currentLocale},
        get numberLocale(){return currentLocale === 'en' ? 'en-US' : 'vi-VN'},
        setLocale
    };
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded',init,{once:true});
} else {
    init();
}
})();
