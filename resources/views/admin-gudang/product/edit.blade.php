@extends('layouts.app')

@section('title', 'Edit Produk - Nu Mart')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <h3 class="fw-bold fs-1 mb-3 text-black">Edit Produk</h3>
        <div class="d-flex flex-column justify-content-center">
            <h4 class="fw-bold fs-4 mb-1 text-black">Informasi Produk</h4>
            <p class="mb-0">Masukan detail informasi produk</p>
        </div>
        <hr>

        <form action="{{ route('admingudang.produk.update', ['id' => $data->id]) }}" method="POST"
            enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin-gudang.product.partials.edit-form')
        </form>
    </div>
@endsection
@push('styles')
    <!-- / quill -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/quill/typography.css" />
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/quill/editor.css" />

    <!-- / select2 -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/select2/select2.min.css">
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/select2/select2-bootstrap5-theme.min.css">

    {{-- / Dropzone --}}
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/dropzone/dropzone.css" />
@endpush

@push('scripts')
    <!-- Vendors JS -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/select2/select2.js"></script>

    <!-- / quill -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/quill/quill.js"></script>
    <script>
        const quill = new Quill('#description', {
            theme: 'snow'
        });
    </script>

    <!-- / dropzone -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/dropzone/dropzone.js"></script>

    <!-- Page JS -->
    <script src="{{ asset('sneat') }}/assets/js/forms-file-upload.js"></script>

    <!-- / select2 -->
    <script>
        $(document).ready(function() {

            $(".js-example-templating").select2({
                templateResult: formatState,
                templateSelection: formatSelection,
                theme: 'bootstrap-5'
            });

            // Fungsi untuk menampilkan opsi dengan atau tanpa gambar
            function formatState(state) {
                if (!state.id) {
                    return state.text; // Jika tidak ada ID, kembalikan teks saja
                }

                // Cek apakah ada atribut data-image
                var imageUrl = $(state.element).data('image');

                if (imageUrl) {
                    // Jika ada gambar, tampilkan gambar dan teks
                    var $state = $(
                        '<span><img src="' + imageUrl + '" class="rounded-circle" width="30px" /> ' +
                        state.text + '</span>'
                    );
                } else {
                    // Jika tidak ada gambar, tampilkan teks saja
                    var $state = $('<span>' + state.text + '</span>');
                }

                return $state;
            }

            // Fungsi untuk menampilkan gambar di opsi yang dipilih
            function formatSelection(state) {
                if (!state.id) {
                    return state.text; // Jika tidak ada ID (placeholder), tampilkan teks saja
                }

                var imageUrl = $(state.element).data('image'); // Ambil URL gambar dari data-image
                if (imageUrl) {
                    var $state = $(
                        '<span><img src="' + imageUrl +
                        '" class="rounded-circle me-2" width="30px" />' +
                        state.text + '</span>'
                    );
                } else {
                    var $state = $('<span>' + state.text + '</span>');
                }

                return $state;
            }

        });
    </script>
    <!-- / dynamic input variant -->
    <!-- vendor -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/jquery-repeater/jquery-repeater.js"></script>
    <script>
        // WAHYU
        function generateSlug() {
            const input = document.getElementById('nama_produk').value;
            const slug = input
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-')
                .substring(0, 20);
            document.getElementById('slug').value = slug;
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Event listener untuk tombol edit
            document.querySelectorAll('.btn-edit').forEach(function(button) {
                button.addEventListener('click', function() {
                    // Ambil baris tempat tombol ini berada
                    let row = this.closest('tr');

                    // Ambil data dari input di baris tersebut
                    let variasiId = row.querySelector('#variasi_id').value;
                    let variasiNama = row.querySelector('#variasi_nama').value;
                    let subVariasiId = row.querySelector('#subVariasi_id').value;
                    let subVariasiNama = row.querySelector('#subVariasi_nama').value;
                    let hargaBeli = row.querySelector('#subVariasi_harga_beli').value;
                    let hargaJual = row.querySelector('#subVariasi_harga_jual').value;
                    let stok = row.querySelector('#subVariasi_stok').value;

                    // Data to send
                    let data = {
                        _token: '{{ csrf_token() }}',
                        nama_varian: variasiNama,
                        nama_sub_varian: subVariasiNama,
                        harga_jual: hargaJual,
                        harga_beli: hargaBeli,
                        stok: stok
                    };

                    // Kirim request dengan fetch
                    fetch(`{{ url('admingudang/management-produk/produk/edit/json/`+variasiId+`/`+subVariasiId+`') }}`, {
                            method: 'PUT',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify(data) // Send the data as JSON
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                // Tampilkan notifikasi sukses
                                Toastify({
                                    text: data.message,
                                    duration: 3000,
                                    close: true,
                                    gravity: "top",
                                    position: "right",
                                    backgroundColor: "#4fbe87",
                                }).showToast();

                                // Optional: Reload table tanpa refresh halaman
                                reloadTable();
                            } else {
                                // Tampilkan pesan kesalahan
                                Toastify({
                                    text: data.message,
                                    duration: 3000,
                                    close: true,
                                    gravity: "top",
                                    position: "right",
                                    backgroundColor: "#f3616d",
                                }).showToast();
                            }
                        })
                        .catch(error => {
                            // Tampilkan notifikasi error
                            Toastify({
                                text: "Gagal memperbarui data.",
                                duration: 3000,
                                close: true,
                                gravity: "top",
                                position: "right",
                                backgroundColor: "#f3616d",
                            }).showToast();
                        });
                });
            });
        });


        // Fungsi untuk me-reload tabel (jika diperlukan)
        function reloadTable() {
            // Tambahkan logika untuk me-reload tabel di sini
            // Misalnya dengan memuat ulang data dari server dan memperbarui DOM tabel
        }

        // END WAHYU

        $(document).ready(function() {
            const tambahVarianRepeater = document.getElementById('tambah_varian_repeater');
            const tableVarianFromRepeater = document.getElementById('table_varian_from_repeater');

            // Event listener ketika tombol tambah sub-varian ditekan
            $('#tambahSubVarianButton').on('click', function() {
                setTimeout(function() {
                    // Fokus otomatis ke input "sub_varian" setelah tombol ditekan
                    $('#tambahSubVarianButton').closest('.inner-repeater').find(
                        'input[name="nama_sub_varian"]').last().focus();
                }, 100);
            });

            // Event listener ketika tombol tambah varian ditekan
            $('#tambahVarianButton').on('click', function() {
                setTimeout(function() {
                    // Fokus otomatis ke input "nama_varian" setelah varian ditambahkan
                    $('input[name="nama_varian"]').last().focus();
                }, 100);
            });
            let variantCount = 0;

            $('.outer-repeater').repeater({
                initEmpty: true,
                defaultValues: {
                    'text-input': ''
                },
                repeaters: [{
                    selector: '.inner-repeater',
                    isFirstItemUndeletable: true,
                    show: function() {
                        $(this).slideDown();
                        updateVariantTable(); // Perbarui tabel saat sub-varian ditambahkan
                    },
                    hide: function(deleteElement) {
                        $(this).slideUp(deleteElement, function() {
                            $(this).remove(); // Hapus elemen dari DOM
                            updateVariantTable
                                (); // Perbarui tabel setelah sub-varian dihapus
                        });
                    }
                }],

                show: function() {
                    $(this).slideDown();
                    checkVariant();
                    updateVariantTable();
                },
                hide: function(deleteElement) {
                    $(this).slideUp(deleteElement, function() {
                        $(this).remove(); // Hapus elemen dari DOM
                        setTimeout(function() {
                            checkVariant();
                            updateVariantTable();
                        }, 100); // Beri sedikit jeda untuk memastikan DOM terupdate
                    });
                    checkVariant();
                },
                ready: function(setIndexes) {

                    // Atur variabel variantCount
                    variantCount++;
                },
            });

            // Fungsi untuk cek apakah variasi ada atau tidak
            function checkVariant() {
                var variantCount = $('[data-repeater-item]').length;
                var outerItemRepeater = $('.outer-item-repeater').length;
                if (outerItemRepeater >= 2) {
                    $('.outer[data-repeater-create]').hide(); // Sembunyikan tombol tambah varian jika sudah 2
                } else {
                    $('.outer[data-repeater-create]').show(); // Tampilkan tombol tambah varian jika kurang dari 2
                }

                //cek jika varian ada tampilkan jika tidak hide
                if (variantCount > 0) {
                    $('#priceInputContainer').hide();
                    tambahVarianRepeater.classList.remove('d-none');
                    tableVarianFromRepeater.classList.remove('d-none');
                    $('#priceInputContainer input').val('');
                } else {
                    $('#priceInputContainer').show();
                    tambahVarianRepeater.classList.add('d-none');
                    tableVarianFromRepeater.classList.add('d-none');

                }
            }

            // Panggil checkVariant saat halaman dimuat
            checkVariant();

            function updateVariantTable() {
                const tableBody = $('#variantTable tbody');
                const tableHead = $('#variantTable thead');
                tableBody.empty();
                tableHead.empty();

                const outerVariants = $('.outer-item-repeater');
                const hasMultipleVariants = outerVariants.length > 1;

                // Get variant names from input
                const variant1Name = $('[name="outer-group[0][nama_varian]"]').val() || 'Varian 1';
                const variant2Name = hasMultipleVariants ? ($('[name="outer-group[1][nama_varian]"]').val() ||
                    'Varian 2') : '';

                // Create table header
                let headerRow = `<tr><th>${variant1Name}</th>`;
                if (hasMultipleVariants) {
                    headerRow += `<th>${variant2Name}</th>`;
                }
                headerRow += '<th>Harga Jual</th> <th > Harga Beli </th><th > Stok </th> </tr > ';
                tableHead.append(headerRow);

                if (hasMultipleVariants) {
                    // If there are two variants
                    const variant1SubVariants = outerVariants.eq(0).find('.inner-item-repeater');
                    const variant2SubVariants = outerVariants.eq(1).find('.inner-item-repeater');
                    const rowspan = variant2SubVariants.length;

                    variant1SubVariants.each(function(index1) {
                        const subVariantName1 = $(this).find('[name$="[nama_sub_varian]"]').val() ||
                            `Sub Varian 1-${index1 + 1}`;
                        variant2SubVariants.each(function(index2) {
                            let row = '<tr>';
                            if (index2 === 0) {
                                // Only add variant 1 cell on the first row of each sub-variant 1
                                row += `<td rowspan="${rowspan}">${subVariantName1}</td>`;
                            }
                            const subVariantName2 = $(this).find('[name$="[nama_sub_varian]"]')
                                .val() || `Sub Varian 2-${index2 + 1}`;
                            const uniqueId = `variant_${index1}_${index2}`;
                            row += `
                            <td>${subVariantName2}</td>
                            <td><input type="text" class="form-control form-control-sm rupiah-input selling-price" id="selling_price_${uniqueId}"
                                    name="selling_price_${uniqueId}" value="0"></td>
                            <td><input type="text" class="form-control form-control-sm rupiah-input purchase-price"
                                    id="purchase_price_${uniqueId}" name="purchase_price_${uniqueId}" value="0"></td>
                            <td><input type="number" class="form-control form-control-sm stock" id="stock_${uniqueId}" name="stock_${uniqueId}"
                                    value="0"></td>
                            </tr>`;
                            tableBody.append(row);
                        });
                    });
                } else {
                    // If there's only one variant
                    const subVariants = outerVariants.eq(0).find('.inner-item-repeater');
                    subVariants.each(function(index) {
                        const subVariantName = $(this).find('[name$="[nama_sub_varian]"]').val() ||
                            `Sub Varian ${index + 1}`;
                        const uniqueId = `variant_${index}`;
                        const row = `
                        <tr>
                            <td>${subVariantName}</td>
                            <td><input type="text" class="form-control form-control-sm rupiah-input selling-price"
                                    id="selling_price_${uniqueId}" name="selling_price_${uniqueId}" value="0"></td>
                            <td><input type="text" class="form-control form-control-sm rupiah-input purchase-price"
                                    id="purchase_price_${uniqueId}" name="purchase_price_${uniqueId}" value="0"></td>
                            <td><input type="number" class="form-control form-control-sm stock" id="stock_${uniqueId}" name="stock_${uniqueId}"
                                    value="0"></td>
                        </tr>`;
                        tableBody.append(row);
                    });
                }

                // Terapkan fungsi format Rupiah ke input setelah tabel diperbarui
                formatRupiahInputs();

                // Event listener untuk tombol "Terapkan"
                $('.btn-apply-all').off('click').on('click', function() {
                    const sellingPrice = $('input[placeholder="Harga Jual"]').val();
                    const purchasePrice = $('input[placeholder="Harga Beli"]').val();
                    const stock = $('input[placeholder="Stok"]').val();

                    // Update semua field di tabel
                    $('.selling-price').val(sellingPrice);
                    $('.purchase-price').val(purchasePrice);
                    $('.stock').val(stock);
                });
            }

            function formatRupiahInputs() {
                $('.rupiah-input').off('keyup').on('keyup', function(e) {
                    let value = this.value.replace(/[^,\d]/g, ''); // Hapus karakter selain angka dan koma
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
                    this.value = splitValue[1] !== undefined ? rupiah + ',' + splitValue[1] : rupiah;
                });
            }

            // Event untuk memperbarui tabel ketika input berubah
            $(document).on('blur', '[name^="outer-group"]', function() {
                updateVariantTable();
            });

            //cek form
            $('#multi-step-form').on('submit', function(event) {
                event.preventDefault(); // Mencegah form dikirim langsung

                // Ambil data form yang sudah diserialisasi
                var oFormData = $(this).serializeArray();

                // Looping untuk menampilkan data di konsol
                oFormData.forEach(function(field, index) {
                    console.log(`Field name: ${field.name}, Field value: ${field.value}`);
                });
            });
        });
    </script>
@endpush
