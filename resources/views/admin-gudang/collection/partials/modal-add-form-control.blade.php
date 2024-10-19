<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <form action="{{ route('admingudang.koleksi.post') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalCenterTitle">Tambah Koleksi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col mb-6">
                            <label for="name" class="form-label">Icon</label>
                            <input type="file" name="icon" id="name" class="form-control">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col mb-6">
                            <label for="name" class="form-label">Nama <span style="color: red">*</span></label>
                            <input type="text" id="nama_" name="nama" class="form-control"
                                placeholder="Masukan nama koleksi" oninput="generateSlugTambah()"
                                value="{{ old('nama') }}" required>
                        </div>
                    </div>
                    <div class="row g-6">
                        <div class="col mb-0">
                            <label for="slug" class="form-label">slug</label>
                            <input type="text" name="slug" id="slug_" class="form-control" placeholder="slug"
                                readonly>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary-custom">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
