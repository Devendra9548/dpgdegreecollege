@extends('templates.front.main')
@section('metainfo')
    <title>Department of Management | DPG Degree College</title>
    <meta name="description"
        content="Programme and course outcomes of the Department of Management, DPG Degree College, Gurugram.">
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
                'id' => 'management',
                'title' => 'Department of Management',
                'icon' => 'fa-briefcase',
                'courses' => [
                    ['name' => 'Bachelor of Business Administration (BBA)', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/05/Bachelor-in-Business-AdministrationBBA.pdf'],
                    ['name' => 'Master of Business Administration (MBA)', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/05/Master-in-Business-Administration-MBA.pdf'],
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
       pagename="Department of Management" 
       pagedesc="Programme and course outcomes of UG and PG programmes in Management." 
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
                                            <a href="{{ $course['url'] }}"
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