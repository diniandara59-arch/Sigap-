import * as bootstrap from 'bootstrap';
import Swal from 'sweetalert2';

window.bootstrap = bootstrap;

// Form yang punya atribut data-confirm harus dikonfirmasi dulu sebelum dikirim
document.addEventListener('submit', async (event) => {
    const form = event.target;
    const pesan = form.dataset.confirm;

    if (!pesan) return;

    event.preventDefault();

    const hasil = await Swal.fire({
        title: pesan,
        text: 'Data yang dihapus tidak bisa dikembalikan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#dc3545',
        reverseButtons: true,
    });

    if (hasil.isConfirmed) form.submit();
});
