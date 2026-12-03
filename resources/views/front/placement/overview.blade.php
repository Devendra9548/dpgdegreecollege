@extends('templates.front.main')
@section('metainfo')
    <title>Overview | DPG Degree College</title>
    <meta name="description"
        content="Overview of the Training and Placement Cell of DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/placement.css">
@endsection

@section('body')
    @php
        $paragraphs = [
            'The Placement Cell of DPG Degree College plays a vital role in ensuring a smooth and efficient placement process. It co-ordinates all the efforts and activities directed towards ensuring utmost satisfaction to the needy students for their placement drive. The cell also works to provide internships and employment opportunities to its students.',
            'The main objective of the Placement Cell is to ensure that our students are well prepared to face the challenges of the professional environment. The intention is to bridge the gap between the rigorous competition in the industry and the talent available in the college.',
            'The cell also offers training programmes to students like skill development workshops, seminars, talks, mock interviews and group discussions that give students spacious insight into the prevailing scenario in the current job market. Students can register themselves at the placement portal of the college in order to get updates for the placement and internship drives and to participate in them.',
            'The Placement Cell conducts a survey round the year to analyse the interests and opinions of students regarding placements and internship opportunities, and plans the activities accordingly.',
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
       pagename="Overview" 
       pagedesc="Overview of the Training and Placement Cell of DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-eye" aria-hidden="true"></i></span>
                                <h3>Overview</h3>
                            </div>

                            <div class="plc-text">
                                @foreach ($paragraphs as $paragraph)
                                    <p>{{ $paragraph }}</p>
                                @endforeach
                            </div>

                            <a class="plc-btn" href="{{ route('PlacementRegistration') }}">
                                <i class="fa-solid fa-user-plus" aria-hidden="true"></i>
                                <span>Register for Placement</span>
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