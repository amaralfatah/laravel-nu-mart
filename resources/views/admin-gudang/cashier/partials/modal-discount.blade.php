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
                            placeholder="qty">
                    </div>
                </div>

                <!-- / Pilih type diskon -->
                <div class="row mb-3">
                    <label for="potongan_harga" class="form-label">Potongan Harga</label>
                    <div class="col">
                        <select class="form-select" name="potongan_harga" width="100%">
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
                        <input type="number" id="banyak_potongan" class="form-control" placeholder="banyak_potongan">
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
