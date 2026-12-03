@extends('templates.front.main')
@section('metainfo')
    <title>Skill Enhancement Activities | DPG Degree College</title>
    <meta name="description"
        content="Capacity building and skills enhancement programmes conducted at DPG Degree College.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/placement.css">
@endsection

@section('body')
    @php
        $note = '5.1.3 Capacity building and skills enhancement initiatives taken by the institution include the following: 1. Soft skills, 2. Language and communication skills, 3. Life skills (Yoga, physical fitness, health and hygiene), 4. ICT/computing skills';

        $headings = [
            'S.No.',
            'Name of the Capability Enhancement Programme',
            'Date of Implementation',
            'Students Enrolled',
            'Agencies / Consultants Involved',
        ];

        $tables = [
            [
                [
                    'A seminar in association with Gillette Guard “Kar Lo Safalta Muthi Me” on 19th October 2022, of Personality development and grooming',
                    '19-10-2022',
                    '50',
                    'DPG Degree College in collaboration with Dainik Jagran',
                ],
                [
                    'Soft Skill training by E-Karma (Graphic designing, Digital marketing, AI image annotation, wordpress, website design and developer)',
                    '13-04-2023',
                    '30',
                    'DPG Degree College through E-Karma',
                ],
                ['Language Lab : The Art of speaking English', '17-04-2023', '97', 'DPG Degree College'],
                [
                    'International Yoga Day',
                    '11-06-2023 – 21-06-2023',
                    '35',
                    'Deshwal Waste Management, Center For Sight Hospital and DPG Degree College',
                ],
                ['Yoga Fitness Camp', '27-Nov-2022 to 29 Nov 2022', '35', 'DPG Degree College'],
                [
                    'Technical Seminar on CCNA',
                    '12-Oct-23',
                    '53',
                    'Corporate Trainer from Jerking Cyber City Gurgaon Learning centre',
                ],
                [
                    'Technical Seminar on Digital Marketing & Web Technology',
                    '18-Oct-22',
                    '46',
                    'Corporate Trainer from Webs Jyoti & Developing Centre',
                ],
                ['Seminar on Animation & VFX', '4-Nov-22', '47', 'Corporate Trainer from MAAC Institute'],
                [
                    'Technical Seminar on C & Java Language',
                    '16-Nov-22',
                    '59',
                    'Corporate Trainer from Sofcon Training & Development center',
                ],
            ],
            [
                ['HOW TO ACE IN RESUME /CV', '10.04.2023', '50', 'DPG Degree College'],
                [
                    'Present to succeed: Mastering presentation skill for career growth on 09.11.2023',
                    '09.11.2023',
                    '20',
                    'DPG Degree College',
                ],
                ['Vocabulary Test Activity', '18.04.2024', '24', 'DPG Degree College'],
                ['“Pronunciation Practice Activity”', '21.03.2024', '24', 'DPG Degree College'],
                ['International Yoga Day', '21.06.2023', '100', 'Municipal Corporation of Gurugram, DPG Degree College'],
                ['3 Days Yoga Camp', '2023', '50', 'Yoga & Fitness Committee, DPG Degree College'],
                ['Technical Fest INFINITY 1', '13.03.2023', '50', 'DPG Degree College, ICT Team'],
                ['Workshop on Designing Thinking and Innovation', '16.01.2024', '150', ''],
                ['Event on “CRACK THE PATTERN”', '08.11.2023', '27', 'DPG Degree College & bits and BYTES CLUB'],
                ['Guest Lecture on IBM Skill Build Development', '31.10.2023', '120', 'DPG Degree College'],
                ['Debate Competition on Social media impact', '05.04.2024', '60', 'DPG Degree College'],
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
       pagename="Skill Enhancement Activities" 
       pagedesc="Capacity building and skills enhancement programmes conducted at DPG Degree College." 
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
                                <span class="ico"><i class="fa-solid fa-chart-simple" aria-hidden="true"></i></span>
                                <h3>Skill Enhancement Activities</h3>
                            </div>

                            <p class="plc-lead">{{ $note }}</p>

                            @foreach ($tables as $rows)
                                <div class="plc-table">
                                    <table>
                                        <thead>
                                            <tr>
                                                @foreach ($headings as $heading)
                                                    <th scope="col">{{ $heading }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($rows as $row)
                                                <tr>
                                                    <td data-label="{{ $headings[0] }}">{{ $loop->iteration }}</td>
                                                    <td data-label="{{ $headings[1] }}">{{ $row[0] }}</td>
                                                    <td data-label="{{ $headings[2] }}">{{ $row[1] }}</td>
                                                    <td data-label="{{ $headings[3] }}">{{ $row[2] }}</td>
                                                    <td data-label="{{ $headings[4] }}">{{ $row[3] ?: '—' }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endforeach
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