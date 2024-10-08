  <!-- / jenis voucher -->
  <div class="row mb-3">
      <label class="col-sm-2 fw-semibold text-black" for="jenis_voucher">Jenis Voucher</label>
      <div class="col-sm-10 col-md-8">
          <div class="d-flex">
              <!-- Radio button untuk Semua Produk -->
              <div class="form-check me-3">
                  <input name="jenis_voucher" class="form-check-input" type="radio" value="radio_otomatis_diterapkan"
                      id="radio_otomatis_diterapkan" checked>
                  <label class="form-check-label" for="radio_otomatis_diterapkan">
                      Otomatis Diterapkan
                  </label>
              </div>

              <!-- Radio button untuk Produk Tertentu, trigger modal -->
              <div class="form-check">
                  <input name="jenis_voucher" class="form-check-input" type="radio" value="radio_kode_voucher"
                      id="radio_kode_voucher">
                  <label class="form-check-label" for="radio_kode_voucher">
                      Kode Voucher
                  </label>
              </div>
          </div>
      </div>
  </div>

  <!-- / nama voucher -->
  <div class="row mb-3">
      <label class="col-sm-2 fw-semibold text-black" for="voucher_name">Nama Voucher</label>
      <div class="col-sm-10 col-md-8">
          <input type="text" class="form-control" id="voucher_name" name="voucher_name"
              placeholder="Masukan nama voucher">
      </div>
  </div>

  <!-- / kode voucher -->
  <div class="row mb-3 d-none" id="kode_voucher_input">
      <label class="col-sm-2 fw-semibold text-black" for="field_kode_voucher">Kode Voucher</label>
      <div class="col-sm-10 col-md-8">
          <input type="text" class="form-control" id="field_kode_voucher" name="kode_voucher"
              placeholder="Masukan kode voucher">
      </div>
  </div>
  <hr class="my-4">

  <!-- / periode diskon -->
  <div class="row mb-3">
      <label class="col-sm-2 fw-semibold text-black" for="voucher_periode">Periode Voucher</label>
      <div class="col-sm-10 col-md-8">
          <input type="text" class="form-control" id="voucher_periode" name="voucher_periode"
              placeholder="Masukan periode voucher">
      </div>
  </div>

  <!-- / detail voucher -->
  <div class="row mb-3">
      <label class="col-sm-2 fw-semibold text-black" for="detail_voucher">Detail Voucher</label>
      <div class="col-sm-10 col-md-8">
          <div class="d-flex ">
              <!-- Radio button untuk Semua Produk -->
              <div class="form-check flex-fill me-3">
                  <input name="detail_voucher" class="form-check-input" type="radio" value="radio_rupiah_voucher"
                      id="radio_rupiah_voucher" checked>
                  <label class="form-check-label" for="radio_rupiah_voucher">
                      Rupiah (Rp)
                  </label>
                  <div class="input-group" id="input_rupiah_voucher">
                      <span class="input-group-text">Rp</span>
                      <input type="text" class="form-control rupiah-input" placeholder="Potongan Rupiah"
                          aria-label="Username" aria-describedby="basic-addon11" name="rupiah_diskon"
                          id="field_rupiah_voucher">
                  </div>
              </div>
              <!-- Radio button untuk Produk Tertentu, trigger modal -->
              <div class="form-check flex-fill">
                  <input name="detail_voucher" class="form-check-input" type="radio" value="radio_persen_voucher"
                      id="radio_persen_voucher">
                  <label class="form-check-label" for="radio_persen_voucher">
                      Persen (%)
                  </label>
                  <div class="d-flex d-none" id="input_persen_voucher">
                      <div class="input-group input-group-merge speech-to-text me-2">
                          <input type="number" class="form-control" placeholder="Dalam persen" id="field_persen_diskon"
                              name="persen_diskon">
                          <span class="input-group-text" id="text-to-speech-addon">
                              %
                          </span>
                      </div>
                      <div class="input-group">
                          <span class="input-group-text">Rp</span>
                          <input type="text" class="form-control rupiah-input" placeholder="Maksimal Potongan"
                              aria-label="Username" aria-describedby="basic-addon11" id="field_max_potongan_diskon"
                              name="max_potongan">
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </div>


  <hr class="my-4">

  <!-- / minimum pembelian -->
  <div class="row mb-3">
      <label class="col-sm-2 fw-semibold text-black" for="minimum_pembelian">Minimum Pembelian</label>
      <div class="col-sm-10 col-md-8">
          <input type="text" class="form-control rupiah-input" id="minimum_pembelian" name="minimum_pembelian"
              placeholder="Minimum pembelian">
      </div>
  </div>

  <!-- / kuota voucher -->
  <div class="row mb-3">
      <label class="col-sm-2 fw-semibold text-black" for="kuota_voucher">Kuota Voucher</label>
      <div class="col-sm-10 col-md-8">
          <input type="number" class="form-control" id="kuota_voucher" name="kuota_voucher"
              placeholder="Masukan kuota diskon, jika tidak ada kosongkan saja">
      </div>
  </div>


  <hr class="my-4">


  <div class="row mb-3">
      <div class="col-sm-12 col-md-12 d-flex justify-content-end">
          <a href="{{ route('discounts.index') }}" type="button" class="btn btn-outline-secondary me-2">Batal</a>
          <button type="button" class="btn btn-primary-custom">Buat Diskon</button>
      </div>
  </div>
