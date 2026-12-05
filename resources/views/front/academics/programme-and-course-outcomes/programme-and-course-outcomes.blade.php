@extends('templates.front.main')
@section('metainfo')
<title>Programme and Course Outcomes | DPG Degree College</title>
<meta name="description"
    content="Programme and Course Outcomes of DPG Degree College, Gurugram – view department-wise outcomes for all programmes.">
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
['name' => 'Department of Arts and Humanities', 'route' => 'OutcomesArtsDepartment', 'icon' => 'fa-palette'],
['name' => 'Department of Commerce', 'route' => 'OutcomesCommerceDepartment', 'icon' => 'fa-chart-line'],
['name' => 'Department of Computer Science', 'route' => 'OutcomesComputerScience', 'icon' => 'fa-laptop-code'],
['name' => 'Department of Management', 'route' => 'OutcomesManagement', 'icon' => 'fa-briefcase'],
['name' => 'Department of Science', 'route' => 'OutcomesScienceDepartment', 'icon' => 'fa-flask'],
// MLIS: PDF hi rahega
['name' => 'Master of Library and Information Science', 'file' => 'Masters-of-Library-and-Information-Science', 'icon' =>
'fa-book'],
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
    <x-mainbanner pagename="Programme and Course Outcomes"
        pagedesc="Department-wise programme and course outcomes of DPG Degree College." pointOneText="Approved by"
        pointOneHighlightText="UGC" pointTwoText="Affiliated to" pointTwoHighlightText="MDU (Rohtak)"
        pointThreeText="Accredited with" pointThreeHighlightText="Grade 'A' by NAAC"
        imgurl="/assets/front/imgs/about-us/about-us.jpg" imgpoints="15000+"
        imgheading="Alumni building careers across India" />

    <section class="co-section">
        <div class="container">
            <div class="row g-5">

                <div class="col-lg-9">

                    <div class="vac-block">
                        <div class="vac-block__head">
                            <span class="ico"><i class="fa-solid fa-graduation-cap" aria-hidden="true"></i></span>
                            <h3>Programme and Course Outcomes</h3>
                            <em>{{ count($departments) }}</em>
                        </div>

                        <ul class="vac-years pco-list">
                            @foreach ($departments as $d)
                            @php
                            $isPage = isset($d['route']);
                              $href = $isPage ? route($d['route']) : asset('assets/front/files/programme-course-outcomes/' . $d['file'] . '.pdf');
                            @endphp
                            <li>
                                <a href="{{ $href }}" @unless ($isPage) target="_blank" rel="noopener" @endunless>
                                    <i class="fa-solid {{ $d['icon'] }}" aria-hidden="true"></i>
                                    <span>{{ $d['name'] }}</span>
                                    <i class="fa-solid {{ $isPage ? 'fa-angles-right' : 'fa-arrow-up-right-from-square' }}"
                                        aria-hidden="true"></i>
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