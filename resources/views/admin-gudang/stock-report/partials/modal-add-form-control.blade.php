<div class="modal fade" id="modalFormLaporanStok{{ $item->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <form action="{{ route('penyesuaian-stok.update', $item->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalCenterTitle">Edit Laporan Stok</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="sub_varian_id" value="{{ $item->sub_varian_id }}">
                    <!-- / pilih alasan -->
                    <div class="row mb-3">
                        <label for="alasan" class="form-label">Alasan</label>
                        <div class="col">
                            <select class="form-select js-example-templating" name="alasan">
                                <option disabled value="{{ $item->alasan }}">
                                    {{ $item->alasan ? $item->alasan : 'Pilih Alasan' }}
                                </option>
                                <option value="Rusak"> Rusak</option>
                                <option value="Kadaluarsa"> Kadaluarsa</option>
                            </select>
                        </div>
                    </div>

                    <!-- / pilih status -->
                    <div class="row mb-3">
                        <label for="status" class="form-label">Status</label>
                        <div class="col">
                            <select class="form-select js-example-templating" name="status" width="100%">
                                <option disabled value="{{ $item->status ? $item->status : '' }}">
                                    {{ $item->status ? $item->status : 'Pilih Status' }}</option>
                                <option value="Dikembalikan"> Dikembalikan</option>
                                <option value="Digudang"> Digudang</option>
                            </select>
                        </div>
                    </div>

                    <!-- / jumlah produk -->
                    <div class="row g-6">
                        <div class="col mb-0">
                            <label for="kuantitas" class="form-label">Jumlah Produk</label>
                            <input type="number" id="kuantitas" class="form-control" name="kuantitas"
                                placeholder="kuantitas" value="{{ $item->kuantitas }}">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary-custom">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>
