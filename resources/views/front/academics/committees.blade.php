@extends('templates.front.main')
@section('metainfo')
    <title>Committees | DPG Degree College</title>
    <meta name="description"
        content="Committees of DPG Degree College, Gurugram – view functional and statutory committees.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/programme-course-outcomes.css">
@endsection

@section('body')
    @php
        $groups = [
            [
                'title' => 'Committee 2025-26',
                'icon' => 'fa-people-group',
                'items' => [
                    ['name' => 'Functional Committees', 'file' => 'Functional-Committees-2025-26'],
                ],
            ],
            [
                'title' => 'Statutory Committees 2025-26',
                'icon' => 'fa-scale-balanced',
                'items' => [
                    ['name' => 'Finance Committee', 'file' => 'Finance-Committee'],
                    ['name' => 'Academic Committee', 'file' => 'Academic-Committee'],
                    ['name' => 'Grievances & Redressal Committee', 'file' => 'Grievances-Redressal-Committee'],
                    ['name' => 'Anti Ragging Committee', 'file' => 'Anti-Ragging-Committee'],
                    ['name' => 'Internal Complaints Committee', 'file' => 'Internal-Complaints-Committee'],
                    ['name' => 'SC/ST/OBC Minority Cell', 'file' => 'SC-ST-OBC-Minority-Cell'],
                ],
            ],
            [
                'title' => 'Previous Committees',
                'icon' => 'fa-clock-rotate-left',
                'items' => [
                    ['name' => 'Committee 2024-25', 'file' => 'Committee-2024-25'],
                    ['name' => 'Committee 2023-24', 'file' => 'Committee-2023-24'],
                ],
            ],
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

    <main class="banner-page vm-page courses-page vac-page pco-page">
    <x-mainbanner 
       pagename="Committees" 
       pagedesc="Functional and statutory committees of DPG Degree College." 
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

                        @foreach ($groups as $group)
                            <div class="vac-block">
                                <div class="vac-block__head">
                                    <span class="ico"><i class="fa-solid {{ $group['icon'] }}" aria-hidden="true"></i></span>
                                    <h3>{{ $group['title'] }}</h3>
                                    <em>{{ count($group['items']) }}</em>
                                </div>

                                <ul class="vac-years pco-list">
                                    @foreach ($group['items'] as $item)
                                        <li>
                                            <a href="{{ asset('assets/front/files/Committees/' . $item['file'] . '.pdf') }}"
                                                target="_blank" rel="noopener">
                                                <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                                                <span>{{ $item['name'] }}</span>
                                                <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach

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