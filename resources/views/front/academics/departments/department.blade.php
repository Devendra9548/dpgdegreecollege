@extends('templates.front.main')
@section('metainfo')
    <title>Departments | DPG Degree College</title>
    <meta name="description"
        content="Departments of DPG Degree College, Gurugram – view department-wise outcomes for all programmes.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/programme-course-outcomes.css">
@endsection

@section('body')
    @php
        $departments = [
            ['name' => 'Computer Science Department', 'file' => 'Arts-and-Humanities', 'icon' => 'fa-palette'],
            ['name' => 'Physical Science Department', 'file' => 'Commerce', 'icon' => 'fa-chart-line'],
            ['name' => 'Life Science Department', 'file' => 'Computer-Science', 'icon' => 'fa-laptop-code'],
            ['name' => 'Management Department', 'file' => 'Management', 'icon' => 'fa-briefcase'],
            ['name' => 'Arts & Humanities Department', 'file' => 'Science', 'icon' => 'fa-flask'],
            ['name' => 'Commerce Department', 'file' => 'Library-and-Information-Science', 'icon' => 'fa-book'],
            ['name' => 'Journalism and Mass Communication', 'file' => 'Computer-Science', 'icon' => 'fa-laptop-code'],
        ];

        $sidebar = [
            ['route' => 'ValueAddedCourses', 'label' => 'Value Added Courses'],
            ['route' => 'Departments', 'label' => 'Departments'],
            ['route' => 'AcademicCalendar', 'label' => 'Academic Calendar'],
            ['route' => 'ProgrammeCourseOutcomes', 'label' => 'Departments'],
            ['route' => 'Faculty', 'label' => 'Faculty'],
            ['route' => 'LessonPlan', 'label' => 'Lesson Plan'],
            ['route' => 'TimeTable', 'label' => 'Time Table'],
            ['route' => 'Committees', 'label' => 'Committees'],
            ['route' => 'ScholarshipSchemes', 'label' => 'Scholarship Schemes'],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page pco-page">
    <x-mainbanner 
       pagename="Departments" 
       pagedesc="Departments of DPG Degree College." 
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
                                <span class="ico"><i class="fa-solid fa-graduation-cap" aria-hidden="true"></i></span>
                                <h3>Departments</h3>
                                <em>{{ count($departments) }}</em>
                            </div>

                            <ul class="vac-years pco-list">
                                @foreach ($departments as $d)
                                    <li>
                                        <a href="{{ asset('assets/front/files/Programme-Course-Outcomes/' . $d['file'] . '.pdf') }}"
                                            target="_blank" rel="noopener">
                                            <i class="fa-solid {{ $d['icon'] }}" aria-hidden="true"></i>
                                            <span>{{ $d['name'] }}</span>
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