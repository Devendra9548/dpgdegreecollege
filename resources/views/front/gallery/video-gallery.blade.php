@extends('templates.front.main')
@section('metainfo')
    <title>Video Gallery | DPG Degree College</title>
    <meta name="description"
        content="Video gallery of DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/top-pages.css">
@endsection

@section('body')
    @php
        $videos = [
            ['id' => 'aph3LbbA_Y4', 'title' => 'Alumni Interview / DPG Degree College / 2022 / Mass communication and journalism'],
            ['id' => '4OefOvadLeg', 'title' => 'Aagman 2022 / DPG Degree College / Alumni Meet'],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page top-page">
    <x-mainbanner 
       pagename="Video Gallery" 
       pagedesc="Video gallery of DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-circle-play" aria-hidden="true"></i></span>
                                <h3>Video Gallery</h3>
                            </div>
                            <div class="tp-videos">
                                @foreach ($videos as $video)
                                    <div class="tp-video">
                                        <iframe src="https://www.youtube.com/embed/{{ $video['id'] }}" title="{{ $video['title'] }}"
                                            loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            allowfullscreen></iframe>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                    </div>

                    <div class="col-lg-3">
                        @include('front.gallery.sidebar')
                    </div>

                </div>
            </div>
        </section>

    </main>

@endsection