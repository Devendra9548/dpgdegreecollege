@extends('templates.front.main')
@section('metainfo')
    <title>Ph.D Admission 2026-27 | DPG Degree College</title>
    <meta name="description"
        content="Ph.D admission 2026-27 notification, prospectus and application at DPG Degree College, Gurugram.">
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
            ['name' => 'Notification for Ph.D Admission 2026-27', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2026/08/phd-notification.pdf', 'icon' => 'fa-file-pdf'],
            ['name' => 'Ph.D Application From 2026-27 (Last date to apply – 15.09.2026)', 'url' => 'https://erp.dpggroupofinstitutions.com/onlineadmission/onlineregistration.aspx', 'icon' => 'fa-file-signature'],
            ['name' => 'Ph.D Prospectus 2026-27', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2026/08/Phd-Prospectus.pdf', 'icon' => 'fa-file-pdf'],
            ['name' => 'ITEP Admission Counselling Schedule 2026', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2026/06/itep-admission-counselling-schedule-2026.pdf', 'icon' => 'fa-file-pdf'],
            ['name' => 'Application Form link', 'url' => 'https://erp.dpggroupofinstitutions.com/onlineadmission/DpgRegistration.aspx', 'icon' => 'fa-file-signature'],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="Ph.D Admission 2026-27" 
       pagedesc="Ph.D admission 2026-27 notification, prospectus and application at DPG Degree College, Gurugram." 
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
                                <h3>Ph.D Admission 2026-27</h3>
                            </div>

                            <ul class="vac-years inf-list">
                                @foreach ($docs as $doc)
                                    <li>
                                        <a href="{{ $doc['url'] }}" target="_blank" rel="noopener">
                                            <i class="fa-solid {{ $doc['icon'] }}" aria-hidden="true"></i>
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