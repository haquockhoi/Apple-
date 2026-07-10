/* Tách từ resources/views/layouts/admin.blade.php */

function appToast(msg, ok) {
        var box = document.getElementById('appToastBox');
        if (!box) { box = document.createElement('div'); box.id = 'appToastBox'; document.body.appendChild(box); }
        var t = document.createElement('div');
        t.className = 'app-toast';
        t.style.background = ok === false ? '#dc2626' : '#16a34a';
        t.textContent = msg;
        box.appendChild(t);
        requestAnimationFrame(function () { t.classList.add('show'); });
        setTimeout(function () { t.classList.remove('show'); setTimeout(function () { t.remove(); }, 300); }, 2800);
    }
    function appFeedbackOpen() { document.getElementById('appFeedbackModal').classList.add('open'); }
    function appFeedbackClose() { document.getElementById('appFeedbackModal').classList.remove('open'); }
    function appFeedbackSend() {
        var text = document.getElementById('fbText').value.trim();
        var chips = document.querySelectorAll('#fbChips .fb-chip.on').length;
        if (!text && !chips) { appToast('Vui lòng chọn tính năng hoặc nhập nội dung góp ý', false); return; }
        appFeedbackClose();
        document.getElementById('fbText').value = '';
        document.querySelectorAll('#fbChips .fb-chip.on').forEach(function (c) { c.classList.remove('on'); });
        appToast('✓ Đã gửi góp ý, cảm ơn bạn!', true);
    }
    document.addEventListener('click', function (e) {
        document.querySelectorAll('.kiot-help-box.open').forEach(function (b) { if (!b.contains(e.target)) b.classList.remove('open'); });
        document.querySelectorAll('.kiot-language.open').forEach(function (b) { if (!b.contains(e.target)) b.classList.remove('open'); });
    });
