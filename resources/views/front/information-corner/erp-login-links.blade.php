@extends('templates.front.main')
@section('metainfo')
    <title>ERP Login | DPG Degree College</title>
    <meta name="description"
        content="ERP login links for admin, faculty, library and students of DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/erp-login.css">
@endsection

@section('body')
    @php
        $logins = [
            ['label' => 'Admin Login', 'text' => 'For administrative staff', 'icon' => 'fa-user-shield', 'url' => 'https://erp.dpggroupofinstitutions.com/adminlogin.aspx'],
            ['label' => 'Faculty Login', 'text' => 'For teaching faculty', 'icon' => 'fa-chalkboard-user', 'url' => 'https://eiimspro.h3-technologies.com:444/login.aspx'],
            ['label' => 'Library Login', 'text' => 'For library access', 'icon' => 'fa-book-open-reader', 'url' => 'https://erp.dpggroupofinstitutions.com/library/lib_login.aspx'],
            ['label' => 'Student Portal', 'text' => 'For enrolled students', 'icon' => 'fa-user-graduate', 'url' => 'https://erp.dpggroupofinstitutions.com/student_panel_new/'],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page erp-page">
    <x-mainbanner 
       pagename="ERP Login" 
       pagedesc="ERP login links for admin, faculty, library and students of DPG Degree College, Gurugram." 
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

                <div class="vac-block">
                    <div class="vac-block__head">
                        <span class="ico"><i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i></span>
                        <h3>ERP Login</h3>
                    </div>

                    <div class="erp-grid">
                        @foreach ($logins as $login)
                            <a class="erp-card" href="{{ $login['url'] }}" target="_blank" rel="noopener">
                                <span class="erp-card__ico"><i class="fa-solid {{ $login['icon'] }}" aria-hidden="true"></i></span>
                                <strong>{{ $login['label'] }}</strong>
                                <small>{{ $login['text'] }}</small>
                                <span class="erp-card__go">
                                    <span>Login</span>
                                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>

            </div>
        </section>

    </main>

@endsection