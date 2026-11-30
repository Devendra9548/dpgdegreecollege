@extends('templates.front.main')
@section('metainfo')
    <title>Arts &amp; Humanities Department | DPG Degree College</title>
    <meta name="description"
        content="Arts and Humanities Department at DPG Degree College, Gurugram – courses, department profile, faculty and activities.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/department-arts.css">
@endsection

@section('body')
    @php
        $lead = 'Economics, Sociology, History, Geography, and Physical education/Political Science are the specialty subjects in which one can pursue a graduation program in the Arts segment.';

        $paragraphs = [
            'Hindi and English being the compulsory subjects similar to the other Bachelors programs, the course offers contemporary knowledge in all these fields and choosing an option is the students’ option.',
            'The curriculum and the assessments are based on the standard operating processes set by the Governing body to ignite the zeal of acquiring knowledge in the said topics.',
        ];

        $courses = [
            ['name' => 'Master of Arts (MA) History', 'icon' => 'fa-landmark'],
            ['name' => 'Master of Arts (MA) English', 'icon' => 'fa-book'],
            ['name' => 'Master of Arts (MA) Pol. Science', 'icon' => 'fa-scale-balanced'],
            ['name' => 'Bachelor of Science (BA)', 'icon' => 'fa-graduation-cap'],
            ['name' => 'Bachelor of Library Science (B.Lib)', 'icon' => 'fa-book-open'],
            ['name' => 'Master of Library Science (M.Lib)', 'icon' => 'fa-book-bookmark'],
            ['name' => 'Bachelor of Arts - Journalism & Mass Communication (BAJMC)', 'icon' => 'fa-newspaper'],
        ];

        $faculty = [
            ['name' => 'Dr. Priya Shukla', 'role' => 'Associate Professor', 'subject' => 'Director of Law College', 'photo' => 'priya-shukla-2026.jpg'],
            ['name' => 'Dr. Reetu', 'role' => 'Assistant Professor', 'subject' => 'Head of Department', 'photo' => 'ritu-2026.jpg'],
            ['name' => 'Dr. Udita Kundu', 'role' => 'Assistant Professor', 'subject' => 'Political Science', 'photo' => 'udita-kundu-2026.jpg'],
            ['name' => 'Dr. Shailja', 'role' => 'Assistant Professor', 'subject' => 'Political Science', 'photo' => 'shailja-2026.jpg'],
            ['name' => 'Ms. Akshita Yadav', 'role' => 'Assistant Professor', 'subject' => 'History', 'photo' => 'akshita-2026.jpg'],
            ['name' => 'Ms. Shushma Thakran', 'role' => 'Assistant Professor', 'subject' => 'Sociology', 'photo' => 'shushma-thakran-2026.jpg'],
            ['name' => 'Ms. Preeti Bhardwaj', 'role' => 'Assistant Professor', 'subject' => 'English', 'photo' => 'preeti-2026.jpg'],
            ['name' => 'Dr. Jasmeet Kaur', 'role' => 'Assistant Professor', 'subject' => 'Political Science', 'photo' => 'jasmeet-kaur-2026.jpg'],
            ['name' => 'Mr. Upender', 'role' => 'Assistant Professor', 'subject' => 'Economics', 'photo' => 'upender-2026.jpg'],
            ['name' => 'Ms. Sarla Kumari', 'role' => 'Assistant Professor', 'subject' => 'Hindi', 'photo' => 'sarla-kumari-2026.jpg'],
            ['name' => 'Dr. Divya', 'role' => 'Assistant Professor', 'subject' => 'Political Science', 'photo' => 'divya-2026.jpg'],
            ['name' => 'Ms. Pooja Soni', 'role' => 'Assistant Professor', 'subject' => 'English', 'photo' => 'pooja-soni-2026.jpg'],
            ['name' => 'Ms. Pooja Yadav', 'role' => 'Assistant Professor', 'subject' => 'Sociology', 'photo' => 'pooja-yadav-2026.jpg'],
            ['name' => 'Ms. Nisha', 'role' => 'Assistant Professor', 'subject' => 'English', 'photo' => 'nisha-2026.jpg'],
            ['name' => 'Ms. Ankita Sangwan', 'role' => 'Assistant Professor', 'subject' => 'English', 'photo' => 'ankita-sangwan-2026.jpg'],
            ['name' => 'Ms. Jagriti', 'role' => 'Assistant Professor', 'subject' => 'Geography', 'photo' => 'jagriti-2026.jpg'],
            ['name' => 'Dr. Lakshi Bhardwaj', 'role' => 'Assistant Professor', 'subject' => 'English', 'photo' => 'lakshi-2026.jpg'],
            ['name' => 'Ms. Pooja', 'role' => 'Assistant Professor', 'subject' => 'History', 'photo' => 'pooja-2026.jpg'],
            ['name' => 'Ms. Nivedita Shukla', 'role' => 'Assistant Professor', 'subject' => 'History', 'photo' => 'nivedita-2026.jpg'],
            ['name' => 'Dr. Shikha', 'role' => 'Assistant Professor', 'subject' => 'Geography', 'photo' => 'shikha-2026.jpg'],
            ['name' => 'Ms. Vandana', 'role' => 'Assistant Professor', 'subject' => 'Hindi', 'photo' => 'vandana-2026.jpg'],
            ['name' => 'Ms. Sunil Malik', 'role' => 'Assistant Professor', 'subject' => 'Physical Education', 'photo' => 'sunil-malik-2026.jpg'],
            ['name' => 'Ms. Nidhi', 'role' => 'Assistant Professor', 'subject' => 'English', 'photo' => 'nidhi-2026.jpg'],
            ['name' => 'Mr. Ajay Chaudhary', 'role' => 'Assistant Professor', 'subject' => 'Physical Education', 'photo' => 'ajay-chaudhary-2026.jpg'],
            ['name' => 'Mr. Anuj', 'role' => 'Assistant Professor', 'subject' => 'Physical Education', 'photo' => 'anuj-2026.jpg'],
            ['name' => 'Ms. Kamlesh', 'role' => 'Assistant Professor', 'subject' => 'Hindi', 'photo' => 'kamlesh-2026.jpg'],
        ];

        $activities = [
            ['title' => 'Hindi Diwas Report', 'file' => 'Hindi-diwas-report.pdf'],
            ['title' => 'Report on Republic Day and National Voters', 'file' => 'Report-on-Republic-Day-and-National-Voters.pdf'],
            ['title' => 'हिन्दी दिवस मीडिया रिपोर्ट', 'file' => 'hindi-diwas-media-report.pdf'],
            ['title' => 'Departmental Sports Event in Collaboration with NSS', 'file' => 'DEPT.-GAMES-REPORT.pdf'],
            ['title' => 'Report of History Trivia Event', 'file' => 'HISTORY-TRIVIA-REPORT.pdf'],
            ['title' => 'One Day Multidisciplinary National Seminar', 'file' => 'One-Day-Multidisciplinary-National-Seminar.pdf'],
            ['title' => 'Hindi Diwas 2025 Report', 'file' => 'hindi-diwas-2025-report.pdf'],
            ['title' => 'Media Fest Report 2025', 'file' => 'media-fest-2025.pdf'],
            ['title' => 'Civil Services Day Celebration', 'file' => 'civil_services_day_celebration.pdf'],
            ['title' => 'Educational Trip to Fashion Show Report 2022', 'file' => 'educational_trip_to_fashion_show_report_2022.pdf'],
            ['title' => 'Educational Visit to EMPC Gyandarshan Report 2022', 'file' => 'educational_visit_to_empc_gyandarshan_report_2022.pdf'],
            ['title' => 'English Language Day Celebration', 'file' => 'english_language_day_celebration.pdf'],
            ['title' => 'National Media Dialogue', 'file' => 'national_media_dialogue.pdf'],
            ['title' => 'National Press Day Report 2022', 'file' => 'national_press_day_report_2022.pdf'],
            ['title' => 'Special Lecture on Importance of Journalism by Raj Verma', 'file' => 'special_lecture_on_importance_of_journalism_by_raj_verma.pdf'],
            ['title' => 'Visit to Digital News Channel 2023', 'file' => 'visit_to_digital_news_channel_2023.pdf'],
            ['title' => 'Vo-Cab Quiz', 'file' => 'vo-cab_quiz.pdf'],
            ['title' => 'World Heritage Day Celebration', 'file' => 'world_heritage_day_celebration.pdf'],
            ['title' => 'संविधान दिवस 2022', 'file' => 'samvidhan-diwas-2022.pdf'],
            ['title' => 'Vishv Hindi Diwas', 'file' => 'vishv-hindi-diwas-pics-2022.pdf'],
        ];

        $tabs = [
            'profile' => 'Department Profile',
            'faculty' => 'Faculty',
            'activities' => 'Activities',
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

    <main class="banner-page vm-page courses-page vac-page arts-page">
    <x-mainbanner 
       pagename="Arts & Humanities Department" 
       pagedesc="Arts, library science and journalism courses of DPG Degree College." 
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

                        <div class="vac-filters" id="artsTabs" role="tablist" aria-label="Arts and Humanities Department">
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
                                <h2>Arts &amp; Humanities Department</h2>
                                <p class="vac-lead">{{ $lead }}</p>
                            </div>

                            <img class="arts-cover" src="{{ asset('assets/front/imgs/departments/arts-humanities.jpg') }}"
                                alt="Faculty of the Arts and Humanities Department" loading="lazy" onerror="this.remove()">

                            <div class="vac-text arts-text">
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
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="vac-block">
                                <div class="vac-block__head">
                                    <span class="ico"><i class="fa-solid fa-trophy" aria-hidden="true"></i></span>
                                    <h3>List of Class Topper</h3>
                                </div>

                                <figure class="arts-topper">
                                    <img src="{{ asset('assets/front/imgs/departments/arts-class-topper.jpg') }}"
                                        alt="Muskan Rawat receiving the class topper award" loading="lazy" onerror="this.remove()">
                                    <figcaption>Rank 1, Muskan Rawat, M.A Political Science (4th semester)</figcaption>
                                </figure>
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
                                                <span class="arts-photo">
                                                    <span aria-hidden="true">{{ substr(preg_replace('/^(Dr|Mr|Ms)\.\s*/', '', $f['name']), 0, 1) }}</span>
                                                    <img src="{{ asset('assets/front/imgs/faculty/arts-humanities/' . $f['photo']) }}"
                                                        alt="{{ $f['name'] }}" loading="lazy" onerror="this.remove()">
                                                </span>
                                                <span class="vac-card__no">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                            </div>
                                            <h4>{{ $f['name'] }}</h4>
                                            <p class="arts-subject">{{ $f['subject'] }}</p>
                                            <span class="vac-card__dept">{{ $f['role'] }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        <div id="panel-activities" role="tabpanel" aria-labelledby="tab-activities" hidden>
                            <div class="vac-block">
                                <div class="vac-block__head">
                                    <span class="ico"><i class="fa-solid fa-calendar-check" aria-hidden="true"></i></span>
                                    <h3>Activities</h3>
                                    <em>{{ count($activities) }}</em>
                                </div>

                                <ul class="vac-years arts-activities">
                                    @foreach ($activities as $a)
                                        <li>
                                            <a href="{{ asset('assets/front/files/Arts-Humanities-Activities/' . $a['file']) }}"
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
            var tabs = document.querySelectorAll('#artsTabs [data-tab]');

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