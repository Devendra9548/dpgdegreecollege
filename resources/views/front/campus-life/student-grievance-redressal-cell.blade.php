@extends('templates.front.main')
@section('metainfo')
    <title>Student Grievance Redressal Cell | DPG Degree College</title>
    <meta name="description"
        content="Student Grievance Redressal Cell of DPG Degree College, Gurugram.">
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
            'The Student Grievance Redressal Cell addresses the grievances of students, teachers and non-teaching staff. The Cell is chaired by the Principal, with the Dean Academics as in-charge, and works through three sub-cells.',
        ];

        $objectives = [
            'To maintain a democratic campus environment.',
            'To inform students of their rights and duties.',
            'To resolve personal and academic concerns of students.',
            'To build an institution-friendly and student-friendly atmosphere.',
            'To support the growth of the institution through effective grievance handling.',
        ];

        $principles = [
            'Students should first raise issues with their class-in-charge, who reports them to the committee. Appeals to the Principal come only after the Cell\'s process has failed to resolve the matter.',
            'Parents or guardians may be informed by phone, post, letter or email.',
            'Only individual grievances are considered. Collective issues or issues of general applicability are not.',
            'The Cell may mediate between the complainant and the person complained against.',
            'The Cell meets quarterly and keeps records of its proceedings.',
        ];

        $howto = [
            'Submit the online grievance form on the college website.',
            'Approach your mentor.',
            'Use the suggestion boxes placed throughout the college.',
            'Contact the higher authorities directly, or use any other suitable method.',
        ];

        $onlineUrl = 'https://dpgdegreecollege.edugrievance.com/';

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
       pagename="Student Grievance Redressal Cell" 
       pagedesc="Student Grievance Redressal Cell of DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-comments" aria-hidden="true"></i></span>
                                <h3>Student Grievance Redressal Cell</h3>
                            </div>

                            <div class="cmp-text">
                                @foreach ($paragraphs as $paragraph)
                                    <p>{{ $paragraph }}</p>
                                @endforeach
                            </div>
                            <h4 class="cmp-sub">Objectives</h4>
                            <ul class="cmp-points">
                                @foreach ($objectives as $point)
                                    <li>
                                        <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                                        <span>{{ $point }}</span>
                                    </li>
                                @endforeach
                            </ul>                            <h4 class="cmp-sub">Key principles</h4>
                            <ul class="cmp-points">
                                @foreach ($principles as $point)
                                    <li>
                                        <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                                        <span>{{ $point }}</span>
                                    </li>
                                @endforeach
                            </ul>                            <h4 class="cmp-sub">How to lodge a complaint</h4>
                            <ul class="cmp-points">
                                @foreach ($howto as $point)
                                    <li>
                                        <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                                        <span>{{ $point }}</span>
                                    </li>
                                @endforeach
                            </ul>
                            <div class="cmp-text">
                                <p>The Cell collects complaints from the suggestion boxes and other channels every Friday, classifies them and displays the remedial actions on the notice board.</p>
                            </div>

                            <div class="cmp-actions">
                                <a class="cmp-btn" href="{{ $onlineUrl }}" target="_blank" rel="noopener">
                                    <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                    <span>Online Grievance</span>
                                </a>
                            </div>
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