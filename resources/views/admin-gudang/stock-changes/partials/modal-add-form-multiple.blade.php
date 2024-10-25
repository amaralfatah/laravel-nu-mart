<div class="modal fade" id="modalFormLaporanStokMultiple" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalCenterTitle">Tambah Laporan Stok</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Form produk supplier -->
                <div class="col-12">
                    <form class="form-repeater" action="{{ route('penyesuaian-stok.store') }}" method="POST">
                        @csrf
                        <div data-repeater-list="group-a">
                            <div data-repeater-item>
                                <div class="row">
                                    <!-- suppliers -->
                                    <div class="mb-6 col-md-3 col-6 mb-0">
                                        <label class="form-label" for="form-repeater-1-1">Pemasok</label>
                                        <select class="form-select js-example-templating" name="user_id"
                                            id="form-repeater-1-1">
                                            <option disabled selected>Pilih Pemasok</option>
                                            @foreach ($suppliers as $supplier)
                                                <option value="{{ $supplier->id }}"
                                                    data-image="{{ asset('sneat') }}/assets/img/avatars/1.png">
                                                    {{ $supplier->name }}
                                                </option>
                                            @endforeach
                                        </select>

                                    </div>

                                    <!-- product -->
                                    <div class="mb-6 col-md-3 col-6 mb-0">
                                        <label class="form-label" for="form-repeater-1-2">Produk</label>
                                        <select class="form-select js-example-templating productSelect" name="produk_id"
                                            id="form-repeater-1-2">
                                            <option disabled selected>Pilih Produk</option>
                                        </select>
                                    </div>

                                    <!--  varian produk -->
                                    <div class="mb-6 col-md-3 col-6 mb-0">
                                        <label class="form-label" for="form-repeater-1-2">Varian</label>
                                        <select class="form-select js-example-templating productSelect"
                                            name="varian_id">
                                            <option disabled selected>Pilih Varian</option>
                                        </select>
                                    </div>
                                    <!--  sub varian produk -->
                                    <div class="mb-6 col-md-3 col-6 mb-0">
                                        <label class="form-label" for="form-repeater-1-2">Sub-Varian</label>
                                        <select class="form-select js-example-templating productSelect"
                                            name="sub_varian_id">
                                            <option disabled selected>Pilih Sub Varian</option>
                                        </select>
                                    </div>

                                    <!-- alasan -->
                                    <div class="mb-6 col-md-2 col-6 mb-0">
                                        <label class="form-label" for="form-repeater-1-3">Alasan</label>
                                        <select id="form-repeater-1-3" class="form-select  js-example-templating"
                                            name="alasan">
                                            <option selected disabled>Pilih alasan</option>
                                            <option value="Kadaluarsa">Kadaluarsa</option>
                                            <option value="Rusak">Rusak</option>
                                        </select>
                                    </div>

                                    <!-- status -->
                                    <div class="mb-6 col-md-2 col-6 mb-0">
                                        <label class="form-label" for="form-repeater-1-4">Status</label>
                                        <select id="form-repeater-1-4" class="form-select  js-example-templating"
                                            name="status">
                                            <option selected disabled>Pilih Status</option>
                                            <option value="Dikembalikan">Dikembalikan</option>
                                            <option value="Digudang">Digudang</option>
                                        </select>
                                    </div>

                                    <!-- kuantitas -->
                                    <div class="mb-6 col-md-2 col-6 mb-0">
                                        <label class="form-label" for="form-repeater-1-3">Kuantitas</label>
                                        <input type="number" class="form-control" value="1" name="kuantitas">
                                    </div>

                                    <!-- delete -->
                                    <div class="mb-6 col-md-1 col-12 d-flex align-items-end">
                                        <button type="button" class="btn btn-danger" data-repeater-delete>
                                            <i class="bx bx-x me-1"></i>
                                        </button>
                                    </div>


                                </div>

                                <hr class="mt-3">
                            </div>
                        </div>
                        <div class="mb-0">
                            <button type="button" class="btn btn-primary-custom" data-repeater-create>
                                <i class="bx bx-plus me-1"></i>
                                <span class="align-middle">Tambah</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"
                    id="btn_cancel_multiple">Batal</button>
                <button type="button" class="btn btn-primary-custom" id="btn_save_multiple">Simpan</button>
            </div>
        </div>
    </div>
</div>
