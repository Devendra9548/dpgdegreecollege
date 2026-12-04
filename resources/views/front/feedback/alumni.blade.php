@extends('templates.front.main')
@section('metainfo')
    <title>Alumni | DPG Degree College</title>
    <meta name="description"
        content="Alumni feedback analysis of DPG Degree College, Gurugram.">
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
            ['name' => '2018-2019 ALUMNI FEEDBACK ANALYSIS', 'url' => 'https://www.dpgdegreecollege.com/downloads/2018-2019_alumni_feedback_analysis.pdf'],
            ['name' => '2020-2021 ALUMNI FEEDBACK ANALYSIS', 'url' => 'https://www.dpgdegreecollege.com/downloads/2020-2021_alumni_feedback_analysis.pdf'],
            ['name' => '2021-2022 ALUMNI FEEDBACK ANALYSIS', 'url' => 'https://www.dpgdegreecollege.com/downloads/2021-2022_alumni_feedback_analysis.pdf'],
            ['name' => '2023-2024 ALUMNI FEEDBACK ANALYSIS', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/01/4.Alumni-feedback-2023-24-2.pdf'],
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
       pagename="Alumni" 
       pagedesc="Alumni feedback analysis of DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-user-tie" aria-hidden="true"></i></span>
                                <h3>Alumni</h3>
                                <em>4</em>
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