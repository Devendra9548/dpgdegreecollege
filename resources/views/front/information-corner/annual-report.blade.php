@extends('templates.front.main')
@section('metainfo')
    <title>Annual Report | DPG Degree College</title>
    <meta name="description"
        content="Alumni annual reports of DPG Degree College, Gurugram.">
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
            ['name' => 'Alumni Annual Report 2018-19', 'url' => 'https://www.dpgdegreecollege.com/downloads/alumni_annual_report_2018-19.pdf'],
            ['name' => 'Alumni Annual Report 2019-20', 'url' => 'https://www.dpgdegreecollege.com/downloads/alumni_annual_report_2019-20.pdf'],
            ['name' => 'Alumni Annual Report 2020-21', 'url' => 'https://www.dpgdegreecollege.com/downloads/alumni_annuar_report_2020-21.pdf'],
            ['name' => 'Alumni Annual Report 2021-22', 'url' => 'https://www.dpgdegreecollege.com/downloads/alumni_annuar_report_2021-22.pdf'],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="Annual Report" 
       pagedesc="Alumni annual reports of DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-file-lines" aria-hidden="true"></i></span>
                                <h3>Annual Report</h3>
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