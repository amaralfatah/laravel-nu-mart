<div class="modal fade" id="modalAddDiscount" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel1">Pilih Jenis Diskon</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- button diskon produk -->
                <a href="{{ route('discounts.create.product') }}"
                    class="btn btn-voucher-custom d-flex align-items-cente mb-2">
                    <div class="avatar-wrapper">
                        <div class="avatar avatar-sm me-3">
                            <span
                                class="avatar avatar-sm rounded-circle bg-label-success me-3 mb-3 d-flex align-items-center justify-content-center"><i
                                    data-feather="tag" class="fs-1"></i></span>
                        </div>
                    </div>
                    <span class="fw-bold">
                        Diskon Produk
                    </span>
                </a>
                <!-- button diskon voucher -->
                <a href="{{ route('discounts.create.voucher') }}"
                    class="btn btn-voucher-custom d-flex align-items-center">
                    <div class="avatar-wrapper">
                        <div class="avatar avatar-sm me-3">
                            <span
                                class="avatar avatar-sm rounded-circle bg-label-success me-3 mb-3 d-flex align-items-center justify-content-center"><i
                                    class="fs-1"></i>
                                <img src="{{ asset('assets') }}/images/icon-ticket.svg" alt="icon diskon voucher"
                                    class="text-succes avatar-sm">
                            </span>
                        </div>
                    </div>
                    <span class="fw-bold">
                        Diskon Voucher
                    </span>
                </a>
            </div>
        </div>
    </div>
</div>
