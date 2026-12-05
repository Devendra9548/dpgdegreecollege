@extends('templates.front.main')
@section('metainfo')
    <title>Information Corner | DPG Degree College</title>
    <meta name="description"
        content="Notices, circulars and announcements from DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/information-corner.css">
@endsection

@section('body')
    @php
        $docs = [
            ['name' => 'Declaration under RTI act', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/05/Declaration-under-RTI-act.pdf'],
            ['name' => 'A1 Language Certification Course German Spanish French Notice', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/05/A1-Language-Certification-Course-German-Spanish-French-Notice.pdf'],
            ['name' => 'Curriculum and Credit Framework for UG-Programs w.e.f. the Session-2024-25', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/05/Curriculum-and-Credit-Framework-for-UG-Programs-w.e.f.-the-session-2024-25.pdf'],
            ['name' => 'Blood Donation Camp 2024', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/05/BLOOD-DONATION-CAMP-2024.pdf'],
            ['name' => 'DPG Degree College', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/05/DPG-DEGREE-COLLEGE.pdf'],
            ['name' => 'Examination 2024 VAC Courses', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/05/EXAMINATION-2024-VAC-COURSES.pdf'],
            ['name' => 'Exam Reschedule Notification 12 for UG, PG and Engg Courses 21-12-2023', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/05/Exam-Reschedule-Notification-12-for-UG-PG-and-Engg-Courses-21-12-2023.pdf'],
            ['name' => 'Extension of last date of Migration Certificate 2022-23', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/05/extension-of-last-date-of-Migration-Certificate-2022-23.pdf'],
            ['name' => 'MDU Reappear last date notice', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/05/MDU-Reappear-last-date-notice.pdf'],
            ['name' => 'Notice regarding Parents Review Meeting', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/05/Notice-regarding-Parents-Review-Meeting-.pdf'],
            ['name' => 'Notification regarding UG programme under NEP 2020', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/05/notification-regarding-ug-programme-under-nep-2020.pdf'],
            ['name' => 'NSS Cloth Donation Drive', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/05/NSS-Cloth-Donation-Drive-.pdf'],
            ['name' => 'NSS NOTICE 2024', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/05/NSS-NOTICE-2024.pdf'],
            ['name' => 'Practical Datesheet Session 2022-23', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/05/Practical-Datesheet-session-2022-23.pdf'],
            ['name' => 'Practical Schedule April 2024', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/05/Practical-Schedule-April-2024.pdf'],
            ['name' => 'Schedule of examination to be conducted in Session 2024-25', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/05/Schedule-of-examination-to-be-conducted-in-session-2024-25.pdf'],
            ['name' => 'Schedule of Faculty Training program', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/05/Schedule-of-Faculty-Training-program.pdf'],
            ['name' => 'Schedule of VAC Courses 2024', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/05/SCHEDULE-OF-VAC-COURSES-2024.pdf'],
            ['name' => 'Seven days NSS Camp Notice', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/05/Seven-days-NSS-Camp-Notice.pdf'],
            ['name' => 'Special Chance', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/05/Special-Chance.pdf'],
            ['name' => 'VAC Examination Notice 2025', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/05/VAC-EXAMINATION-NOTICE-2025.pdf'],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="Information Corner" 
       pagedesc="Notices, circulars and announcements from DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-circle-info" aria-hidden="true"></i></span>
                                <h3>Information Corner</h3>
                                <em>{{ count($docs) }}</em>
                            </div>

                            <ul class="vac-years inf-list">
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
                        @include('front.information-corner.sidebar')
                    </div>

                </div>
            </div>
        </section>

    </main>

@endsection