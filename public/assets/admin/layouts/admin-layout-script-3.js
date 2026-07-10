/* Tách từ resources/views/layouts/admin.blade.php */

function showAppLoading() {
        document.getElementById('appLoadingOverlay')?.classList.add('show');
    }
    function hideAppLoading() {
        document.getElementById('appLoadingOverlay')?.classList.remove('show');
    }
