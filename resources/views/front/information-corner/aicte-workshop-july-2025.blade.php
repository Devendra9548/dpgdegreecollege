@extends('templates.front.main')
@section('metainfo')
    <title>AICTE SPONSORED TWO DAY [9th & 10th July 2025] WORKSHOP ON “Exploring the Contribution of Human Societies and Environment For Sustainable Future” | DPG Degree College</title>
    <meta name="description"
        content="AICTE sponsored two day workshop on 9th and 10th July 2025 at DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/information-corner.css">
@endsection

@section('body')
    @php
        $pdf = 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/07/WORKSHOP-9TH-AND-10TH-JULY-2025.pdf';
        $photos = [
            'https://www.dpgdegreecollege.com/wp-content/uploads/2025/07/aicte6.jpg',
            'https://www.dpgdegreecollege.com/wp-content/uploads/2025/07/aicte7.jpg',
            'https://www.dpgdegreecollege.com/wp-content/uploads/2025/07/aicte1.jpg',
            'https://www.dpgdegreecollege.com/wp-content/uploads/2025/07/aicte2.jpg',
            'https://www.dpgdegreecollege.com/wp-content/uploads/2025/07/aicte3.jpg',
            'https://www.dpgdegreecollege.com/wp-content/uploads/2025/07/aicte4.jpg',
            'https://www.dpgdegreecollege.com/wp-content/uploads/2025/07/aicte5.jpg',
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="AICTE SPONSORED TWO DAY [9th & 10th July 2025] WORKSHOP ON “Exploring the Contribution of Human Societies and Environment For Sustainable Future”" 
       pagedesc="AICTE sponsored two day workshop on 9th and 10th July 2025 at DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-people-group" aria-hidden="true"></i></span>
                                <h3>AICTE SPONSORED TWO DAY [9th & 10th July 2025] WORKSHOP ON “Exploring the Contribution of Human Societies and Environment For Sustainable Future”</h3>
                            </div>

                            <ul class="vac-years inf-list">
                                <li>
                                    <a href="{{ $pdf }}" target="_blank" rel="noopener">
                                        <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                                        <span>Workshop 9th and 10th July 2025</span>
                                        <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                    </a>
                                </li>
                            </ul>

                            <div class="inf-photos inf-photos--stack">
                                @foreach ($photos as $photo)
                                    <img src="{{ $photo }}" alt="AICTE sponsored workshop 9th and 10th July 2025" loading="lazy">
                                @endforeach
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