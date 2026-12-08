// Otomatis kirim form pilihan site/karyawan saat dropdown berubah
document.addEventListener('DOMContentLoaded', function () {
    var selects = document.querySelectorAll('.js-auto-submit');
    selects.forEach(function (select) {
        select.addEventListener('change', function () {
            if (select.id === 'site_id') {
                var employeeSelect = document.getElementById('employee_id');
                if (employeeSelect) {
                    employeeSelect.value = '';
                }
            }
            if (select.form) {
                select.form.submit();
            }
        });
    });
});
