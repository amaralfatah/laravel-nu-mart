<div class="modal fade" id="modalSelectProduct" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel1">Pilih Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- / select product supplier -->
                <div class="row-mb-3">
                    <div class="col-sm-12 col-md-12">
                        <div class="table-responsive text-nowrap">
                            <table class="table-striped table" id="pembelianSupplier">
                                <thead>
                                    <tr>
                                        <th><input type="checkbox" id="select-all" /></th>
                                        <th>Produk</th>

                                    </tr>
                                </thead>
                                <tbody class="table-border-bottom-0">
                                    <!-- product -->
                                    <tr>
                                        <td></td>
                                        <td>
                                            <img src="{{ asset('sneat') }}/assets/img/avatars/1.png" alt="gambar produk"
                                                class="rounded-circle" width="35px">
                                            <span>Macbook Pro M1</span>
                                        </td>

                                    </tr>

                                    <!-- product -->
                                    <tr>
                                        <td></td>
                                        <td>
                                            <img src="{{ asset('sneat') }}/assets/img/avatars/1.png" alt="gambar produk"
                                                class="rounded-circle" width="35px">
                                            <span>Macbook Pro M1</span>
                                        </td>

                                    </tr>

                                    <!-- product -->
                                    <tr>
                                        <td></td>
                                        <td>
                                            <img src="{{ asset('sneat') }}/assets/img/avatars/1.png" alt="gambar produk"
                                                class="rounded-circle" width="35px">
                                            <span>Mouse Gaming</span>
                                        </td>
                                    </tr>

                                    <!-- product -->
                                    <tr>
                                        <td></td>
                                        <td>
                                            <img src="{{ asset('sneat') }}/assets/img/avatars/1.png" alt="gambar produk"
                                                class="rounded-circle" width="35px">
                                            <span>IPhone 12 pro max</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
            <div class="row mb-3">
                <div class="col-sm-12 col-md-12 d-flex justify-content-end">
                    <a href="{{ route('discounts.index') }}" type="button"
                        class="btn btn-outline-secondary me-2">Batal</a>
                    <button type="button" class="btn btn-primary-custom me-3" data-bs-dismiss="modal"
                        id="btn_simpan_pilih_produk">Simpan</button>
                </div>
            </div>
        </div>
    </div>
</div>
