@extends('templates.front.main')
@section('metainfo')
    <title>Placement Details | DPG Degree College</title>
    <meta name="description"
        content="Placement record, salary details and recruiters of DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/placement.css">
@endsection

@section('body')
    @php
        $summary = [
            [
                'value' => '216',
                'label' => 'Students placed 2017-2022',
            ],
            [
                'value' => '83',
                'label' => 'Students placed 2022-23',
            ],
            [
                'value' => '68',
                'label' => 'Selected for higher studies 2022-23',
            ],
            [
                'value' => 'In process',
                'label' => 'Selected for higher studies 2023-24',
            ],
        ];

        $years = [
            [
                'title' => '2023-2024 (till 30.5.2024)',
                'degree' => 'B.Sc., B.Com, B.A, B.C.A, B.B.A, M.Sc., M.Com, M.A., M.B.A, M.C.A',
                'stats' => [
                    'Students Registered' => '200',
                    'Companies Visited' => '40+',
                    'Students Placed' => '60',
                    'Minimum Salary' => '20,000 Per Month',
                    'Maximum Salary' => '70,000 Per Month',
                    'Minimum Salary (International, if applicable)' => '64,000',
                    'Maximum Salary (International, if applicable)' => 'N/A',
                ],
                'recruiters' => [
                    'Convergys',
                    'Just Dial',
                    'ICICI',
                    'Tech Mahindra',
                    'Genpact',
                    'Reliance Jio',
                    'Capgemini',
                    'Mahadev Properties',
                    'Avantha Technology',
                    'Fingaro',
                    'Cog Culture',
                    'Krishna Maruti Ltd.',
                    'Forza Medi India Pvt Ltd.',
                    'Ashok Leyland',
                    'Tata Consultancy Services',
                    'Motilal Oswal Pvt Ltd.',
                    'Pasco Automobile',
                    'Talent Labs Pvt. Ltd.',
                    'Edukon Digital',
                    '3T Industries Pvt Ltd.',
                ],
            ],
            [
                'title' => '2023-2024',
                'degree' => 'B.Sc., B.Com, B.A, B.C.A, B.B.A, M.Sc., M.Com, M.A., M.B.A, M.C.A',
                'stats' => [
                    'Students Registered' => '200',
                    'Companies Visited' => '40+',
                    'Students Placed' => '55',
                    'Minimum Salary' => '20,000',
                    'Maximum Salary' => '70,000',
                    'Minimum Salary (International, if applicable)' => '64,000',
                    'Maximum Salary (International, if applicable)' => 'N/A',
                ],
                'recruiters' => [
                    'Convergys',
                    'Just Dial',
                    'ICICI',
                    'Tech Mahindra',
                    'Genpact',
                    'Reliance Jio',
                    'Capgemini',
                    'Mahadev Properties',
                    'Avantha Technology',
                    'Fingaro',
                    'Cog Culture',
                    'Krishna Maruti Ltd.',
                    'Forza Medi India Pvt Ltd.',
                    'Ashok Leyland',
                    'Tata Consultancy Services',
                    'Motilal Oswal Pvt Ltd.',
                    'Pasco Automobile',
                    'Talent Labs Pvt. Ltd.',
                    'Edukon Digital',
                    '3T Industries Pvt Ltd.',
                ],
            ],
            [
                'title' => '2019-2020',
                'degree' => 'B.Sc, B.Com, B.A., M.Sc, M.Com, M.A.',
                'stats' => [
                    'Students Registered' => '100',
                    'Companies Visited' => '20+',
                    'Students Placed' => '45',
                    'Minimum Salary' => '15,000',
                    'Maximum Salary' => '64,000',
                    'Minimum Salary (International, if applicable)' => '64,000',
                    'Maximum Salary (International, if applicable)' => 'N/A',
                ],
                'recruiters' => [
                    'Convergys',
                    'Just Dial',
                    'ICICI',
                    'Tech Mahindra',
                    'Genpact',
                    'Reliance Jio',
                    'Capgemini',
                    'Mahadev Properties',
                    'Avantha Technology',
                    'Fingaro',
                ],
            ],
        ];

        $training = [
            'The college also provides soft skills and communication training and aptitude training to its students from the experts.',
            'The college provides industrial training, onsite visits and internship programmes.',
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
       pagename="Placement Details" 
       pagedesc="Placement record, salary details and recruiters of DPG Degree College, Gurugram." 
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

                        <div class="plc-hero">
                            <ul class="plc-stats">
                                @foreach ($summary as $item)
                                    <li>
                                        <strong>{{ $item['value'] }}</strong>
                                        <span>{{ $item['label'] }}</span>
                                    </li>
                                @endforeach
                            </ul>
                            <figure>
                                <img src="{{ asset('assets/front/imgs/placement/placement-details.jpg') }}"
                                    alt="Students attending a placement session at DPG Degree College" loading="lazy">
                            </figure>
                        </div>

                        @foreach ($years as $year)
                            <div class="vac-block">
                                <div class="vac-block__head">
                                    <span class="ico"><i class="fa-solid fa-briefcase" aria-hidden="true"></i></span>
                                    <h3>Placement Year – {{ $year['title'] }}</h3>
                                </div>

                                <p class="plc-degree"><strong>Degree –</strong> {{ $year['degree'] }}</p>

                                <ul class="plc-stats plc-stats--sm">
                                    @foreach ($year['stats'] as $label => $value)
                                        <li>
                                            <strong>{{ $value }}</strong>
                                            <span>{{ $label }}</span>
                                        </li>
                                    @endforeach
                                </ul>

                                <h4 class="plc-sub">Recruiters List</h4>
                                <ul class="plc-chips">
                                    @foreach ($year['recruiters'] as $recruiter)
                                        <li>{{ $recruiter }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach

                        <div class="vac-block">
                            <div class="vac-block__head">
                                <span class="ico"><i class="fa-solid fa-person-chalkboard" aria-hidden="true"></i></span>
                                <h3>Training</h3>
                            </div>

                            <ul class="plc-list">
                                @foreach ($training as $line)
                                    <li>
                                        <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                                        <span>{{ $line }}</span>
                                    </li>
                                @endforeach
                            </ul>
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