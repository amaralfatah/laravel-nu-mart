@extends('user.layouts.sub-app') @section('title', 'Dashboard')
@section('content')
<!-- Header Area-->
<x-user-header-back-title
    backUrl="{{ route('user.product-details') }}"
    title="Ulasan Pembeli"
/>

<div class="mt-5">
    <div class="container bg-white pt-3 pb-5">
        <div class="col">
            <!-- Buyser Testimoni 1 -->
            <div class="col mt-3 border-bottom">
                <div class="d-flex gap-2">
                    <i
                        class="bi bi-star-fill text-warning"
                        style="font-size: 21px"
                    ></i>
                    <i
                        class="bi bi-star-fill text-warning"
                        style="font-size: 21px"
                    ></i>
                    <i
                        class="bi bi-star-fill text-warning"
                        style="font-size: 21px"
                    ></i>
                    <i
                        class="bi bi-star-fill text-warning"
                        style="font-size: 21px"
                    ></i>
                    <i
                        class="bi bi-star-fill text-warning"
                        style="font-size: 21px"
                    ></i>
                </div>
                <div class="mt-3">
                    <p>Varian : <span>Hitam - XL</span></p>
                    <p>
                        I have been using ShopSnap for a while now, and I'm
                        impressed with the wide range of products available.
                    </p>
                </div>
                <div class="mt-3 d-flex gap-3">
                    <img
                        src="{{ asset('affan/img/bg-img/p1.jpg') }}"
                        alt="User Product Photo"
                        class="rounded-lg img-fluid"
                        style="max-width: 48px"
                    />
                    <img
                        src="{{ asset('affan/img/bg-img/p1.jpg') }}"
                        alt="User Product Photo"
                        class="rounded-lg img-fluid"
                        style="max-width: 48px"
                    />
                    <img
                        src="{{ asset('affan/img/bg-img/p1.jpg') }}"
                        alt="User Product Photo"
                        class="rounded-lg img-fluid"
                        style="max-width: 48px"
                    />
                </div>
                <div class="mt-3">
                    <p>Shipon Hossain, 10 Mar 2024</p>
                </div>
            </div>
            <!-- Buyser Testimoni 2 -->
            <div class="col mt-3 border-bottom">
                <div class="d-flex gap-2">
                    <i
                        class="bi bi-star-fill text-warning"
                        style="font-size: 21px"
                    ></i>
                    <i
                        class="bi bi-star-fill text-warning"
                        style="font-size: 21px"
                    ></i>
                    <i
                        class="bi bi-star-fill text-warning"
                        style="font-size: 21px"
                    ></i>
                    <i
                        class="bi bi-star-fill text-warning"
                        style="font-size: 21px"
                    ></i>
                    <i
                        class="bi bi-star-fill text-warning"
                        style="font-size: 21px"
                    ></i>
                </div>
                <div class="mt-3">
                    <p>Varian : <span>Hitam - XL</span></p>
                    <p>
                        I have been using ShopSnap for a while now, and I'm
                        impressed with the wide range of products available.
                    </p>
                </div>
                <div class="mt-3 d-flex gap-3">
                    <img
                        src="{{ asset('affan/img/bg-img/p1.jpg') }}"
                        alt="User Product Photo"
                        class="rounded-lg img-fluid"
                        style="max-width: 48px"
                    />
                    <img
                        src="{{ asset('affan/img/bg-img/p1.jpg') }}"
                        alt="User Product Photo"
                        class="rounded-lg img-fluid"
                        style="max-width: 48px"
                    />
                    <img
                        src="{{ asset('affan/img/bg-img/p1.jpg') }}"
                        alt="User Product Photo"
                        class="rounded-lg img-fluid"
                        style="max-width: 48px"
                    />
                </div>
                <div class="mt-3">
                    <p>Shipon Hossain, 10 Mar 2024</p>
                </div>
            </div>
            <!-- Buyser Testimoni 3 -->
            <div class="col mt-3 border-bottom">
                <div class="d-flex gap-2">
                    <i
                        class="bi bi-star-fill text-warning"
                        style="font-size: 21px"
                    ></i>
                    <i
                        class="bi bi-star-fill text-warning"
                        style="font-size: 21px"
                    ></i>
                    <i
                        class="bi bi-star-fill text-warning"
                        style="font-size: 21px"
                    ></i>
                    <i
                        class="bi bi-star-fill text-warning"
                        style="font-size: 21px"
                    ></i>
                    <i
                        class="bi bi-star-fill text-warning"
                        style="font-size: 21px"
                    ></i>
                </div>
                <div class="mt-3">
                    <p>Varian : <span>Hitam - XL</span></p>
                    <p>
                        I have been using ShopSnap for a while now, and I'm
                        impressed with the wide range of products available.
                    </p>
                </div>
                <div class="mt-3 d-flex gap-3">
                    <img
                        src="{{ asset('affan/img/bg-img/p1.jpg') }}"
                        alt="User Product Photo"
                        class="rounded-lg img-fluid"
                        style="max-width: 48px"
                    />
                    <img
                        src="{{ asset('affan/img/bg-img/p1.jpg') }}"
                        alt="User Product Photo"
                        class="rounded-lg img-fluid"
                        style="max-width: 48px"
                    />
                    <img
                        src="{{ asset('affan/img/bg-img/p1.jpg') }}"
                        alt="User Product Photo"
                        class="rounded-lg img-fluid"
                        style="max-width: 48px"
                    />
                </div>
                <div class="mt-3">
                    <p>Shipon Hossain, 10 Mar 2024</p>
                </div>
            </div>
            <!-- Buyser Testimoni 4 -->
            <div class="col mt-3 border-bottom">
                <div class="d-flex gap-2">
                    <i
                        class="bi bi-star-fill text-warning"
                        style="font-size: 21px"
                    ></i>
                    <i
                        class="bi bi-star-fill text-warning"
                        style="font-size: 21px"
                    ></i>
                    <i
                        class="bi bi-star-fill text-warning"
                        style="font-size: 21px"
                    ></i>
                    <i
                        class="bi bi-star-fill text-warning"
                        style="font-size: 21px"
                    ></i>
                    <i
                        class="bi bi-star-fill text-warning"
                        style="font-size: 21px"
                    ></i>
                </div>
                <div class="mt-3">
                    <p>Varian : <span>Hitam - XL</span></p>
                    <p>
                        I have been using ShopSnap for a while now, and I'm
                        impressed with the wide range of products available.
                    </p>
                </div>
                <div class="mt-3 d-flex gap-3">
                    <img
                        src="{{ asset('affan/img/bg-img/p1.jpg') }}"
                        alt="User Product Photo"
                        class="rounded-lg img-fluid"
                        style="max-width: 48px"
                    />
                    <img
                        src="{{ asset('affan/img/bg-img/p1.jpg') }}"
                        alt="User Product Photo"
                        class="rounded-lg img-fluid"
                        style="max-width: 48px"
                    />
                    <img
                        src="{{ asset('affan/img/bg-img/p1.jpg') }}"
                        alt="User Product Photo"
                        class="rounded-lg img-fluid"
                        style="max-width: 48px"
                    />
                </div>
                <div class="mt-3">
                    <p>Shipon Hossain, 10 Mar 2024</p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection @push('scripts')
<script
    src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
    integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj"
    crossorigin="anonymous"
></script>
<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct"
    crossorigin="anonymous"
></script>
@endpush
