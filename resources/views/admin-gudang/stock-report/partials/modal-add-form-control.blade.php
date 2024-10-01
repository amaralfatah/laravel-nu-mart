<div class="modal fade" id="modalFormLaporanStok" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalCenterTitle">Tambah Laporan Stok</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

                <!-- / pilih alasan -->
                <div class="row mb-3">
                    <label for="alasan" class="form-label">Alasan</label>
                    <div class="col">
                        <select class="form-select js-example-templating" name="alasan">
                            <option disabled selected> Pilih Alasan</option>
                            <option value="Rusak"> Rusak</option>
                            <option value="Expired"> Expired</option>
                        </select>
                    </div>
                </div>

                <!-- / pilih status -->
                <div class="row mb-3">
                    <label for="status" class="form-label">Status</label>
                    <div class="col">
                        <select class="form-select js-example-templating" name="status" width="100%">
                            <option disabled selected> Pilih Alasan</option>
                            <option value="Dikembalika"> Dikembalikan</option>
                            <option value="Digudang"> Digudang</option>
                        </select>
                    </div>
                </div>

                <!-- / jumlah produk -->
                <div class="row g-6">
                    <div class="col mb-0">
                        <label for="qty" class="form-label">Jumlah Produk</label>
                        <input type="number" id="qty" class="form-control placeholder="qty">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary">Simpan</button>
            </div>
        </div>
    </div>
</div>
