@extends('templates.front.main')
@section('metainfo')
    <title>Action Taken Report | DPG Degree College</title>
    <meta name="description"
        content="IQAC action taken reports of DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/iqac.css">
@endsection

@section('body')
    @php
        $docs = [
            ['name' => 'IQAC Action taken report 1', 'url' => 'https://www.dpgdegreecollege.com/downloads/IQAC_ATR_1.pdf'],
            ['name' => 'IQAC Action taken report 2', 'url' => 'https://www.dpgdegreecollege.com/downloads/IQAC_ATR_2.pdf'],
            ['name' => 'IQAC Action taken report 3', 'url' => 'https://www.dpgdegreecollege.com/downloads/IQAC_ATR_3.pdf'],
            ['name' => 'IQAC Action taken report 4', 'url' => 'https://www.dpgdegreecollege.com/downloads/IQAC_ATR_4.pdf'],
            ['name' => 'IQAC Action taken report 5', 'url' => 'https://www.dpgdegreecollege.com/downloads/IQAC_ATR_5.pdf'],
            ['name' => 'IQAC Action taken report 6', 'url' => 'https://www.dpgdegreecollege.com/downloads/IQAC_ATR_6.pdf'],
            ['name' => 'IQAC Action taken report 7', 'url' => 'https://www.dpgdegreecollege.com/downloads/IQAC_ATR_7.pdf'],
            ['name' => 'IQAC Action taken report 8', 'url' => 'https://www.dpgdegreecollege.com/downloads/IQAC_ATR_8.pdf'],
            ['name' => 'IQAC Action taken report 9', 'url' => 'https://www.dpgdegreecollege.com/downloads/IQAC_ATR_9.pdf'],
            ['name' => 'IQAC Action taken report 10', 'url' => 'https://www.dpgdegreecollege.com/downloads/IQAC_ATR_10.pdf'],
            ['name' => 'IQAC Action taken report 11', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2024/02/IQAC-ATR-11th.pdf'],
            ['name' => 'IQAC Action taken report 12', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2024/02/IQAC-ATR-12th.pdf'],
            ['name' => 'IQAC Action taken report 13', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2024/02/IQAC-ATR-13th.pdf'],
            ['name' => 'IQAC Action taken report 14', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2024/02/IQAC-ATR-14th.pdf'],
        ];

        $sidebar = [
            ['route' => 'IqacAbout', 'label' => 'About'],
            ['route' => 'IqacVisionMission', 'label' => 'Vision and Mission'],
            ['route' => 'IqacMembers', 'label' => 'IQAC Members'],
            ['route' => 'IqacQualityInitiatives', 'label' => 'Quality Initiatives/Activities'],
            ['route' => 'IqacBestPractices', 'label' => 'Best Practices'],
            ['route' => 'IqacPolicy', 'label' => 'Policy'],
            ['route' => 'IqacCodeOfConduct', 'label' => 'Code of Conduct'],
            ['route' => 'IqacCircular', 'label' => 'Circular'],
            ['route' => 'IqacMinutesOfMeeting', 'label' => 'Minutes of Meeting'],
            ['route' => 'IqacActionTakenReport', 'label' => 'Action Taken Report'],
            ['route' => 'IqacAnnualReport', 'label' => 'Annual Report'],
            ['route' => 'IqacInstitutionalDistinctiveness', 'label' => 'Institutional Distinctiveness'],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page iqc-page">
    <x-mainbanner 
       pagename="Action Taken Report" 
       pagedesc="IQAC action taken reports of DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-list-check" aria-hidden="true"></i></span>
                                <h3>Action Taken Report</h3>
                                <em>{{ count($docs) }}</em>
                            </div>

                            <ul class="vac-years iqc-list">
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
                        <aside class="co-side">
                            <h2 class="co-side__title">IQAC</h2>
                            <ul class="co-side__list">
                                @foreach ($sidebar as $item)
                                    <li>
                                        <a href="{{ route($item['route']) }}"
                                            class="{{ request()->routeIs($item['route']) ? 'active' : '' }}">
                                            <i class="fa-solid fa-angles-right" aria-hidden="true"></i>
                                            <span>{{ $item['label'] }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </aside>
                    </div>

                </div>
            </div>
        </section>

    </main>

@endsection