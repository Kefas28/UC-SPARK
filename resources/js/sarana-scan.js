document.addEventListener('DOMContentLoaded', function() {
    const scanner = new Instascan.Scanner({
        video: document.getElementById('scanner'),
        mirror: false
    });

    scanner.addListener('scan', function(content) {
        // Cek jika content adalah URL sarana
        if (content.includes('sarana/detail')) {
            const saranaId = content.split('/').pop();

            // Redirect ke halaman detail
            window.location.href = '/sarana/' + saranaId + '/detail';
        } else {
            // Jika QR code tidak dikenali
            Swal.fire({
                icon: 'error',
                title: 'QR Code Tidak Valid',
                text: 'QR Code tidak terdaftar dalam sistem sarana',
            });
        }
    });

    // Mulai kamera
    Instascan.Camera.getCameras()
        .then(function(cameras) {
            if (cameras.length > 0) {
                scanner.start(cameras[0]);
            } else {
                console.error('Kamera tidak ditemukan');
                Swal.fire('Error', 'Kamera tidak ditemukan', 'error');
            }
        })
        .catch(function(e) {
            console.error(e);
            Swal.fire('Error', 'Gagal mengakses kamera: ' + e, 'error');
        });
});
