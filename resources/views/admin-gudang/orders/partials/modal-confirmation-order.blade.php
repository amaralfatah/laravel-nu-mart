<!-- Large Modal -->
<div class="modal fade" id="confirmationOrder" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <span class="badge rounded-pill bg-label-order-waiting-custom me-2">Menunggu Konfirmasi</span>
                <span class="me-3">#NOINVOICE-12345</span>
                <img src="{{ asset('sneat') }}/assets/img/avatars/1.png" alt="gambar produk" class="rounded-circle me-3"
                    width="35px">
                <h5 class="modal-title me-3" id="exampleModalLabel3">Fahmy Fauzi</h5>

                <span><i data-feather="clock"></i> 27 Oktober 2024, 16:00 WIB</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-6 mb-4">
                    <div class="col mb-6">
                        <div class="card bg-card-confirmation-custom h-100 d-flex flex-column">
                            <div class="card-body">
                                <h5>Alamat</h5>
                                <p>Jalan Terusan Kapten Halim No. 18 RT 002/001,
                                    Pasawahan Kidul, Kec. Pasawahan,
                                    Kab. Purwakarta, Jawa Barat, 41172</p>
                            </div>
                        </div>
                    </div>
                    <div class="col mb-6">
                        <div class="card bg-card-confirmation-custom h-100 d-flex flex-column">
                            <div class="card-body">
                                <h5>Pengiriman</h5>
                                <p>JNT Cargo - Rp. 18000</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- table produk -->
                <div class="row">
                    <div class="col mb-0">
                        <div class="table-responsive text-nowrap">
                            <table class="table-striped table" id="myTable">
                                <thead>
                                    <tr>
                                        <th>
                                            Produk
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="{{ asset('sneat') }}/assets/img/avatars/1.png" alt="Oneplus"
                                                    height="32" width="32" class="me-3">
                                                <div class="d-flex flex-column">
                                                    <h6 class="mb-0">Iphone Pro M1</h6>
                                                    <small class="text-body">1 x Rp. 5000</small>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="{{ asset('sneat') }}/assets/img/avatars/1.png" alt="Oneplus"
                                                    height="32" width="32" class="me-3">
                                                <div class="d-flex flex-column">
                                                    <h6 class="mb-0">Macbook Pro M1</h6>
                                                    <small class="text-body">1 x Rp. 5000</small>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <h5 class="fw-bold fs-5">Total: Rp. 5000</h5>
                <button type="button" class="btn btn-primary-custom">Konfirmasi</button>
            </div>
        </div>
    </div>
</div>
