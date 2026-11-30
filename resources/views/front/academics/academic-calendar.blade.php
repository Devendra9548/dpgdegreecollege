@extends('templates.front.main')
@section('metainfo')
    <title>Academic Calendar | DPG Degree College</title>
    <meta name="description"
        content="Academic Calendar of DPG Degree College, Gurugram – download year-wise academic calendars from 2017-18 to 2026-27.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/academic-calendar.css">
@endsection

@section('body')
    @php
        $calendars = [
            ['year' => '2026-27', 'note' => ''],
            ['year' => '2025-26', 'note' => 'Odd & Even Semester'],
            ['year' => '2024-25', 'note' => ''],
            ['year' => '2023-24', 'note' => ''],
            ['year' => '2022-23', 'note' => ''],
            ['year' => '2021-22', 'note' => ''],
            ['year' => '2020-21', 'note' => ''],
            ['year' => '2019-20', 'note' => ''],
            ['year' => '2018-19', 'note' => ''],
            ['year' => '2017-18', 'note' => ''],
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

    <main class="banner-page vm-page courses-page vac-page cal-page">
    <x-mainbanner 
       pagename="Academic Calendar" 
       pagedesc="Year-wise academic calendars of DPG Degree College." 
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
                                <span class="ico"><i class="fa-solid fa-calendar-days" aria-hidden="true"></i></span>
                                <h3>Academic Calendar</h3>
                                <em>{{ count($calendars) }}</em>
                            </div>

                            <ul class="vac-years cal-list">
                                @foreach ($calendars as $c)
                                    <li class="{{ $loop->first ? 'is-latest' : '' }}">
                                        <a href="{{ asset('assets/front/files/Academic-Calendar/' . $c['year'] . '.pdf') }}"
                                            target="_blank" rel="noopener">
                                            <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                                            <span>
                                                Academic Calendar {{ $c['year'] }}
                                                @if ($c['note'])
                                                    <small>{{ $c['note'] }}</small>
                                                @endif
                                            </span>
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