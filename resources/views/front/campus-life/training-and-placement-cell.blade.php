@extends('templates.front.main')
@section('metainfo')
    <title>Training and Placement Cell | DPG Degree College</title>
    <meta name="description"
        content="Training and Placement Cell of DPG Degree College, Gurugram.">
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
            'The Placement Cell of DPG Degree College plays a vital role in ensuring a smooth and efficient placement process. It co-ordinates all the efforts and activities directed towards ensuring utmost satisfaction to the needy students for their placement drive. The cell also works to provide internships and employment opportunities to its students.',
            'The main objective of the Placement Cell is to ensure that our students are well prepared to face the challenges of the professional environment. The intention is to bridge the gap between the rigorous competition in the industry and the talent available in the college.',
            'The cell also offers training programmes to students like skill development workshops, seminars, talks, mock interviews and group discussions that give students spacious insight into the prevailing scenario in the current job market.',
        ];

        $links = [
            ['route' => 'PlacementDetails', 'label' => 'Placement Details', 'icon' => 'fa-briefcase'],
            ['route' => 'PlacementOverview', 'label' => 'Overview', 'icon' => 'fa-eye'],
            ['route' => 'OurRecruiters', 'label' => 'Our Recruiters', 'icon' => 'fa-building'],
            ['route' => 'WorkshopsAndTraining', 'label' => 'Workshops and Training', 'icon' => 'fa-chalkboard-user'],
            ['route' => 'PlacementRegistration', 'label' => 'Registration', 'icon' => 'fa-user-plus'],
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
       pagename="Training and Placement Cell" 
       pagedesc="Training and Placement Cell of DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-user-tie" aria-hidden="true"></i></span>
                                <h3>Training and Placement Cell</h3>
                            </div>

                            <div class="cmp-text">
                                @foreach ($paragraphs as $paragraph)
                                    <p>{{ $paragraph }}</p>
                                @endforeach
                            </div>

                            <div class="cmp-actions">
                                @foreach ($links as $link)
                                    <a class="cmp-btn {{ $loop->first ? '' : 'cmp-btn--ghost' }}" href="{{ route($link['route']) }}">
                                        <i class="fa-solid {{ $link['icon'] }}" aria-hidden="true"></i>
                                        <span>{{ $link['label'] }}</span>
                                    </a>
                                @endforeach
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