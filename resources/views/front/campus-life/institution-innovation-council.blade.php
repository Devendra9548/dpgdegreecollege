@extends('templates.front.main')
@section('metainfo')
    <title>Institution Innovation Council (IIC) | DPG Degree College</title>
    <meta name="description"
        content="Institution Innovation Council (IIC) activities at DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/campus-life.css">
@endsection

@section('body')
    @php
        $paragraphs = [
            'The aim of IIC is to nurture the spirit of innovation and entrepreneurship among students and faculty of DPG Degree College by providing a structured framework to ideate, develop, and implement innovative solutions for real-world challenges.',
        ];

        $docs = [
            ['name' => 'Debate Competition on World Creativity and Innovation Day', 'url' => '/assets/front/files/Campus-Life/Institution-Innovation-Council/Debate-competition-on-_World-creativity-and-Innovation-day_.pdf'],
            ['name' => 'Expert talk on Raising capital and Managing Finance for Startups', 'url' => '/assets/front/files/Campus-Life/Institution-Innovation-Council/Expert-talk-on-_Raising-capital-and-Managing-Finance-for-Startups_.pdf'],
            ['name' => 'Exposure Visit NSIC Incubation Unit, Okhla, New Delhi', 'url' => '/assets/front/files/Campus-Life/Institution-Innovation-Council/Exposure-Visit-NSIC-Incubation-Unit-Okhla-New-Delhi.pdf'],
            ['name' => 'Industrial Visit Organized for students by Department of Computer Science', 'url' => '/assets/front/files/Campus-Life/Institution-Innovation-Council/Industrial-Visit-Organized-for-students-by-Department-of-Computer-Science.pdf'],
            ['name' => 'Industrial Visit Organized for students by Department of Management', 'url' => '/assets/front/files/Campus-Life/Institution-Innovation-Council/Industrial-Visit-Organized-for-students-by-Department-of-Management.pdf'],
            ['name' => 'MIC Driven Activities', 'url' => '/assets/front/files/Campus-Life/Institution-Innovation-Council/MIC-DRIVEN-ACTIVITIES.pdf'],
            ['name' => 'National Technology Day celebration. Students showcasing their technical Ideas & projects', 'url' => '/assets/front/files/Campus-Life/Institution-Innovation-Council/National-Technology-Day-celebration.-Students-showcasing-their-technical-ideas-projects.pdf'],
            ['name' => 'Session on How to Plan for Start-up and Legal and Ethical Steps', 'url' => '/assets/front/files/Campus-Life/Institution-Innovation-Council/Session-on-_How-to-Plan-for-Start-up-and-Legal-and-Ethical-Steps_.pdf'],
            ['name' => 'Session on Business Model Canvas', 'url' => '/assets/front/files/Campus-Life/Institution-Innovation-Council/Session-on-Business-Model-Canvas.pdf'],
            ['name' => 'Technical Fest TECHFEST 2025 Sustechnovation', 'url' => '/assets/front/files/Campus-Life/Institution-Innovation-Council/Technical-Fest-_TECHFEST-2025-SUSTECHNOVATION.pdf'],
        ];

        $sidebar = [
            ['route' => 'CampusAchievements', 'label' => 'Achievements'],
            ['route' => 'NssActivity', 'label' => 'NSS Activity'],
            ['route' => 'Hostels', 'label' => 'Hostels'],
            ['route' => 'CanteenCafetaria', 'label' => 'Canteen & Cafetaria'],
            ['route' => 'DifferentlyAbledFacilities', 'label' => 'Facilities for the differently Abled Persons'],
            ['route' => 'CampusSports', 'label' => 'Sports'],
            ['route' => 'CampusMedicalFacility', 'label' => 'Medical Facility'],
            ['route' => 'EqualOpportunityCell', 'label' => 'Equal Opportunity Cell'],
            ['route' => 'TrainingPlacementCell', 'label' => 'Training and Placement Cell'],
            ['route' => 'AntiRaggingCommittee', 'label' => 'Anti- Ragging Committee'],
            ['route' => 'InternalComplaintCommittee', 'label' => 'Internal Complaint Committee'],
            ['route' => 'StudentGrievanceRedressalCell', 'label' => 'Student Grievance Redressal Cell'],
            ['route' => 'InstitutionInnovationCouncil', 'label' => 'Institution Innovation Council (IIC)'],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page cmp-page">
    <x-mainbanner 
       pagename="Institution Innovation Council (IIC)" 
       pagedesc="Institution Innovation Council (IIC) activities at DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-lightbulb" aria-hidden="true"></i></span>
                                <h3>Institution Innovation Council (IIC)</h3>
                                <em>10</em>
                            </div>

                            <h4 class="cmp-sub">Institution Innovation Council (IIC)</h4>
                            <div class="cmp-text">
                                @foreach ($paragraphs as $paragraph)
                                    <p>{{ $paragraph }}</p>
                                @endforeach
                            </div>
                            <h4 class="cmp-sub">IIC Activities</h4>
                            <ul class="vac-years cmp-list">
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
                            <h2 class="co-side__title">Campus Life</h2>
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