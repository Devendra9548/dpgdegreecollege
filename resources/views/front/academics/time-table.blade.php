@extends('templates.front.main')
@section('metainfo')
    <title>Time Table | DPG Degree College</title>
    <meta name="description"
        content="Time Table of DPG Degree College, Gurugram – download year-wise odd and even semester time tables.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/programme-course-outcomes.css">
@endsection

@section('body')
    @php
        $timetables = [
            [
                'year' => '2025-2026',
                'odd' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2026/03/Time-table-2025-26-odd-sem.pdf',
                'even' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2026/04/Time-table-2025-26-Even-sem.pdf',
            ],
            [
                'year' => '2024-2025',
                'odd' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/07/time-table-odd-semester-2024-25.pdf',
                'even' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/07/time-table-even-semester-2024-25.pdf',
            ],
            [
                'year' => '2023-2024',
                'odd' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/01/2023-2024-ODD-sem-Time-table.pdf',
                'even' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/01/2023-2024-Even-sem-Time-table.pdf',
            ],
            [
                'year' => '2022-2023',
                'odd' => 'https://www.dpgdegreecollege.com/downloads/2022_23_tt_odd_merged.pdf',
                'even' => 'https://www.dpgdegreecollege.com/downloads/2022_23_even_tt.pdf',
            ],
            [
                'year' => '2021-2022',
                'odd' => 'https://www.dpgdegreecollege.com/downloads/2021_22_odd_tt_mergede.pdf',
                'even' => 'https://www.dpgdegreecollege.com/downloads/2021_22_tt_even.pdf',
            ],
            [
                'year' => '2020-2021',
                'odd' => 'https://www.dpgdegreecollege.com/downloads/2020_21_odd_tt.pdf',
                'even' => 'https://www.dpgdegreecollege.com/downloads/2020_21_even_tt.pdf',
            ],
            [
                'year' => '2019-2020',
                'odd' => 'https://www.dpgdegreecollege.com/downloads/2019_20_tt_odd.pdf',
                'even' => 'https://www.dpgdegreecollege.com/downloads/2019_20_tt_even.pdf',
            ],
            [
                'year' => '2018-2019',
                'odd' => 'https://www.dpgdegreecollege.com/downloads/2018_19_tt_odd.pdf',
                'even' => 'https://www.dpgdegreecollege.com/downloads/2018_19_even_tt.pdf',
            ],
            [
                'year' => '2017-2018',
                'odd' => 'https://www.dpgdegreecollege.com/downloads/2017_18_tt_odd.pdf',
                'even' => 'https://www.dpgdegreecollege.com/downloads/2017_18_even_tt.pdf',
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
       pagename="Time Table" 
       pagedesc="Year-wise odd and even semester time tables of DPG Degree College." 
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

                        @foreach ($timetables as $t)
                            <div class="vac-block">
                                <div class="vac-block__head">
                                    <span class="ico"><i class="fa-solid fa-calendar-week" aria-hidden="true"></i></span>
                                    <h3>Time Table {{ $t['year'] }}</h3>
                                </div>

                                <ul class="vac-years pco-list">
                                    @foreach (['odd' => 'Odd Semester', 'even' => 'Even Semester'] as $key => $label)
                                        <li>
                                            <a href="{{ $t[$key] }}" target="_blank" rel="noopener"
                                                aria-label="Time Table {{ $t['year'] }} {{ $label }}">
                                                <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                                                <span>{{ $label }}</span>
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