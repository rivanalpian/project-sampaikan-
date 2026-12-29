// Buka dan tutup sidebar di layar kecil
const tombol = document.querySelector('.toggle');
const sidebar = document.querySelector('.sidebar');
if (tombol && sidebar) {
    tombol.addEventListener('click', () => sidebar.classList.toggle('buka'));
    document.addEventListener('click', (e) => {
        if (!sidebar.contains(e.target) && e.target !== tombol) sidebar.classList.remove('buka');
    });
}
// Konfirmasi sebelum hapus: <form data-konfirmasi="Hapus data ini?">
document.querySelectorAll('form[data-konfirmasi]').forEach((form) => {
    form.addEventListener('submit', (e) => {
        if (!confirm(form.dataset.konfirmasi)) e.preventDefault();
    });
});
