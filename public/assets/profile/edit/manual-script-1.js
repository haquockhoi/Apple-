// Tách thủ công từ resources/views/profile/edit.blade.php - script 1

        function profileShowSection(sec, btn) {
            document.querySelectorAll('.profile-side-item').forEach(function (b) { b.classList.remove('active'); });
            if (btn) btn.classList.add('active');
            document.querySelectorAll('.profile-section').forEach(function (s) {
                s.style.setProperty(
                      'display',
                      s.getAttribute('data-sec') === sec
                          ? 'block'
                          : 'none',
                      'important'
                  );
            });
        }
        function profileShowPane(pane, btn) {
            var tabs = btn.closest('.profile-subtabs');
            tabs.querySelectorAll('.profile-subtab').forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');
            var section = btn.closest('.profile-section');
            section.querySelectorAll('.profile-pane').forEach(function (p) {
                p.style.setProperty(
                      'display',
                      p.getAttribute('data-pane') === pane
                          ? 'block'
                          : 'none',
                      'important'
                  );
            });
        }
    (function () {
            var form = document.getElementById('profileForm');
            if (!form) return;
            function profileToast(msg, ok) {
                var t = document.createElement('div');
                t.textContent = msg;
                t.style.cssText = 'position:fixed;top:80px;right:24px;z-index:99999;padding:12px 18px;border-radius:10px;font-size:14px;font-weight:600;color:#fff;box-shadow:0 6px 20px rgba(0,0,0,.18);background:' + (ok ? '#16a34a' : '#dc2626') + ';opacity:0;transform:translateY(-8px);transition:opacity .25s,transform .25s;';
                document.body.appendChild(t);
                requestAnimationFrame(function () { t.style.opacity = '1'; t.style.transform = 'translateY(0)'; });
                setTimeout(function () { t.style.opacity = '0'; t.style.transform = 'translateY(-8px)'; setTimeout(function () { t.remove(); }, 300); }, 2500);
            }
            function profilePrependActivity(act) {
                var tl = document.querySelector('.profile-timeline');
                if (!tl) return;
                var empty = tl.querySelector('.profile-tl-empty');
                if (empty) empty.remove();
                var item = document.createElement('div');
                item.className = 'profile-tl-item';
                item.innerHTML = '<div class="profile-tl-dot"></div><div class="profile-tl-body"><div class="profile-tl-action"></div><div class="profile-tl-detail"></div><div class="profile-tl-time"></div></div>';
                item.querySelector('.profile-tl-action').textContent = act.action || '';
                item.querySelector('.profile-tl-detail').textContent = act.detail || '';
                item.querySelector('.profile-tl-time').textContent = act.time || '';
                tl.insertBefore(item, tl.firstChild);
            }
            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                var btn = document.getElementById('profileSaveBtn');
                var meta = document.querySelector('meta[name="csrf-token"]');
                if (btn) { btn.disabled = true; btn.style.opacity = '0.6'; }
                try {
                    var res = await fetch(form.action, {
                        method: 'POST',
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json', 'X-CSRF-TOKEN': meta ? meta.content : '' },
                        body: new FormData(form)
                    });
                    if (res.ok) {
                        var data = await res.json();
                        profileToast(data.message || '✓ Đã lưu thay đổi', true);
                        if (data.activity) { profilePrependActivity(data.activity); }
                    } else if (res.status === 422) {
                        var data = await res.json();
                        var msgs = data.errors ? Object.values(data.errors).flat() : [data.message || 'Dữ liệu không hợp lệ'];
                        profileToast(msgs[0], false);
                    } else {
                        profileToast('Lưu thất bại (mã ' + res.status + ')', false);
                    }
                } catch (err) {
                    profileToast('Lỗi kết nối, thử lại', false);
                } finally {
                    if (btn) { btn.disabled = false; btn.style.opacity = '1'; }
                }
            });
        })();
