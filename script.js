// script.js

document.addEventListener('DOMContentLoaded', function() {
    
    // 1. Menghilangkan Alert Otomatis setelah 3 detik
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 3000);
    });

    // 2. Validasi Tanggal (Mencegah pilih tanggal kemarin)
    const dateInputs = document.querySelectorAll('input[type="date"]');
    if (dateInputs.length > 0) {
        const today = new Date().toISOString().split('T')[0];
        dateInputs.forEach(input => {
            input.setAttribute('min', today);
        });
    }

    // 3. Konfirmasi Hapus Data
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Apakah Anda yakin ingin menghapus data booking ini?')) {
                e.preventDefault();
            }
        });
    });
});