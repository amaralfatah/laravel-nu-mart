<div class="modal fade" id="modalSelectPayment" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h4 class="mb-1 text-center mb-4">Pilih Metode Pembayaran</h4>


                <!-- / deskripsi barang yang dibeli -->
                <div class="row mb-3">
                    <div class="col">
                        <div class="col-md">
                            <!-- / accordion pilih pembayaran -->
                            <div class="accordion mt-4 accordion-header-primary" id="accordionStyle1">
                                <!-- / e-wallet -->
                                <div class="accordion-item card">
                                    <h2 class="accordion-header">
                                        <button type="button" class="accordion-button collapsed"
                                            data-bs-toggle="collapse" data-bs-target="#accordionStyle1-2"
                                            aria-expanded="false">
                                            E-Wallet
                                        </button>
                                    </h2>
                                    <div id="accordionStyle1-2" class="accordion-collapse collapse"
                                        data-bs-parent="#accordionStyle1" style="">
                                        <div class="accordion-body table-responsive text-nowrap">
                                            <table class="table table-striped table-sm">
                                                <!-- / payment Qris -->
                                                <tr class="selectable-row" data-method="method_qris">
                                                    <td>
                                                        <div
                                                            class="d-flex justify-content-start align-items-center text-nowrap">
                                                            <input name="payment_method" class="form-check-input me-3"
                                                                type="radio" value="qris" id="method_qris">
                                                            <label for="method_qris" class="d-block w-100">
                                                                <div class="d-flex align-items-center">
                                                                    <div class="avatar avatar-md me-3">
                                                                        <img src="{{ asset('assets') }}/images/logo-payment/logo-qris.png"
                                                                            alt="logo Qris" class="rounded-2 img-fluid">
                                                                    </div>
                                                                    <h6 class="text-heading mb-0">Qris</h6>
                                                                </div>
                                                            </label>
                                                        </div>
                                                    </td>
                                                </tr>

                                                <!-- / payment dana -->
                                                <tr class="selectable-row" data-method="method_dana">
                                                    <td>
                                                        <div
                                                            class="d-flex justify-content-start align-items-center text-nowrap">
                                                            <input name="payment_method" class="form-check-input me-3"
                                                                type="radio" value="dana" id="method_dana">
                                                            <label for="method_dana" class="d-block w-100">
                                                                <div class="d-flex align-items-center">
                                                                    <div class="avatar avatar-md me-3">
                                                                        <img src="{{ asset('assets') }}/images/logo-payment/logo-dana.png"
                                                                            alt="logo Dana" class="rounded-2 img-fluid">
                                                                    </div>
                                                                    <h6 class="text-heading mb-0">Dana</h6>
                                                                </div>
                                                            </label>
                                                        </div>
                                                    </td>
                                                </tr>


                                                <!-- /  payment gopay -->
                                                <tr class="selectable-row" data-method="method_gopay">
                                                    <td>
                                                        <div
                                                            class="d-flex justify-content-start align-items-center text-nowrap">
                                                            <input name="payment_method" class="form-check-input me-3"
                                                                type="radio" value="gopay" id="method_gopay">
                                                            <label for="method_gopay" class="d-block w-100">
                                                                <div class="d-flex align-items-center">
                                                                    <div class="avatar avatar-md me-3">
                                                                        <img src="{{ asset('assets') }}/images/logo-payment/logo-gopay.png"
                                                                            alt="logo gopay"
                                                                            class="rounded-2 img-fluid">
                                                                    </div>
                                                                    <h6 class="text-heading mb-0">Gopay</h6>
                                                                </div>
                                                            </label>
                                                        </div>
                                                    </td>
                                                </tr>

                                                <!-- / data ovo -->
                                                <tr class="selectable-row" data-method="method_ovo">
                                                    <td>
                                                        <div
                                                            class="d-flex justify-content-start align-items-center text-nowrap">
                                                            <input name="payment_method" class="form-check-input me-3"
                                                                type="radio" value="ovo" id="method_ovo">
                                                            <label for="method_ovo" class="d-block w-100">
                                                                <div class="d-flex align-items-center">
                                                                    <div class="avatar avatar-md me-3">
                                                                        <img src="{{ asset('assets') }}/images/logo-payment/logo-ovo.png"
                                                                            alt="logo ovo" class="rounded-2 img-fluid">
                                                                    </div>
                                                                    <h6 class="text-heading mb-0">Ovo</h6>
                                                                </div>
                                                            </label>
                                                        </div>
                                                    </td>
                                                </tr>

                                                <!-- / payment shopeepay -->
                                                <tr class="selectable-row" data-method="method_shopeepay">
                                                    <td>
                                                        <div
                                                            class="d-flex justify-content-start align-items-center text-nowrap">
                                                            <input name="payment_method" class="form-check-input me-3"
                                                                type="radio" value="shopeepay"
                                                                id="method_shopeepay">
                                                            <label for="method_shopeepay" class="d-block w-100">
                                                                <div class="d-flex align-items-center">
                                                                    <div class="avatar avatar-md me-3">
                                                                        <img src="{{ asset('assets') }}/images/logo-payment/logo-shopeepay.png"
                                                                            alt="logo shopeepay"
                                                                            class="rounded-2 img-fluid">
                                                                    </div>
                                                                    <h6 class="text-heading mb-0">Shopeepay</h6>
                                                                </div>
                                                            </label>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <!-- / transfer bank -->
                                <div class="accordion-item card">
                                    <h2 class="accordion-header">
                                        <button type="button" class="accordion-button collapsed"
                                            data-bs-toggle="collapse" data-bs-target="#accordionStyle1-1"
                                            aria-expanded="false">
                                            Transfer Bank
                                        </button>
                                    </h2>

                                    <div id="accordionStyle1-1" class="accordion-collapse collapse"
                                        data-bs-parent="#accordionStyle1" style="">
                                        <div class="accordion-body table-responsive text-nowrap">
                                            <table class="table table-striped table-sm">
                                                <!-- / payment bca -->
                                                <tr class="selectable-row" data-method="method_bca">
                                                    <td>
                                                        <div
                                                            class="d-flex justify-content-start align-items-center text-nowrap">
                                                            <input name="payment_method" class="form-check-input me-3"
                                                                type="radio" value="bca" id="method_bca">
                                                            <label for="method_bca" class="d-block w-100">
                                                                <div class="d-flex align-items-center">
                                                                    <div class="avatar avatar-md me-3">
                                                                        <img src="{{ asset('assets') }}/images/logo-payment/logo-bca.png"
                                                                            alt="logo bca"
                                                                            class="rounded-2 img-fluid">
                                                                    </div>
                                                                    <h6 class="text-heading mb-0">BCA</h6>
                                                                </div>
                                                            </label>
                                                        </div>
                                                    </td>
                                                </tr>

                                                <!-- / payment cimb -->
                                                <tr class="selectable-row" data-method="method_cimb">
                                                    <td>
                                                        <div
                                                            class="d-flex justify-content-start align-items-center text-nowrap">
                                                            <input name="payment_method" class="form-check-input me-3"
                                                                type="radio" value="cimb" id="method_cimb">
                                                            <label for="method_cimb" class="d-block w-100">
                                                                <div class="d-flex align-items-center">
                                                                    <div class="avatar avatar-md me-3">
                                                                        <img src="{{ asset('assets') }}/images/logo-payment/logo-cimb.jpg"
                                                                            alt="logo cimb"
                                                                            class="rounded-2 img-fluid">
                                                                    </div>
                                                                    <h6 class="text-heading mb-0">Cimb</h6>
                                                                </div>
                                                            </label>
                                                        </div>
                                                    </td>
                                                </tr>

                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <!-- / credit card -->
                                <div class="card accordion-item">
                                    <h2 class="accordion-header">
                                        <button type="button" class="accordion-button collapsed"
                                            data-bs-toggle="collapse" data-bs-target="#accordionStyle1-3"
                                            aria-expanded="false">
                                            Credit Card
                                        </button>
                                    </h2>
                                    <div id="accordionStyle1-3" class="accordion-collapse collapse"
                                        data-bs-parent="#accordionStyle1" style="">
                                        <div class="accordion-body table-responsive text-nowrap">
                                            <table class="table table-striped table-sm">
                                                <!-- / payment jenius -->
                                                <tr class="selectable-row" data-method="method_jenius">
                                                    <td>
                                                        <div
                                                            class="d-flex justify-content-start align-items-center text-nowrap">
                                                            <input name="payment_method" class="form-check-input me-3"
                                                                type="radio" value="jenius" id="method_jenius">
                                                            <label for="method_jenius" class="d-block w-100">
                                                                <div class="d-flex align-items-center">
                                                                    <div class="avatar avatar-md me-3">
                                                                        <img src="{{ asset('assets') }}/images/logo-payment/logo-jenius.png"
                                                                            alt="logo Dana"
                                                                            class="rounded-2 img-fluid">
                                                                    </div>
                                                                    <h6 class="text-heading mb-0">Jenius</h6>
                                                                </div>
                                                            </label>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <!-- / payment shopeepay -->
                                                <tr class="selectable-row" data-method="method_linkaja">
                                                    <td>
                                                        <div
                                                            class="d-flex justify-content-start align-items-center text-nowrap">
                                                            <input name="payment_method" class="form-check-input me-3"
                                                                type="radio" value="linkaja" id="method_linkaja">
                                                            <label for="method_linkaja" class="d-block w-100">
                                                                <div class="d-flex align-items-center">
                                                                    <div class="avatar avatar-md me-3">
                                                                        <img src="{{ asset('assets') }}/images/logo-payment/logo-linkaja.png"
                                                                            alt="logo linkaja"
                                                                            class="rounded-2 img-fluid">
                                                                    </div>
                                                                    <h6 class="text-heading mb-0">Linkaja</h6>
                                                                </div>
                                                            </label>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-outline-secondary flex-fill me-2"
                    data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary-custom flex-fill" data-bs-target="#modalPayment"
                    data-bs-toggle="modal" data-bs-dismiss="modal">Lanjut</button>
            </div>
        </div>
    </div>
</div>
