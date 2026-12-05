@extends('templates.front.main')
@section('metainfo')
    <title>ITEP | DPG Degree College</title>
    <meta name="description"
        content="Integrated Teacher Education Programme (ITEP) at DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/information-corner.css">
@endsection

@section('body')
    @php
        $docs = [
            ['name' => 'Courses Details', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/08/Course-details.pdf'],
            ['name' => 'Faculty Profiles', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/08/faculty-profiles.pdf'],
            ['name' => 'Facilities & Infrastructure', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/08/3.facilities-and-infrastructure.pdf'],
            ['name' => 'Library & Academic Resources', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/08/Library-Books.pdf'],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="ITEP" 
       pagedesc="Integrated Teacher Education Programme (ITEP) at DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-chalkboard-user" aria-hidden="true"></i></span>
                                <h3>ITEP</h3>
                            </div>

                            <div class="inf-text">
                                <h4 class="inf-sub">Integrated Teacher Education Programme (ITEP)</h4>
                                <p>The Integrated Teacher Education Programme (ITEP) is a four-year, dual-major undergraduate degree that integrates subject knowledge with pedagogy and practical training. Aligned with the National Education Policy (NEP) 2020, the course includes academic study, internships, and school-based experiences to prepare graduates for the teaching profession at the primary and secondary levels.</p>
                                <h4 class="inf-sub">Academic Programmes and Campus Resources</h4>
                            </div>

                            <ul class="vac-years inf-list">
                                @foreach ($docs as $doc)
                                    <li>
                                        <a href="{{ $doc['url'] }}" target="_blank" rel="noopener">
                                            <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                                            <span>{{ $doc['name'] }}</span>
                                            <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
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