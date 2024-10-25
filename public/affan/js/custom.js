// *! START - Fungsi untuk kembali ke halaman sebelumnya
// function goBack() {
//     let history = JSON.parse(localStorage.getItem("navigation_history")) || [];

//     if (history.length > 1) {
//         history.pop(); // Hapus halaman saat ini
//         let previousUrl = history.pop(); // Ambil halaman sebelumnya
//         localStorage.setItem("navigation_history", JSON.stringify(history));
//         window.location.href = previousUrl;
//     } else {
//         window.location.href = "{{ route('user.dashboard') }}";
//     }
// }

// document.addEventListener("DOMContentLoaded", function () {
//     let history = JSON.parse(localStorage.getItem("navigation_history")) || [];
//     let currentUrl = window.location.href;

//     // Cek apakah URL saat ini sudah ada di bagian paling akhir history
//     if (!history.length || history[history.length - 1] !== currentUrl) {
//         history.push(currentUrl); // Tambahkan URL saat ini
//         localStorage.setItem("navigation_history", JSON.stringify(history));
//     }
// });
// *! END - Fungsi untuk kembali ke halaman sebelumnya
