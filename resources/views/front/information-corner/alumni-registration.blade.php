@extends('templates.front.main')
@section('metainfo')
    <title>Alumni Registration | DPG Degree College</title>
    <meta name="description"
        content="Alumni registration form of DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/information-corner.css">
@endsection

@section('body')
    @php
        $pdf = 'https://www.dpgdegreecollege.com/downloads/alumni_registration.pdf';
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="Alumni Registration" 
       pagedesc="Alumni registration form of DPG Degree College, Gurugram." 
       pointOneText="Approved by"
       pointOneHighlightText="UGC"
       pointTwoText="Affiliated to"
       pointTwoHighlightText="MDU (Rohtak)"
       pointThreeText="Accredited with"
       pointThreeHighlightText="Grade 'A' by NAAC"
       imgurl="/assets/front/imgs/about-us/about-us.jpg"
       imgpoints="15000+"
       imgheading="Alumni building careers across India"
    />

        <section class="co-section">
            <div class="container">
                <div class="row g-5">

                    <div class="col-lg-9">

                        <div class="vac-block">
                            <div class="vac-block__head">
                                <span class="ico"><i class="fa-solid fa-user-graduate" aria-hidden="true"></i></span>
                                <h3>Alumni Registration</h3>
                            </div>

                            @if (!empty($pdf))
                                <div class="inf-pdf">
                                    <iframe src="{{ $pdf }}" title="Alumni Registration" loading="lazy"></iframe>
                                </div>

                                <div class="inf-actions">
                                    <a class="inf-btn" href="{{ $pdf }}" target="_blank" rel="noopener">
                                        <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                                        <span>Open PDF</span>
                                    </a>
                                </div>
                            @else
                                <p class="inf-empty">Details will be updated soon.</p>
                            @endif
                        </div>

                    </div>

                    <div class="col-lg-3">
                        @include('front.information-corner.sidebar')
                    </div>

                </div>
            </div>
        </section>

    </main>

@endsection