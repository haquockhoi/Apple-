// Tách thủ công từ resources/views/auth/account-two-factor-challenge.blade.php - script 1

function toggleRecovery(){const a=document.getElementById('tfaCodeBox'),b=document.getElementById('tfaRecoveryBox');const recovery=b.style.display==='none';a.style.display=recovery?'none':'';b.style.display=recovery?'':'none';document.querySelector('[name="'+(recovery?'recovery_code':'code')+'"]').focus();event.currentTarget.textContent=recovery?'Dùng mã từ ứng dụng xác thực':'Dùng mã khôi phục';}
