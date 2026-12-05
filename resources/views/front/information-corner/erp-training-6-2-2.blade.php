@extends('templates.front.main')
@section('metainfo')
    <title>6.2.2 ERP Training | DPG Degree College</title>
    <meta name="description"
        content="ERP training document of DPG Degree College, Gurugram (6.2.2).">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/information-corner.css">
@endsection

@section('body')
    @php
        $pdf = 'https://www.dpgdegreecollege.com/downloads/6-2-2-erp.pdf';
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="6.2.2 ERP Training" 
       pagedesc="ERP training document of DPG Degree College, Gurugram (6.2.2)." 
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
                                <span class="ico"><i class="fa-solid fa-laptop-code" aria-hidden="true"></i></span>
                                <h3>6.2.2 ERP Training</h3>
                            </div>

                            @if (!empty($pdf))
                                <div class="inf-pdf">
                                    <iframe src="{{ $pdf }}" title="6.2.2 ERP Training" loading="lazy"></iframe>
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