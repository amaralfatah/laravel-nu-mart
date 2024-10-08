       <!-- / table supplies -->
       <div class="table-responsive text-nowrap">
           <table class="table-striped table" id="allOrder">
               <thead>
                   <tr>
                       <th>Invoice</th>
                       <th>Produk</th>
                       <th>Total Harga</th>
                       <th>Tanggal</th>
                       <th>Status</th>
                       <th>Pembeli</th>
                       <th></th>
                   </tr>
               </thead>
               <tbody class="table-border-bottom-0">
                   <!-- product -->
                   <tr>
                       <td>#12344294</td>
                       <td>
                           <div class="d-flex justify-content-start align-items-center text-nowrap">
                               <div class="avatar-wrapper">
                                   <div class="avatar avatar-sm me-3"><img
                                           src="{{ asset('sneat') }}/assets/img/elements/2.jpg" alt="product-Wooden Chair"
                                           class="rounded-2"></div>
                               </div>
                               <div class="d-flex flex-column">
                                   <h6 class="text-heading mb-0">Wooden Chair <small>+2 Lainnya</small></h6>
                                   <small>Warna: Putih</small>
                               </div>
                           </div>
                       </td>
                       <td>Rp. 520.000</td>
                       <td>10-08-2024</td>
                       <td><span class="badge rounded-pill bg-label-order-waiting-custom">Menunggu Konfirmasi</span>
                       </td>
                       <td>
                           <img src="{{ asset('sneat') }}/assets/img/avatars/1.png" alt="gambar produk"
                               class="rounded-circle" width="35px">
                           <span>Layla</span>
                       </td>
                       <td>
                           <a href="{{ route('orders.show', 1) }}" class="text-black fw-bold me-3">Detail</a>
                           <a href="#!" class="text-primary-custom fw-bold" data-bs-toggle="modal"
                               data-bs-target="#confirmationOrder">Konfirmasi</a>
                       </td>
                   </tr>
                   <!-- product -->
                   <tr>
                       <td>#12344294</td>
                       <td>
                           <div class="d-flex justify-content-start align-items-center text-nowrap">
                               <div class="avatar-wrapper">
                                   <div class="avatar avatar-sm me-3"><img
                                           src="{{ asset('sneat') }}/assets/img/elements/3.jpg"
                                           alt="product-Wooden Chair" class="rounded-2"></div>
                               </div>
                               <div class="d-flex flex-column">
                                   <h6 class="text-heading mb-0">Macbook <small>+2 Lainnya</small></h6>
                                   <small>Warna: Biru</small>
                               </div>
                           </div>
                       </td>
                       <td>Rp. 520.000</td>
                       <td>10-08-2024</td>
                       <td><span class="badge rounded-pill bg-label-order-process-custom">DiProses</span></td>
                       <td>
                           <img src="{{ asset('sneat') }}/assets/img/avatars/1.png" alt="gambar produk"
                               class="rounded-circle" width="35px">
                           <span>Alucard</span>
                       </td>
                       <td>
                           <a href="{{ route('orders.show', 1) }}" class="text-black fw-bold me-3">Detail</a>
                           <a href="#!" class="text-primary-custom fw-bold" data-bs-toggle="modal"
                               data-bs-target="#confirmationSent">Kirim</a>
                       </td>
                   </tr>
                   <!-- product -->
                   <tr>
                       <td>#12344295</td>
                       <td>
                           <div class="d-flex justify-content-start align-items-center text-nowrap">
                               <div class="avatar-wrapper">
                                   <div class="avatar avatar-sm me-3"><img
                                           src="{{ asset('sneat') }}/assets/img/elements/3.jpg"
                                           alt="product-Wooden Chair" class="rounded-2"></div>
                               </div>
                               <div class="d-flex flex-column">
                                   <h6 class="text-heading mb-0">Samsung A32</h6>
                                   <small>Warna: Putih</small>
                               </div>
                           </div>
                       </td>
                       <td>Rp. 600.000</td>
                       <td>12-08-2024</td>
                       <td><span class="badge rounded-pill bg-label-order-waiting-custom">Menunggu Konfirmasi</span>
                       </td>
                       <td>
                           <img src="{{ asset('sneat') }}/assets/img/avatars/6.png" alt="gambar pengguna"
                               class="rounded-circle" width="35px">
                           <span>Lancelot</span>
                       </td>
                       <td>
                           <a href="{{ route('orders.show', 1) }}" class="text-black fw-bold me-3">Detail</a>
                           <a href="#!" class="text-primary-custom fw-bold" data-bs-toggle="modal"
                               data-bs-target="#confirmationOrder">Konfirmasi</a>
                       </td>
                   </tr>
                   <!-- product -->
                   <tr>
                       <td>#12344296</td>
                       <td>
                           <div class="d-flex justify-content-start align-items-center text-nowrap">
                               <div class="avatar-wrapper">
                                   <div class="avatar avatar-sm me-3"><img
                                           src="{{ asset('sneat') }}/assets/img/elements/2.jpg"
                                           alt="product-Wooden Chair" class="rounded-2"></div>
                               </div>
                               <div class="d-flex flex-column">
                                   <h6 class="text-heading mb-0">Wooden Chair</h6>
                                   <small>Warna: Putih</small>
                               </div>
                           </div>
                       </td>
                       <td>Rp. 480.000</td>
                       <td>15-08-2024</td>
                       <td><span class="badge rounded-pill bg-label-order-sent-custom">Dikirim</span></td>
                       <td>
                           <img src="{{ asset('sneat') }}/assets/img/avatars/5.png" alt="gambar pengguna"
                               class="rounded-circle" width="35px">
                           <span>Zilong</span>
                       </td>
                       <td>
                           <a href="{{ route('orders.show', 1) }}" class="text-black fw-bold me-3">Detail</a>

                       </td>
                   </tr>
                   <!-- product -->
                   <tr>
                       <td>#12344297</td>
                       <td>
                           <div class="d-flex justify-content-start align-items-center text-nowrap">
                               <div class="avatar-wrapper">
                                   <div class="avatar avatar-sm me-3"><img
                                           src="{{ asset('sneat') }}/assets/img/elements/2.jpg"
                                           alt="product-Wooden Chair" class="rounded-2"></div>
                               </div>
                               <div class="d-flex flex-column">
                                   <h6 class="text-heading mb-0">Wooden Chair</h6>
                                   <small>Warna: Putih</small>
                               </div>
                           </div>
                       </td>
                       <td>Rp. 520.000</td>
                       <td>18-08-2024</td>
                       <td><span class="badge rounded-pill bg-label-order-finish-custom">Selesai</span></td>
                       <td>
                           <img src="{{ asset('sneat') }}/assets/img/avatars/7.png" alt="gambar pengguna"
                               class="rounded-circle" width="35px">
                           <span>Balmond</span>
                       </td>
                       <td>
                           <a href="{{ route('orders.show', 1) }}" class="text-black fw-bold me-3">Detail</a>

                       </td>
                   </tr>
                   <!-- product -->
                   <tr>
                       <td>#12344298</td>
                       <td>
                           <div class="d-flex justify-content-start align-items-center text-nowrap">
                               <div class="avatar-wrapper">
                                   <div class="avatar avatar-sm me-3"><img
                                           src="{{ asset('sneat') }}/assets/img/elements/2.jpg"
                                           alt="product-Wooden Chair" class="rounded-2"></div>
                               </div>
                               <div class="d-flex flex-column">
                                   <h6 class="text-heading mb-0">Wooden Chair</h6>
                                   <small>Warna: Putih</small>
                               </div>
                           </div>
                       </td>
                       <td>Rp. 450.000</td>
                       <td>20-08-2024</td>
                       <td><span class="badge rounded-pill bg-label-danger">Dibatalkan</span></td>
                       <td>
                           <img src="{{ asset('sneat') }}/assets/img/avatars/5.png" alt="gambar pengguna"
                               class="rounded-circle" width="35px">
                           <span>Martis</span>
                       </td>
                       <td>
                           <a href="{{ route('orders.show', 1) }}" class="text-black fw-bold me-3">Detail</a>
                           <a href="#!" class="text-primary-custom fw-bold" data-bs-toggle="modal"
                               data-bs-target="#confirmationReturnOrder">Konfirmasi</a>
                       </td>
                   </tr>

                   <!-- product -->
                   <tr>
                       <td>#12344299</td>
                       <td>
                           <div class="d-flex justify-content-start align-items-center text-nowrap">
                               <div class="avatar-wrapper">
                                   <div class="avatar avatar-sm me-3"><img
                                           src="{{ asset('sneat') }}/assets/img/elements/4.jpg"
                                           alt="product-Wooden Chair" class="rounded-2"></div>
                               </div>
                               <div class="d-flex flex-column">
                                   <h6 class="text-heading mb-0">Wooden Chair</h6>
                                   <small>Warna: Putih</small>
                               </div>
                           </div>
                       </td>
                       <td>Rp. 510.000</td>
                       <td>22-08-2024</td>
                       <td><span class="badge rounded-pill bg-label-danger">Dikembalikan</span></td>
                       <td>
                           <img src="{{ asset('sneat') }}/assets/img/avatars/6.png" alt="gambar pengguna"
                               class="rounded-circle" width="35px">
                           <span>Roger</span>
                       </td>
                       <td>
                           <a href="{{ route('orders.show', 1) }}" class="text-black fw-bold me-3">Detail</a>
                       </td>
                   </tr>
               </tbody>
           </table>
       </div>
