@extends('layouts.app')

@section('title', 'Detail Artikel - Nu Mart')

@stack('styles')
<style>
    .video-responsive {
        position: relative;
        padding-bottom: 56.25%;
        /* 16:9 Aspect Ratio */
        height: 0;
        overflow: hidden;
    }

    .video-responsive iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }
</style>

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <h3 class="fw-bold fs-1 mb-3 text-black">Detail Artikel</h3>
        <hr>

        <div class="row mb-3">
            <div class="col">
                <div class="article-image my-3 text-center">
                    <img src="{{ $konten->thumbnail ? asset('storage/' . $konten->thumbnail) : asset('sneat/assets/img/elements/2.jpg') }}"
                        alt="thumbnail konten" class="img-fluid rounded">
                </div>
            </div>
        </div>

        <div class="row d-flex flex-column">
            <div class="col">
                <small
                    class="fw-semibold text-primary">{{ ucfirst($konten->kategori) . ' - ' . $konten->created_at->format('d F Y') }}</small>
                <h1 class="fw-bold text-black">{{ $konten->judul_artikel }}</h1>

                <p>{{ $konten->deskripsi }}</p>

                @if ($konten->video_artikel)
                    @php
                        $videoUrl = $konten->video_artikel;
                        $videoId = getYouTubeVideoLink('https://www.youtube.com/watch?v=zQreoFMeyCQ');
                    @endphp

                    @if ($videoId)
                        <div class="video-responsive">
                            <iframe src="https://www.youtube.com/embed/{{ $videoId }}" title="YouTube video player"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen>
                            </iframe>
                        </div>
                    @else
                        <p>Video tidak dapat ditampilkan. URL tidak valid.</p>
                    @endif
                @endif

                <br />
                <br />

                <span class="badge rounded-pill bg-label-like-custom">100 Suka</span>
                <span class="badge rounded-pill bg-label-comment-custom">89 Komentar</span>
                <span class="badge rounded-pill bg-label-share-custom">20 Dibagikan</span>
            </div>
        </div>

    </div>
@endsection
