@extends('templates.front.main')
@section('metainfo')
    <title>Vacancy 2024 | DPG Degree College</title>
    <meta name="description"
        content="Vacancy 2024 at DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/information-corner.css">
@endsection

@section('body')
    @php
        $poster = 'https://www.dpgdegreecollege.com/wp-content/uploads/2024/06/2024.jpg';
        $form = 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/application_form_2023.docx';
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="Vacancy 2024" 
       pagedesc="Vacancy 2024 at DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-briefcase" aria-hidden="true"></i></span>
                                <h3>Vacancy 2024</h3>
                            </div>

                            <figure class="inf-poster">
                                <img src="{{ $poster }}" alt="Vacancy 2024 - DPG Degree College" loading="lazy">
                            </figure>

                            <div class="inf-actions">
                                <a class="inf-btn" href="{{ $form }}" download>
                                    <i class="fa-solid fa-download" aria-hidden="true"></i>
                                    <span>Application Form</span>
                                </a>
                                <a class="inf-btn inf-btn--ghost" href="{{ $poster }}" target="_blank" rel="noopener">
                                    <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                    <span>View Full Size</span>
                                </a>
                            </div>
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