@extends('templates.front.main')
@section('metainfo')
    <title>Department of Science | DPG Degree College</title>
    <meta name="description"
        content="Programme and course outcomes of the Department of Science, DPG Degree College, Gurugram.">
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
                'id' => 'pg-science',
                'title' => 'PG Science',
                'icon' => 'fa-user-graduate',
                'courses' => [
                    ['name' => 'Master of Science Physics', 'file' => 'Master-of-Science-Physics'],
                    ['name' => 'Master of Science Bio-Chemistry', 'file' => 'Master-of-Science-Bio-Chemistry'],
                    ['name' => 'Master of Science Chemistry', 'file' => 'Master-of-Science-Chemistry'],
                    ['name' => 'Master of Science Mathematics', 'file' => 'Master-of-Science-Mathematics'],
                    ['name' => 'Master of Science Zoology', 'file' => 'Master-of-Science-Zoology'],
                    ['name' => 'Master of Science Botany', 'file' => 'Master-of-Science-Botany'],
                ],
            ],
            [
                'id' => 'ug-science',
                'title' => 'UG Science',
                'icon' => 'fa-flask',
                'courses' => [
                    ['name' => 'B.Sc Botany', 'file' => 'B-Sc-Botany'],
                    ['name' => 'B.Sc Chemistry', 'file' => 'B-Sc-Chemistry'],
                    ['name' => 'B.Sc Geology', 'file' => 'B-Sc-Geology'],
                    ['name' => 'B.Sc Maths', 'file' => 'B-Sc-Maths'],
                    ['name' => 'B.Sc Physics', 'file' => 'B-Sc-Physics'],
                    ['name' => 'B.Sc Zoology', 'file' => 'B-Sc-Zoology'],
                    ['name' => 'B.Sc Computer Science', 'file' => 'B-Sc-Computer-Science'],
                ],
            ],
            [
                'id' => 'ug-science-hons',
                'title' => 'UG Science (Hons)',
                'icon' => 'fa-award',
                'courses' => [
                    ['name' => 'B.Sc Chemistry (Hons)', 'file' => 'B-Sc-Chemistry-Hons'],
                    ['name' => 'B.Sc Maths (Hons)', 'file' => 'B-Sc-Maths-Hons'],
                    ['name' => 'B.Sc Physics (Hons)', 'file' => 'B-Sc-Physics-Hons'],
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
       pagename="Department of Science" 
       pagedesc="Programme and course outcomes of UG and PG programmes in Science." 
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