 <!-- / nama produk -->
 <div class="row mb-3">
     <label class="col-sm-2 fw-semibold text-black" for="invoice">Invoice</label>
     <div class="col-sm-10 col-md-8">
         <input type="text" class="form-control" id="invoice" name="invoice" placeholder="">
     </div>
 </div>

 <!-- / pilih supplier -->
 <div class="row mb-3">
     <label class="col-sm-2 fw-semibold text-black" for="supplier">Pemasok</label>
     <div class="col-sm-10 col-md-8">
         <select class="form-select js-example-templating" name="supplier">
             <option disabled selected> Pilih supplier</option>
             <option value="Reza Arab"> Reza Arab</option>
             <option value="Dedy Corbuzer"> Dedy Corbuzer</option>
             <option value="Ronaldo">Ronaldo</option>
             <option value="Mesi">Mesi</option>
         </select>
     </div>
 </div>

 <!-- / tanggal pembelian -->
 <div class="row mb-3">
     <label class="col-sm-2 fw-semibold text-black" for="purchase_date">Tanggal Pembelian</label>
     <div class="col-sm-10 col-md-8">
         <input type="text" class="form-control datePicker" name="purchase_date" placeholder="pilih tanggal"
             readonly>
     </div>
 </div>

 <!-- / tanggal jatuh tempo -->
 <div class="row mb-3">
     <label class="col-sm-2 fw-semibold text-black" for="due_date">Tanggal Jatuh Tempo</label>
     <div class="col-sm-10 col-md-8">
         <input type="text" class="form-control datePicker" name="due_date" id="due_date"
             placeholder="pilih jatuh tempo" readonly>
     </div>
 </div>

 <!-- / deskripsi -->
 <div class="row mb-3">
     <label class="col-sm-2 fw-semibold text-black" for="due_date">Deskripsi/Catatan</label>
     <div class="col-sm-10 col-md-8">
         <textarea id="description" class="form-control" rows="5"></textarea>
     </div>
 </div>

 <hr class="my-4">

 <!-- / select product supplier -->
 <div class="row-mb-3">
     <div class="col-sm-12 col-md-12">
         <div class="table-responsive text-nowrap">
             <table class="table-striped table" id="pembelianSupplier">
                 <thead>
                     <tr>
                         <th><input type="checkbox" id="select-all" /></th>
                         <th>Produk</th>
                         <th>Koleksi</th>
                         <th>Varian</th>
                         <th>Kuantitas</th>
                         <th>Harga</th>
                         <th>Total Harga</th>
                     </tr>
                 </thead>
                 <tbody class="table-border-bottom-0">
                     <tr>
                         <td></td>
                         <td>
                             <img src="{{ asset('sneat') }}/assets/img/avatars/1.png" alt="gambar produk"
                                 class="rounded-circle" width="35px">
                             <span>Macbook Pro M1</span>
                         </td>
                         <td>Elektronik</td>
                         <td>Merah</td>
                         <td>
                             <input type="number" class="" name="qty" value="1">
                         </td>
                         <td>Rp 200.000</td>
                         <td>Rp. 5000.000</td>
                     </tr>
                     <tr>
                         <td></td>
                         <td>
                             <img src="{{ asset('sneat') }}/assets/img/avatars/1.png" alt="gambar produk"
                                 class="rounded-circle" width="35px">
                             <span>Macbook Pro M1</span>
                         </td>
                         <td>Elektronik</td>
                         <td>Biru</td>
                         <td> <input type="number" class="" name="qty" value="1">
                         </td>
                         <td>Rp 200.000</td>
                         <td>Rp. 5000.000</td>
                     </tr>
                     <tr>
                         <td></td>
                         <td>
                             <img src="{{ asset('sneat') }}/assets/img/avatars/1.png" alt="gambar produk"
                                 class="rounded-circle" width="35px">
                             <span>Mouse Gaming</span>
                         </td>
                         <td>Elektronik</td>
                         <td>Black</td>
                         <td> <input type="number" class="" name="qty" value="1">
                         </td>
                         <td>Rp 200.000</td>
                         <td>Rp. 5000.000</td>
                     </tr>
                     <tr>
                         <td></td>
                         <td>
                             <img src="{{ asset('sneat') }}/assets/img/avatars/1.png" alt="gambar produk"
                                 class="rounded-circle" width="35px">
                             <span>IPhone 12 pro max</span>
                         </td>
                         <td>Elektronik</td>
                         <td>Purple</td>
                         <td> <input type="number" class="" name="qty" value="1">
                         </td>
                         <td>Rp 200.000</td>
                         <td>Rp. 5000.000</td>
                     </tr>
                 </tbody>
             </table>
         </div>
     </div>
 </div>


 <!-- / description total -->
 <div class="row mb-3">
     <div class="col-sm-12 col-md-12 d-flex justify-content-end">
         <div class="d-flex flex-column align-items-end">
             <div>
                 <h5 class="text-black">Total : Rp. 1.000.000</h5>
             </div>
             <div class="mb-3">
                 <label for="date">Tanggal:</label>
                 <input type="date" id="date" class="form-control" style="width: 200px;">
             </div>
             <div>
                 <label for="signature">Tanda Tangan:</label>
                 <div class="signature-box">
                     <!-- Gambar tanda tangan dapat ditambahkan di sini -->
                     <span>Tanda Tangan</span>
                 </div>
             </div>
         </div>
     </div>
 </div>


 <div class="row mb-3">
     <div class="col-sm-12 col-md-12 d-flex justify-content-end">
         <a href="{{ route('buying-supplies.index') }}" type="button" class="btn btn-secondary me-2">Batal</a>
         <button type="button" class="btn btn-primary">Simpan</button>
     </div>
 </div>
