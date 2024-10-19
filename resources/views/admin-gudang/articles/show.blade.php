@extends('layouts.app')

@section('title', 'Detail Artikel - Nu Mart')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <h3 class="fw-bold fs-1 mb-3 text-black">Detail Artikel</h3>
        <hr>

        <div class="row mb-3">
            <div class="col">
                <div class="article-image my-3 text-center">
                    <img src="{{ asset('sneat') }}/assets/img/backgrounds/18.jpg" alt="thumbnail konten"
                        class="img-fluid rounded">
                </div>
            </div>
        </div>

        <div class="row d-flex flex-column">
            <div class="col">
                <small class="fw-semibold text-primary">Fahmy Fauzi &bull; 5 Oktober 2024</small>
                <h1 class="fw-bold text-black">Lorem ipsum dolor sit.</h1>

                <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Beatae illum sapiente omnis ad iste odit velit
                    minus quisquam, dolore amet, neque dignissimos dolores quis facilis voluptas consectetur harum maxime.
                    Numquam quis libero odio voluptas? Commodi nisi tempora, beatae dolorum dolore libero consequatur earum!
                    Et distinctio tempore voluptates praesentium sunt quos optio! Facilis fuga eum placeat nemo, omnis quam
                    veniam corrupti aut quis eius modi suscipit vero rerum voluptates quaerat ipsum sapiente! Similique,
                    excepturi cum, commodi labore rem unde dignissimos architecto quasi soluta magni molestiae. Incidunt a
                    consequatur laboriosam, maxime rerum non porro magnam praesentium accusantium in officia quod. Fugiat,
                    laudantium.</p>
                <span class="badge rounded-pill bg-label-like-custom">100 Suka</span>
                <span class="badge rounded-pill bg-label-comment-custom">89 Komentar</span>
                <span class="badge rounded-pill bg-label-share-custom">20 Dibagikan</span>
            </div>
        </div>

    </div>
@endsection
