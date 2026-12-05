@extends('templates.front.main')
@section('metainfo')
    <title>Campus Tour | DPG Degree College</title>
    <meta name="description"
        content="360° virtual campus tour of DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/information-corner.css">
@endsection

@section('body')
    @php
        $tour = 'https://tourmkr.com/F1s2tqEj4n';
        $facilities = [
            ['icon' => 'fa-book-open', 'label' => 'Library'],
            ['icon' => 'fa-flask', 'label' => 'Well equipped modern laboratories'],
            ['icon' => 'fa-futbol', 'label' => 'Football Ground'],
            ['icon' => 'fa-basketball', 'label' => 'Basketball Court'],
            ['icon' => 'fa-masks-theater', 'label' => 'Amphitheatre'],
            ['icon' => 'fa-person-swimming', 'label' => 'Swimming Pool'],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="Campus Tour" 
       pagedesc="360° virtual campus tour of DPG Degree College, Gurugram." 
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

                    <div class="col-12">

                        <div class="vac-block">
                            <div class="vac-block__head">
                                <span class="ico"><i class="fa-solid fa-vr-cardboard" aria-hidden="true"></i></span>
                                <h3>Campus Tour</h3>
                            </div>

                            <div class="inf-text inf-center">
                                <h4 class="inf-sub">360° VISUAL WALK THROUGH</h4>
                                <p><strong>DPG DEGREE COLLEGE Infrastructure</strong></p>
                                <p>The university is located on a 23-acre sustainable campus and features state-of-the-art facilities including smart classrooms, research and design labs, experience centres, sports facilities of international scale including courts for various games such as cricket, football, basketball, volleyball, badminton, well equipped gymnasium and facilities for indoor games for recreational activities of the college inmates and world-class air-conditioned hostels.</p>
                            </div>

                            <div class="inf-tour">
                                <div class="inf-tour__view">
                                    <a class="inf-btn inf-btn--light" href="{{ $tour }}" target="_blank" rel="noopener">
                                        <i class="fa-solid fa-vr-cardboard" aria-hidden="true"></i>
                                        <span>Start 360° Virtual Tour</span>
                                    </a>
                                </div>
                                <div class="inf-tour__info">
                                    <ul class="inf-stats">
                                        <li><strong>23</strong><span>Acre Of Land</span></li>
                                        <li><strong>24x7</strong><span>Security And Maintenance</span></li>
                                    </ul>
                                    <ul class="inf-facilities">
                                        @foreach ($facilities as $item)
                                            <li>
                                                <i class="fa-solid {{ $item['icon'] }}" aria-hidden="true"></i>
                                                <span>{{ $item['label'] }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </section>

    </main>

@endsection