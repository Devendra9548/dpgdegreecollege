@extends('templates.front.main')
@section('metainfo')
    <title>Thank You | DPG Degree College</title>
    <meta name="description" content="Thank you for contacting DPG Degree College, Gurugram.">
    <meta name="robots" content="noindex, nofollow">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/thankyou.css">
@endsection

@section('body')
    <main class="banner-page vm-page ty-page">
        <section class="co-section ty-section">
            <div class="container">
                <div class="ty-card">

                    <div class="ty-icon" aria-hidden="true">
                        <i class="fa-solid fa-check"></i>
                    </div>

                    <h1 class="ty-title">Thank You!</h1>

                    <p class="ty-text">
                        Your form has been submitted successfully. Our team will get in touch with you soon.
                    </p>

                    <a href="/" class="ty-btn">
                        <i class="fa-solid fa-house" aria-hidden="true"></i> Back to Home
                    </a>

                </div>
            </div>
        </section>
    </main>
@endsection