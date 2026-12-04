@extends('templates.front.main')
@section('metainfo')
    <title>Action Taken Report | DPG Degree College</title>
    <meta name="description"
        content="Feedback action taken reports of DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/feedback.css">
@endsection

@section('body')
    @php
        $student = [
            ['year' => '2017-18', 'odd' => null, 'even' => 'https://www.dpgdegreecollege.com/downloads/str_student_2017-2018.pdf'],
            ['year' => '2018-19', 'odd' => 'https://www.dpgdegreecollege.com/downloads/str_student_2018-2019_odd.pdf', 'even' => 'https://www.dpgdegreecollege.com/downloads/str_student_2018-2019_even.pdf'],
            ['year' => '2019-20', 'odd' => 'https://www.dpgdegreecollege.com/downloads/str_student_2019-2020_odd.pdf', 'even' => 'https://www.dpgdegreecollege.com/downloads/str_student_2019-2020_even.pdf'],
            ['year' => '2021-22', 'odd' => 'https://www.dpgdegreecollege.com/downloads/str_student_2021-2022_odd.pdf', 'even' => 'https://www.dpgdegreecollege.com/downloads/str_student_2021-2022_even.pdf'],
            ['year' => '2022-23', 'odd' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2024/03/odd.pdf', 'even' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2024/03/even.pdf'],
            ['year' => '2023-24', 'odd' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/01/1.ATR-Student-2023-24-Odd-Semester.pdf', 'even' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/01/ATR-Student-Feedback-even-sem-2023-24.pdf'],
        ];

        $teacher = [
            ['year' => '2017-18', 'url' => 'https://www.dpgdegreecollege.com/downloads/atr_teachers_2017-2018.pdf'],
            ['year' => '2018-19', 'url' => 'https://www.dpgdegreecollege.com/downloads/atr_teachers_2018.2019.pdf'],
            ['year' => '2021-22', 'url' => 'https://www.dpgdegreecollege.com/downloads/atr_teachers_2021-2022.pdf'],
            ['year' => '2023-24', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/01/2.ATR-Teacher-2023-24.pdf'],
        ];
        $sidebar = [
            ['route' => 'FeedbackStudent', 'label' => 'Student'],
            ['route' => 'FeedbackTeacher', 'label' => 'Teacher'],
            ['route' => 'FeedbackAlumni', 'label' => 'Alumni'],
            ['route' => 'FeedbackEmployer', 'label' => 'Employer'],
            ['route' => 'StudentSatisfactionSurvey', 'label' => 'Student Satisfaction Survey'],
            ['route' => 'FeedbackActionTakenReport', 'label' => 'Action Taken Report'],
            ['route' => 'FeedbackQuestionnaire', 'label' => 'Questionnaire'],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page fbk-page">
    <x-mainbanner 
       pagename="Action Taken Report" 
       pagedesc="Feedback action taken reports of DPG Degree College, Gurugram." 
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

                        <div class="vac-block">
                            <div class="vac-block__head">
                                <span class="ico"><i class="fa-solid fa-user-graduate" aria-hidden="true"></i></span>
                                <h3>Student</h3>
                                <em>6</em>
                            </div>

                            <div class="fbk-table">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Year</th>
                                            <th>Odd Semester</th>
                                            <th>Even Semester</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($student as $row)
                                            <tr>
                                                <td data-label="Year">{{ $row['year'] }}</td>
                                                <td data-label="Odd Semester">
                                                    @if ($row['odd'])
                                                        <a href="{{ $row['odd'] }}" target="_blank" rel="noopener"><i class="fa-solid fa-file-pdf" aria-hidden="true"></i> Odd</a>
                                                    @else
                                                        <span class="fbk-na">&mdash;</span>
                                                    @endif
                                                </td>
                                                <td data-label="Even Semester">
                                                    @if ($row['even'])
                                                        <a href="{{ $row['even'] }}" target="_blank" rel="noopener"><i class="fa-solid fa-file-pdf" aria-hidden="true"></i> Even</a>
                                                    @else
                                                        <span class="fbk-na">&mdash;</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="vac-block">
                            <div class="vac-block__head">
                                <span class="ico"><i class="fa-solid fa-chalkboard-user" aria-hidden="true"></i></span>
                                <h3>Teacher</h3>
                                <em>4</em>
                            </div>

                            <ul class="vac-years fbk-list">
                                @foreach ($teacher as $row)
                                    <li>
                                        <a href="{{ $row['url'] }}" target="_blank" rel="noopener">
                                            <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                                            <span>Action Taken Report {{ $row['year'] }}</span>
                                            <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <aside class="co-side">
                            <h2 class="co-side__title">Feedback</h2>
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