<!-- Large Modal -->
<div class="modal fade" id="modalResi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @include('kasir.orders.partials.resi')
            </div>
            <div class="modal-footer d-flex justify-content-end">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <a href="{{ route('kasir.management-pesanan.pesanan-masuk.resi-print', ['id' => $data->id]) }}"
                    target="_blank" class="btn btn-primary-custom">Print</a>
            </div>
        </div>
    </div>
</div>
