@extends('user.layouts.app')
@section('title', 'Konten')

@push('styles')
    <style>
        .read-more-content {
            display: none;
        }

        .read-more-btn {
            cursor: pointer;
            color: #0d6efd;
            text-decoration: underline;
        }
    </style>
@endpush

@section('content')

    <div class="header-area container">
        <div class="container">
            <!-- Header Content -->
            <div class="header-content header-style-six position-relative d-flex align-items-center justify-content-between">
                <!-- Search Input -->
                <div class="input-group flex-grow-1">
                    <span class="input-group-text border-end-0 bg-white">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" class="form-control border-start-0" placeholder="Cari" aria-label="Cari" />
                </div>

                <!-- Icon Group -->
                <div class="d-flex align-items-center ms-3">
                    <i class="bi bi-bell text-dark"></i>
                    <i class="bi bi-heart text-dark ms-3"></i>
                    <a href="{{ route('user.carts') }}">
                        <i class="bi bi-cart text-dark ms-3"></i>
                    </a>
                </div>
            </div>
            <!-- # Header End-->
        </div>
    </div>

    <div class="page-content-wrapper">
        <div class="container bg-white p-3 mb-5 rounded-lg shadow-sm">
            <!-- List Content -->
            <div class="row mb-4">
                <div class="col-12">
                    @for ($i = 0; $i < 3; $i++)
                        <div class="card mb-3">
                            <div class="row g-0">
                                <div class="col-md-4">
                                    <img src="{{ asset('affan/img/bg-img/' . rand(1, 28) . '.jpg') }}"
                                        class="img-fluid rounded-start w-100" alt="Content Image"
                                        style="height: 180px; object-fit:cover;">
                                </div>
                                <div class="col-md-8">
                                    <div class="card-body">
                                        <!-- Author and Date -->
                                        <p class="card-text text-muted">
                                            <small class="text-muted">Olivia Rhye • 20 Jan 2024</small>
                                        </p>
                                        <!-- Title -->
                                        <h5 class="card-title">UX review presentations</h5>
                                        <!-- Description -->
                                        <p class="card-text">
                                            How do you create compelling presentations that wow your colleagues?
                                            <span class="read-more-content">
                                                In this article, we will explore some tips and tricks to make your
                                                presentations
                                                more impactful...
                                            </span>
                                            <span class="read-more-btn">Baca selengkapnya</span>
                                        </p>
                                        <!-- Interaction Buttons -->
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-light-purple px-2"
                                                style="border-radius: 20px; background-color: #f7f3ff; color:#6941C6;">
                                                110 Suka
                                            </span>
                                            <span class="badge bg-light-blue px-2"
                                                style="border-radius: 20px; background-color: #edf2ff; color:#3538CD;">
                                                89 Komentar
                                            </span>
                                            <span class="badge bg-light-red px-2"
                                                style="border-radius: 20px; background-color: #fef3f2; color:#C11574;">
                                                12 Dibagikan
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card mb-3">
                            <div class="row g-0">
                                <div class="col-md-4">
                                    <iframe width="100%" height="185"
                                        src="https://www.youtube.com/embed/ly36kn0ug4k?si=tBpjqhAOXUxLsZVs"
                                        title="YouTube video player" frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                </div>
                                <div class="col-md-8">
                                    <div class="card-body">
                                        <!-- Author and Date -->
                                        <p class="card-text text-muted">
                                            <small class="text-muted">Olivia Rhye • 20 Jan 2024</small>
                                        </p>
                                        <!-- Title -->
                                        <h5 class="card-title">UX review presentations</h5>
                                        <!-- Description -->
                                        <p class="card-text">
                                            How do you create compelling presentations that wow your colleagues?
                                            <span class="read-more-content">
                                                In this article, we will explore some tips and tricks to make your
                                                presentations more impactful...
                                            </span>
                                            <span class="read-more-btn">Baca selengkapnya</span>
                                        </p>
                                        <!-- Interaction Buttons -->
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-light-purple px-2"
                                                style="border-radius: 20px; background-color: #f7f3ff; color:#6941C6;">
                                                110 Suka
                                            </span>
                                            <span class="badge bg-light-blue px-2"
                                                style="border-radius: 20px; background-color: #edf2ff; color:#3538CD;">
                                                89 Komentar
                                            </span>
                                            <span class="badge bg-light-red px-2"
                                                style="border-radius: 20px; background-color: #fef3f2; color:#C11574;">
                                                12 Dibagikan
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <!-- Full jQuery instead of Slim -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha384-KyZXEAg3QhqLMpG8r+Knujsl5/0Bj5g53LvdI+eJ2KE0uEAn6ZrHBjehAczEnbbz" crossorigin="anonymous">
    </script>

    <script>
        $(document).ready(function() {
            // Toggle read more content
            $(".read-more-btn").click(function() {
                $(this).prev(".read-more-content").slideToggle();
                $(this).text($(this).text() === "Baca selengkapnya" ? "Tutup" : "Baca selengkapnya");
            });
        });
    </script>
@endpush
