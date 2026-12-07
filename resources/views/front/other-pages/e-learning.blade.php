@extends('templates.front.main')
@section('metainfo')
    <title>E-Learning | DPG Degree College</title>
    <meta name="description"
        content="E-Learning resources for students of DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/top-pages.css">
@endsection

@section('body')
    @php
        $links = [
            ['name' => 'E-gyankosh', 'url' => 'https://egyankosh.ac.in/'],
            ['name' => 'E-pathshala', 'url' => 'https://epgp.inflibnet.ac.in/'],
            ['name' => 'Shodhganga', 'url' => 'https://shodhganga.inflibnet.ac.in/'],
            ['name' => 'NIOS materials (e-books) open access', 'url' => 'https://nios.ac.in/online-course-material/vocational-courses.aspx'],
            ['name' => 'Computers Science & Internet', 'url' => 'http://www.e-booksdirectory.com/listing.php?category=9'],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page top-page">
    <x-mainbanner 
       pagename="E-Learning" 
       pagedesc="E-Learning resources for students of DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-laptop-code" aria-hidden="true"></i></span>
                                <h3>E-Learning</h3>
                            </div>
                            <div class="tp-cards">
                                @foreach ($links as $link)
                                    <a class="tp-card" href="{{ $link['url'] }}" target="_blank" rel="noopener">
                                        <span class="tp-card__ico"><i class="fa-solid fa-book-open-reader" aria-hidden="true"></i></span>
                                        <span class="tp-card__title">{{ $link['name'] }}</span>
                                        <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                    </a>
                                @endforeach
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </section>

    </main>

@endsection