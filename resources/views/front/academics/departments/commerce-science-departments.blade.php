@extends('templates.front.main')
@section('metainfo')
    <title>Commerce Department | DPG Degree College</title>
    <meta name="description"
        content="Commerce Department at DPG Degree College, Gurugram – M.Com and B.Com courses, class toppers, faculty and activities.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/department-commerce.css">
@endsection

@section('body')
    @php
        $lead = 'The Commerce Department provides a stimulating environment for an all-round development of the students.';

        $paragraphs = [
            'Dedicated faculty with a strong background in commerce and economics encourage the students to understand not just the theoretical, but also cognitive and practical applications of the subject.',
            'To expose the students to latest developments in financial and corporate sectors, the Department organizes seminars, discussions and workshops on contemporary issues.',
            'Students are encouraged to take up the responsibility for organizing academic and extracurricular events so as to enhance their administrative and leadership skills.',
        ];

        $courses = [
            ['name' => 'Master of Commerce (M.Com)', 'icon' => 'fa-graduation-cap'],
            ['name' => 'Bachelor of Commerce (B.Com)', 'icon' => 'fa-chart-line'],
            ['name' => 'Bachelor of Commerce (B.Com) Hons', 'icon' => 'fa-calculator'],
        ];

        $toppers = [
            'B.Com 4th Sem' => [
                ['caption' => 'Priya - 1st Position & Best Girl Award', 'photo' => 'priya.jpg'],
                ['caption' => 'Achal Gupta - 2nd Position', 'photo' => 'achal.jpg'],
                ['caption' => 'Monika - 3rd Position', 'photo' => 'monika.jpg'],
            ],
            'B.Com Hons 4th Sem' => [
                ['caption' => 'Vanshika - 1st Position', 'photo' => 'Vanshika.jpg'],
                ['caption' => 'Gaurav Tiwari - 2nd Position', 'photo' => 'Gaurav-Tiwari.jpg'],
            ],
            'M.Com 2nd Sem' => [
                ['caption' => 'Nisha Kumari - 1st Position', 'photo' => 'Nisha-kumari.jpg'],
            ],
            'M.Com Overall Topper' => [
                ['caption' => 'Riya - 1st, Simran - 2nd', 'photo' => 'riya.jpg'],
            ],
        ];

        $faculty = [
            ['name' => 'Dr. Priyanka Kumari', 'role' => 'HOD, Associate Professor', 'note' => '', 'photo' => 'DR.-Priyanka-Kumari.jpg'],
            ['name' => 'Dr. Shalini Arora', 'role' => 'Associate Professor', 'note' => '', 'photo' => 'Dr.-Shalini-Arora.jpg'],
            ['name' => 'Ms. Alpa Jain', 'role' => 'Assistant Professor', 'note' => '', 'photo' => 'Ms.-Alpa-Jain.jpg'],
            ['name' => 'Ms. Annu Yadav', 'role' => 'Assistant Professor', 'note' => '', 'photo' => 'Ms.-Annu-yadav.jpg'],
            ['name' => 'Ms. Geetanjali', 'role' => 'Assistant Professor', 'note' => 'Pursuing Ph.D', 'photo' => 'Ms.-Geetanjali.jpg'],
            ['name' => 'Ms. Nonika Arora', 'role' => 'Assistant Professor', 'note' => '', 'photo' => 'Ms.-Nonika-Arora.jpg'],
            ['name' => 'Ms. Ekta Yadav', 'role' => 'Assistant Professor', 'note' => '', 'photo' => 'Ms.-Ekta-Yadav.jpg'],
            ['name' => 'Dr. Preeti Saini', 'role' => 'Assistant Professor', 'note' => '', 'photo' => 'Dr.-Preeti-Saini.jpg'],
            ['name' => 'Mr. Sanchit Joon', 'role' => 'Assistant Professor', 'note' => 'Pursuing Ph.D', 'photo' => 'Mr.-Sanchit-Joon.jpg'],
            ['name' => 'Ms. Bhawna Joon', 'role' => 'Assistant Professor', 'note' => 'Pursuing Ph.D', 'photo' => 'Ms.-Bhawna-Joon.jpg'],
            ['name' => 'Ms. Somya Angel Rao', 'role' => 'Assistant Professor', 'note' => 'Pursuing Ph.D', 'photo' => 'Ms.-Somya-Angel.jpg'],
            ['name' => 'Mr. Amit Sharma', 'role' => 'Assistant Professor', 'note' => '', 'photo' => 'Mr.-Amit-Sharma.jpg'],
            ['name' => 'Ms. Latasha', 'role' => 'Assistant Professor', 'note' => '', 'photo' => 'Ms.-Latasha.jpg'],
            ['name' => 'Ms. Anju Rani', 'role' => 'Assistant Professor', 'note' => '', 'photo' => 'Ms.-Anju-Rani.jpg'],
            ['name' => 'Ms. Jyoti Jain', 'role' => 'Assistant Professor', 'note' => 'Pursuing Ph.D', 'photo' => 'Ms.-Jyoti-Jain.jpg'],
            ['name' => 'Ms. Renu Sharma', 'role' => 'Assistant Professor', 'note' => '', 'photo' => 'Ms.-Renu-sharma.jpg'],
            ['name' => 'Ms. Vinita Tomar', 'role' => 'Assistant Professor', 'note' => '', 'photo' => 'Ms.-Vinita-Tomar.jpg'],
            ['name' => 'Ms. Soni', 'role' => 'Assistant Professor', 'note' => '', 'photo' => 'Ms.-Soni.jpg'],
            ['name' => 'Ms. Shikha Sharma', 'role' => 'Assistant Professor', 'note' => '', 'photo' => 'Ms.-Shikha-Sharma.jpg'],
            ['name' => 'Ms. Babita', 'role' => 'Assistant Professor', 'note' => '', 'photo' => 'Ms.-Babita.jpg'],
            ['name' => 'Ms. Komal', 'role' => 'Assistant Professor', 'note' => '', 'photo' => 'Ms.-Komal-1.jpg'],
            ['name' => 'Ms. Rekha', 'role' => 'Assistant Professor', 'note' => '', 'photo' => 'rekha.jpg'],
            ['name' => 'Dr. Monika Yadav', 'role' => 'Assistant Professor', 'note' => '', 'photo' => 'monika.jpg'],
            ['name' => 'Ms. Sumiti', 'role' => 'Assistant Professor', 'note' => '', 'photo' => 'sumiti.jpg'],
        ];

        $activities = [
            ['title' => 'Budget Manthan Report 26', 'file' => 'Budget_manthan_Report_26.pdf'],
            ['title' => 'Visit to “Bharat Ka Share Bazar” Pavilion at the International Trade Fair 2025', 'file' => 'PROPOSAL-1.pdf'],
            ['title' => 'One-Day Seminar on Financial Literacy and Investor Awareness', 'file' => 'Event-Report-Oct-82025.pdf'],
            ['title' => 'Nirmaan 2.0 – Business Quiz Competition in Sushant University', 'file' => 'sushant-university.pdf'],
            ['title' => 'Report for Blind School Outreach Activity', 'file' => 'report-for-blind-school-outreach-activity.pdf'],
            ['title' => 'Outreach Activity Khushboo Welfare Society', 'file' => 'Outreach-Activity-Khushboo-welfare-Society.pdf'],
            ['title' => 'COMMFEST 2024 Event Report', 'file' => 'COMMFEST-2024-Event-Report.pdf'],
            ['title' => 'Debate Competition 2024', 'file' => 'DEBATE-COMPETITION-2024.pdf'],
            ['title' => 'Educational Visit to Dainik Jagran Event to University of Delhi 2024', 'file' => 'Educational-visit-to-Dainik-Jagran-Event-to-University-of-Delhi-2024.pdf'],
            ['title' => 'Extension Lecture on GST in Collaboration with NDLI 2024', 'file' => 'Extension-Lecture-on-GST-in-collaboration-with-NDLI-2024.pdf'],
            ['title' => 'Intra Department Ad-Mad Show Competition 2024', 'file' => 'INTRA-DEPARTMENT-AD-MAD-SHOW-COMPETITION-2024.pdf'],
            ['title' => 'Parle G Industrial Visit 2024', 'file' => 'Parle-G-Industrial-Visit-2024.pdf'],
            ['title' => 'Seminar on Budget Manthan NDLI Club (Kharagpur) and IQAC Cell 2024', 'file' => 'Seminar-on-BUDGET-Manthan-NDLI-CLUB-Kharagpur-and-IQAC-cell-2024.pdf'],
            ['title' => 'State Level Quiz Competition at KLP College (Rewari) 2024', 'file' => 'State-Level-Quiz-Competition-at-KLP-College-Rewari-2024.pdf'],
            ['title' => 'Debate Competition on “Demonetization”', 'file' => 'debate_competition_on.pdf'],
            ['title' => 'Essay Writing Competition', 'file' => 'essay_writing_competition.pdf'],
            ['title' => 'Extension Lecture on GST', 'file' => 'extension_lecture_on_gst.pdf'],
            ['title' => 'Inter Departmental Quiz Competition', 'file' => 'inter_departmental_quiz_competition.pdf'],
            ['title' => 'ISFM Stock Market Institute Visit', 'file' => 'isfm_stock_market_institute_visit.pdf'],
            ['title' => 'One Day Workshop on Planning and Framing of Research Paper and Research Proposal', 'file' => 'one_day_workshop_on_planning_and_framing_of_research_paper_and_research_proposal.pdf'],
            ['title' => 'Poster Making Competition Budget 2023', 'file' => 'poster_making_competition_budget_2023.pdf'],
            ['title' => 'Shark Tank', 'file' => 'shark_tank.pdf'],
            ['title' => 'Webinar on Innovation in Financial Management', 'file' => 'webinar_on_innovation_in_financial_management.pdf'],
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

    <main class="banner-page vm-page courses-page vac-page com-page">
    <x-mainbanner 
       pagename="Commerce Department" 
       pagedesc="M.Com and B.Com courses of DPG Degree College." 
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

                        <div class="vac-filters" id="comTabs" role="tablist" aria-label="Commerce Department">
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
                                <h2>Commerce Department</h2>
                                <p class="vac-lead">{{ $lead }}</p>
                            </div>

                            <img class="com-cover" src="{{ asset('assets/front/imgs/departments/commerce.jpg') }}"
                                alt="Commerce Department" loading="lazy" onerror="this.remove()">

                            <div class="vac-text com-text">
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
                                    <h3>List of Class Toppers</h3>
                                </div>

                                @foreach ($toppers as $group => $students)
                                    <h4 class="com-group">{{ $group }}</h4>
                                    <div class="com-toppers">
                                        @foreach ($students as $t)
                                            <figure class="com-topper">
                                                <img src="{{ asset('assets/front/imgs/departments/commerce-toppers/' . $t['photo']) }}"
                                                    alt="{{ $t['caption'] }}" loading="lazy" onerror="this.remove()">
                                                <figcaption>{{ $t['caption'] }}</figcaption>
                                            </figure>
                                        @endforeach
                                    </div>
                                @endforeach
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
                                                <span class="com-photo">
                                                    <span aria-hidden="true">{{ substr(preg_replace('/^(Dr|Mr|Ms)\.\s*/', '', $f['name']), 0, 1) }}</span>
                                                    <img src="{{ asset('assets/front/imgs/faculty/' . $f['photo']) }}"
                                                        alt="{{ $f['name'] }}" loading="lazy" onerror="this.remove()">
                                                </span>
                                                <span class="vac-card__no">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                            </div>
                                            <h4>{{ $f['name'] }}</h4>
                                            @if ($f['note'])
                                                <p class="com-note">{{ $f['note'] }}</p>
                                            @endif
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

                                <ul class="vac-years com-activities">
                                    @foreach ($activities as $a)
                                        <li>
                                            <a href="{{ asset('assets/front/files/Commerce-Department-Activities/' . $a['file']) }}"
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
            var tabs = document.querySelectorAll('#comTabs [data-tab]');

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