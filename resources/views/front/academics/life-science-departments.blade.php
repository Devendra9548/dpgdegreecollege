@extends('templates.front.main')
@section('metainfo')
    <title>Life Science Department | DPG Degree College</title>
    <meta name="description"
        content="Life Science Department at DPG Degree College, Gurugram – Botany, Zoology and Bio-Chemistry departments with courses, faculty and activities.">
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
            'lifescience' => [
                'name' => 'Life Science',
                'icon' => 'fa-dna',
                'photo' => 'life-science.jpg',
                'tabs' => [
                    'profile' => 'Department Profile',
                    'activities' => 'Activities',
                    'faculty' => 'Faculty',
                    'courses' => 'Courses offered',
                ],
                'lead' => 'The Life Science Department offers undergraduate programmes in Botany, Zoology, Chemistry and Geology, and postgraduate programmes in Biotechnology, Biochemistry, Botany and Zoology.',
                'paragraphs' => [
                    'With state-of-the-art laboratories, experienced faculty and a balanced curriculum, the department builds knowledge of biological sciences along with practical skills.',
                    'Research, internships and fieldwork help students develop critical thinking and analytical skills.',
                    'Students can build careers in research, teaching, environmental conservation, healthcare, agriculture and biotechnology, or continue to M.Sc, M.Tech or Ph.D in Life Sciences.',
                ],
                'courses' => [
                    'B.Sc Life Science',
                    'M.Sc Zoology',
                    'M.Sc Botany',
                    'M.Sc Biochemistry',
                    'M.Sc Biotechnology',
                ],
                'faculty' => [
                    ['name' => 'Dr. Amita Singh', 'role' => 'Head of Department', 'qualification' => 'M.Sc, Ph.D', 'specialization' => 'Plant Physiology & Biochemistry', 'photo' => 'anita-singh.jpg'],
                    ['name' => 'Ms. Swati Sharma', 'role' => 'Assistant Professor', 'qualification' => 'M.Sc, NET, GATE', 'specialization' => 'Reproduction & Aging', 'photo' => 'swati-sharma.jpg'],
                    ['name' => 'Dr. Rekha Dhull', 'role' => 'Associate Professor', 'qualification' => 'M.Sc, Ph.D', 'specialization' => 'Biochemistry', 'photo' => 'rekha-dhull.jpg'],
                    ['name' => 'Dr. Anita Chauhan', 'role' => 'Associate Professor', 'qualification' => 'M.Sc, Ph.D', 'specialization' => 'Cryptogamic Botany & Phytochemistry', 'photo' => 'anita-chouhan.jpg'],
                    ['name' => 'Ms. Nidhi Jain', 'role' => 'Assistant Professor', 'qualification' => 'M.Sc, B.Ed.', 'specialization' => 'Anatomy and Diversity', 'photo' => 'nidhi-jain.jpg'],
                    ['name' => 'Dr. Tulika Dahiya', 'role' => 'Assistant Professor', 'qualification' => 'M.Sc, Ph.D', 'specialization' => 'Enzymology, Nanotechnology, Biosensors and Enzyme Therapy', 'photo' => 'tulika-dahiya.jpg'],
                    ['name' => 'Dr. Uzma Sayyed', 'role' => 'Assistant Professor', 'qualification' => 'M.Sc, Ph.D', 'specialization' => 'Biotechnology with specialization in Immunology', 'photo' => 'uzma-sayyed.jpg'],
                    ['name' => 'Dr. Anju Kumari', 'role' => 'Assistant Professor', 'qualification' => 'M.Sc, Ph.D', 'specialization' => 'Mycology & Taxonomy', 'photo' => 'anju-kumari.jpg'],
                    ['name' => 'Ms. Nidhi Garg', 'role' => 'Assistant Professor', 'qualification' => 'M.Sc, GATE', 'specialization' => 'Reproduction and Biology', 'photo' => 'nidhi-garg.jpg'],
                    ['name' => 'Dr. Alka Khichi', 'role' => 'Assistant Professor', 'qualification' => 'M.Sc, NET, GATE, Ph.D', 'specialization' => 'Biotechnology and Bioinformatics', 'photo' => 'alka.jpg'],
                    ['name' => 'Dr. Rizwana Rehsawla', 'role' => 'Assistant Professor', 'qualification' => 'M.Sc, NET, GATE, Ph.D', 'specialization' => 'Molecular Biology and Biotechnology', 'photo' => 'rizwana.jpg'],
                    ['name' => 'Dr. Priyanka', 'role' => 'Assistant Professor', 'qualification' => 'M.Sc, NET, GATE, Ph.D', 'specialization' => 'Toxicology and Animal Behavior', 'photo' => 'priyanka.jpg'],
                    ['name' => 'Dr. Jyoti', 'role' => 'Assistant Professor', 'qualification' => 'M.Sc, Ph.D', 'specialization' => 'Biosensor and Nanotechnology', 'photo' => 'jyoti.jpg'],
                    ['name' => 'Ms. Priya Sharma', 'role' => 'Assistant Professor', 'qualification' => 'M.Sc, B.Ed.', 'specialization' => 'Geology', 'photo' => 'priya-sharma.jpg'],
                    ['name' => 'Ms. Lalita', 'role' => 'Lab Attendant (Biochem)', 'qualification' => 'Post Graduate', 'specialization' => '', 'photo' => 'lalita.jpg'],
                    ['name' => 'Ms. Shweta', 'role' => 'Lab Attendant (Botany)', 'qualification' => 'Post Graduate', 'specialization' => '', 'photo' => 'shweta.jpg'],
                    ['name' => 'Ms. Palak', 'role' => 'Lab Attendant (Zoology)', 'qualification' => 'Post Graduate', 'specialization' => '', 'photo' => 'palak.jpg'],
                ],
                'activities' => [
                    ['title' => 'World Ozone Day 2026', 'file' => 'World-Ozone-Day-2026.pdf'],
                    ['title' => 'National Wildlife Week', 'file' => 'National-Wildlife-Week.pdf'],
                    ['title' => 'Plantation Drive 2026', 'file' => 'Plantaion-drive-2026.pdf'],
                    ['title' => 'One Day Visit to Amrit Udyan', 'file' => 'one-day-visit-to-Amrit-Udyan.pdf'],
                    ['title' => 'Science Day 2026 Event Report', 'file' => 'Science-day-2026-Event-report.pdf'],
                    ['title' => 'Star of the Department', 'file' => 'Star-of-the-department.pdf'],
                    ['title' => 'Activity Report – \'Turn Waste into Worth\' Seminar', 'file' => 'ACTIVITY-REPORT-Turn-waste-into-worth-Seminar.pdf'],
                ],
            ],
            'botany' => [
                'name' => 'Botany',
                'icon' => 'fa-seedling',
                'photo' => 'botany.jpg',
                'tabs' => [
                    'profile' => 'Department Profile',
                    'faculty' => 'Faculty',
                    'activities' => 'Activities',
                ],
                'lead' => 'The Botany Department focuses on fundamental research and teaching about plant populations, communities and ecosystems, which are key components of the environment.',
                'paragraphs' => [
                    'Faculty research covers basic and applied topics relevant to the state, the nation and the world.',
                    'The vision of the department is to conduct innovative research, teaching and outreach on life processes, with a focus on plants and their environments.',
                    'Its mission is to build an environment of excellence by attracting and supporting outstanding students, faculty and staff.',
                ],
                'courses' => [
                    'Master of Science (M.Sc.) in Botany',
                    'Bachelor of Science (B.Sc) Medical',
                ],
                'faculty' => [
                    ['name' => 'Dr. Amita Singh', 'role' => 'Head of Department', 'qualification' => 'M.Sc, Ph.D', 'specialization' => '', 'photo' => 'Dr-Amita-Singh.jpg'],
                    ['name' => 'Dr. Anita Chauhan', 'role' => 'Assistant Professor', 'qualification' => 'M.Sc, Ph.D', 'specialization' => '', 'photo' => 'Dr-Anita-Chauhan.jpg'],
                    ['name' => 'Ms. Nidhi Jain', 'role' => 'Assistant Professor', 'qualification' => 'M.Sc, B.Ed.', 'specialization' => '', 'photo' => 'Ms-Nidhi-Jain.jpg'],
                    ['name' => 'Dr. Uzma Sayyed', 'role' => 'Assistant Professor', 'qualification' => 'M.Sc, Ph.D', 'specialization' => '', 'photo' => 'Dr-Uzma-Sayyed.jpg'],
                    ['name' => 'Dr. Anju Kumari', 'role' => 'Assistant Professor', 'qualification' => 'M.Sc, Ph.D', 'specialization' => '', 'photo' => 'Dr-Anju-Kumari.jpg'],
                    ['name' => 'Ms. Priya Sharma', 'role' => 'Assistant Professor', 'qualification' => 'M.Sc, B.Ed.', 'specialization' => '', 'photo' => 'Ms-Priya-Sharma.jpg'],
                    ['name' => 'Ms. Niketa', 'role' => 'Lab Attendant', 'qualification' => 'Post Graduate', 'specialization' => '', 'photo' => 'Ms-Niketa.jpg'],
                ],
                'activities' => [
                    ['title' => 'Botany Department Activities 2024-25', 'file' => 'Botany-dpt-activities-2024-25.pdf'],
                    ['title' => 'Changing Scenario of Gardening Business', 'file' => 'changing_scenario_of_gardening_business.pdf'],
                    ['title' => 'Ecosystem Restoration', 'file' => 'ecosystem_restoration.pdf'],
                    ['title' => 'Extension Lecture by Dr. Bijender Singh', 'file' => 'extension_lecture_by_dr_bijender_singh.pdf'],
                    ['title' => 'Go Green Initiative', 'file' => 'go_green_initiative.pdf'],
                    ['title' => 'Hands on Training', 'file' => 'hands_on_training.pdf'],
                    ['title' => 'National Science Day', 'file' => 'national_science_day.pdf'],
                    ['title' => 'National Webinar on Ozone Day', 'file' => 'national_webinar_on_ozone_day.pdf'],
                    ['title' => 'Visit to Arawali Biodiversity Park', 'file' => 'visit_to_arawali_biodiversity_park.pdf'],
                    ['title' => 'Visit to IGIB', 'file' => 'visit_to_igib.pdf'],
                    ['title' => 'World Food Day', 'file' => 'world_food_day.pdf'],
                ],
            ],
            'zoology' => [
                'name' => 'Zoology',
                'icon' => 'fa-paw',
                'photo' => 'zoology.jpg',
                'tabs' => [
                    'profile' => 'Department Profile',
                    'faculty' => 'Faculty',
                    'activities' => 'Activities',
                ],
                'lead' => 'The Zoology Department offers a basic and comprehensive approach to skill development in apiculture, sericulture, aquarium and fish keeping, medical diagnostics, food, nutrition and health, and research methodology.',
                'paragraphs' => [
                    'Teaching and research cover recent advances and the needs of the regional population.',
                    'The department also guides students interested in self-employment and entrepreneurship, such as small businesses in poultry farm management, vermiculture and vermicomposting, sericulture or beekeeping.',
                ],
                'courses' => [
                    'Master of Science (M.Sc.) in Zoology',
                    'Bachelor of Science (B.Sc) Medical',
                ],
                'faculty' => [
                    ['name' => 'Ms. Swati Sharma', 'role' => 'Assistant Professor and HOD', 'qualification' => '', 'specialization' => '', 'photo' => 'Ms.-Swati-Sharma.jpg'],
                    ['name' => 'Dr. Kritika Sharma', 'role' => 'Assistant Professor', 'qualification' => '', 'specialization' => '', 'photo' => 'Dr.-Kritika-Sharma.jpg'],
                    ['name' => 'Dr. Asha Rani', 'role' => 'Assistant Professor', 'qualification' => '', 'specialization' => '', 'photo' => 'Dr.-Asha-Rani.jpg'],
                    ['name' => 'Ms. Komal', 'role' => 'Assistant Professor', 'qualification' => '', 'specialization' => '', 'photo' => 'Ms.-Komal.jpg'],
                    ['name' => 'Ms. Nidhi Garg', 'role' => 'Assistant Professor', 'qualification' => '', 'specialization' => '', 'photo' => 'Ms.-Nidhi-Garg.jpg'],
                ],
                'activities' => [
                    ['title' => 'Field Visit to Sultanpur National Park', 'file' => 'field_visit_to_sultanpur_national_park.pdf'],
                    ['title' => 'Interdisciplinary Hands', 'file' => 'interdisciplinary_hands.pdf'],
                    ['title' => 'Laboratory Visit', 'file' => 'laboratory_visit.pdf'],
                    ['title' => 'World Environment Day Celebration', 'file' => 'world_environment_day_celebration.pdf'],
                ],
            ],
            'biochemistry' => [
                'name' => 'Bio-Chemistry',
                'icon' => 'fa-vial',
                'photo' => 'bio-chemistry.jpg',
                'tabs' => [
                    'profile' => 'Department Profile',
                    'faculty' => 'Faculty',
                    'activities' => 'Activities',
                ],
                'lead' => 'The Bio-Chemistry Department aims to provide high quality teaching through classroom instruction, audio-visual aids and hands on training in biochemistry and related biological subjects.',
                'paragraphs' => [
                    'Postgraduate students are encouraged to pursue research and innovation for social welfare and sustainable health.',
                    'Faculty mentor students in groups and guide them towards their higher education goals.',
                ],
                'courses' => [
                    'Master of Science (M.Sc.) in Bio-Chemistry',
                ],
                'faculty' => [
                    ['name' => 'Dr. Rekha Dhull', 'role' => 'HOD', 'qualification' => '', 'specialization' => '', 'photo' => 'DR.-REKHA-DHULL.jpg'],
                    ['name' => 'Dr. Tulika Dahiya', 'role' => 'Assistant Professor', 'qualification' => '', 'specialization' => '', 'photo' => 'tulika.jpg'],
                    ['name' => 'Mr. Dinesh', 'role' => 'Assistant Professor', 'qualification' => '', 'specialization' => '', 'photo' => 'dinesh.jpg'],
                    ['name' => 'Ms. Lalita Jiwal', 'role' => 'Lab Attendant', 'qualification' => '', 'specialization' => '', 'photo' => 'lalita.jpg'],
                ],
                'activities' => [
                    ['title' => 'ESIC Faridabad 2024', 'file' => 'ESIC-FARIDABAD_2024.pdf'],
                    ['title' => 'World Food Day 2024', 'file' => 'WORLD-FOOD-DAY_2024.pdf'],
                    ['title' => 'Food Day 2023', 'file' => 'FOOD-DAY-2023.pdf'],
                    ['title' => 'Extension Lecture on Bio', 'file' => 'extension_lecture_on_bio.pdf'],
                    ['title' => 'Food Day', 'file' => 'food_day.pdf'],
                    ['title' => 'Ozone Day', 'file' => 'ozone_day.pdf'],
                    ['title' => 'Prime Lab Visit', 'file' => 'prime_lab_visit.pdf'],
                    ['title' => 'World Environment Day', 'file' => 'world_environment_day.pdf'],
                ],
            ],
        ];

        $pdfPath = 'assets/front/files/Life-Science-Activities/';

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

    <main class="banner-page vm-page courses-page vac-page life-page">
    <x-mainbanner 
       pagename="Life Science Department" 
       pagedesc="Botany, Zoology and Bio-Chemistry departments of DPG Degree College." 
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

                        <div class="vac-filters" id="lifeTabs" role="tablist" aria-label="Life Science Department">
                            @foreach ($departments as $key => $d)
                                <button type="button" role="tab" id="tab-{{ $key }}" data-tab="{{ $key }}"
                                    class="vac-chip {{ $loop->first ? 'is-active' : '' }}"
                                    aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                                    aria-controls="panel-{{ $key }}">{{ $d['name'] }}</button>
                            @endforeach
                        </div>

                        @foreach ($departments as $key => $d)
                            @php
                                $coursesIn = isset($d['tabs']['courses']) ? 'courses' : 'profile';
                            @endphp

                            <div class="life-panel" id="panel-{{ $key }}" data-panel="{{ $key }}" role="tabpanel"
                                aria-labelledby="tab-{{ $key }}" {{ $loop->first ? '' : 'hidden' }}>

                                <div class="life-subtabs" role="tablist" aria-label="{{ $d['name'] }} Department">
                                    @foreach ($d['tabs'] as $sub => $label)
                                        <button type="button" role="tab" id="subtab-{{ $key }}-{{ $sub }}" data-sub="{{ $sub }}"
                                            class="life-subtab {{ $sub === 'profile' ? 'is-active' : '' }}"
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

                                    <img class="life-cover"
                                        src="{{ asset('assets/front/imgs/departments/' . $d['photo']) }}"
                                        alt="{{ $d['name'] }} Department" loading="lazy" onerror="this.remove()">

                                    <div class="vac-text life-text">
                                        @foreach ($d['paragraphs'] as $p)
                                            <p>{{ $p }}</p>
                                        @endforeach
                                    </div>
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
                                                        <span class="life-photo">
                                                            <span aria-hidden="true">{{ substr(preg_replace('/^(Dr|Mr|Ms)\.\s*/', '', $f['name']), 0, 1) }}</span>
                                                            <img src="{{ asset('assets/front/imgs/faculty/' . $key . '/' . $f['photo']) }}"
                                                                alt="{{ $f['name'] }}" loading="lazy" onerror="this.remove()">
                                                        </span>
                                                        <span class="vac-card__no">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                                    </div>
                                                    <h4>{{ $f['name'] }}</h4>
                                                    @if ($f['qualification'])
                                                        <p class="life-qual">{{ $f['qualification'] }}</p>
                                                    @endif
                                                    @if ($f['specialization'])
                                                        <p class="life-spec"><strong>Specialization:</strong> {{ $f['specialization'] }}</p>
                                                    @endif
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

                                        <ul class="vac-years life-activities">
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

                                <div id="sub-{{ $key }}-courses" data-subpanel="{{ $coursesIn }}"
                                    {{ $coursesIn === 'profile' ? '' : 'hidden' }}>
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
                                </div>

                            </div>
                        @endforeach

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
            var tabs = document.querySelectorAll('#lifeTabs [data-tab]');
            var panels = document.querySelectorAll('.life-panel');

            function activate(button, on) {
                button.classList.toggle('is-active', on);
                button.setAttribute('aria-selected', on ? 'true' : 'false');
            }

            function showSub(panel, key) {
                if (!panel.querySelector('[data-sub="' + key + '"]')) key = 'profile';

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
                    history.replaceState(null, '', '#' + key + '-' + current.getAttribute('data-sub'));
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