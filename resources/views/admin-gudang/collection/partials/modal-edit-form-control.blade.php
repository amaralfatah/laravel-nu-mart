<div class="modal fade" id="modalEdit{{ $dataItem->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form action="{{ route('admingudang.koleksi.update', ['id' => $dataItem->id]) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title" id="modalCenterTitle">Edit Koleksi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col mb-6">
                            <label for="name" class="form-label">Icon</label>
                            @isset($dataItem->icon)
                                <br>
                                <img class="img-thumbnail mb-3"
                                    src="{{ asset('sneat') }}/assets/img/avatars/{{ $dataItem->icon }}"
                                    alt="{{ $dataItem->icon }}" width="100" height="100">
                                <input type="text" name="old_icon" value="{{ $dataItem->icon }}" hidden>
                            @endisset
                            <input type="file" name="icon" value="{{ $dataItem->icon }}" id="icon"
                                class="form-control" accept="image/*" max="2048">
                            <span style="color: red">*Jika gambar tidak dirubah, abaikan saja</span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col mb-6">
                            <label for="name" class="form-label">Nama <span style="color: red">*</span></label>
                            <input type="text" id="nama" name="nama" class="form-control"
                                placeholder="Masukan nama koleksi" oninput="generateSlug()"
                                value="{{ $dataItem->nama }}" required>
                        </div>
                    </div>
                    <div class="row g-6">
                        <div class="col mb-0">
                            <label for="slug" class="form-label">slug</label>
                            <input type="text" name="slug" id="slug" class="form-control" placeholder="slug"
                                value="{{ $dataItem->slug }}" readonly>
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
