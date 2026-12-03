@extends('templates.front.main')
@section('metainfo')
    <title>Best Practices | DPG Degree College</title>
    <meta name="description"
        content="Best practices of DPG Degree College, Gurugram.">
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
            ['name' => 'Best practices (2023-24)', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/01/best-practices-2023-24-pdf.pdf'],
            ['name' => 'Distintiveness (2023-24)', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/01/Distintiveness-2023-24-pdf.pdf'],
            ['name' => '7.2.1 Best practices (2022-23)', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2024/02/best-practices-pdf.pdf'],
            ['name' => '7.2.1 Best Practices', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/06/7.2.1_best_practices.pdf'],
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
       pagename="Best Practices" 
       pagedesc="Best practices of DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-award" aria-hidden="true"></i></span>
                                <h3>Best Practices</h3>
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