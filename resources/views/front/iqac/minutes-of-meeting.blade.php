@extends('templates.front.main')
@section('metainfo')
    <title>Minutes of Meeting | DPG Degree College</title>
    <meta name="description"
        content="IQAC minutes of meeting of DPG Degree College, Gurugram.">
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
            ['name' => 'IQAC 1st meeting minutes', 'url' => 'https://www.dpgdegreecollege.com/downloads/iqac-mom-1.pdf'],
            ['name' => 'IQAC 2nd meeting minutes', 'url' => 'https://www.dpgdegreecollege.com/downloads/iqac-mom-2.pdf'],
            ['name' => 'IQAC 3rd meeting minutes', 'url' => 'https://www.dpgdegreecollege.com/downloads/iqac-mom-3.pdf'],
            ['name' => 'IQAC 4th meeting minutes', 'url' => 'https://www.dpgdegreecollege.com/downloads/iqac-mom-4.pdf'],
            ['name' => 'IQAC 5th meeting minutes', 'url' => 'https://www.dpgdegreecollege.com/downloads/iqac-mom-5.pdf'],
            ['name' => 'IQAC 6th meeting minutes', 'url' => 'https://www.dpgdegreecollege.com/downloads/iqac-mom-6.pdf'],
            ['name' => 'IQAC 7th meeting minutes', 'url' => 'https://www.dpgdegreecollege.com/downloads/iqac-mom-7.pdf'],
            ['name' => 'IQAC 8th meeting minutes', 'url' => 'https://www.dpgdegreecollege.com/downloads/iqac-mom-8.pdf'],
            ['name' => 'IQAC 9th meeting minutes', 'url' => 'https://www.dpgdegreecollege.com/downloads/iqac-mom-9.pdf'],
            ['name' => 'IQAC 10th meeting minutes', 'url' => 'https://www.dpgdegreecollege.com/downloads/iqac-mom-10.pdf'],
            ['name' => 'IQAC 11th meeting minutes', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2024/02/IQAC-MOM-11th-meeting.pdf'],
            ['name' => 'IQAC 12th meeting minutes', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2024/02/IQAC-MOM-12-th-Meeting.pdf'],
            ['name' => 'IQAC 13th meeting minutes', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2024/02/IQAC-MOM-13-th-Meeting.pdf'],
            ['name' => 'IQAC 14th meeting minutes', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/02/14-mom.pdf'],
            ['name' => 'IQAC 15th meeting minutes', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/02/15-mom-1.pdf'],
            ['name' => 'IQAC 16th meeting minutes', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/02/16-mom-1.pdf'],
            ['name' => 'IQAC 17th meeting minutes', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/02/17-mom.pdf'],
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
       pagename="Minutes of Meeting" 
       pagedesc="IQAC minutes of meeting of DPG Degree College, Gurugram." 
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
                                <h3>Minutes of Meeting</h3>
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