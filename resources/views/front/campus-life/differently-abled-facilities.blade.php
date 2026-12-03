@extends('templates.front.main')
@section('metainfo')
    <title>Facilities for the differently Abled Persons | DPG Degree College</title>
    <meta name="description"
        content="Barrier-free facilities for differently abled persons at DPG Degree College, Gurugram.">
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
            'Disabled-Friendly, Barrier Free Environment:',
            'Our institute is committed to fostering an inclusive, barrier-free environment for everyone. We provide a variety of accessibility features to ensure ease and comfort for individuals with disabilities, including:',
        ];

        $features = [
            ['title' => 'Lifts', 'text' => 'easy accessibility via lifts'],
            ['title' => 'Ramps', 'text' => 'Seamless entryways and internal pathways'],
            ['title' => 'Accessible Washrooms', 'text' => 'Clearly marked and designed for convenience'],
        ];

        $closing = 'We strive to ensure that all members of our community experience a welcoming and accessible campus.';

        $images = [
            'https://www.dpgdegreecollege.com/wp-content/uploads/2025/05/Abled-Persons.jpg',
            'https://www.dpgdegreecollege.com/wp-content/uploads/2025/05/Abled-Persons1.jpg',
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
       pagename="Facilities for the differently Abled Persons" 
       pagedesc="Barrier-free facilities for differently abled persons at DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-wheelchair" aria-hidden="true"></i></span>
                                <h3>Facilities for the differently Abled Persons</h3>
                            </div>

                            <div class="cmp-text">
                                @foreach ($paragraphs as $paragraph)
                                    <p>{{ $paragraph }}</p>
                                @endforeach
                            </div>

                            <ul class="cmp-points">
                                @foreach ($features as $feature)
                                    <li>
                                        <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                                        <span><strong>{{ $feature['title'] }}</strong>: {{ $feature['text'] }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            <div class="cmp-text">
                                <p>{{ $closing }}</p>
                            </div>

                            <div class="cmp-gallery cmp-gallery--2">
                                @foreach ($images as $image)
                                    <figure>
                                        <img src="{{ $image }}" alt="Facilities for differently abled persons - photo {{ $loop->iteration }}" loading="lazy">
                                    </figure>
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