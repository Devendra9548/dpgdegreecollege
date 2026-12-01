@extends('templates.front.main')
@section('metainfo')
    <title>Scholarship Schemes | DPG Degree College</title>
    <meta name="description"
        content="Scholarship Schemes of DPG Degree College, Gurugram for class and university rank holders.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/scholarship-schemes.css">
@endsection

@section('body')
    @php
        $sections = [
            [
                'title' => 'For Class Ranking',
                'icon' => 'fa-ranking-star',
                'cards' => [
                    [
                        'level' => 'UG Courses',
                        'courses' => 'Except BAJMC & BTTM',
                        'ranks' => [
                            'First Rank (1st)' => 5000,
                            'Second Rank (2nd)' => 3000,
                            'Third Rank (3rd)' => 2000,
                        ],
                    ],
                    [
                        'level' => 'UG Courses',
                        'courses' => 'BAJMC & BTTM',
                        'ranks' => [
                            'First Rank (1st)' => 5000,
                        ],
                    ],
                    [
                        'level' => 'PG Courses',
                        'courses' => 'Excluding APGDCA/M.Lib/M.Sc Biochemistry',
                        'ranks' => [
                            'First Rank (1st)' => 5000,
                            'Second Rank (2nd)' => 3000,
                        ],
                    ],
                    [
                        'level' => 'PG Courses',
                        'courses' => 'APGDCA/M.Lib/M.Sc Biochemistry',
                        'ranks' => [
                            'First Rank (1st)' => 5000,
                        ],
                    ],
                ],
            ],
            [
                'title' => 'For University Ranking',
                'icon' => 'fa-building-columns',
                'cards' => [
                    [
                        'level' => 'UG Courses',
                        'courses' => 'Except BAJMC & BTTM',
                        'ranks' => [
                            'Ranking 1st to 10th' => 10000,
                            'Ranking 11th to 20th' => 8000,
                            'Ranking 21st to 30th' => 5000,
                        ],
                    ],
                    [
                        'level' => 'UG Courses',
                        'courses' => 'BAJMC & BTTM',
                        'ranks' => [
                            'Ranking 1st' => 10000,
                            'Ranking 2nd' => 8000,
                            'Ranking 3rd' => 5000,
                        ],
                    ],
                    [
                        'level' => 'PG Courses',
                        'courses' => 'English, Political Science, History, Commerce & MBA',
                        'ranks' => [
                            'Ranking 1st to 10th' => 10000,
                            'Ranking 11th to 20th' => 8000,
                            'Ranking 21st to 30th' => 5000,
                        ],
                    ],
                    [
                        'level' => 'PG Courses',
                        'courses' => 'MCA & M.Sc',
                        'ranks' => [
                            'Ranking 1st to 2nd' => 10000,
                            'Ranking 3rd to 4th' => 8000,
                            'Ranking 5th to 6th' => 5000,
                        ],
                    ],
                    [
                        'level' => 'PG Courses',
                        'courses' => 'Biochemistry, APGDCA & M.Lib',
                        'ranks' => [
                            'Ranking 1st' => 10000,
                            'Ranking 2nd' => 8000,
                            'Ranking 3rd' => 5000,
                        ],
                    ],
                ],
            ],
        ];

        $conditions = [
            'Attendance criteria (as per university guidelines 75%) must be fulfilled.',
            'There should not be any disciplinary action against the student.',
            'The student can avail only one scholarship between class and university, whichever is higher.',
            'In case of withdrawal of admission by any reason, the student has to return the scholarship amount to the college.',
            'The scholarship program is applicable to each semester.',
            'The scholarship is subject to revise as per college policy without any prior information to students.',
        ];

        $sidebar = [
            ['route' => 'ValueAddedCourses', 'label' => 'Value Added Courses'],
            ['route' => 'Departments', 'label' => 'Departments'],
            ['route' => 'AcademicCalendar', 'label' => 'Academic Calendar'],
            ['route' => 'ProgrammeCourseOutcomes', 'label' => 'Programme and Course Outcomes'],
            ['route' => 'Faculty', 'label' => 'Faculty'],
            ['route' => 'LessonPlan', 'label' => 'Lesson Plan'],
            ['route' => 'TimeTable', 'label' => 'Time Table'],
            ['route' => 'Committees', 'label' => 'Committees'],
            ['route' => 'ScholarshipSchemes', 'label' => 'Scholarship Schemes'],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page pco-page sch-page">
    <x-mainbanner 
       pagename="Scholarship Schemes" 
       pagedesc="Scholarships for meritorious students of DPG Degree College." 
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

                        <p class="sch-intro">Keeping in view the student welfare and as a part of social responsibility, DPG Degree
                            College has decided to initiate the scholarship program for meritorious students to be effective
                            from session 2015-16. The details are as follows:</p>

                        @foreach ($sections as $section)
                            <div class="vac-block">
                                <div class="vac-block__head">
                                    <span class="ico"><i class="fa-solid {{ $section['icon'] }}" aria-hidden="true"></i></span>
                                    <h3>{{ $section['title'] }}</h3>
                                </div>

                                <div class="sch-grid">
                                    @foreach ($section['cards'] as $card)
                                        <div class="sch-card">
                                            <h4>
                                                {{ $card['level'] }}
                                                <small>{{ $card['courses'] }}</small>
                                            </h4>
                                            <dl>
                                                @foreach ($card['ranks'] as $rank => $amount)
                                                    <div>
                                                        <dt>{{ $rank }}</dt>
                                                        <dd>Rs. {{ $amount }}/-</dd>
                                                    </div>
                                                @endforeach
                                            </dl>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach

                        <div class="vac-block">
                            <div class="vac-block__head">
                                <span class="ico"><i class="fa-solid fa-clipboard-check" aria-hidden="true"></i></span>
                                <h3>Conditions for Availing Scholarship</h3>
                            </div>

                            <ul class="sch-terms">
                                @foreach ($conditions as $condition)
                                    <li>
                                        <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                                        <span>{{ $condition }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            <p class="sch-sign">
                                <strong>Principal</strong>
                                DPG Degree College
                            </p>
                        </div>

                    </div>

                    <div class="col-lg-3">
                        <aside class="co-side">
                            <h2 class="co-side__title">Academics</h2>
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