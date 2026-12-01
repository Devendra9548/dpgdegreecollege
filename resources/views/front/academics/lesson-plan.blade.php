@extends('templates.front.main')
@section('metainfo')
    <title>Lesson Plan | DPG Degree College</title>
    <meta name="description"
        content="Lesson Plans of DPG Degree College, Gurugram – download odd and even semester lesson plans.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/programme-course-outcomes.css">
@endsection

@section('body')
    @php
        $plans = [
            ['name' => 'Lesson Plan Odd Semester 2025-26', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/09/odd-2025-26.pdf'],
            ['name' => 'Lesson Plan Odd Semester 2024-25', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/09/odd-sem-2024-25.pdf'],
            ['name' => 'Lesson Plan Even Semester 2024-25', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/09/Even-2024-25.pdf'],
            ['name' => 'Lesson Plan Odd Semester 2023-2024', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/01/Lesson-Plan-Odd-Semester-2023-2024.pdf'],
            ['name' => 'Lesson Plan Even Semester 2023-2024', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/01/Lesson-Plan-Even-Semester-2023-2024.pdf'],
            ['name' => 'Lesson Plan Odd Semester 2020-21 to 2022-23', 'url' => 'https://www.dpgdegreecollege.com/downloads/lesson_plan_odd.pdf'],
            ['name' => 'Lesson Plan Even Semester 2020-21 to 2022-23', 'url' => 'https://www.dpgdegreecollege.com/downloads/lesson_plan_Even.pdf'],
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
       pagename="Lesson Plan" 
       pagedesc="Semester-wise lesson plans of DPG Degree College." 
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
                                <span class="ico"><i class="fa-solid fa-book-open-reader" aria-hidden="true"></i></span>
                                <h3>Lesson Plan</h3>
                                <em>{{ count($plans) }}</em>
                            </div>

                            <ul class="vac-years pco-list">
                                @foreach ($plans as $plan)
                                    <li>
                                        <a href="{{ $plan['url'] }}" target="_blank" rel="noopener">
                                            <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                                            <span>{{ $plan['name'] }}</span>
                                            <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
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