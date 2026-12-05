@extends('templates.front.main')
@section('metainfo')
    <title>Blog | DPG Degree College</title>
    <meta name="description"
        content="Blog articles from DPG Degree College, Gurugram.">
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
            ['name' => 'MCA Course Overview: Everything You Need to Know', 'url' => 'https://www.dpgdegreecollege.com/mca-course-overview-everything-to-know/'],
            ['name' => 'Why DPG Degree College Is the Best College for BCom Hons. in Gurugram, Delhi NCR', 'url' => 'https://www.dpgdegreecollege.com/why-dpg-best-bcom-hons-college-gurugram/'],
            ['name' => 'Excellence in Education: Best Private BBA College in Gurgaon', 'url' => 'https://www.dpgdegreecollege.com/best-private-bba-college-gurgaon-choice-guide/'],
            ['name' => 'Transform Your Career: Best MCA College in Gurgaon', 'url' => 'https://www.dpgdegreecollege.com/best-mca-college-in-gurgaon-selection/'],
            ['name' => 'How to Choose the Best BBA College in Gurgaon for Your Career Goals', 'url' => 'https://www.dpgdegreecollege.com/best-bba-college-in-gurgaon-selection-guide/'],
            ['name' => 'Do the Best Commerce Colleges in India Offer Good Placements?', 'url' => 'https://www.dpgdegreecollege.com/commerce-colleges-india-placement-guide/'],
            ['name' => 'Why DPG Degree College Is the Best B.Com College in Gurgaon?', 'url' => 'https://www.dpgdegreecollege.com/why-dpg-is-best-bcom-college-in-gurgaon/'],
            ['name' => 'Navigating Excellence: Your Guide to the Top BCA Colleges in Gurgaon', 'url' => 'https://www.dpgdegreecollege.com/top-bca-colleges-in-gurgaon-selection-guide/'],
            ['name' => 'Why BCA Deserves a Spot on Your List of Best Career Choices After 12th?', 'url' => 'https://www.dpgdegreecollege.com/why-bca-best-career-choices-after-12th-guide/'],
            ['name' => 'BBA Admission 2026: Eligibility, Fees, Entrance Exams & Placement', 'url' => 'https://www.dpgdegreecollege.com/bba-admission-2026-eligibility-admission-guide/'],
            ['name' => 'Cut-Off Trends for Arts Colleges in Gurgaon: What to Expect This Year', 'url' => 'https://www.dpgdegreecollege.com/cut-off-trends-arts-colleges-gurgaon/'],
            ['name' => 'BBA Admission in Gurgaon: Eligibility, Process & Important Dates at DPG Degree College', 'url' => 'https://www.dpgdegreecollege.com/bba-admission-in-gurgaon-eligibility-process-dates/'],
            ['name' => 'Entrance Exams Required for MCA Colleges in Gurgaon', 'url' => 'https://www.dpgdegreecollege.com/entrance-exams-for-mca-colleges-in-gurgaon/'],
            ['name' => 'Why Gurgaon Is Becoming a Top Education Hub for Students', 'url' => 'https://www.dpgdegreecollege.com/why-gurgaon-is-a-top-education-hub-for-students/'],
            ['name' => 'BBA Fees and Scholarships in Delhi Colleges: What You Will Actually Spend', 'url' => 'https://www.dpgdegreecollege.com/bba-fees-and-scholarships-in-delhi-colleges/'],
            ['name' => 'Entrance Exams You Need for College Admissions in Gurgaon in 2026', 'url' => 'https://www.dpgdegreecollege.com/entrance-exams-for-college-admissions-in-gurgaon/'],
            ['name' => 'How to Evaluate a Private Law College in India Before Taking Admission: 10 Key Factors', 'url' => 'https://www.dpgdegreecollege.com/private-law-college-in-india-admission-guide/'],
            ['name' => 'Top Career Options After BCom for Better Job Opportunities', 'url' => 'https://www.dpgdegreecollege.com/top-career-options-after-bcom/'],
            ['name' => 'BCA in Gurgaon: Fees, Career Scope & Placements', 'url' => 'https://www.dpgdegreecollege.com/choosing-bca-in-gurgaon-to-boost-it-career/'],
            ['name' => 'BBA in Gurgaon: Fees, Colleges, Placements and Career Guide', 'url' => 'https://www.dpgdegreecollege.com/bba-in-gurgaon-fees-placements-career-guide/'],
            ['name' => 'What Jobs Can You Get After BCA From Gurgaon Colleges in 2026', 'url' => 'https://www.dpgdegreecollege.com/career-options-after-bca-from-gurgaon-colleges/'],
            ['name' => '10 Reasons Why DPG Degree College is the Best Choice for Higher Education', 'url' => 'https://www.dpgdegreecollege.com/10-reasons-why-dpg-degree-college-is-the-best-choice-for-higher-education/'],
            ['name' => 'Why DPG Degree College is the Perfect Place to Launch Your Career in Science', 'url' => 'https://www.dpgdegreecollege.com/why-dpg-degree-college-is-the-perfect-place-to-launch-your-career-in-science/'],
            ['name' => 'How DPG Degree College is Preparing Students for the Future of Work', 'url' => 'https://www.dpgdegreecollege.com/how-dpg-degree-college-is-preparing-students-for-the-future-of-work/'],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="Blog" 
       pagedesc="Blog articles from DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-newspaper" aria-hidden="true"></i></span>
                                <h3>Blog</h3>
                                <em>{{ count($docs) }}</em>
                            </div>

                            <div class="inf-cards">
                                @foreach ($docs as $doc)
                                    <a class="inf-card" href="{{ $doc['url'] }}" target="_blank" rel="noopener">
                                        <span class="inf-card__ico"><i class="fa-solid fa-newspaper" aria-hidden="true"></i></span>
                                        <span class="inf-card__title">{{ $doc['name'] }}</span>
                                        <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                    </a>
                                @endforeach
                            </div>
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