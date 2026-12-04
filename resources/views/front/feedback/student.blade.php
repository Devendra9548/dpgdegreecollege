@extends('templates.front.main')
@section('metainfo')
    <title>Student | DPG Degree College</title>
    <meta name="description"
        content="Student feedback analysis of DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/feedback.css">
@endsection

@section('body')
    @php
        $docs = [
            ['name' => '2017-2018 student’s FEEDBACK ANALYSIS', 'url' => 'https://www.dpgdegreecollege.com/downloads/2017_2018_students_feedback_analysis.pdf'],
            ['name' => '2018-2019 student’s FEEDBACK ANALYSIS', 'url' => 'https://www.dpgdegreecollege.com/downloads/2018_2019_students_feedback_analysis.pdf'],
            ['name' => '2019-2020 student’s FEEDBACK ANALYSIS', 'url' => 'https://www.dpgdegreecollege.com/downloads/2019_2020_students_feedback_analysis.pdf'],
            ['name' => '2020-2021 student’s FEEDBACK ANALYSIS', 'url' => 'https://www.dpgdegreecollege.com/downloads/2020_2021_students_feedback_analysis.pdf'],
            ['name' => '2021-2022 student’s FEEDBACK ANALYSIS', 'url' => 'https://www.dpgdegreecollege.com/downloads/2021_2022_students_feedback_analysis.pdf'],
            ['name' => '2022-2023 student’s FEEDBACK ANALYSIS', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/12/Student_feedback_Analysis_2022-23.pdf'],
            ['name' => '2023-2024 student’s FEEDBACK ANALYSIS', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/01/3.Students-Feedback-Analysis-2023-24.pdf'],
            ['name' => '2024-25 Students Feedback even sem', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/10/Students-feedback-even-sem-2024-25.pdf'],
            ['name' => '2024-25 Students Feedback odd sem', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/10/Students-feedback-odd-sem-2024-25.pdf'],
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
       pagename="Student" 
       pagedesc="Student feedback analysis of DPG Degree College, Gurugram." 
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
                                <em>9</em>
                            </div>

                            <ul class="vac-years fbk-list">
                                @foreach ($docs as $doc)
                                    <li>
                                        <a href="{{ $doc['url'] }}" target="_blank" rel="noopener">
                                            <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                                            <span>{{ $doc['name'] }}</span>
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