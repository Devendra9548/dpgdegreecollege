@extends('templates.front.main')
@section('metainfo')
    <title>AICTE Link for LOA and EOA | DPG Degree College</title>
    <meta name="description"
        content="AICTE LOA and EOA reports of DPG Degree College, Gurugram.">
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
            ['name' => 'Degree EOA Report 2025-26', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2026/01/DPG-Degree-College-EOA-Report-2025-26.pdf'],
            ['name' => 'Degree EOA REPORT 2024-2025', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/01/Degree-EOA-REPORT-2024-2025.pdf'],
            ['name' => 'EOA Report 2022-2023', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/01/EOA-Report-22-23.pdf'],
            ['name' => 'EOA REPORT 2023-2024', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/01/EOA-REPORT-2023-24.pdf'],
            ['name' => 'LOA Report 2021-2022', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/01/LOA-Report-21-22.pdf'],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="AICTE Link for LOA and EOA" 
       pagedesc="AICTE LOA and EOA reports of DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-file-shield" aria-hidden="true"></i></span>
                                <h3>AICTE Link for LOA and EOA</h3>
                                <em>{{ count($docs) }}</em>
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