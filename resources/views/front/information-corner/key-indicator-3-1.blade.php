@extends('templates.front.main')
@section('metainfo')
    <title>Key Indicator 3.1 Resource Mobilization for Research | DPG Degree College</title>
    <meta name="description"
        content="Key Indicator 3.1 Resource Mobilization for Research at DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/information-corner.css">
@endsection

@section('body')

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="Key Indicator 3.1 Resource Mobilization for Research" 
       pagedesc="Key Indicator 3.1 Resource Mobilization for Research at DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-microscope" aria-hidden="true"></i></span>
                                <h3>Key Indicator 3.1 Resource Mobilization for Research</h3>
                            </div>

                            <div class="inf-text">
                                <ul>
                                    <li><strong><em>1.1-</em></strong><em>Grants received from Government and non-governmental agencies for research projects / endowments</em></li>
                                </ul>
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