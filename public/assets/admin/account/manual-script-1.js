// Tách thủ công từ resources/views/admin/account/index.blade.php - script 1
const __apple_cfg_admin_account_index_blade_php_1 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/account/index.blade.php#1', error);
        return {};
    }
})();

const ACC={csrf:__apple_cfg_admin_account_index_blade_php_1.e0,urls:{profile:__apple_cfg_admin_account_index_blade_php_1.e1,password:__apple_cfg_admin_account_index_blade_php_1.e2,prepare2fa:__apple_cfg_admin_account_index_blade_php_1.e3,enable2fa:__apple_cfg_admin_account_index_blade_php_1.e4,disable2fa:__apple_cfg_admin_account_index_blade_php_1.e5,provinces:__apple_cfg_admin_account_index_blade_php_1.e6,wards:__apple_cfg_admin_account_index_blade_php_1.e7,sessions:__apple_cfg_admin_account_index_blade_php_1.e8}};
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
function accCancelTwoFactor(){document.getElementById('twoFactorToggle').checked=Boolean(__apple_cfg_admin_account_index_blade_php_1.e9);accClose('twoFactorModal')}function accCopySecret(){navigator.clipboard.writeText(document.getElementById('twoFactorSecret').textContent);accToast('Đã sao chép khóa thiết lập.')}
document.getElementById('twoFactorForm').addEventListener('submit',async e=>{e.preventDefault();const err=document.getElementById('twoFactorError');err.textContent='';const fd=new FormData(e.currentTarget);try{const d=await accFetch(ACC.urls.enable2fa,{method:'POST',body:fd});accClose('twoFactorModal');document.getElementById('recoveryCodes').innerHTML=d.recovery_codes.map(c=>`<code>${esc(c)}</code>`).join('');accOpen('recoveryModal');accToast(d.message)}catch(x){err.textContent=accErrorText(x)}});
async function accConfirmDevice(id){try{const d=await accFetch(ACC.urls.sessions+'/'+encodeURIComponent(id)+'/confirm',{method:'POST'});accToast(d.message);location.reload()}catch(e){accToast(accErrorText(e),false)}}async function accRevokeDevice(id,current){if(!confirm(current?'Đăng xuất thiết bị hiện tại?':'Ngừng phiên đăng nhập trên thiết bị này?'))return;try{const fd=new FormData();fd.append('_method','DELETE');const d=await accFetch(ACC.urls.sessions+'/'+encodeURIComponent(id),{method:'POST',body:fd});accToast(d.message);if(d.redirect)location.href=d.redirect;else document.querySelector(`[data-session="${CSS.escape(id)}"]`)?.remove()}catch(e){accToast(accErrorText(e),false)}}async function accRevokeOthers(){if(!confirm('Đăng xuất tất cả thiết bị khác?'))return;try{const fd=new FormData();fd.append('_method','DELETE');const d=await accFetch(ACC.urls.sessions,{method:'POST',body:fd});accToast(d.message);location.reload()}catch(e){accToast(accErrorText(e),false)}}
document.addEventListener('keydown',e=>{if(e.key==='Escape')document.querySelectorAll('.acc-modal.open').forEach(m=>m.classList.remove('open'))});
