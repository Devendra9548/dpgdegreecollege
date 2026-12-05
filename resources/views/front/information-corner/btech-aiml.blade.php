@extends('templates.front.main')
@section('metainfo')
    <title>B.Tech. AIML | DPG Degree College</title>
    <meta name="description"
        content="B.Tech. AIML programme at DPG Degree College, Gurugram.">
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
       pagename="B.Tech. AIML" 
       pagedesc="B.Tech. AIML programme at DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-microchip" aria-hidden="true"></i></span>
                                <h3>B.Tech. AIML</h3>
                            </div>

                            <dl class="inf-facts">
                                <div><dt>Duration</dt><dd>4 year course</dd></div>
                                <div><dt>Total intake</dt><dd>60</dd></div>
                                <div><dt>Eligibility</dt><dd>According to University Norms</dd></div>
                                <div><dt>Scholarship</dt><dd>Available according to college norms</dd></div>
                            </dl>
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