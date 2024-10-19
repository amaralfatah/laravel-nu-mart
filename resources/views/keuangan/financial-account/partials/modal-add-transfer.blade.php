<div class="modal fade" id="modalAddTransfer" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalCenterTitle">Tambah Data Pemindahan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

                <!-- / jenis akun keuangan -->
                <div class="row mb-3">
                    <label for="type_financial_account" class="form-label">Jenis</label>
                    <div class="col">
                        <select id="type_financial_account" class="form-select js-example-templating">
                            <option value="">Semua Jenis Akun Keuangan</option>
                            <option value="Tunai">Tunai</option>
                            <option value="Non Tunai">Non Tunai</option>
                        </select>
                    </div>
                </div>

                <!-- / nilai transfer -->
                <div class="row mb-3">
                    <label for="nilai" class="form-label">Nilai</label>
                    <div class="col">
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="text" class="form-control rupiah-input" placeholder="10.000.000"
                                id="nilai" aria-label="Username" aria-describedby="nilai">
                        </div>
                    </div>
                </div>

                <!-- tanggal -->
                <div class="row mb-3">
                    <label for="date" class="form-label">Tanggal</label>
                    <div class="col">
                        <input type="date" placeholder="MM/DD/YYYY" class="form-control" id="date" />
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-between p-0">
                    <button type="button" class="btn btn-outline-secondary flex-fill me-2"
                        data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary-custom flex-fill"
                        data-bs-dismiss="modal">Simpan</button>
                </div>
            </div>
        </div>
    </div>
