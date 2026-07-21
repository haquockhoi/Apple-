// Tách thủ công từ resources/views/admin/cash-flow/print.blade.php - script 1
window.addEventListener('load', () => {
    const params = new URLSearchParams(window.location.search);
    if (params.get('embed') !== '1') {
        window.print();
    }
});
