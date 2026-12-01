@extends('templates.front.main')
@section('metainfo')
    <title>Faculty | DPG Degree College</title>
    <meta name="description"
        content="Faculty of DPG Degree College, Gurugram – administrative, teaching and non-teaching staff.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/faculty.css">
@endsection

@section('body')
    @php
        $tabs = [
            [
                'id' => 'admin',
                'label' => 'Administrative',
                'icon' => 'fa-user-tie',
                'groups' => [
                    [
                        'id' => 'administration',
                        'title' => 'Administrative',
                        'people' => [
                            ['name' => 'Dr. S.S. Boken', 'role' => 'Principal'],
                            ['name' => 'Mr. Ashok Gogia', 'role' => 'Registrar'],
                            ['name' => 'Dr. Dharmbir Singh', 'role' => 'Dean Academics'],
                        ],
                    ],
                ],
            ],
            [
                'id' => 'teaching',
                'label' => 'Teaching Staff',
                'icon' => 'fa-chalkboard-user',
                'groups' => [
                    [
                        'id' => 'history',
                        'title' => 'History',
                        'people' => [
                            ['name' => 'Dr. Priya Shukla', 'role' => 'Head of Department'],
                            ['name' => 'Ms. Reetu', 'role' => 'Assistant Professor'],
                        ],
                    ],
                    [
                        'id' => 'english',
                        'title' => 'English',
                        'people' => [
                            ['name' => 'Ms. Saloni Parmar', 'role' => 'Assistant Professor'],
                            ['name' => 'Ms. Pooja Soni', 'role' => 'Assistant Professor'],
                            ['name' => 'Dr. Vaishali Dahiya', 'role' => 'Assistant Professor'],
                        ],
                    ],
                    [
                        'id' => 'economics',
                        'title' => 'Economics',
                        'people' => [
                            ['name' => 'Mr. Upender Saini', 'role' => 'Assistant Professor'],
                        ],
                    ],
                    [
                        'id' => 'political-science',
                        'title' => 'Political Science',
                        'people' => [
                            ['name' => 'Dr. Jyoti', 'role' => 'Assistant Professor'],
                            ['name' => 'Mr. Hemant Kumar', 'role' => 'Assistant Professor'],
                        ],
                    ],
                    [
                        'id' => 'sociology',
                        'title' => 'Sociology',
                        'people' => [
                            ['name' => 'Ms. Rama', 'role' => 'Assistant Professor'],
                        ],
                    ],
                    [
                        'id' => 'geography',
                        'title' => 'Geography',
                        'people' => [
                            ['name' => 'Dr. Manisha Tiwari', 'role' => 'Assistant Professor'],
                        ],
                    ],
                    [
                        'id' => 'hindi',
                        'title' => 'Hindi',
                        'people' => [
                            ['name' => 'Dr. Aarti Rani Prajapati', 'role' => 'Assistant Professor'],
                            ['name' => 'Ms. Kamlesh Kumari', 'role' => 'Assistant Professor'],
                        ],
                    ],
                    [
                        'id' => 'physical-education',
                        'title' => 'Physical Education',
                        'people' => [
                            ['name' => 'Ms. Sunil Malik', 'role' => 'Assistant Professor'],
                            ['name' => 'Mr. Ravinder Kumar', 'role' => 'Assistant Professor'],
                        ],
                    ],
                    [
                        'id' => 'journalism',
                        'title' => 'Journalism and Mass Communication',
                        'people' => [
                            ['name' => 'Ms. Shreya Singh', 'role' => 'Assistant Professor'],
                            ['name' => 'Ms. Arushi', 'role' => 'Assistant Professor'],
                        ],
                    ],
                    [
                        'id' => 'library-science',
                        'title' => 'Library Science',
                        'people' => [
                            ['name' => 'Ms. Gunjan Sharma', 'role' => 'Assistant Professor'],
                            ['name' => 'Ms. Prabha Sharma', 'role' => 'Librarian'],
                        ],
                    ],
                    [
                        'id' => 'bio-chemistry',
                        'title' => 'Bio Chemistry',
                        'people' => [
                            ['name' => 'Dr. Tulika Dahia', 'role' => 'Head of Department'],
                            ['name' => 'Dr. Rekha Dhull', 'role' => 'Assistant Professor'],
                        ],
                    ],
                    [
                        'id' => 'chemistry',
                        'title' => 'Chemistry',
                        'people' => [
                            ['name' => 'Dr. Reena', 'role' => 'Head of Department'],
                            ['name' => 'Dr. Lalit Kumar', 'role' => 'Assistant Professor'],
                            ['name' => 'Dr. Ginni Rani', 'role' => 'Assistant Professor'],
                            ['name' => 'Ms. Preeti Goel', 'role' => 'Assistant Professor'],
                            ['name' => 'Ms. Vaishali Chugh', 'role' => 'Assistant Professor'],
                            ['name' => 'Mr. Keshav Kumar', 'role' => 'Assistant Professor'],
                            ['name' => 'Ms. Versha Bhardwaj', 'role' => 'Assistant Professor'],
                            ['name' => 'Dr. Diksha Sachdeva', 'role' => 'Assistant Professor'],
                        ],
                    ],
                    [
                        'id' => 'commerce',
                        'title' => 'Commerce',
                        'people' => [
                            ['name' => 'Dr. Priyanka Kumari', 'role' => 'Associate Professor (HOD)'],
                            ['name' => 'Dr. Devkanya Gupta', 'role' => 'Assistant Professor'],
                            ['name' => 'Dr. Shalini Arora', 'role' => 'Assistant Professor'],
                            ['name' => 'Ms. Alpa Jain', 'role' => 'Assistant Professor'],
                            ['name' => 'Dr. Gazal Kundu', 'role' => 'Assistant Professor'],
                            ['name' => 'Ms. Nonika', 'role' => 'Assistant Professor'],
                            ['name' => 'Ms. Annu Yadav', 'role' => 'Assistant Professor'],
                            ['name' => 'Mr. Sanchit Joon', 'role' => 'Assistant Professor (Pursuing Ph.D)'],
                            ['name' => 'Ms. Bhawna Joon', 'role' => 'Assistant Professor (Pursuing Ph.D)'],
                            ['name' => 'Ms. Somya Angel Rao', 'role' => 'Assistant Professor (Pursuing Ph.D)'],
                            ['name' => 'Ms. Geetanjali', 'role' => 'Assistant Professor (Pursuing Ph.D)'],
                            ['name' => 'Ms. Preeti Sharma', 'role' => 'Assistant Professor'],
                            ['name' => 'Mr. Amit', 'role' => 'Assistant Professor'],
                            ['name' => 'Ms. Ekta Yadav', 'role' => 'Assistant Professor'],
                            ['name' => 'Ms. Renu Sharma', 'role' => 'Assistant Professor'],
                            ['name' => 'Ms. Deepti', 'role' => 'Assistant Professor'],
                            ['name' => 'Ms. Sangeeta', 'role' => 'Assistant Professor'],
                            ['name' => 'Ms. Latasha', 'role' => 'Assistant Professor'],
                            ['name' => 'Ms. Anju', 'role' => 'Assistant Professor'],
                            ['name' => 'Ms. Renuka', 'role' => 'Assistant Professor'],
                            ['name' => 'Ms. Babita', 'role' => 'Assistant Professor'],
                            ['name' => 'Ms. Priti Saini', 'role' => 'Assistant Professor (Pursuing Ph.D)'],
                            ['name' => 'Ms. Komal', 'role' => 'Assistant Professor'],
                        ],
                    ],
                    [
                        'id' => 'computer-science',
                        'title' => 'Computer Science',
                        'people' => [
                            ['name' => 'Dr. Yashpal', 'role' => 'Head of Department', 'info' => 'B.Tech, M.Tech, Ph.D | Experience: 22 years'],
                            ['name' => 'Dr. Navita', 'role' => 'Assistant Professor', 'info' => 'BCA, MCA, Ph.D | Experience: 6 years'],
                            ['name' => 'Ms. Deepika', 'role' => 'Assistant Professor', 'info' => 'B.Tech, M.Tech | Experience: 9 years'],
                            ['name' => 'Ms. Shivani', 'role' => 'Assistant Professor', 'info' => 'BCA, MCA | Experience: 8 years'],
                            ['name' => 'Ms. Priti Kataria', 'role' => 'Assistant Professor', 'info' => 'B.Tech, M.Tech | Experience: 6 years'],
                            ['name' => 'Ms. Ekta Yadav', 'role' => 'Assistant Professor', 'info' => 'B.Tech, M.Tech, NET Qualified | Experience: 1.5 years'],
                            ['name' => 'Ms. Jyoti Deshwal', 'role' => 'Assistant Professor', 'info' => 'B.Tech, M.Sc'],
                            ['name' => 'Ms. Mamta Kapoor', 'role' => 'Assistant Professor', 'info' => 'APGDCA, MCA | Experience: 15 years'],
                            ['name' => 'Ms. Aerika', 'role' => 'Assistant Professor', 'info' => 'MCA | Experience: 10 years'],
                            ['name' => 'Dr. Mukta', 'role' => 'Assistant Professor', 'info' => 'Ph.D | Experience: 7 years'],
                            ['name' => 'Ms. Renu', 'role' => 'Assistant Professor', 'info' => 'B.Tech, M.Tech | Experience: 3.5 years'],
                            ['name' => 'Ms. Sameeksha', 'role' => 'Assistant Professor', 'info' => 'M.Tech | Experience: 4.5 years'],
                            ['name' => 'Ms. Jasmine', 'role' => 'Assistant Professor', 'info' => 'B.Tech, M.E | Experience: 3 years'],
                            ['name' => 'Ms. Suruchi', 'role' => 'Assistant Professor', 'info' => 'M.A (English) | Experience: 1 year'],
                            ['name' => 'Ms. Preeti Rathi', 'role' => 'Assistant Professor', 'info' => 'B.Sc (CS), MCA, Ph.D Pursuing'],
                            ['name' => 'Mr. Chanchal', 'role' => 'Assistant Professor', 'info' => 'MCA'],
                            ['name' => 'Er. Siddharth', 'role' => 'Assistant Professor', 'info' => 'B.Tech, MBA, M.Tech'],
                            ['name' => 'Ms. Renu Yadav', 'role' => 'Assistant Professor', 'info' => 'B.Sc (Hons.) Maths, M.Sc (Maths), B.Ed.'],
                        ],
                    ],
                    [
                        'id' => 'mathematics',
                        'title' => 'Mathematics',
                        'people' => [
                            ['name' => 'Ms. Pooja Goel', 'role' => 'HOD, Assistant Professor', 'info' => 'Specialization: Operation Research'],
                            ['name' => 'Dr. Ritu Malik', 'role' => 'Associate Professor', 'info' => 'Specialization: Mathematical Modelling'],
                            ['name' => 'Ms. Saroj', 'role' => 'Assistant Professor'],
                            ['name' => 'Ms. Mandeep', 'role' => 'Assistant Professor'],
                            ['name' => 'Dr. Dipti', 'role' => 'Assistant Professor'],
                            ['name' => 'Ms. Ruma', 'role' => 'Assistant Professor', 'info' => 'Specialization: Mathematical Analysis'],
                        ],
                    ],
                    [
                        'id' => 'physics',
                        'title' => 'Physics',
                        'people' => [
                            ['name' => 'Dr. Deepika Mithal', 'role' => 'Assistant Professor (HOD)', 'info' => 'Specialization: Nanomaterials & Spectroscopy'],
                            ['name' => 'Dr. Nalini', 'role' => 'Assistant Professor', 'info' => 'Specialization: Computational Physics'],
                            ['name' => 'Dr. Shama Parveen', 'role' => 'Assistant Professor', 'info' => 'Specialization: Nanomaterials & CNT'],
                            ['name' => 'Dr. Sapna', 'role' => 'Assistant Professor', 'info' => 'Specialization: Nanomaterials & Composites'],
                            ['name' => 'Ms. Himanshi', 'role' => 'Assistant Professor'],
                            ['name' => 'Mr. Jainender', 'role' => 'Lab Assistant'],
                        ],
                    ],
                    [
                        'id' => 'botany',
                        'title' => 'Botany',
                        'people' => [
                            ['name' => 'Dr. Amita Singh', 'role' => 'Head of Department', 'info' => 'M.Sc, Ph.D'],
                            ['name' => 'Dr. Anita Chauhan', 'role' => 'Assistant Professor', 'info' => 'M.Sc, Ph.D'],
                            ['name' => 'Ms. Nidhi Jain', 'role' => 'Assistant Professor', 'info' => 'M.Sc, B.Ed.'],
                            ['name' => 'Dr. Uzma Sayyed', 'role' => 'Assistant Professor', 'info' => 'M.Sc, Ph.D'],
                            ['name' => 'Ms. Priya Sharma', 'role' => 'Assistant Professor', 'info' => 'M.Sc, B.Ed.'],
                            ['name' => 'Mr. Deepak Tyagi', 'role' => 'Assistant Professor', 'info' => 'M.Sc, Gold Medalist'],
                            ['name' => 'Ms. Muskan Sharma', 'role' => 'Lab Attendant', 'info' => 'Post Graduate'],
                        ],
                    ],
                ],
            ],
            [
                'id' => 'staff',
                'label' => 'Non-Teaching Staff',
                'icon' => 'fa-users',
                'groups' => [
                    [
                        'id' => 'non-teaching-staff',
                        'title' => 'Non-Teaching Staff',
                        'people' => [
                            ['name' => 'Ms. Garima', 'role' => 'Accountant'],
                            ['name' => 'Mr. Anil Kumar Thakur', 'role' => 'Admin Officer'],
                            ['name' => 'Mr. Jainendra', 'role' => 'Lab Assistant'],
                            ['name' => 'Mr. Lovely', 'role' => 'Lab Assistant'],
                            ['name' => 'Mr. Pawan', 'role' => 'Librarian'],
                            ['name' => 'Ms. Sushma', 'role' => 'Head Librarian'],
                            ['name' => 'Mr. Prem', 'role' => 'Lab Assistant'],
                            ['name' => 'Mr. Ajay Kumar', 'role' => 'Lab Assistant'],
                            ['name' => 'Mr. Rohit', 'role' => 'Lab Assistant'],
                            ['name' => 'Mr. Satender', 'role' => 'Office Assistant'],
                        ],
                    ],
                ],
            ],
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

    <main class="banner-page vm-page courses-page vac-page pco-page fac-page">
    <x-mainbanner 
       pagename="Faculty" 
       pagedesc="Administrative, teaching and non-teaching staff of DPG Degree College." 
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

                        <div class="fac-tabs">
                            @foreach ($tabs as $tab)
                                <input type="radio" name="fac-tab" class="fac-radio" id="fac-{{ $tab['id'] }}"
                                    @if ($loop->first) checked @endif>
                            @endforeach

                            <div class="fac-nav">
                                @foreach ($tabs as $tab)
                                    <label for="fac-{{ $tab['id'] }}" class="fac-nav__{{ $tab['id'] }}">
                                        <i class="fa-solid {{ $tab['icon'] }}" aria-hidden="true"></i>
                                        <span>{{ $tab['label'] }}</span>
                                        <em>{{ array_sum(array_map(fn ($g) => count($g['people']), $tab['groups'])) }}</em>
                                    </label>
                                @endforeach
                            </div>

                            @foreach ($tabs as $tab)
                                <div class="fac-panel fac-panel--{{ $tab['id'] }}">
                                    @if (count($tab['groups']) > 1)
                                        <ul class="fac-jump">
                                            @foreach ($tab['groups'] as $group)
                                                <li><a href="#dept-{{ $group['id'] }}">{{ $group['title'] }}</a></li>
                                            @endforeach
                                        </ul>
                                    @endif

                                    @foreach ($tab['groups'] as $group)
                                        <div class="vac-block" id="dept-{{ $group['id'] }}">
                                            <div class="vac-block__head">
                                                <span class="ico"><i class="fa-solid {{ $tab['icon'] }}" aria-hidden="true"></i></span>
                                                <h3>{{ $group['title'] }}</h3>
                                                <em>{{ count($group['people']) }}</em>
                                            </div>

                                            <ul class="fac-grid">
                                                @foreach ($group['people'] as $person)
                                                    <li>
                                                        <span class="fac-photo">
                                                            @if (!empty($person['photo']))
                                                                <img src="{{ asset('assets/front/imgs/faculty/' . $person['photo']) }}"
                                                                    alt="{{ $person['name'] }}" loading="lazy">
                                                            @else
                                                                <i class="fa-solid fa-user" aria-hidden="true"></i>
                                                            @endif
                                                        </span>
                                                        <div>
                                                            <h4>{{ $person['name'] }}</h4>
                                                            <p>{{ $person['role'] }}</p>
                                                            @if (!empty($person['info']))
                                                                <small>{{ $person['info'] }}</small>
                                                            @endif
                                                        </div>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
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

@endsection