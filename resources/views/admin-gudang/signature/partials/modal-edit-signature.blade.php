<div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel1">Tambah Tanda Tangan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('tanda-tangan.update', $dataItem->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col mb-3">
                            <label for="nama" class="form-label"> Nama</label>
                            <input type="text" id="nama" name="nama" class="form-control"
                                placeholder="Enter Name" value="{{ old('nama', $dataItem->nama) }} ">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col mb-3">
                            <label for="foto_tanda_tangan" class="form-label">Image Tanda Tangan</label>
                            <input type="file" id="foto_tanda_tangan" name="foto_tanda_tangan" class="form-control"
                                placeholder="Enter Name">
                        </div>
                    </div>
                    <div class="mt-2 d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-outline-secondary flex-fill"
                            data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary-custom flex-fill">Save changes</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
