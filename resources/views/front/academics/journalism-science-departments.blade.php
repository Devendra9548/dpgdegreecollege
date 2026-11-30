@extends('templates.front.main')
@section('metainfo')
    <title>Department of Journalism and Mass Communication | DPG Degree College</title>
    <meta name="description"
        content="Department of Journalism and Mass Communication at DPG Degree College, Gurugram – department profile and faculty.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/journalism-department.css">
@endsection

@section('body')
    @php
        $lead = 'The Department of Journalism and Mass Communication at DPG Degree College focuses on developing students’ communication, creative and media-related skills.';

        $paragraphs = [
            'The department aims to provide a strong foundation in journalism, digital media, advertising, public relations and mass communication through a combination of theoretical knowledge and practical exposure.',
            'It encourages creativity, critical thinking, ethical journalism and industry-oriented learning to prepare students for diverse career opportunities in the evolving media landscape.',
        ];

        $faculty = [
            ['name' => 'Dr. Pardeep Kumar', 'role' => 'Head of Department', 'photo' => 'pardeep-kumar-2026.jpg'],
            ['name' => 'Ms. Neelam Painuly', 'role' => 'Assistant Professor', 'photo' => 'neelam-painuly-2026.jpg'],
            ['name' => 'Mr. Shokeen Khan', 'role' => 'Assistant Professor', 'photo' => 'shokeen-khan-2026.jpg'],
            ['name' => 'Ms. Shreya', 'role' => 'Assistant Professor', 'photo' => 'shreya-2026.jpg'],
            ['name' => 'Ms. Mehak Kashyap', 'role' => 'Assistant Professor', 'photo' => 'mehak-kashyap-2026.jpg'],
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

    <main class="banner-page vm-page courses-page vac-page jmc-page">
    <x-mainbanner 
       pagename="Journalism & Mass Communication" 
       pagedesc="Department of Journalism and Mass Communication, DPG Degree College." 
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

                        <div class="vac-filters" id="jmcTabs" role="tablist" aria-label="Department of Journalism and Mass Communication">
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
                                <h2>Department of Journalism and Mass Communication</h2>
                                <p class="vac-lead">{{ $lead }}</p>
                            </div>

                            <div class="vac-text">
                                @foreach ($paragraphs as $p)
                                    <p>{{ $p }}</p>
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
                                                <span class="jmc-photo">
                                                    <span aria-hidden="true">{{ substr(preg_replace('/^(Dr|Mr|Ms)\.\s*/', '', $f['name']), 0, 1) }}</span>
                                                    <img src="{{ asset('assets/front/imgs/faculty/journalism/' . $f['photo']) }}"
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
            var tabs = document.querySelectorAll('#jmcTabs [data-tab]');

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