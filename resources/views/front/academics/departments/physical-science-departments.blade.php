@extends('templates.front.main')
@section('metainfo')
    <title>Physical Science Department | DPG Degree College</title>
    <meta name="description"
        content="Physical Science Department at DPG Degree College, Gurugram – Mathematics, Physics and Chemistry department profiles, faculty and activities.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/department.css">
@endsection

@section('body')
    @php
        $departments = [
            'mathematics' => [
                'name' => 'Mathematics',
                'icon' => 'fa-square-root-variable',
                'photo' => 'mathematics.jpg',
                'lead' => 'The mission of the Mathematics Department is to build a foundation for academic and research excellence through in-depth, interdisciplinary mathematics education.',
                'paragraphs' => [
                    'The department emphasizes ethical values and aims to develop well-rounded, multi-skilled and socially responsible graduates.',
                    'It is one of the leading departments of the college for research and teaching in mathematical sciences. The faculty are highly qualified, and many are recognized for their contributions to engineering, science and technology.',
                ],
                'courses' => [
                    'Master of Science (M.Sc.) in Mathematics',
                    'Bachelor of Science (B.Sc.) Non-Medical',
                    'Bachelor of Science (B.Sc.) Honours',
                ],
                'documents' => [],
                'faculty' => [
                    ['name' => 'Ms. Pooja Goel', 'role' => 'HOD, Assistant Professor', 'photo' => 'Ms.-Pooja-Goel.jpg'],
                    ['name' => 'Ms. Ruma Tomar', 'role' => 'Assistant Professor', 'photo' => 'Ms.-Ruma-Tomar.jpg'],
                    ['name' => 'Ms. Rinki Baghel', 'role' => 'Assistant Professor', 'photo' => 'Ms.-Rinki-Baghel.jpg'],
                    ['name' => 'Ms. Prachi Mishra', 'role' => 'Assistant Professor', 'photo' => 'Ms.-Prachi-Mishra.jpg'],
                    ['name' => 'Dr. Neha', 'role' => 'Assistant Professor', 'photo' => 'Dr.-Neha.jpg'],
                    ['name' => 'Mr. Gaurav', 'role' => 'Assistant Professor', 'photo' => 'Mr.-Gaurav.jpg'],
                    ['name' => 'Ms. Jyoti Yadav', 'role' => 'Assistant Professor', 'photo' => 'Ms.-Jyoti-Yadav.jpg'],
                    ['name' => 'Ms. Khyati Dang', 'role' => 'Assistant Professor', 'photo' => 'Ms.-Khyati-Dang.jpg'],
                ],
                'activities' => [
                    ['title' => 'Brain Grid Challenge', 'file' => 'Brain-Grid-Challenge.pdf'],
                    ['title' => 'National Mathematician Day 2024', 'file' => 'National-Mathematician-Day-2024.pdf'],
                    ['title' => 'International PI Day 2024', 'file' => 'International-pi-day-2024.pdf'],
                    ['title' => 'Field Visit to National Institute of Solar Energy, Faridabad 2023', 'file' => 'Field-visit-to-National-Institute-of-Solar-Energy-Faridabad-2023.pdf'],
                    ['title' => 'National Mathematics Day', 'file' => 'national_mathematics_day.pdf'],
                ],
            ],
            'physics' => [
                'name' => 'Physics',
                'icon' => 'fa-atom',
                'photo' => 'physics.jpg',
                'lead' => 'The Physics Department offers graduate and postgraduate programmes and conducts research in advanced areas of physics.',
                'paragraphs' => [
                    'Most of the faculty hold doctorates in physics from established universities. The college engages them in faculty development programmes and government sponsored research.',
                ],
                'courses' => [
                    'Master of Science (M.Sc.) in Physics',
                    'Bachelor of Science (B.Sc.) Non-Medical',
                    'Bachelor of Science (B.Sc.) Honours',
                ],
                'documents' => [
                    ['title' => 'Departmental Infrastructure Details', 'file' => 'DEPARTMENTAL-INFRASTRUCTURE-DETAILS-physics.pdf'],
                ],
                'faculty' => [
                    ['name' => 'Dr. Nalini Sharma', 'role' => 'Assistant Professor (Head of Department)', 'photo' => 'Nalini.jpg'],
                    ['name' => 'Dr. Deepika Mitthal', 'role' => 'Assistant Professor', 'photo' => 'deepika.jpg'],
                    ['name' => 'Dr. Shama Parveen', 'role' => 'Assistant Professor', 'photo' => 'shama.jpg'],
                    ['name' => 'Dr. Sapna', 'role' => 'Assistant Professor', 'photo' => 'sapna.jpg'],
                    ['name' => 'Dr. Ravinder', 'role' => 'Assistant Professor', 'photo' => 'ravinder.jpg'],
                    ['name' => 'Dr. Mamta', 'role' => 'Assistant Professor', 'photo' => 'mamta.jpg'],
                    ['name' => 'Ms. Navpreet', 'role' => 'Assistant Professor', 'photo' => 'navpreet.jpg'],
                    ['name' => 'Ms. Himanshi', 'role' => 'Assistant Professor', 'photo' => 'himanshi.jpg'],
                    ['name' => 'Mr. Amit', 'role' => 'Lab Assistant', 'photo' => 'amit.jpg'],
                ],
                'activities' => [
                    ['title' => 'Activities of Department of Physics 2023-24', 'file' => 'activities-Department-of-Physics23_24.pdf'],
                    ['title' => 'Hands on Training Workshop', 'file' => 'hands_on_training_workshop.pdf'],
                    ['title' => 'Industrial Visit', 'file' => 'industrial_visit.pdf'],
                ],
            ],
            'chemistry' => [
                'name' => 'Chemistry',
                'icon' => 'fa-flask',
                'photo' => 'chemistry.jpg',
                'lead' => 'The Chemistry Department prepares students for a changing world and aims to build a chemically literate society.',
                'paragraphs' => [
                    'Its work covers teaching in classrooms and laboratories, research, scholarship and service addressing environmental issues, in traditional chemistry as well as interdisciplinary fields.',
                    'The department helps each student reach their academic potential, using modern educational technology in lectures and labs. Its mission is to pursue excellence in chemical science through education, research and service.',
                ],
                'courses' => [
                    'Master of Science (M.Sc.) in Chemistry',
                    'Bachelor of Science (B.Sc.) Medical',
                    'Bachelor of Science (B.Sc.) Honours',
                ],
                'documents' => [],
                'faculty' => [
                    ['name' => 'Dr. Reena', 'role' => 'HOD', 'photo' => 'chem1.jpg'],
                    ['name' => 'Dr. Ginni', 'role' => 'Assistant Professor', 'photo' => 'chem3.jpg'],
                    ['name' => 'Dr. Diksha Sachdeva', 'role' => 'Assistant Professor', 'photo' => 'Diksha-Sachdeva.jpg'],
                    ['name' => 'Dr. Arti Jangra', 'role' => 'Assistant Professor', 'photo' => 'Dr.-Arti-Jangra.jpg'],
                    ['name' => 'Dr. Nisha Poonia', 'role' => 'Assistant Professor', 'photo' => 'Dr.-Nisha-Poonia.jpg'],
                    ['name' => 'Ms. Preeti', 'role' => 'Assistant Professor', 'photo' => 'Ms.-Preeti.jpg'],
                    ['name' => 'Ms. Vaishali', 'role' => 'Assistant Professor', 'photo' => 'Ms.-Vaishali.jpg'],
                    ['name' => 'Ms. Versha', 'role' => 'Assistant Professor', 'photo' => 'Ms.-Versha.jpg'],
                    ['name' => 'Ms. Neha', 'role' => 'Assistant Professor', 'photo' => 'Ms.-Neha.jpg'],
                ],
                'activities' => [
                    ['title' => 'CSIR NPL Visit 2024', 'file' => 'CSIR-NPL-visit-2024.pdf'],
                    ['title' => 'Hands on Training of Chemistry Draw Software 2024 Report', 'file' => 'Hands-on-Training-of-chem-draw-Software-2024report.pdf'],
                    ['title' => 'World Science Day 2024', 'file' => 'World-Science-Day-2024.pdf'],
                    ['title' => 'Expert Lecture', 'file' => 'expert_lecture.pdf'],
                    ['title' => 'Guiding the Students for NET', 'file' => 'guiding_the_students_for_net.pdf'],
                    ['title' => 'Hands on Training', 'file' => 'hands_on_training.pdf'],
                    ['title' => 'Mir Conference', 'file' => 'mir_conference.pdf'],
                    ['title' => 'Quiz Competition', 'file' => 'quiz_competition.pdf'],
                    ['title' => 'Vaad Vivad', 'file' => 'vaad_vivad.pdf'],
                    ['title' => 'Visit to CSIR', 'file' => 'visit_to_csir.pdf'],
                    ['title' => 'Visit to The Global Millets', 'file' => 'visit_to_the_global_millets.pdf'],
                ],
            ],
        ];

        $commonActivities = [
            ['title' => 'Report on National Science Day, 26th February 2026', 'file' => 'Report-on-National-Science-Day-26th-February-2026.pdf'],
        ];

        $tabs = collect($departments)->map(fn ($d) => $d['name'])->all() + ['activities' => 'Activities'];

        $subTabs = [
            'profile' => 'Department Profile',
            'faculty' => 'Faculty',
            'activities' => 'Activities',
        ];

        $pdfPath = 'assets/front/files/Physical-Science-Activities/';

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
       pagename="Physical Science Department" 
       pagedesc="Mathematics, Physics and Chemistry departments of DPG Degree College." 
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

                        <div class="vac-filters" id="deptTabs" role="tablist" aria-label="Physical Science Department">
                            @foreach ($tabs as $key => $label)
                                <button type="button" role="tab" id="tab-{{ $key }}" data-tab="{{ $key }}"
                                    class="vac-chip {{ $loop->first ? 'is-active' : '' }}"
                                    aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                                    aria-controls="panel-{{ $key }}">{{ $label }}</button>
                            @endforeach
                        </div>

                        @foreach ($departments as $key => $d)
                            <div class="dept-panel" id="panel-{{ $key }}" data-panel="{{ $key }}" role="tabpanel"
                                aria-labelledby="tab-{{ $key }}" @if (!$loop->first) hidden @endif>

                                <div class="dept-subtabs" role="tablist" aria-label="{{ $d['name'] }} Department">
                                    @foreach ($subTabs as $sub => $label)
                                        <button type="button" role="tab" id="subtab-{{ $key }}-{{ $sub }}" data-sub="{{ $sub }}"
                                            class="dept-subtab {{ $sub === 'profile' ? 'is-active' : '' }}"
                                            aria-selected="{{ $sub === 'profile' ? 'true' : 'false' }}"
                                            aria-controls="sub-{{ $key }}-{{ $sub }}">{{ $label }}</button>
                                    @endforeach
                                </div>

                                <div id="sub-{{ $key }}-profile" data-subpanel="profile" role="tabpanel"
                                    aria-labelledby="subtab-{{ $key }}-profile">

                                    <div class="vac-intro">
                                        <span class="vm-eyebrow">Department Profile</span>
                                        <h2>{{ $d['name'] }} Department</h2>
                                        <p class="vac-lead">{{ $d['lead'] }}</p>
                                    </div>

                                    <img class="dept-cover"
                                        src="{{ asset('assets/front/imgs/departments/' . $d['photo']) }}"
                                        alt="{{ $d['name'] }} Department" loading="lazy" onerror="this.remove()">

                                    <div class="vac-text dept-text">
                                        @foreach ($d['paragraphs'] as $p)
                                            <p>{{ $p }}</p>
                                        @endforeach
                                    </div>

                                    <div class="vac-block">
                                        <div class="vac-block__head">
                                            <span class="ico"><i class="fa-solid fa-book-open-reader" aria-hidden="true"></i></span>
                                            <h3>Courses offered</h3>
                                            <em>{{ count($d['courses']) }}</em>
                                        </div>

                                        <ul class="vac-grid">
                                            @foreach ($d['courses'] as $course)
                                                <li class="vac-card">
                                                    <div class="vac-card__top">
                                                        <span class="vac-card__no">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                                        <span class="vac-card__ico"><i class="fa-solid {{ $d['icon'] }}" aria-hidden="true"></i></span>
                                                    </div>
                                                    <h4>{{ $course }}</h4>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>

                                    @if (count($d['documents']))
                                        <ul class="vac-years dept-activities">
                                            @foreach ($d['documents'] as $doc)
                                                <li>
                                                    <a href="{{ asset($pdfPath . $doc['file']) }}" target="_blank" rel="noopener">
                                                        <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                                                        <span>{{ $doc['title'] }}</span>
                                                        <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>

                                <div id="sub-{{ $key }}-faculty" data-subpanel="faculty" role="tabpanel"
                                    aria-labelledby="subtab-{{ $key }}-faculty" hidden>
                                    <div class="vac-block">
                                        <div class="vac-block__head">
                                            <span class="ico"><i class="fa-solid fa-chalkboard-user" aria-hidden="true"></i></span>
                                            <h3>{{ $d['name'] }} Faculty</h3>
                                            <em>{{ count($d['faculty']) }}</em>
                                        </div>

                                        <ul class="vac-grid">
                                            @foreach ($d['faculty'] as $f)
                                                <li class="vac-card">
                                                    <div class="vac-card__top">
                                                        <span class="dept-photo">
                                                            <span aria-hidden="true">{{ substr(preg_replace('/^(Dr|Mr|Ms)\.\s*/', '', $f['name']), 0, 1) }}</span>
                                                            <img src="{{ asset('assets/front/imgs/departments/Mathematics-Department-Faculty/' . $f['photo']) }}"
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

                                <div id="sub-{{ $key }}-activities" data-subpanel="activities" role="tabpanel"
                                    aria-labelledby="subtab-{{ $key }}-activities" hidden>
                                    <div class="vac-block">
                                        <div class="vac-block__head">
                                            <span class="ico"><i class="fa-solid fa-calendar-check" aria-hidden="true"></i></span>
                                            <h3>{{ $d['name'] }} Activities</h3>
                                            <em>{{ count($d['activities']) }}</em>
                                        </div>

                                        <ul class="vac-years dept-activities">
                                            @foreach ($d['activities'] as $a)
                                                <li>
                                                    <a href="{{ asset($pdfPath . $a['file']) }}" target="_blank" rel="noopener">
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
                        @endforeach

                        <div class="dept-panel" id="panel-activities" data-panel="activities" role="tabpanel"
                            aria-labelledby="tab-activities" hidden>
                            <div class="vac-block">
                                <div class="vac-block__head">
                                    <span class="ico"><i class="fa-solid fa-calendar-check" aria-hidden="true"></i></span>
                                    <h3>Physical Science Activities</h3>
                                    <em>{{ count($commonActivities) }}</em>
                                </div>

                                <ul class="vac-years dept-activities">
                                    @foreach ($commonActivities as $a)
                                        <li>
                                            <a href="{{ asset($pdfPath . $a['file']) }}" target="_blank" rel="noopener">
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
            var panels = document.querySelectorAll('.dept-panel');

            function activate(button, on) {
                button.classList.toggle('is-active', on);
                button.setAttribute('aria-selected', on ? 'true' : 'false');
            }

            function showSub(panel, key) {
                if (!panel.querySelector('[data-subpanel="' + key + '"]')) key = 'profile';

                panel.querySelectorAll('[data-sub]').forEach(function (button) {
                    activate(button, button.getAttribute('data-sub') === key);
                });
                panel.querySelectorAll('[data-subpanel]').forEach(function (sub) {
                    sub.hidden = sub.getAttribute('data-subpanel') !== key;
                });
            }

            function show(key, sub) {
                if (!document.getElementById('panel-' + key)) key = tabs[0].getAttribute('data-tab');

                tabs.forEach(function (tab) {
                    activate(tab, tab.getAttribute('data-tab') === key);
                });
                panels.forEach(function (panel) {
                    var on = panel.getAttribute('data-panel') === key;
                    panel.hidden = !on;
                    if (on && sub) showSub(panel, sub);
                });
            }

            function fromHash() {
                var parts = location.hash.slice(1).split('-');
                show(parts[0], parts[1] || 'profile');
            }

            tabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    var key = tab.getAttribute('data-tab');
                    var current = document.querySelector('#panel-' + key + ' [data-sub].is-active');
                    show(key);
                    history.replaceState(null, '', '#' + key + (current ? '-' + current.getAttribute('data-sub') : ''));
                });
            });

            panels.forEach(function (panel) {
                panel.querySelectorAll('[data-sub]').forEach(function (button) {
                    button.addEventListener('click', function () {
                        var sub = button.getAttribute('data-sub');
                        showSub(panel, sub);
                        history.replaceState(null, '', '#' + panel.getAttribute('data-panel') + '-' + sub);
                    });
                });
            });

            window.addEventListener('hashchange', fromHash);
            fromHash();
        })();
    </script>
@endsection