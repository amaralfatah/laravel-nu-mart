 <!-- / nama pengguna -->
 <div class="row mb-3">
     <label class="col-sm-2 fw-semibold text-black" for="name">Nama</label>
     <div class="col-sm-10 col-md-8">
         <input type="text" class="form-control" id="name" name="name" placeholder="">
     </div>
 </div>

 <!-- / pilih Peran -->
 <div class="row mb-3">
     <label class="col-sm-2 fw-semibold text-black" for="role">Peran</label>
     <div class="col-sm-10 col-md-8">
         <select class="form-select js-example-templating" id="role" name="role">
             <option selected disabled>Pilih Peran</option>
             <option value="Admin Gudang">Admin Gudang</option>
             <option value="Keuangan">Keuangan</option>
             <option value="Kasir">Kasir</option>
             <option value="Pemasok">Pemasok</option>
             <option value="Investor">Investor</option>
             <option value="Manajer">Manajer</option>
             <option value="Customer">Customer</option>
         </select>
         <div class=" d-none" id="radioOption">
             <div class="d-flex mt-3">
                 <!-- Radio button untuk Semua Produk -->
                 <div class="form-check me-3">
                     <input name="aplikasi_diskon" class="form-check-input" type="radio" value="semua_produk"
                         id="semua_produk" checked>
                     <label class="form-check-label" for="semua_produk">
                         Semua Produk
                     </label>
                 </div>

                 <!-- Radio button untuk Produk Tertentu, trigger modal -->
                 <div class="form-check" data-bs-toggle="modal" data-bs-target="#modalSelectProduct">
                     <input name="aplikasi_diskon" class="form-check-input" type="radio" value="produk_tertentu"
                         id="produk_tertentu">
                     <label class="form-check-label" for="produk_tertentu">
                         Produk Tertentu
                     </label>
                 </div>
             </div>
             <!-- / table product -->
             <div class="row mb-5 d-none" id="selectedProductTableContainer">
                 <div class="col">
                     <div class="col-md-10 col-sm-12">
                         <div class="card overflow-hidden mb-6" style="height: 300px;">
                             <div class="card-body" id="vertical-example">
                                 <div class="table-responsive">
                                     <table class="table table-striped" id="selectedProductTable">
                                         <tbody>
                                             <!--  product -->

                                         </tbody>
                                     </table>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>




         </div>
     </div>
 </div>

 <div class="row mb-3 d-none" id="bagi_hasil">
     <label class="col-sm-2 fw-semibold text-black" for="bagi_hasil">Bagi Hasil</label>
     <div class="col-sm-10 col-md-8">
         <div class="d-flex ">
             <!-- Radio button untuk Semua Produk -->
             <div class="form-check flex-fill me-3">
                 <input name="bagi_hasil" class="form-check-input" type="radio" id="radio_rupiah_bagi_hasil" checked>
                 <label class="form-check-label" for="radio_rupiah_bagi_hasil">
                     Rupiah (Rp)
                 </label>
                 <div class="input-group" id="input_rupiah_bagi_hasil">
                     <span class="input-group-text">Rp</span>
                     <input type="text" class="form-control rupiah-input" placeholder="Maksimal Potongan"
                         aria-label="rupiah" aria-describedby="basic-addon11" name="rupiah_diskon"
                         id="field_rupiah_bagi_hasil">
                 </div>
             </div>
             <!-- Radio button untuk Produk Tertentu, trigger modal -->
             <div class="form-check flex-fill">
                 <input name="bagi_hasil" class="form-check-input" type="radio" id="radio_persen_bagi_hasil">
                 <label class="form-check-label" for="radio_persen_bagi_hasil">
                     Persen (%)
                 </label>
                 <div class="d-flex d-none" id="input_persen_bagi_hasil">
                     <div class="input-group input-group-merge speech-to-text me-2">
                         <input type="number" class="form-control" placeholder="30"
                             aria-describedby="text-to-speech-addon" id="field_persen_bagi_hasil" name="persen_diskon">
                         <span class="input-group-text" id="text-to-speech-addon">
                             %
                         </span>
                     </div>

                 </div>
             </div>
         </div>
     </div>
 </div>



 <!-- / email pengguna -->
 <div class="row mb-3">
     <label class="col-sm-2 fw-semibold text-black" for="email">Alamat Email</label>
     <div class="col-sm-10 col-md-8">
         <div class="input-group input-group-merge">
             <span class="input-group-text" id="email"><i data-feather="mail"></i></span>
             <input type="text" class="form-control" placeholder="nu-mart@example.com"
                 aria-label="nu-mart@example.com" aria-describedby="email">
         </div>
     </div>
 </div>

 <!-- / no hp atau whatsapp pengguna -->
 <div class="row mb-3">
     <label class="col-sm-2 fw-semibold text-black" for="phone">No HP / Whatsapp</label>
     <div class="col-sm-10 col-md-8">
         <div class="input-group input-group-merge">
             <span class="input-group-text" id="phone"><i data-feather="phone"></i></span>
             <input type="text" class="form-control" placeholder="081234567890" aria-label="081234567890"
                 aria-describedby="phone">
         </div>
     </div>
 </div>

 <!-- / banned pengguna -->
 @if (Route::currentRouteName() == 'users.edit')
     <div class="row mb-3">
         <label class="col-sm-2 fw-semibold text-black" for="phone">Status </label>
         <div class="col-sm-10 col-md-8">
             <select name="status" id="status" class="form-select">
                 <option value="Aktif">Aktif</option>
                 <option value="Tidak Aktif">Tidak Aktif</option>
             </select>
         </div>
     </div>
 @endif

 <!-- / password pengguna -->
 <div class="row mb-3">
     <label class="col-sm-2 fw-semibold text-black" for="password">Password</label>
     <div class="col-sm-10 col-md-8 form-password-toggle">
         <div class="input-group input-group-merge">
             <input type="password" id="password" class="form-control" name="password"
                 placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                 aria-describedby="password" />
             <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
         </div>
     </div>
 </div>

 <!-- / password confirmation pengguna -->
 <div class="row mb-3">
     <label class="col-sm-2 fw-semibold text-black" for="password_confirmation">Password Konfirmasi</label>
     <div class="col-sm-10 col-md-8 form-password-toggle">
         <div class="input-group input-group-merge">
             <input type="password" id="password_confirmation" class="form-control" name="password_confirmation"
                 placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                 aria-describedby="password" />
             <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
         </div>
     </div>
 </div>



 <hr class="my-4">
 <!-- / save or cancel -->
 <div class="row mb-3">
     <div class="col-sm-10 col-md-12 d-flex justify-content-end">
         <a href="{{ route('users.index') }}" type="button" class="btn btn-outline-secondary me-2">Batal</a>
         <button type="button" class="btn btn-primary">Simpan</button>
     </div>
 </div>
