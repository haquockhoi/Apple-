/* Tách từ resources/views/layouts/admin.blade.php */

document.addEventListener('click', function (e) {
                                document.querySelectorAll('.kiot-user-box.open').forEach(function (box) {
                                    if (!box.contains(e.target)) box.classList.remove('open');
                                });
                            });
