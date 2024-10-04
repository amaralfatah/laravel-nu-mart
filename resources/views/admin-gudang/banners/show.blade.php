@extends('layouts.app')

@section('title', 'Detail Banner - Nu Mart')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <h3 class="fw-bold fs-1 mb-3 text-black">Detail Banner</h3>
        <hr>

        <div class="col-xxl">
            <div class="card mb-6">
                <div class="card-body">
                    <!-- / nama produk -->
                    <div class="row mb-3">
                        <label class="col-sm-2 fw-semibold text-black" for="nama_promosi">Nama Promosi</label>
                        <div class="col-sm-10 col-md-8">
                            <p>BYE ONE GET TWO</p>
                        </div>
                    </div>

                    <!-- / foto produk -->
                    <div class="row mb-3">
                        <label class="col-sm-2 fw-semibold text-black" for="gambar_banner">Gambar Banner</label>
                        <div class="col-sm-10 col-md-8">
                            <div class="article-image my-3 text-center">
                                <img src="{{ asset('sneat') }}/assets/img/backgrounds/18.jpg" alt="thumbnail konten"
                                    class="img-fluid rounded">
                            </div>
                        </div>
                    </div>


                    <!-- / periode diskon -->
                    <div class="row mb-3">
                        <label class="col-sm-2 fw-semibold text-black" for="masa_berlaku">Masa Berlaku</label>
                        <div class="col-sm-10 col-md-8">
                            <p>10 Agustus 2024 - 12 Agustus 2025</p>
                        </div>
                    </div>

                    <!-- / deskripsi produk -->
                    <div class="row mb-3">
                        <label class="col-sm-2 fw-semibold text-black" for="description">Deskripsi Produk</label>
                        <div class="col-sm-10 col-md-8">
                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Eveniet minima voluptate quasi beatae
                            odit quod. Reprehenderit ipsa repellendus alias, esse quia perferendis, dolorum deleniti
                            accusantium fugit debitis possimus omnis fuga nemo aspernatur dolorem voluptates at? Non nemo,
                            laboriosam repudiandae blanditiis nesciunt ad quaerat nam, earum eius doloremque quod nisi
                            corrupti delectus sunt exercitationem autem ab! Labore velit magni nihil quas alias sed nobis
                            dolores possimus ut distinctio, deserunt magnam quibusdam saepe praesentium, voluptates optio
                            sint pariatur minus? Quisquam aut quibusdam totam. Omnis rerum sed consectetur delectus repellat
                            culpa vel necessitatibus voluptates aliquam corrupti, sapiente nam dolores at quo deleniti sit
                            perferendis quas laborum. Dolores sequi alias debitis modi unde, vitae dolorum neque error!
                            Expedita consectetur voluptate quasi at optio voluptates nam alias tenetur dolores dolore nobis
                            placeat, quos debitis architecto porro obcaecati, eaque, in pariatur distinctio corrupti
                            molestiae ab? Natus, optio et. Necessitatibus vero reprehenderit saepe cupiditate alias maxime
                            ullam natus modi cum beatae officia obcaecati ducimus corporis ipsa et dolor placeat voluptates
                            accusamus voluptatum consequuntur nemo in, mollitia consectetur culpa. Nulla velit quasi numquam
                            perspiciatis iste. Rerum expedita unde officia, obcaecati quia commodi omnis nobis maiores
                            eveniet ex consequuntur cupiditate tempore quaerat quos ullam corrupti modi eaque, a nostrum
                            numquam excepturi libero blanditiis sed magni? Quasi eveniet explicabo voluptatem iusto ipsa nam
                            impedit, dolorum doloremque rerum, nemo distinctio quam! Quasi vel nihil modi natus! Fuga,
                            consequuntur mollitia totam sed, aliquam saepe, minus sunt atque id sint dignissimos praesentium
                            dolore incidunt. Vero eaque recusandae nesciunt eius repellat rem molestias sit!
                        </div>
                    </div>

                    <!-- / data produk -->
                    <div class="row mb-3">
                        <label class="col-sm-2 fw-semibold text-black" for="produk">Produk</label>
                        <div class="col-sm-10 col-md-8">
                            <div class="row d-flex justify-content-start align-items-start">
                                <!-- / product -->
                                <div class="col-6 col-md-4 mb-3">
                                    <div class="d-flex justify-content-start align-items-center text-nowrap">
                                        <div class="avatar-wrapper">
                                            <div class="avatar avatar-md me-3">
                                                <img src="{{ asset('sneat') }}/assets/img/elements/2.jpg"
                                                    alt="Macbook Pro M7" class="rounded-2 img-fluid">
                                            </div>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <h6 class="text-heading mb-0">Macbook Pro M7</h6>
                                        </div>
                                    </div>
                                </div>
                                <!-- / product -->
                                <div class="col-6 col-md-4 mb-3">
                                    <div class="d-flex justify-content-start align-items-center text-nowrap">
                                        <div class="avatar-wrapper">
                                            <div class="avatar avatar-md me-3">
                                                <img src="{{ asset('sneat') }}/assets/img/elements/2.jpg"
                                                    alt="Macbook Pro M7" class="rounded-2 img-fluid">
                                            </div>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <h6 class="text-heading mb-0">Macbook Pro M7</h6>
                                        </div>
                                    </div>
                                </div>
                                <!-- / product -->
                                <div class="col-6 col-md-4 mb-3">
                                    <div class="d-flex justify-content-start align-items-center text-nowrap">
                                        <div class="avatar-wrapper">
                                            <div class="avatar avatar-md me-3">
                                                <img src="{{ asset('sneat') }}/assets/img/elements/2.jpg"
                                                    alt="Macbook Pro M7" class="rounded-2 img-fluid">
                                            </div>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <h6 class="text-heading mb-0">Macbook Pro M7</h6>
                                        </div>
                                    </div>
                                </div>
                                <!-- / product -->
                                <div class="col-6 col-md-4 mb-3">
                                    <div class="d-flex justify-content-start align-items-center text-nowrap">
                                        <div class="avatar-wrapper">
                                            <div class="avatar avatar-md me-3">
                                                <img src="{{ asset('sneat') }}/assets/img/elements/2.jpg"
                                                    alt="Macbook Pro M7" class="rounded-2 img-fluid">
                                            </div>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <h6 class="text-heading mb-0">Macbook Pro M7</h6>
                                        </div>
                                    </div>
                                </div>
                                <!-- / product -->
                                <div class="col-6 col-md-4 mb-3">
                                    <div class="d-flex justify-content-start align-items-center text-nowrap">
                                        <div class="avatar-wrapper">
                                            <div class="avatar avatar-md me-3">
                                                <img src="{{ asset('sneat') }}/assets/img/elements/2.jpg"
                                                    alt="Macbook Pro M7" class="rounded-2 img-fluid">
                                            </div>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <h6 class="text-heading mb-0">Macbook Pro M7</h6>
                                        </div>
                                    </div>
                                </div>
                                <!-- / product -->
                                <div class="col-6 col-md-4 mb-3">
                                    <div class="d-flex justify-content-start align-items-center text-nowrap">
                                        <div class="avatar-wrapper">
                                            <div class="avatar avatar-md me-3">
                                                <img src="{{ asset('sneat') }}/assets/img/elements/2.jpg"
                                                    alt="Macbook Pro M7" class="rounded-2 img-fluid">
                                            </div>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <h6 class="text-heading mb-0">Macbook Pro M7</h6>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>


                    <hr>
                    <!-- / button submit dan cancel -->
                    <div class="row mb-3">
                        <div class="col-sm-12 col-md-10 d-flex  justify-content-end">
                            <a href="{{ route('banners.index') }}" type="button" class="btn btn-outline-dark">Kembali</a>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
@endsection
