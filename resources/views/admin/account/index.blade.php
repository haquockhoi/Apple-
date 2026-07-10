@extends('layouts.admin')

@section('title', 'Hồ sơ tài khoản | Apple Admin')

@section('content')
@php
    $birthdayInput = $user->birthday ? \Illuminate\Support\Carbon::parse($user->birthday)->format('Y-m-d') : '';
    $birthdayText = $user->birthday ? \Illuminate\Support\Carbon::parse($user->birthday)->format('d/m/Y') : 'Chưa có';

    $accountPhoneRaw = preg_replace('/\s+/', '', (string) $user->phone);
    $accountPhoneLocal = preg_replace('/^(?:\+?84|0)/', '', $accountPhoneRaw);
@endphp
<div class="acc-page">
    <h1 class="acc-title">Tài khoản</h1>

    @if(!$addressDataReady)
        <div class="acc-alert">Dữ liệu tỉnh/thành và phường/xã chưa được đồng bộ. Chạy lệnh seeder trong hướng dẫn cài đặt.</div>
    @endif

    <section class="acc-card">
        <div class="acc-card-head"><h2>Thông tin người dùng</h2><button class="acc-btn" type="button" onclick="accOpen('profileModal')">Chỉnh sửa</button></div>
        <div class="acc-info-grid">
            <div class="acc-info"><span>Tên hiển thị</span><strong id="viewName">{{ $user->name ?: 'Chưa có' }}</strong></div>
            <div class="acc-info"><span>Tên đăng nhập</span><strong id="viewUsername">{{ $user->username ?: 'Chưa có' }}</strong></div>
            <div class="acc-info"><span>Vai trò</span><strong>{{ $roleLabel }}</strong></div>
            <div class="acc-info"><span>Điện thoại</span><strong id="viewPhone">{{ $user->phone ?: 'Chưa có' }}</strong></div>
            <div class="acc-info"><span>Email</span><strong id="viewEmail">{{ $user->email ?: 'Chưa có' }}</strong></div>
            <div class="acc-info"><span>Sinh nhật</span><strong id="viewBirthday">{{ $birthdayText }}</strong></div>
            <div class="acc-info acc-span-3"><span>Địa chỉ</span><strong id="viewAddress">{{ collect([$user->address, $ward?->name, $province?->name])->filter()->implode(', ') ?: 'Chưa có' }}</strong></div>
            <div class="acc-note acc-span-3"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg><span id="viewNote">{{ $user->profile_note ?: 'Chưa có ghi chú' }}</span></div>
        </div>
    </section>

    <section class="acc-card">
        <div class="acc-card-head"><h2>Đăng nhập và bảo mật</h2></div>
        <div class="acc-security-row">
            <div class="acc-security-icon"><svg width="27" height="27" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="7.5" cy="15.5" r="4.5"/><path d="m10.8 12.2 7.7-7.7 2 2-1.8 1.8 1.2 1.2-2.1 2.1-1.2-1.2-2.5 2.5"/></svg></div>
            <div class="acc-security-main"><strong>Mật khẩu</strong><p>Để bảo mật tài khoản tốt hơn, hãy sử dụng mật khẩu mạnh và thay đổi định kỳ.</p></div>
            <button class="acc-btn" type="button" onclick="accOpen('passwordModal')">Đổi mật khẩu</button>
        </div>
        <div class="acc-security-row">
            <div class="acc-security-icon"><svg width="27" height="27" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/></svg></div>
            <div class="acc-security-main"><strong>Xác thực 2 lớp cho tài khoản của bạn</strong><p>Yêu cầu mã xác thực khi đăng nhập trên thiết bị lạ.</p></div>
            <label class="acc-switch"><input id="twoFactorToggle" type="checkbox" {{ $user->two_factor_enabled ? 'checked' : '' }} onchange="accToggleTwoFactor(this)"><span></span></label>
        </div>
    </section>

    <section class="acc-card">
        <div class="acc-card-head"><h2>Các thiết bị đã đăng nhập</h2>@if($sessions->count()>1)<button class="acc-btn danger-text" onclick="accRevokeOthers()">Đăng xuất thiết bị khác</button>@endif</div>
        <div id="deviceList">
            @forelse($sessions as $session)
                <div class="acc-device" data-session="{{ $session->id }}">
                    <div class="acc-device-icon"><svg width="27" height="27" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3" y="4" width="18" height="13" rx="2"/><path d="M8 21h8M12 17v4"/></svg></div>
                    <div class="acc-device-main">
                        <div><strong>{{ $session->name }}</strong>@if($session->is_current)<span class="acc-badge current">Thiết bị hiện tại</span>@elseif($session->is_confirmed)<span class="acc-badge ok">Đã kiểm tra</span>@else<span class="acc-badge warn">Chưa kiểm tra</span>@endif</div>
                        <p>{{ $session->ip_address }} · {{ $session->last_activity_text }}</p>
                    </div>
                    <div class="acc-device-actions">
                        @if(!$session->is_confirmed)<button class="acc-btn" onclick="accConfirmDevice('{{ $session->id }}')">Kiểm tra</button>@endif
                        <button class="acc-icon-btn" title="Đăng xuất thiết bị" onclick="accRevokeDevice('{{ $session->id }}', {{ $session->is_current ? 'true' : 'false' }})"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v5M14 11v5"/></svg></button>
                    </div>
                </div>
            @empty
                <div class="acc-empty">Không tìm thấy phiên đăng nhập trong bảng sessions.</div>
            @endforelse
        </div>
    </section>
</div>

<div class="acc-modal" id="profileModal">
    <div class="acc-backdrop" onclick="accClose('profileModal')"></div>
    <form id="profileForm" class="acc-dialog wide">
        <div class="acc-dialog-head"><h3>Sửa thông tin của {{ $user->username ?: $user->name }}</h3><button type="button" onclick="accClose('profileModal')">×</button></div>
        <div class="acc-dialog-body">
            <div class="acc-form-grid">
                <label><span>Tên hiển thị</span><input name="name" value="{{ $user->name }}" required></label>
                <label><span>Tên đăng nhập</span><input name="username" value="{{ $user->username }}"></label>
                <label><span>Vai trò</span><input value="{{ $roleLabel }}" disabled class="disabled"></label>
                <label class="acc-phone-field">
                    <span>Điện thoại</span>

                    <div class="acc-phone-control">
                        <button
                            type="button"
                            class="acc-country-trigger"
                            id="accCountryTrigger"
                            aria-label="Chọn mã quốc gia"
                        >
                            <img class="acc-country-flag" id="accCountryFlag" src="/images/flags/vn.svg" alt="Việt Nam">
                            <span class="acc-country-prefix" id="accCountryPrefix">+84</span>

                            <svg
                                width="12"
                                height="12"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path d="m6 9 6 6 6-6"/>
                            </svg>
                        </button>

                        <input
                            id="accountPhone"
                            name="phone"
                            type="tel"
                            inputmode="numeric"
                            autocomplete="tel"
                            value="{{ $accountPhoneLocal }}"
                            placeholder="Nhập số điện thoại"
                        >

                        <div class="acc-country-menu" id="accCountryMenu">
                            <button
                                type="button"
                                data-flag="🇻🇳"
                                data-prefix="+84"
                                data-country="Việt Nam"
                            >
                                <span class="acc-country-option-flag">🇻🇳</span>
                                <span class="acc-country-option-name">Việt Nam</span>
                                <small>+84</small>
                                <strong class="acc-country-check">✓</strong>
                            </button>

                            <button
                                type="button"
                                data-flag="🇺🇸"
                                data-prefix="+1"
                                data-country="United States"
                            >
                                <span class="acc-country-option-flag">🇺🇸</span>
                                <span class="acc-country-option-name">United States</span>
                                <small>+1</small>
                                <strong class="acc-country-check"></strong>
                            </button>

                            <button
                                type="button"
                                data-flag="🇬🇧"
                                data-prefix="+44"
                                data-country="United Kingdom"
                            >
                                <span class="acc-country-option-flag">🇬🇧</span>
                                <span class="acc-country-option-name">United Kingdom</span>
                                <small>+44</small>
                                <strong class="acc-country-check"></strong>
                            </button>

                            <button
                                type="button"
                                data-flag="🇦🇺"
                                data-prefix="+61"
                                data-country="Australia"
                            >
                                <span class="acc-country-option-flag">🇦🇺</span>
                                <span class="acc-country-option-name">Australia</span>
                                <small>+61</small>
                                <strong class="acc-country-check"></strong>
                            </button>
                        </div>
                    </div>
                </label>
                <label><span>Email</span><input name="email" type="email" value="{{ $user->email }}"></label>
                <label><span>Sinh nhật</span><input name="birthday" type="date" value="{{ $birthdayInput }}"></label>
                <label class="acc-autocomplete"><span>Khu vực</span><input id="provinceInput" value="{{ $province?->name }}" autocomplete="off" placeholder="Chọn Tỉnh/Thành phố"><input type="hidden" name="account_province_code" id="provinceCode" value="{{ $user->account_province_code }}"><div class="acc-suggest" id="provinceSuggest"></div></label>
                <label class="acc-autocomplete"><span>Phường/Xã</span><input id="wardInput" value="{{ $ward?->name }}" autocomplete="off" placeholder="Chọn Phường/Xã"><input type="hidden" name="account_ward_code" id="wardCode" value="{{ $user->account_ward_code }}"><div class="acc-suggest" id="wardSuggest"></div></label>
                <label><span>Địa chỉ</span><input name="address" value="{{ $user->address }}"></label>
                <label class="acc-span-3"><span>Ghi chú</span><textarea name="profile_note" rows="3" placeholder="Nhập ghi chú">{{ $user->profile_note }}</textarea></label>
            </div>
            <div class="acc-form-error" id="profileError"></div>
        </div>
        <div class="acc-dialog-foot"><button type="button" class="acc-btn" onclick="accClose('profileModal')">Hủy</button><button class="acc-btn primary" type="submit">Lưu</button></div>
    </form>
</div>

<div class="acc-modal" id="passwordModal">
    <div class="acc-backdrop" onclick="accClose('passwordModal')"></div>
    <form id="passwordForm" class="acc-dialog small">
        <div class="acc-dialog-head"><h3>Đổi mật khẩu</h3><button type="button" onclick="accClose('passwordModal')">×</button></div>
        <div class="acc-dialog-body">
            <label class="acc-password"><span>Mật khẩu hiện tại</span><input name="current_password" type="password" required><button type="button" onclick="accShowPassword(this)">◉</button></label>
            <label class="acc-password"><span>Mật khẩu mới</span><input name="password" type="password" required minlength="8"><button type="button" onclick="accShowPassword(this)">◉</button></label>
            <label class="acc-password"><span>Nhập lại mật khẩu mới</span><input name="password_confirmation" type="password" required><button type="button" onclick="accShowPassword(this)">◉</button></label>
            <label class="acc-check"><input name="logout_other_devices" type="checkbox" value="1" checked> Đăng xuất khỏi các thiết bị khác</label>
            <div class="acc-form-error" id="passwordError"></div>
        </div>
        <div class="acc-dialog-foot"><button type="button" class="acc-btn" onclick="accClose('passwordModal')">Hủy</button><button class="acc-btn primary" type="submit">Lưu</button></div>
    </form>
</div>

<div class="acc-modal" id="twoFactorModal">
    <div class="acc-backdrop" onclick="accCancelTwoFactor()"></div>
    <form id="twoFactorForm" class="acc-dialog small">
        <div class="acc-dialog-head"><h3>Thiết lập xác thực 2 lớp</h3><button type="button" onclick="accCancelTwoFactor()">×</button></div>
        <div class="acc-dialog-body">
            <p class="acc-help">Mở Google Authenticator, Microsoft Authenticator hoặc ứng dụng TOTP khác, sau đó nhập khóa bên dưới.</p>
            <div class="acc-secret"><span>Khóa thiết lập</span><strong id="twoFactorSecret">Đang tạo...</strong><button type="button" onclick="accCopySecret()">Sao chép</button></div>
            <label><span>Mã xác thực 6 số</span><input name="code" inputmode="numeric" maxlength="6" placeholder="000000" required></label>
            <div class="acc-form-error" id="twoFactorError"></div>
        </div>
        <div class="acc-dialog-foot"><button type="button" class="acc-btn" onclick="accCancelTwoFactor()">Bỏ qua</button><button class="acc-btn primary" type="submit">Bật xác thực</button></div>
    </form>
</div>

<div class="acc-modal" id="recoveryModal">
    <div class="acc-backdrop"></div>
    <div class="acc-dialog small">
        <div class="acc-dialog-head"><h3>Mã khôi phục</h3></div>
        <div class="acc-dialog-body"><p class="acc-help">Lưu các mã này ở nơi an toàn. Mỗi mã chỉ sử dụng được một lần.</p><div class="acc-recovery" id="recoveryCodes"></div></div>
        <div class="acc-dialog-foot"><button class="acc-btn primary" onclick="accClose('recoveryModal');location.reload()">Tôi đã lưu</button></div>
    </div>
</div>

<link rel="stylesheet" href="{{ asset('assets/split-css/admin/account/index.blade-style-1-b0fa2074.css') }}?v=1">
<script>
const ACC={csrf:@json(csrf_token()),urls:{profile:@json(route('admin.account.profile')),password:@json(route('admin.account.password')),prepare2fa:@json(route('admin.account.two-factor.prepare')),enable2fa:@json(route('admin.account.two-factor.enable')),disable2fa:@json(route('admin.account.two-factor.disable')),provinces:@json(route('admin.account.addresses.provinces')),wards:@json(route('admin.account.addresses.wards')),sessions:@json(url('/admin/account/sessions'))}};
function accOpen(id){document.getElementById(id)?.classList.add('open')}function accClose(id){document.getElementById(id)?.classList.remove('open')}function accToast(msg,ok=true){let b=document.querySelector('.acc-toast-box');if(!b){b=document.createElement('div');b.className='acc-toast-box';document.body.appendChild(b)}const t=document.createElement('div');t.className='acc-toast';t.style.background=ok?'#16a34a':'#dc2626';t.textContent=msg;b.appendChild(t);setTimeout(()=>t.remove(),3000)}function accErrorText(data){if(data?.errors)return Object.values(data.errors).flat().join('\n');return data?.message||'Có lỗi xảy ra.'}async function accFetch(url,opt={}){opt.headers={Accept:'application/json','X-CSRF-TOKEN':ACC.csrf,...(opt.headers||{})};const r=await fetch(url,opt);const d=await r.json().catch(()=>({message:'Máy chủ trả về dữ liệu không hợp lệ.'}));if(!r.ok)throw d;return d}
function accShowPassword(btn){const input=btn.parentElement.querySelector('input');input.type=input.type==='password'?'text':'password'}
function debounce(fn,wait=250){let t;return(...a)=>{clearTimeout(t);t=setTimeout(()=>fn(...a),wait)}}function esc(s){return String(s??'').replace(/[&<>'"]/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;',"'":'&#39;','"':'&quot;'}[c]))}
function setupSuggest(inputId,boxId,urlBuilder,onChoose){const input=document.getElementById(inputId),box=document.getElementById(boxId);const load=debounce(async()=>{try{const d=await accFetch(urlBuilder(input.value));box.innerHTML=d.items.map(x=>`<button type="button" data-code="${esc(x.code)}" data-name="${esc(x.name)}">${esc(x.name)}</button>`).join('')||'<button type="button" disabled>Không tìm thấy dữ liệu</button>';box.classList.add('show')}catch(e){box.classList.remove('show')}},180);input.addEventListener('input',load);input.addEventListener('focus',load);box.addEventListener('click',e=>{const b=e.target.closest('button[data-code]');if(!b)return;onChoose(b.dataset.code,b.dataset.name);box.classList.remove('show')})}
setupSuggest('provinceInput','provinceSuggest',q=>ACC.urls.provinces+'?q='+encodeURIComponent(q),(code,name)=>{document.getElementById('provinceCode').value=code;document.getElementById('provinceInput').value=name;document.getElementById('wardCode').value='';document.getElementById('wardInput').value=''});setupSuggest('wardInput','wardSuggest',q=>ACC.urls.wards+'?province_code='+encodeURIComponent(document.getElementById('provinceCode').value)+'&q='+encodeURIComponent(q),(code,name)=>{document.getElementById('wardCode').value=code;document.getElementById('wardInput').value=name});document.addEventListener('click',e=>document.querySelectorAll('.acc-suggest.show').forEach(x=>{if(!x.parentElement.contains(e.target))x.classList.remove('show')}));
const accCountryTrigger=document.getElementById('accCountryTrigger');
const accCountryMenu=document.getElementById('accCountryMenu');
const accCountryFlag=document.getElementById('accCountryFlag');
const accCountryPrefix=document.getElementById('accCountryPrefix');

const accFlagMap={
    '+84':'/images/flags/vn.svg',
    '+1':'/images/flags/us.svg',
    '+44':'/images/flags/gb.svg',
    '+61':'/images/flags/au.svg'
};

function accSetCountryFlag(prefix){
    if(!accCountryFlag)return;

    accCountryFlag.src=
        accFlagMap[String(prefix||'').trim()]
        || accFlagMap['+84'];
}

/* Đổi emoji trong danh sách thành ảnh SVG thật */
document
    .querySelectorAll('#accCountryMenu button[data-prefix]')
    .forEach(button=>{
        const holder=button.querySelector(
            '.acc-country-option-flag'
        );

        if(!holder)return;

        const prefix=String(
            button.dataset.prefix||''
        ).trim();

        const image=document.createElement('img');

        image.src=
            accFlagMap[prefix]
            || accFlagMap['+84'];

        image.alt=
            button.dataset.country
            || prefix;

        holder.replaceChildren(image);
    });

accSetCountryFlag(
    accCountryPrefix?.textContent?.trim()||'+84'
);


accCountryTrigger?.addEventListener('click',e=>{
    e.preventDefault();
    e.stopPropagation();
    accCountryMenu?.classList.toggle('show');
});

accCountryMenu?.addEventListener('click',e=>{
    const option=e.target.closest('button[data-prefix]');
    if(!option)return;

    accSetCountryFlag(option.dataset.prefix);
    accCountryPrefix.textContent=option.dataset.prefix;

    accCountryMenu.querySelectorAll('button[data-prefix]').forEach(button=>{
        const check=button.querySelector('.acc-country-check');
        button.classList.toggle('active',button===option);
        if(check)check.textContent=button===option?'✓':'';
    });

    accCountryMenu.classList.remove('show');
});

document.addEventListener('click',e=>{
    if(!e.target.closest('.acc-phone-control')){
        accCountryMenu?.classList.remove('show');
    }
});


function accSetView(id,value,emptyText='Chưa có'){
    const element=document.getElementById(id);
    if(element)element.textContent=String(value||'').trim()||emptyText;
}

function accFormatBirthday(value){
    const raw=String(value||'').trim();
    if(!raw)return 'Chưa có';

    const parts=raw.split('-');
    if(parts.length!==3)return raw;

    return `${parts[2]}/${parts[1]}/${parts[0]}`;
}

function accApplyProfileView(form,formData){
    const getValue=name=>{
        const formValue=formData.get(name);

        if(formValue!==null && typeof formValue!=='object'){
            return String(formValue).trim();
        }

        return String(form.elements[name]?.value||'').trim();
    };

    const name=getValue('name');
    const username=getValue('username');
    const phone=getValue('phone');
    const email=getValue('email');
    const birthday=getValue('birthday');
    const address=getValue('address');
    const note=getValue('profile_note');

    const province=String(
        document.getElementById('provinceInput')?.value||''
    ).trim();

    const ward=String(
        document.getElementById('wardInput')?.value||''
    ).trim();

    accSetView('viewName',name);
    accSetView('viewUsername',username);
    accSetView('viewPhone',phone);
    accSetView('viewEmail',email);
    accSetView('viewBirthday',accFormatBirthday(birthday));

    const fullAddress=[address,ward,province]
        .filter(value=>value)
        .join(', ');

    accSetView('viewAddress',fullAddress);
    accSetView('viewNote',note,'Chưa có ghi chú');

    const modalTitle=document.querySelector(
        '#profileModal .acc-dialog-head h3'
    );

    if(modalTitle){
        modalTitle.textContent=
            'Sửa thông tin của '+(username||name||'tài khoản');
    }

    /*
     * Cập nhật tên và email trên menu tài khoản phía trên
     * mà không cần tải lại trang.
     */
    document.querySelectorAll('.kiot-user-info strong').forEach(element=>{
        if(name)element.textContent=name;
    });

    document.querySelectorAll('.kiot-user-info span').forEach(element=>{
        if(email)element.textContent=email;
    });
}

document.getElementById('profileForm').addEventListener('submit',async e=>{e.preventDefault();const err=document.getElementById('profileError');err.textContent='';const fd=new FormData(e.currentTarget);
let localPhone=String(document.getElementById('accountPhone')?.value||'').replace(/[^0-9]/g,'');
const selectedPrefix=String(document.getElementById('accCountryPrefix')?.textContent||'+84').trim();
const prefixDigits=selectedPrefix.replace(/[^0-9]/g,'');

localPhone=localPhone.replace(/^0+/,'');

if(prefixDigits && localPhone.startsWith(prefixDigits)){
    localPhone=localPhone.slice(prefixDigits.length);
}

fd.set('phone',localPhone?selectedPrefix+localPhone:'');
fd.append('_method','PATCH');try{const d=await accFetch(ACC.urls.profile,{method:'POST',body:fd});accToast(d.message);accClose('profileModal');accApplyProfileView(e.currentTarget,fd)}catch(x){err.textContent=accErrorText(x)}});
document.getElementById('passwordForm').addEventListener('submit',async e=>{e.preventDefault();const err=document.getElementById('passwordError');err.textContent='';const fd=new FormData(e.currentTarget);fd.append('_method','PUT');try{const d=await accFetch(ACC.urls.password,{method:'POST',body:fd});accToast(d.message);e.currentTarget.reset();accClose('passwordModal')}catch(x){err.textContent=accErrorText(x)}});
async function accToggleTwoFactor(toggle){if(toggle.checked){try{accOpen('twoFactorModal');const d=await accFetch(ACC.urls.prepare2fa,{method:'POST'});document.getElementById('twoFactorSecret').textContent=d.secret}catch(e){toggle.checked=false;accClose('twoFactorModal');accToast(accErrorText(e),false)}}else{const password=prompt('Nhập mật khẩu hiện tại để tắt xác thực hai lớp:');if(!password){toggle.checked=true;return}const fd=new FormData();fd.append('current_password',password);fd.append('_method','DELETE');try{const d=await accFetch(ACC.urls.disable2fa,{method:'POST',body:fd});accToast(d.message)}catch(e){toggle.checked=true;accToast(accErrorText(e),false)}}}
function accCancelTwoFactor(){document.getElementById('twoFactorToggle').checked={{ $user->two_factor_enabled ? 'true' : 'false' }};accClose('twoFactorModal')}function accCopySecret(){navigator.clipboard.writeText(document.getElementById('twoFactorSecret').textContent);accToast('Đã sao chép khóa thiết lập.')}
document.getElementById('twoFactorForm').addEventListener('submit',async e=>{e.preventDefault();const err=document.getElementById('twoFactorError');err.textContent='';const fd=new FormData(e.currentTarget);try{const d=await accFetch(ACC.urls.enable2fa,{method:'POST',body:fd});accClose('twoFactorModal');document.getElementById('recoveryCodes').innerHTML=d.recovery_codes.map(c=>`<code>${esc(c)}</code>`).join('');accOpen('recoveryModal');accToast(d.message)}catch(x){err.textContent=accErrorText(x)}});
async function accConfirmDevice(id){try{const d=await accFetch(ACC.urls.sessions+'/'+encodeURIComponent(id)+'/confirm',{method:'POST'});accToast(d.message);location.reload()}catch(e){accToast(accErrorText(e),false)}}async function accRevokeDevice(id,current){if(!confirm(current?'Đăng xuất thiết bị hiện tại?':'Ngừng phiên đăng nhập trên thiết bị này?'))return;try{const fd=new FormData();fd.append('_method','DELETE');const d=await accFetch(ACC.urls.sessions+'/'+encodeURIComponent(id),{method:'POST',body:fd});accToast(d.message);if(d.redirect)location.href=d.redirect;else document.querySelector(`[data-session="${CSS.escape(id)}"]`)?.remove()}catch(e){accToast(accErrorText(e),false)}}async function accRevokeOthers(){if(!confirm('Đăng xuất tất cả thiết bị khác?'))return;try{const fd=new FormData();fd.append('_method','DELETE');const d=await accFetch(ACC.urls.sessions,{method:'POST',body:fd});accToast(d.message);location.reload()}catch(e){accToast(accErrorText(e),false)}}
document.addEventListener('keydown',e=>{if(e.key==='Escape')document.querySelectorAll('.acc-modal.open').forEach(m=>m.classList.remove('open'))});
</script>
@endsection
