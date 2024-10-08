<div class="modal fade" id="modalDiscount" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalCenterTitle">Masukan Diskon</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

                <!-- / Input Kode Diskon -->
                <div class="row mb-3">
                    <label for="kode_discount" class="form-label">Kode Diskon</label>
                    <div class="col">
                        <input type="number" id="code_discount" name="code_discount" class="form-control"
                            placeholder="Kode Diskon">
                    </div>
                </div>

                <!-- / Pilih type diskon -->
                <div class="row mb-3">
                    <label for="potongan_harga" class="form-label">Potongan Harga</label>
                    <div class="col">
                        <select class="form-select" id="potongan_harga" name="potongan_harga">
                            <option disabled selected> Rp atau %</option>
                            <option value="rupiah">Rp</option>
                            <option value="percent">%</option>
                        </select>
                    </div>
                </div>

                <!-- / jumlah produk -->
                <div class="row g-6">
                    <div class="col mb-0">
                        <label for="banyak_potongan" class="form-label">Banyaknya Potongan</label>

                        <!-- Input untuk potongan dalam bentuk Rupiah -->
                        <div class="input-group" id="fixed_discount">
                            <span class="input-group-text" id="basic-addon11">Rp</span>
                            <input type="text" class="form-control rupiah-input" placeholder="10.000"
                                aria-label="10.000" aria-describedby="basic-addon11" id="discount_fixed">
                        </div>

                        <!-- Input untuk potongan dalam bentuk Persentase -->
                        <div class="input-group d-none" id="percentage_discount">
                            <input type="number" class="form-control" placeholder="30"
                                aria-describedby="basic-default-password2" name="banyak_potongan"
                                id="discount_percentage">
                            <span id="basic-default-password2" class="input-group-text cursor-pointer">%</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-outline-secondary flex-fill me-2"
                    data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary-custom flex-fill">Lanjut</button>
            </div>
        </div>
    </div>
</div>
