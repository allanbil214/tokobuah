document.addEventListener('DOMContentLoaded', function () {
    const tombolHapus = document.querySelectorAll('.btn-hapus');

    tombolHapus.forEach(function (tombol) {
        tombol.addEventListener('click', function (e) {
            const nama = tombol.getAttribute('data-nama') || 'data ini';
            const konfirmasi = confirm('Yakin ingin menghapus ' + nama + '?');
            if (!konfirmasi) {
                e.preventDefault();
            }
        });
    });
});
