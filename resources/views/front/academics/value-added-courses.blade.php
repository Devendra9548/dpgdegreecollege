@extends('templates.front.main')
@section('metainfo')
    <title>Value Added Courses | DPG Degree College</title>
    <meta name="description"
        content="Value Added Courses (VAC) at DPG Degree College, Gurugram – free skill-based courses in electronics, chemistry, computer science, commerce, management and more to bridge the gap between academics and industry.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    {{-- Sidebar + section styles are shared with the Courses Offered page --}}
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
@endsection

@section('body')
    @php
        $lead = 'The emerging challenges and rapid technological advancements generate a wide gap between academic and industry demand. To bridge the gap between the academic and industry need, VAC are conducted regularly in DPG Degree College.';

        $paragraphs = [
            'It is important for higher education institutions to supplement the curriculum to make students better prepared to meet industry demand as well as develop their own interests and aptitudes.',
            'DPG Degree College offers a wide variety of value-added courses. These courses are conducted by experienced faculty of DPG Degree College and enable the students to understand the expectations of industry. The sessions of these courses are generally held during weekends/summer break/winter break so that students can pursue these courses without affecting their regular classes. Keeping in mind to support the economically weaker student’s college is introducing value added courses free for all.',
        ];

        $highlights = [
            ['icon' => 'fa-industry', 'title' => 'Industry ready', 'text' => 'Bridges the gap between academic and industry demand.'],
            ['icon' => 'fa-chalkboard-user', 'title' => 'Expert faculty', 'text' => 'Conducted by experienced faculty of the college.'],
            ['icon' => 'fa-calendar-days', 'title' => 'Flexible schedule', 'text' => 'Held on weekends, summer and winter breaks.'],
            ['icon' => 'fa-hand-holding-heart', 'title' => 'Free for all', 'text' => 'No fee, so every student can benefit.'],
        ];

        $vacs = [
            ['course' => 'Basics of electronics & instrumentation', 'dept' => 'Physics', 'icon' => 'fa-microchip'],
            ['course' => 'Chemistry of Industrial Pollution & Green chemistry', 'dept' => 'Chemistry', 'icon' => 'fa-flask'],
            ['course' => 'Spreadsheet Management', 'dept' => 'Computer Science', 'icon' => 'fa-table'],
            ['course' => 'E-Commerce', 'dept' => 'Commerce', 'icon' => 'fa-cart-shopping'],
            ['course' => 'Innovation & Employability', 'dept' => 'Commerce', 'icon' => 'fa-lightbulb'],
            ['course' => 'Event planning & management', 'dept' => 'Management', 'icon' => 'fa-calendar-check'],
            ['course' => 'Food Nutrition', 'dept' => 'Bio-chemistry', 'icon' => 'fa-apple-whole'],
            ['course' => 'Quantitative aptitude 1', 'dept' => 'Mathematics', 'icon' => 'fa-calculator'],
        ];

        $depts = collect($vacs)->pluck('dept')->unique()->values();

        $years = ['2023-2024', '2022-2023', '2021-2022', '2020-2021', '2019-2020', '2018-2019', '2017-2018'];

        $stats = [
            ['num' => count($vacs), 'label' => 'Courses', 'icon' => 'fa-book-open-reader'],
            ['num' => $depts->count(), 'label' => 'Departments', 'icon' => 'fa-building-columns'],
            ['num' => 'Free', 'label' => 'For all students', 'icon' => 'fa-hand-holding-heart'],
            ['num' => count($years), 'label' => 'Years archive', 'icon' => 'fa-clock-rotate-left'],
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

    <main class="vm-page courses-page vac-page">

        {{-- Hero: same as the other pages --}}
        <section class="vm-hero">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-5">
                        <nav aria-label="breadcrumb">
                            <ol class="vm-crumb">
                                <li><a href="/">Home</a></li>
                                <li><a href="{{ route('ValueAddedCourses') }}">Academics</a></li>
                                <li aria-current="page">Value Added Courses</li>
                            </ol>
                        </nav>
                        <h1>Value Added Courses</h1>
                        <p>Free skill-based courses that prepare students for industry demand, alongside their regular
                            classes.</p>
                        <ul class="vm-badges">
                            <li><span>Approved by</span><strong>UGC</strong></li>
                            <li><span>Affiliated to</span><strong>MDU (Rohtak)</strong></li>
                            <li><span>Accredited with</span><strong>Grade 'A' by NAAC</strong></li>
                        </ul>
                    </div>
                    <div class="col-lg-7">
                        <div class="vm-hero-img">
                            <img src="/assets/front/imgs/about-us/about-us.jpg" alt="DPG Degree College students"
                                loading="lazy">
                            <div class="vm-cap">
                                <strong>20+ Years</strong>
                                <span>Of quality education in Gurugram</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Content + sidebar --}}
        <section class="co-section">
            <div class="container">
                <div class="row g-5">

                    <div class="col-lg-9">

                        {{-- Intro --}}
                        <div class="vac-intro">
                            <span class="vm-eyebrow">About</span>
                            <h2>About Value Added Courses</h2>
                            <p class="vac-lead">{{ $lead }}</p>
                        </div>

                        {{-- Stats --}}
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
                                <h3>Courses offered</h3>
                                <em id="vacCount">{{ count($vacs) }}</em>
                            </div>

                            <div class="vac-filters" role="group" aria-label="Filter courses by department">
                                <button type="button" class="vac-chip is-active" data-filter="all">All</button>
                                @foreach ($depts as $d)
                                    <button type="button" class="vac-chip" data-filter="{{ $d }}">{{ $d }}</button>
                                @endforeach
                            </div>

                            <ul class="vac-grid" id="vacGrid">
                                @foreach ($vacs as $v)
                                    <li class="vac-card" data-dept="{{ $v['dept'] }}">
                                        <div class="vac-card__top">
                                            <span class="vac-card__no">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                            <span class="vac-card__ico"><i class="fa-solid {{ $v['icon'] }}" aria-hidden="true"></i></span>
                                        </div>
                                        <h4>{{ $v['course'] }}</h4>
                                        <span class="vac-card__dept">{{ $v['dept'] }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        {{-- Previous years --}}
                        <div class="vac-block">
                            <div class="vac-block__head">
                                <span class="ico"><i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i></span>
                                <h3>Previous years</h3>
                                <em>{{ count($years) }}</em>
                            </div>

                            <ul class="vac-years">
                                @foreach ($years as $y)
                                    <li>
                                        <a href="{{ asset('assets/front/ValueAddedCourses/' . $y . '.pdf') }}"
                                            target="_blank" rel="noopener">
                                            <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                                            <span>{{ $y }}</span>
                                            <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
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

    <script>
        (function () {
            var chips = document.querySelectorAll('.vac-chip');
            var cards = document.querySelectorAll('#vacGrid .vac-card');
            var count = document.getElementById('vacCount');

            chips.forEach(function (chip) {
                chip.addEventListener('click', function () {
                    var f = chip.getAttribute('data-filter');
                    var shown = 0;

                    chips.forEach(function (c) { c.classList.remove('is-active'); });
                    chip.classList.add('is-active');

                    cards.forEach(function (card) {
                        var match = f === 'all' || card.getAttribute('data-dept') === f;
                        card.hidden = !match;
                        if (match) shown++;
                    });
                    count.textContent = shown;
                });
            });
        })();
    </script>
@endsection