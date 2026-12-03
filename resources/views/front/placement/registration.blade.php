@extends('templates.front.main')
@section('metainfo')
    <title>Registration | DPG Degree College</title>
    <meta name="description"
        content="Register with the Placement Cell of DPG Degree College to get placement and internship updates.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/placement.css">
@endsection

@section('body')
    @php
        $formUrl = 'https://docs.google.com/forms/d/e/1FAIpQLSegAQ8MkoqxAVyno2k0IogOMMf6pJiLU7RlEQIPjfDf2k8g4w/viewform?vc=0&c=0&w=1&flr=0';

        $steps = [
            [
                'title' => 'Open the registration form',
                'text' => 'Click the Register Now button to open the placement registration form.',
            ],
            [
                'title' => 'Fill in your details',
                'text' => 'Enter your details carefully and submit the form.',
            ],
            [
                'title' => 'Stay updated',
                'text' => 'Registered students get updates for placement and internship drives and can participate in them.',
            ],
        ];

        $sidebar = [
            ['route' => 'PlacementDetails', 'label' => 'Placement Details'],
            ['route' => 'PlacementOverview', 'label' => 'Overview'],
            ['route' => 'PlacementMembers', 'label' => 'Members'],
            ['route' => 'PlacementRegistration', 'label' => 'Registration'],
            ['route' => 'SkillEnhancementActivities', 'label' => 'Skill Enhancement Activities'],
            ['route' => 'OurRecruiters', 'label' => 'Our Recruiters'],
            ['route' => 'WorkshopsAndTraining', 'label' => 'Workshops and Training'],
            ['route' => 'PlacementActivities', 'label' => 'Placement Activities'],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page plc-page">
    <x-mainbanner 
       pagename="Registration" 
       pagedesc="Register with the Placement Cell of DPG Degree College to get placement and internship updates." 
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
                                <span class="ico"><i class="fa-solid fa-user-plus" aria-hidden="true"></i></span>
                                <h3>Placement Registration</h3>
                            </div>

                            <p class="plc-lead">Students can register themselves at the placement portal of the college to get updates for the placement and
                                internship drives and to participate in them.</p>

                            <ol class="plc-steps">
                                @foreach ($steps as $step)
                                    <li>
                                        <span class="plc-step">{{ $loop->iteration }}</span>
                                        <div>
                                            <h4>{{ $step['title'] }}</h4>
                                            <p>{{ $step['text'] }}</p>
                                        </div>
                                    </li>
                                @endforeach
                            </ol>

                            <a class="plc-btn" href="{{ $formUrl }}" target="_blank" rel="noopener">
                                <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                <span>Register Now</span>
                            </a>
                        </div>

                    </div>

                    <div class="col-lg-3">
                        <aside class="co-side">
                            <h2 class="co-side__title">Placement</h2>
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