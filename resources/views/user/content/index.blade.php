@extends('user.layouts.app')
@section('title', 'Konten')

@push('styles')
    <style>
        .article-content {
            position: relative;
        }

        .truncated-text {
            display: inline;
        }

        .read-more-content {
            display: none;
        }

        .read-more-btn {
            color: #0d6efd;
            cursor: pointer;
            display: inline-block;
            text-decoration: none;
        }

        .read-more-btn:hover {
            text-decoration: underline;
        }
    </style>
@endpush

@section('content')
    <div class="header-area container">
        <div class="container">
            <div class="header-content header-style-six position-relative d-flex align-items-center justify-content-between">
                <div class="input-group flex-grow-1">
                    <span class="input-group-text border-end-0 bg-white">
                        <i class="bi bi-search"></i>
                    </span>
                    <input class="form-control border-start-0" type="text" aria-label="Cari" placeholder="Cari" />
                </div>

                <div class="d-flex align-items-center ms-3">
                    <i class="bi bi-bell text-dark"></i>
                    <i class="bi bi-heart text-dark ms-3"></i>
                    <a href="{{ route('user.cart.index') }}">
                        <i class="bi bi-cart text-dark ms-3"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="page-content-wrapper">
        <div class="container mb-5 rounded-lg bg-white p-3 shadow-sm">
            <div class="row mb-4">
                <div class="col-12">
                    @forelse($konten as $artikel)
                        <div class="card mb-3">
                            <div class="row g-0">
                                <div class="col-md-4">
                                    @if ($artikel->video_artikel)
                                        @php
                                            $youtubeLink = (new \App\Services\PublicService())->getYouTubeVideoLink(
                                                $artikel->video_artikel,
                                            );
                                        @endphp
                                        <iframe src="{{ $youtubeLink }}" title="YouTube video player" width="100%"
                                            height="185" frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen>
                                        </iframe>
                                    @else
                                        <img class="img-fluid rounded-start w-100"
                                            src="{{ $artikel->thumbnail ? asset('storage/' . $artikel->thumbnail) : asset('affan/img/bg-img/2.jpg') }}"
                                            alt="{{ $artikel->judul_artikel }}" style="height: 180px; object-fit:cover;">
                                    @endif
                                </div>
                                <div class="col-md-8">
                                    <div class="card-body">
                                        <p class="card-text text-muted">
                                            <small class="text-muted">
                                                {{ $artikel->kategori }} • {{ $artikel->created_at->format('d M Y') }}
                                            </small>
                                        </p>
                                        <h5 class="card-title">{{ $artikel->judul_artikel }}</h5>
                                        <div class="card-text article-content">
                                            <div class="content-text">
                                                <span class="truncated-text">
                                                    {{ Str::words(strip_tags($artikel->deskripsi), 20, '') }}
                                                </span>
                                                @if (str_word_count(strip_tags($artikel->deskripsi)) > 20)
                                                    <span class="read-more-content">
                                                        {{ substr(strip_tags($artikel->deskripsi), strlen(Str::words(strip_tags($artikel->deskripsi), 20, ''))) }}
                                                    </span>
                                                    <span class="read-more-btn">...baca selengkapnya</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center mt-2 gap-2">
                                            <span class="badge bg-light-purple px-2"
                                                style="border-radius: 20px; background-color: #f7f3ff; color:#6941C6;">
                                                {{ random_int(50, 200) }} Suka
                                            </span>
                                            <span class="badge bg-light-blue px-2"
                                                style="border-radius: 20px; background-color: #edf2ff; color:#3538CD;">
                                                {{ random_int(20, 100) }} Komentar
                                            </span>
                                            <span class="badge bg-light-red px-2"
                                                style="border-radius: 20px; background-color: #fef3f2; color:#C11574;">
                                                {{ random_int(5, 30) }} Dibagikan
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="py-5 text-center">
                            <h4>Tidak ada konten tersedia</h4>
                            <p class="text-muted">Silakan coba lagi nanti</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha384-KyZXEAg3QhqLMpG8r+Knujsl5/0Bj5g53LvdI+eJ2KE0uEAn6ZrHBjehAczEnbbz" crossorigin="anonymous">
    </script>

    <script>
        $(document).ready(function() {
            $(".read-more-btn").click(function(e) {
                e.preventDefault();
                var $content = $(this).siblings(".read-more-content");
                var $text = $(this);

                if ($content.is(":visible")) {
                    $content.slideUp(200);
                    $text.text("...baca selengkapnya");
                } else {
                    $content.slideDown(200);
                    $text.text(" tutup");
                }
            });
        });
    </script>
@endpush
