@extends('templates.front.main')
@section('metainfo')
    <title>Alumni Feedback | DPG Degree College</title>
    <meta name="description"
        content="Alumni feedback of DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/alumni.css">
@endsection

@section('body')
    @php
        $docs = [
            ['name' => 'Alumni Feedback 2022-23', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/12/feedback.pdf'],
            ['name' => 'Alumni Feedback 2023-24', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/01/Alumni-feedback-2023-24.pdf'],
            ['name' => 'Alumni Feedback 2024-25', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/07/Alumni-feedback-2024-25.pdf'],
            ['name' => 'Alumni Feedback 2025-26', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2026/10/Adobe-Scan-26-Oct-2026-2.pdf'],
        ];
        $sidebar = [
            ['label' => 'Alumni Association', 'route' => 'AlumniAssociation'],
            ['label' => 'Memorandum of Association', 'route' => 'AlumniMemorandumOfAssociation'],
            ['label' => 'Dissolution of the Society', 'route' => 'AlumniDissolutionOfSociety'],
            ['label' => 'Amalgamation of the society', 'route' => 'AlumniAmalgamationOfSociety'],
            ['label' => 'Office Bearers', 'route' => 'AlumniOfficeBearers'],
            ['label' => 'Proud Alumni', 'route' => 'ProudAlumni'],
            ['label' => 'Alumni Registration', 'url' => 'https://eiimspro.h3-technologies.com:448/Placement/Reg_alumni.aspx'],
            ['label' => 'Gallery', 'route' => 'AlumniGallery'],
            ['label' => 'Alumni List', 'route' => 'AlumniList'],
            ['label' => 'Alumni Feedback', 'route' => 'AlumniFeedback'],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page alm-page">
    <x-mainbanner 
       pagename="Alumni Feedback" 
       pagedesc="Alumni feedback of DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-comments" aria-hidden="true"></i></span>
                                <h3>Alumni Feedback</h3>
                                <em>4</em>
                            </div>

                            <ul class="vac-years alm-list">
                                @foreach ($docs as $doc)
                                    <li>
                                        <a href="{{ $doc['url'] }}" target="_blank" rel="noopener">
                                            <i class="fa-solid {{ str_ends_with($doc['url'], '.pdf') ? 'fa-file-pdf' : 'fa-file-excel' }}" aria-hidden="true"></i>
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
                            <h2 class="co-side__title">Alumni</h2>
                            <ul class="co-side__list">
                                @foreach ($sidebar as $item)
                                    <li>
                                        @if (isset($item['url']))
                                            <a href="{{ $item['url'] }}" target="_blank" rel="noopener">
                                                <i class="fa-solid fa-angles-right" aria-hidden="true"></i>
                                                <span>{{ $item['label'] }}</span>
                                            </a>
                                        @else
                                            <a href="{{ route($item['route']) }}"
                                                class="{{ request()->routeIs($item['route']) ? 'active' : '' }}">
                                                <i class="fa-solid fa-angles-right" aria-hidden="true"></i>
                                                <span>{{ $item['label'] }}</span>
                                            </a>
                                        @endif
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