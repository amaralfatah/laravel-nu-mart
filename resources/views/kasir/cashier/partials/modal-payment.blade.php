<div class="modal fade" id="modalPayment" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex flex-column justify-content-center align-items-center  text-center">

                    <h4 class="mb-1">Kode QR Standar Pembayaran Nasional</h4>
                    <p class="text-muted">Untuk melakukan pembayaran dengan QR silahkan tunjukan kode QR ini</p>

                    <h4 class="fw-bold fs-2 text-black my-3">RP 80.000</h4>

                    <img src="{{ asset('assets') }}/images/logo-payment/logo-qris.png" alt="logo qris" width="150px">
                    <div class="bg-secondary-custom w-100 py-4 my-2 d-flex justify-content-center align-items-center">
                        <img src="{{ asset('assets') }}/images/example-qr.png" alt="qr-code" width="200px">
                    </div>

                    <p class="fw-bold text-black mb-0">Bayar Sebelum</p>
                    <p class="fs-1 fw-bold text-primary-custom">
                        23: 56: 45
                    </p>

                </div>

            </div>
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-outline-secondary  flex-fill me-2"
                    data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary-custom flex-fill" data-bs-toggle="modal"
                    data-bs-target="#modalSuccesPayment">Lanjut</button>
            </div>

        </div>
    </div>
</div>
