@extends('templates.front.main')
@section('metainfo')
    <title>Computer Science Department | DPG Degree College</title>
    <meta name="description"
        content="Department of Computer Science at DPG Degree College, Gurugram – MCA, BCA, B.Sc in Computer Science and APGDCA with highly qualified and experienced faculty.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/department.css">
@endsection

@section('body')
    @php
        $lead = 'The Department of Computer Science came into existence with a great vision starting with the BCA, MCA in the semester mode. Department of Computer Science has kept pace with academic programmes offered by other colleges in the University.';

        $paragraphs = [
            'With highly qualified and experienced faculty using cutting edge technical assistance and techniques, it has emerged at the forefront among all the departments with high performing students. In the recent years, the Department has taken the lead in the digitization of the course structure and curriculum of the College.',
            'Apart from the FDPs, the Department of Computer Science organizes Orientation Programmes, Student Awareness Programmes & seminars and many other events on a regular basis for overall development of the students. The students are also encouraged to participate in academic and non-academic inter-college and intra-college activities.',
        ];

        $highlights = [
            ['icon' => 'fa-chalkboard-user', 'title' => 'Expert faculty', 'text' => 'Highly qualified and experienced faculty using cutting edge techniques.'],
            ['icon' => 'fa-laptop-file', 'title' => 'Digital curriculum', 'text' => 'Leads the digitization of the course structure and curriculum of the College.'],
            ['icon' => 'fa-calendar-check', 'title' => 'Regular events', 'text' => 'FDPs, orientation and awareness programmes, seminars and more.'],
            ['icon' => 'fa-people-group', 'title' => 'Overall development', 'text' => 'Students take part in inter-college and intra-college activities.'],
        ];

        $courses = [
            ['name' => 'Master of Computer Application (MCA)', 'level' => 'Postgraduate', 'icon' => 'fa-laptop-code'],
            ['name' => 'Bachelor of Computer Application (BCA)', 'level' => 'Undergraduate', 'icon' => 'fa-computer'],
            ['name' => 'Bachelor of Science (B.Sc in Computer Science)', 'level' => 'Undergraduate', 'icon' => 'fa-microchip'],
            ['name' => 'APGDCA', 'level' => 'PG Diploma', 'icon' => 'fa-certificate'],
        ];

        $levels = collect($courses)->countBy('level');

        $stats = [
            ['num' => count($courses), 'label' => 'Courses', 'icon' => 'fa-book-open-reader'],
            ['num' => $levels->get('Undergraduate', 0), 'label' => 'Undergraduate', 'icon' => 'fa-user-graduate'],
            ['num' => $levels->get('Postgraduate', 0), 'label' => 'Postgraduate', 'icon' => 'fa-graduation-cap'],
            ['num' => $levels->get('PG Diploma', 0), 'label' => 'PG Diploma', 'icon' => 'fa-certificate'],
        ];

        $tabs = [
            'profile' => 'Department Profile',
            'faculty' => 'Faculty',
            'activities' => 'Activities',
        ];

        // Photos: public/assets/front/imgs/faculty/computer-science/
        $faculty = [
            ['name' => 'Dr. Yashpal', 'role' => 'Head of the Department', 'qualification' => 'B.Tech, M.Tech, Ph.D', 'experience' => '22 years', 'photo' => 'yashpal.jpg'],
            ['name' => 'Dr. Navita', 'role' => 'Assistant Professor', 'qualification' => 'BCA, MCA, Ph.D', 'experience' => '6 years', 'photo' => 'Navita.jpg'],
            ['name' => 'Ms. Deepika', 'role' => 'Assistant Professor', 'qualification' => 'B.Tech, M.Tech', 'experience' => '9 years', 'photo' => 'deepika.jpg'],
            ['name' => 'Ms. Shivani', 'role' => 'Assistant Professor', 'qualification' => 'BCA, MCA', 'experience' => '8 years', 'photo' => 'shivani.jpg'],
            ['name' => 'Ms. Priti Kataria', 'role' => 'Assistant Professor', 'qualification' => 'B.Tech, M.Tech', 'experience' => '6 years', 'photo' => 'priti.jpg'],
            ['name' => 'Ms. Ekta Yadav', 'role' => 'Assistant Professor', 'qualification' => 'B.Tech, M.Tech, NET qualified', 'experience' => '1.5 years', 'photo' => 'ekta.jpg'],
            ['name' => 'Ms. Jyoti Deshwal', 'role' => 'Assistant Professor', 'qualification' => 'B.Tech, M.Sc', 'experience' => '', 'photo' => 'jyoti.jpg'],
            ['name' => 'Ms. Mamta Kapoor', 'role' => 'Assistant Professor', 'qualification' => 'APGDCA, MCA', 'experience' => '15 years', 'photo' => 'mamta.jpg'],
            ['name' => 'Ms. Aerika', 'role' => 'Assistant Professor', 'qualification' => 'MCA', 'experience' => '10 years', 'photo' => 'aerika.jpg'],
            ['name' => 'Dr. Mukta', 'role' => 'Assistant Professor', 'qualification' => 'Ph.D', 'experience' => '7 years', 'photo' => 'mukta.jpg'],
            ['name' => 'Ms. Renu', 'role' => 'Assistant Professor', 'qualification' => 'B.Tech, M.Tech', 'experience' => '3.5 years', 'photo' => 'renu.jpg'],
            ['name' => 'Ms. Sameeksha', 'role' => 'Assistant Professor', 'qualification' => 'M.Tech', 'experience' => '4.5 years', 'photo' => 'Sameeksha.jpg'],
            ['name' => 'Ms. Jasmine', 'role' => 'Assistant Professor', 'qualification' => 'B.Tech, M.E', 'experience' => '3 years', 'photo' => 'jasmine.jpg'],
            ['name' => 'Ms. Suruchi', 'role' => 'Assistant Professor', 'qualification' => 'M.A (English)', 'experience' => '1 year', 'photo' => 'suruchi.jpg'],
            ['name' => 'Ms. Preeti Rathi', 'role' => 'Assistant Professor', 'qualification' => 'B.Sc (CS), MCA, Ph.D (Pursuing)', 'experience' => '', 'photo' => 'preeti.jpg'],
            ['name' => 'Mr. Chanchal', 'role' => 'Assistant Professor', 'qualification' => 'MCA', 'experience' => '', 'photo' => 'chanchal.jpg'],
            ['name' => 'Er. Siddharth', 'role' => 'Assistant Professor', 'qualification' => 'B.Tech, MBA, M.Tech', 'experience' => '', 'photo' => 'siddarth.jpg'],
            ['name' => 'Ms. Renu Yadav', 'role' => 'Assistant Professor', 'qualification' => 'B.Sc (Hons.) Maths, M.Sc (Maths), B.Ed.', 'experience' => '', 'photo' => 'renu1.jpg'],
        ];

        // PDFs: public/assets/front/files/Computer-Science-Activities/
        $activities = [
            ['title' => 'Interactive Seminar', 'file' => 'interactive_seminar.pdf'],
            ['title' => 'Technical Seminar on Cloud Computing', 'file' => 'technical_seminar_on_cloud_computing.pdf'],
            ['title' => 'Technical Tour at Ducat Centre', 'file' => 'technical_tour_at_ducat_centre.pdf'],
            ['title' => 'Technical Workshop', 'file' => 'technical_workshop.pdf'],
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

    <main class="banner-page vm-page courses-page vac-page dept-page">
    <x-mainbanner 
       pagename="Computer Science Department" 
       pagedesc="Department of Computer Science, offering undergraduate, postgraduate and diploma courses in computing." 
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

                        {{-- Tabs --}}
                        <div class="vac-filters" id="deptTabs" role="tablist" aria-label="Computer Science Department">
                            @foreach ($tabs as $key => $label)
                                <button type="button" role="tab" id="tab-{{ $key }}" data-tab="{{ $key }}"
                                    class="vac-chip {{ $key === 'profile' ? 'is-active' : '' }}"
                                    aria-selected="{{ $key === 'profile' ? 'true' : 'false' }}"
                                    aria-controls="panel-{{ $key }}">{{ $label }}</button>
                            @endforeach
                        </div>

                        {{-- Department Profile --}}
                        <div class="dept-panel" id="panel-profile" role="tabpanel" aria-labelledby="tab-profile">

                            <div class="vac-intro">
                                <span class="vm-eyebrow">About</span>
                                <h2>Department Profile</h2>
                                <p class="vac-lead">{{ $lead }}</p>
                            </div>

                            <img class="arts-cover" src="{{ asset('assets/front/imgs/departments/computer-science.jpg') }}"
                                alt="Computer Science Department" loading="lazy" onerror="this.remove()" width="100%">

                            <ul class="vac-stats">
                                @foreach ($stats as $s)
                                    <li class="vac-stat">
                                        <i class="fa-solid {{ $s['icon'] }}" aria-hidden="true"></i>
                                        <strong>{{ $s['num'] }}</strong>
                                        <span>{{ $s['label'] }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            <div class="vac-text">
                                @foreach ($paragraphs as $p)
                                    <p>{{ $p }}</p>
                                @endforeach
                            </div>

                            {{-- Highlights --}}
                            <ul class="vac-highlights">
                                @foreach ($highlights as $h)
                                    <li class="vac-highlight">
                                        <span class="ico"><i class="fa-solid {{ $h['icon'] }}" aria-hidden="true"></i></span>
                                        <h3>{{ $h['title'] }}</h3>
                                        <p>{{ $h['text'] }}</p>
                                    </li>
                                @endforeach
                            </ul>

                            {{-- Courses --}}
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

                        {{-- Faculty --}}
                        <div class="dept-panel" id="panel-faculty" role="tabpanel" aria-labelledby="tab-faculty" hidden>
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
                                                {{-- Initials stay visible if the photo is missing --}}
                                                <span class="dept-photo">
                                                    <span aria-hidden="true">{{ substr(preg_replace('/^(Dr|Mr|Ms|Er)\.\s*/', '', $f['name']), 0, 1) }}</span>
                                                    <img src="{{ asset('assets/front/imgs/faculty/computer-science/' . $f['photo']) }}"
                                                        alt="{{ $f['name'] }}" loading="lazy" onerror="this.remove()">
                                                </span>
                                                <span class="vac-card__no">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                            </div>
                                            <h4>{{ $f['name'] }}</h4>
                                            <p class="dept-role">{{ $f['role'] }}</p>
                                            <p class="dept-qual">{{ $f['qualification'] }}</p>
                                            @if ($f['experience'])
                                                <span class="vac-card__dept">Experience: {{ $f['experience'] }}</span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        {{-- Activities --}}
                        <div class="dept-panel" id="panel-activities" role="tabpanel" aria-labelledby="tab-activities" hidden>
                            <div class="vac-block">
                                <div class="vac-block__head">
                                    <span class="ico"><i class="fa-solid fa-calendar-check" aria-hidden="true"></i></span>
                                    <h3>Activities</h3>
                                    <em>{{ count($activities) }}</em>
                                </div>

                                <ul class="vac-years dept-activities">
                                    @foreach ($activities as $a)
                                        <li>
                                            <a href="{{ asset('assets/front/files/Computer-Science-Activities/' . $a['file']) }}"
                                                target="_blank" rel="noopener">
                                                <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                                                <span>{{ $a['title'] }}</span>
                                                <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                            </a>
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
            var tabs = document.querySelectorAll('#deptTabs [data-tab]');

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

            // Direct links like ...#faculty or ...#activities
            window.addEventListener('hashchange', function () { show(location.hash.slice(1)); });
            show(location.hash.slice(1));
        })();
    </script>
@endsection