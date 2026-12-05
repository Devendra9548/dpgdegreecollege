@extends('templates.front.main')
@section('metainfo')
    <title>Azadi ka Amrit Mahotsav | DPG Degree College</title>
    <meta name="description"
        content="Azadi ka Amrit Mahotsav celebrations at DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/information-corner.css">
@endsection

@section('body')
    @php
        $photos = [
            'https://www.dpgdegreecollege.com/wp-content/uploads/2023/06/tiranga1.jpg',
            'https://www.dpgdegreecollege.com/wp-content/uploads/2023/06/tiranga2.jpg',
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="Azadi ka Amrit Mahotsav" 
       pagedesc="Azadi ka Amrit Mahotsav celebrations at DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-flag" aria-hidden="true"></i></span>
                                <h3>Azadi ka Amrit Mahotsav</h3>
                            </div>

                            <div class="inf-photos">
                                <img src="{{ $photos[0] }}" alt="Azadi ka Amrit Mahotsav" loading="lazy">
                                <img src="{{ $photos[1] }}" alt="Azadi ka Amrit Mahotsav" loading="lazy">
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