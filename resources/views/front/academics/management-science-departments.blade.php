@extends('templates.front.main')
@section('metainfo')
    <title>Management Department | DPG Degree College</title>
    <meta name="description"
        content="Management Department at DPG Degree College, Gurugram – MBA and BBA courses, department profile and faculty.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/management-department.css">
@endsection

@section('body')
    @php
        $lead = 'The Management department shall endeavor to promote entrepreneurial culture and develop managerial and communication skills of the students to enable them in contributing to the development of the society and the nation.';

        $paragraphs = [
            'To impart professional education and training in the field of management and entrepreneurship education. To disseminate knowledge and information by organizing seminars/workshops/short term courses to develop professionalism.',
            'To provide extension services to rural society, industry professionals, institutions of research and higher learning in the field of Management & Humanities.',
            'To interact with the industry, educational and research organizations, and alumni in the fields of curriculum development, training and research to meet the demand, quality technical human resource at national & international level. To develop soft skills of the students in order to increase their employability.',
        ];

        $courses = [
            ['name' => 'Master of Business Administration (MBA)', 'level' => 'Postgraduate', 'icon' => 'fa-briefcase'],
            ['name' => 'Bachelor of Business Administration (BBA)', 'level' => 'Undergraduate', 'icon' => 'fa-chart-line'],
        ];

        $faculty = [
            ['name' => 'Dr. Anil Aggarwal', 'role' => 'Dean (Academics)', 'photo' => 'Dr.-Anil-Aggarwal.jpg'],
            ['name' => 'Ms. Meenu Sharma', 'role' => 'HOD', 'photo' => 'Ms.-Meenu-Sharma.jpg'],
            ['name' => 'Dr. Anuradha', 'role' => 'Associate Professor', 'photo' => 'Dr.-Anuradha.jpg'],
            ['name' => 'Dr. Deepti', 'role' => 'Assistant Professor', 'photo' => 'Dr.-Deepti.jpg'],
            ['name' => 'Dr. Kashmira Mathur', 'role' => 'Assistant Professor', 'photo' => 'Dr.-Kashmira-Mathur.jpg'],
            ['name' => 'Dr. Neha Sethi', 'role' => 'Assistant Professor', 'photo' => 'Dr.-Neha-Sethi.jpg'],
            ['name' => 'Ms. Megha Thakur', 'role' => 'Assistant Professor', 'photo' => 'Ms.-Megha-Thakur.jpg'],
            ['name' => 'Mr. Chanchal', 'role' => 'Assistant Professor', 'photo' => 'Mr.-Chanchal.jpg'],
            ['name' => 'Mr. Ankush', 'role' => 'Assistant Professor', 'photo' => 'Mr.-Ankush.jpg'],
            ['name' => 'Ms. Kajal', 'role' => 'Assistant Professor', 'photo' => 'Ms.-Kajal.jpg'],
            ['name' => 'Ms. Renu', 'role' => 'Assistant Professor', 'photo' => 'Ms.-Renu.jpg'],
            ['name' => 'Ms. Deepa', 'role' => 'Assistant Professor', 'photo' => 'Ms.-Deepa.jpg'],
            ['name' => 'Ms. Minni Sharma', 'role' => 'Assistant Professor', 'photo' => 'Ms.-Minni-Sharma.jpg'],
            ['name' => 'Ms. Anjali', 'role' => 'Assistant Professor', 'photo' => 'Ms.-Anjali.jpg'],
            ['name' => 'Ms. Parul', 'role' => 'Assistant Professor', 'photo' => 'Ms.-Parul.jpg'],
            ['name' => 'Ms. Monika', 'role' => 'Assistant Professor', 'photo' => 'Ms.-Monika.jpg'],
            ['name' => 'Ms. Shweta', 'role' => 'Assistant Professor', 'photo' => 'Ms.-Shweta.jpg'],
            ['name' => 'Ms. Neha Joon', 'role' => 'Assistant Professor', 'photo' => 'Ms.-Neha-Joon.jpg'],
        ];

        $tabs = [
            'profile' => 'Department Profile',
            'faculty' => 'Faculty',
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

    <main class="banner-page vm-page courses-page vac-page mgmt-page">
    <x-mainbanner 
       pagename="Management Department" 
       pagedesc="MBA and BBA courses of DPG Degree College." 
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

                        <div class="vac-filters" id="mgmtTabs" role="tablist" aria-label="Management Department">
                            @foreach ($tabs as $key => $label)
                                <button type="button" role="tab" id="tab-{{ $key }}" data-tab="{{ $key }}"
                                    class="vac-chip {{ $loop->first ? 'is-active' : '' }}"
                                    aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                                    aria-controls="panel-{{ $key }}">{{ $label }}</button>
                            @endforeach
                        </div>

                        <div id="panel-profile" role="tabpanel" aria-labelledby="tab-profile">
                            <div class="vac-intro">
                                <span class="vm-eyebrow">Department Profile</span>
                                <h2>Management Department</h2>
                                <p class="vac-lead">{{ $lead }}</p>
                            </div>

                            <img class="mgmt-cover" src="{{ asset('assets/front/imgs/departments/management.jpg') }}"
                                alt="Faculty of the Management Department" loading="lazy" onerror="this.remove()">

                            <div class="vac-text mgmt-text">
                                @foreach ($paragraphs as $p)
                                    <p>{{ $p }}</p>
                                @endforeach
                            </div>

                            <div class="vac-block">
                                <div class="vac-block__head">
                                    <span class="ico"><i class="fa-solid fa-book-open-reader" aria-hidden="true"></i></span>
                                    <h3>Courses</h3>
                                    <em>{{ count($courses) }}</em>
                                </div>

                                <ul class="vac-grid">
                                    @foreach ($courses as $c)
                                        <li class="vac-card">
                                            <div class="vac-card__top">
                                                <span class="vac-card__no">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                                <span class="vac-card__ico"><i class="fa-solid {{ $c['icon'] }}" aria-hidden="true"></i></span>
                                            </div>
                                            <h4>{{ $c['name'] }}</h4>
                                            <span class="vac-card__dept">{{ $c['level'] }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        <div id="panel-faculty" role="tabpanel" aria-labelledby="tab-faculty" hidden>
                            <div class="vac-block">
                                <div class="vac-block__head">
                                    <span class="ico"><i class="fa-solid fa-chalkboard-user" aria-hidden="true"></i></span>
                                    <h3>Faculty</h3>
                                    <em>{{ count($faculty) }}</em>
                                </div>

                                <ul class="vac-grid">
                                    @foreach ($faculty as $f)
                                        <li class="vac-card">
                                            <div class="vac-card__top">
                                                <span class="mgmt-photo">
                                                    <span aria-hidden="true">{{ substr(preg_replace('/^(Dr|Mr|Ms)\.\s*/', '', $f['name']), 0, 1) }}</span>
                                                    <img src="{{ asset('assets/front/imgs/faculty/management/' . $f['photo']) }}"
                                                        alt="{{ $f['name'] }}" loading="lazy" onerror="this.remove()">
                                                </span>
                                                <span class="vac-card__no">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                            </div>
                                            <h4>{{ $f['name'] }}</h4>
                                            <span class="vac-card__dept">{{ $f['role'] }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                    </div>

                    <div class="col-lg-3">
                        <aside class="co-side">
                            <h2 class="co-side__title">Academics</h2>
                            <ul class="co-side__list">
                                @foreach ($sidebar as $item)
                                    <li>
                                        <a href="{{ route($item['route']) }}"
                                            class="{{ $item['route'] === 'Departments' ? 'active' : '' }}">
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

    <script>
        (function () {
            var tabs = document.querySelectorAll('#mgmtTabs [data-tab]');

            function show(key) {
                if (!document.getElementById('panel-' + key)) key = 'profile';

                tabs.forEach(function (tab) {
                    var name = tab.getAttribute('data-tab');
                    var on = name === key;
                    tab.classList.toggle('is-active', on);
                    tab.setAttribute('aria-selected', on ? 'true' : 'false');
                    document.getElementById('panel-' + name).hidden = !on;
                });
            }

            tabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    var key = tab.getAttribute('data-tab');
                    show(key);
                    history.replaceState(null, '', '#' + key);
                });
            });

            window.addEventListener('hashchange', function () { show(location.hash.slice(1)); });
            show(location.hash.slice(1));
        })();
    </script>
@endsection