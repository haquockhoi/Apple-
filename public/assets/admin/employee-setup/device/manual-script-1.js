// Tách thủ công từ resources/views/admin/employee-setup/device.blade.php - script 1

    function dvPlaceholder(e, msg) {
        e.preventDefault();
        if (typeof appToast === 'function') appToast(msg, false);
        else alert(msg);
    }
