@extends('templates.front.main')
@section('metainfo')
    <title>Achievements | DPG Degree College</title>
    <meta name="description"
        content="Achievements and recognitions of DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/campus-life.css">
@endsection

@section('body')
    @php
        $cards = [
            ['icon' => 'fa-award', 'title' => 'NAAC Accredited', 'text' => 'Accredited with Grade \'A\' by NAAC.'],
            ['icon' => 'fa-landmark', 'title' => 'UGC Recognised', 'text' => 'Recognised under Section 2(f) of the UGC Act and approved by UGC.'],
            ['icon' => 'fa-building-columns', 'title' => 'Autonomous College', 'text' => 'An autonomous college approved by AICTE and NCTE, affiliated to MDU, Rohtak.'],
            ['icon' => 'fa-chart-column', 'title' => 'NIRF Participation', 'text' => 'Institutional data is submitted to NIRF and made public.'],
        ];
        $paragraphs = [
            'DPG Degree College takes pride in the milestones achieved through the efforts of its students, faculty and staff. The recognitions below reflect the college\'s commitment to quality education and all-round development.',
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
       pagename="Achievements" 
       pagedesc="Achievements and recognitions of DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-trophy" aria-hidden="true"></i></span>
                                <h3>Achievements</h3>
                            </div>

                            <div class="cmp-text">
                                @foreach ($paragraphs as $paragraph)
                                    <p>{{ $paragraph }}</p>
                                @endforeach
                            </div>

                            <div class="cmp-cards">
                                @foreach ($cards as $card)
                                    <div class="cmp-card">
                                        <span class="cmp-card__ico"><i class="fa-solid {{ $card['icon'] }}" aria-hidden="true"></i></span>
                                        <h4>{{ $card['title'] }}</h4>
                                        <p>{{ $card['text'] }}</p>
                                    </div>
                                @endforeach
                            </div>

                            <div class="cmp-actions">
                                <a class="cmp-btn" href="{{ route('NssActivity') }}">
                                    <i class="fa-solid fa-hands-holding-circle" aria-hidden="true"></i>
                                    <span>NSS Activity</span>
                                </a>
                                <a class="cmp-btn cmp-btn--ghost" href="{{ route('InstitutionInnovationCouncil') }}">
                                    <i class="fa-solid fa-lightbulb" aria-hidden="true"></i>
                                    <span>Institution Innovation Council</span>
                                </a>
                                <a class="cmp-btn cmp-btn--ghost" href="{{ route('PlacementDetails') }}">
                                    <i class="fa-solid fa-briefcase" aria-hidden="true"></i>
                                    <span>Placement</span>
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