 <!-- / nama produk -->
 <div class="row mb-3">
     <label class="col-sm-2 fw-semibold text-black" for="discount_name">Nama Diskon</label>
     <div class="col-sm-10 col-md-8">
         <input type="text" class="form-control" id="discount_name" name="discount_name"
             placeholder="Masukan nama diskon">
     </div>
 </div>

 <!-- / periode diskon -->
 <div class="row mb-3">
     <label class="col-sm-2 fw-semibold text-black" for="discount_periode">Periode Diskon</label>
     <div class="col-sm-10 col-md-8">
         <input type="text" class="form-control" id="discount_periode" name="discount_periode"
             placeholder="Masukan periode diskon">
     </div>
 </div>


 <!-- / detail voucher -->
 <div class="row mb-3">
     <label class="col-sm-2 fw-semibold text-black" for="detail_discount">Detail Diskon</label>
     <div class="col-sm-10 col-md-8">
         <div class="d-flex ">
             <!-- Radio button untuk Semua Produk -->
             <div class="form-check flex-fill me-3">
                 <input name="detail_discount" class="form-check-input" type="radio" value="radio_rupiah_diskon"
                     id="radio_rupiah_diskon" checked>
                 <label class="form-check-label" for="radio_rupiah_diskon">
                     Rupiah (Rp)
                 </label>
                 <div class="input-group" id="input_rupiah_diskon">
                     <span class="input-group-text">Rp</span>
                     <input type="number" class="form-control" placeholder="Maksimal Potongan" aria-label="Username"
                         aria-describedby="basic-addon11" name="rupiah_diskon" id="field_rupiah_diskon">
                 </div>
             </div>
             <!-- Radio button untuk Produk Tertentu, trigger modal -->
             <div class="form-check flex-fill">
                 <input name="detail_discount" class="form-check-input" type="radio" value="radio_persen_diskon"
                     id="radio_persen_diskon">
                 <label class="form-check-label" for="radio_persen_diskon">
                     Persen (%)
                 </label>
                 <div class="d-flex d-none" id="input_persen_diskon">
                     <div class="input-group input-group-merge speech-to-text me-2">
                         <input type="number" class="form-control" placeholder="Say it"
                             aria-describedby="text-to-speech-addon" id="field_persen_diskon" name="persen_diskon">
                         <span class="input-group-text" id="text-to-speech-addon">
                             %
                         </span>
                     </div>
                     <div class="input-group">
                         <span class="input-group-text">Rp</span>
                         <input type="number" class="form-control" placeholder="Maksimal Potongan"
                             aria-label="Username" aria-describedby="basic-addon11" id="field_max_potongan_diskon"
                             name="max_potongan">
                     </div>
                 </div>
             </div>
         </div>
     </div>
 </div>

 <hr class="my-4">

 <!-- / aplikasikan diskon -->
 <div class="row mb-3">
     <label class="col-sm-2 fw-semibold text-black" for="aplikasikan_diskon">Aplikasikan Diskon</label>
     <div class="col-sm-10 col-md-8">
         <div class="d-flex">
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
     </div>
 </div>



 <!-- / kuota diskon -->
 <div class="row mb-3">
     <label class="col-sm-2 fw-semibold text-black" for="kuota_diskon">Kuota Diskon</label>
     <div class="col-sm-10 col-md-8">
         <input type="text" class="form-control" id="kuota_diskon" name="kuota_diskon"
             placeholder="Masukan kuota diskon jika tidak ada kosongkan saja">
     </div>
 </div>

 <!-- / batas percheckout diskon -->
 <div class="row mb-3">
     <label class="col-sm-2 fw-semibold text-black" for="batas_per_checkout">Batas per Checkout</label>
     <div class="col-sm-10 col-md-8">
         <input type="text" class="form-control" id="batas_per_checkout" name="batas_per_checkout"
             placeholder="Masukan batas per checkout jika tidak ada kosongkan saja">
     </div>
 </div>

 <!-- / batas peruser diskon -->
 <div class="row mb-3">
     <label class="col-sm-2 fw-semibold text-black" for="batas_per_pembeli">Batas per Pembeli</label>
     <div class="col-sm-10 col-md-8">
         <input type="text" class="form-control" id="batas_per_pembeli" name="batas_per_pembeli"
             placeholder="Masukan batas per pembeli jika tidak ada kosongkan saja">
     </div>
 </div>


 <hr class="my-4">


 <div class="row mb-3">
     <div class="col-sm-12 col-md-12 d-flex justify-content-end">
         <a href="{{ route('discounts.index') }}" type="button" class="btn btn-secondary me-2">Batal</a>
         <button type="button" class="btn btn-primary-custom">Buat Diskon</button>
     </div>
 </div>
