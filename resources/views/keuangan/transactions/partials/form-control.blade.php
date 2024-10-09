<div class="col-xxl">
    <div class="card mb-6">
        <div class="card-body">
            <!-- / pilih jenis transaksi -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="jenis_transaksi">Jenis Transaksi</label>
                <div class="col-sm-10 col-md-8">
                    <select class="form-select js-example-templating" id="jenis_transaksi" name="jenis_transaksi">
                        <option disabled selected> Pilih Jenis Transaksi</option>
                        <option value="Pengeluaran">Pengeluaran</option>
                        <option value="Pemasukan">Pemasukan</option>
                    </select>
                </div>
            </div>
            <!-- / pilih Akun Keuangan -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="akun_keuangan">Akun Keuangan</label>
                <div class="col-sm-10 col-md-8">
                    <select class="form-select js-example-templating" id="akun_keuangan" name="akun_keuangan">
                        <option disabled selected> Pilih Akun Keuangan</option>
                        <option value="Kas Kecil">Kas Kecil</option>
                        <option value="Akun Bank">Akun Bank</option>
                    </select>
                </div>
            </div>

            <!-- tanggal -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="date">Tanggal Kadaluarsa</label>
                <div class="col-sm-10 col-md-8">
                    <input type="date" placeholder="MM/DD/YYYY" class="form-control" id="date"
                        value="{{ old('date') }}" />
                </div>
            </div>

            <!-- / nama transaksi -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="name">Nama Transaksi</label>
                <div class="col-sm-10 col-md-8">
                    <input type="text" class="form-control" id="name" name="name"
                        placeholder="Masukan nama transaksi" value="{{ old('name') }}">
                </div>
            </div>

            <!-- / vendor -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="vendor">Vendor</label>
                <div class="col-sm-10 col-md-8">
                    <input type="text" class="form-control" id="vendor" name="vendor"
                        placeholder="Masukan vendor" value="{{ old('vendor') }}">
                </div>
            </div>

            <!-- / vendor -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="nilai">Nilai</label>
                <div class="col-sm-10 col-md-8">
                    <div class="input-group input-group-sm me-2">
                        <span class="input-group-text" id="nilai">Rp</span>
                        <input type="text" class="form-control form-control-md rupiah-input"
                            placeholder="100.000.000" aria-label="nilai" aria-describedby="nilai">

                    </div>
                </div>
            </div>

            <!-- / deskripsi produk -->
            <div class="row mb-3">
                <label class="col-sm-2 fw-semibold text-black" for="description">Deskripsi Produk</label>
                <div class="col-sm-10 col-md-8">
                    <textarea class="form-control" id="description" rows="5" name="description"
                        placeholder="Masukan deskripsi produk">{{ old('description') }}</textarea>
                </div>
            </div>


            <hr>
            <!-- / button submit dan cancel -->
            <div class="row mb-3">
                <div class="col-sm-12 col-md-12 d-flex  justify-content-end">
                    <button type="submit" class="btn btn-primary-custom ms-2">Simpan</button>
                </div>
            </div>

        </div>
    </div>
</div>
