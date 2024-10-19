import './bootstrap';

// merubah number ke rupiah
$(document).ready(function() {
    document.querySelectorAll('.rupiah-input').forEach(function(input) {
        input.addEventListener('keyup', function(e) {
            let value = this.value.replace(/[^,\d]/g,
            ''); // Hapus karakter selain angka dan koma
            let splitValue = value.split(',');
            let sisa = splitValue[0].length % 3;
            let rupiah = splitValue[0].substr(0, sisa);
            let ribuan = splitValue[0].substr(sisa).match(/\d{3}/gi);

            // Jika ada ribuan, tambahkan pemisah titik
            if (ribuan) {
                let separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }

            // Gabungkan kembali dengan nilai desimal jika ada
            this.value = splitValue[1] !== undefined ? rupiah + ',' + splitValue[1] :
            rupiah;
        });

        input.addEventListener('blur', function() {
            if (this.value === "") {
                this.value = ""; // Kosongkan input jika tidak ada angka
            }
        });
    });

})