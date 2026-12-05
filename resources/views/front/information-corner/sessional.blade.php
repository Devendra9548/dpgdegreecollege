@extends('templates.front.main')
@section('metainfo')
    <title>Sessional | DPG Degree College</title>
    <meta name="description"
        content="Sessional date sheets of DPG Degree College, Gurugram.">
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
            ['name' => '2022-2023', 'url' => 'https://www.dpgdegreecollege.com/downloads/sessional_date_sheet_2022-2023.pdf'],
            ['name' => '2021-2022', 'url' => 'https://www.dpgdegreecollege.com/downloads/sessional_date_sheet_2021-2022.pdf'],
            ['name' => '2020-2021', 'url' => 'https://www.dpgdegreecollege.com/downloads/sessional_date_sheet_2020-2021.pdf'],
            ['name' => '2019-2020', 'url' => 'https://www.dpgdegreecollege.com/downloads/sessional_date_sheet_2019-2020.pdf'],
            ['name' => '2018-2019', 'url' => 'https://www.dpgdegreecollege.com/downloads/sessional_date_sheet_2018-2019.pdf'],
            ['name' => '2017-2018', 'url' => 'https://www.dpgdegreecollege.com/downloads/sessional_date_sheet_2017-2018.pdf'],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="Sessional" 
       pagedesc="Sessional date sheets of DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-calendar-days" aria-hidden="true"></i></span>
                                <h3>Sessional</h3>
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