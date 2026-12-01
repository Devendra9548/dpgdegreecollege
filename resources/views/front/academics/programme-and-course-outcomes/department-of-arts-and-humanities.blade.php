@extends('templates.front.main')
@section('metainfo')
    <title>Department of Arts and Humanities | DPG Degree College</title>
    <meta name="description"
        content="Programme and course outcomes of the Department of Arts and Humanities, DPG Degree College, Gurugram.">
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
                'id' => 'pg-department',
                'title' => 'PG Department of Arts and Humanities',
                'icon' => 'fa-user-graduate',
                'courses' => [
                    ['name' => 'Master of Arts English', 'file' => 'Master-of-Arts-English'],
                    ['name' => 'Master of Arts History', 'file' => 'Master-of-Arts-History'],
                    ['name' => 'Master of Arts Political Science', 'file' => 'Master-of-Arts-Political-Science'],
                ],
            ],
            [
                'id' => 'ug-department',
                'title' => 'UG Department of Arts and Humanities',
                'icon' => 'fa-book-open',
                'courses' => [
                    ['name' => 'BA Economics', 'file' => 'BA-Economics'],
                    ['name' => 'BA English', 'file' => 'BA-English'],
                    ['name' => 'BA Geography', 'file' => 'BA-Geography'],
                    ['name' => 'BA Hindi', 'file' => 'BA-Hindi'],
                    ['name' => 'BA History', 'file' => 'BA-History'],
                    ['name' => 'BA Physical Education', 'file' => 'BA-Physical-Education'],
                    ['name' => 'BA Political Science', 'file' => 'BA-Political-Science'],
                    ['name' => 'BA Sociology', 'file' => 'BA-Sociology'],
                ],
            ],
            [
                'id' => 'journalism-tourism',
                'title' => 'Journalism and Tourism Programmes',
                'icon' => 'fa-newspaper',
                'courses' => [
                    ['name' => 'Bachelor of Arts Journalism & Mass Communication', 'file' => 'Bachelor-of-Arts-Journalism-Mass-Communicat'],
                    ['name' => 'Bachelor of Tourism and Travel Management', 'file' => 'Bachelor-of-Tourism-and-Travel-Management'],
                ],
            ],
        ];

        $sidebar = [
            ['route' => 'ArtsHumanities', 'label' => 'Department of Arts and Humanities'],
            ['route' => 'Commerce', 'label' => 'Department of Commerce'],
            ['route' => 'ComputerScience', 'label' => 'Department of Computer Science'],
            ['route' => 'Management', 'label' => 'Department of Management'],
            ['route' => 'Science', 'label' => 'Department of Science'],
            ['route' => 'LibraryScience', 'label' => 'Master of Library and Information Science'],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page pco-page">
    <x-mainbanner 
       pagename="Department of Arts and Humanities" 
       pagedesc="Programme and course outcomes of UG and PG programmes in Arts and Humanities." 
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
                            <div class="vac-block" id="{{ $group['id'] }}">
                                <div class="vac-block__head">
                                    <span class="ico"><i class="fa-solid {{ $group['icon'] }}" aria-hidden="true"></i></span>
                                    <h3>{{ $group['title'] }}</h3>
                                    <em>{{ count($group['courses']) }}</em>
                                </div>

                                <ul class="vac-years pco-list">
                                    @foreach ($group['courses'] as $course)
                                        <li>
                                            <a href="{{ asset('assets/front/files/Programme-Course-Outcomes/' . $course['file'] . '.pdf') }}"
                                                target="_blank" rel="noopener">
                                                <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                                                <span>{{ $course['name'] }}</span>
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
                            <h2 class="co-side__title">Departments</h2>
                            <ul class="co-side__list">
                                @foreach ($sidebar as $item)
                                    <li>
                                        <a href="{{ Route::has($item['route']) ? route($item['route']) : '#' }}"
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