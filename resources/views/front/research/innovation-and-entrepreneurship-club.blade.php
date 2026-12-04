@extends('templates.front.main')
@section('metainfo')
    <title>Innovation and Entrepreneurship Club | DPG Degree College</title>
    <meta name="description"
        content="Innovation and Entrepreneurship Club of DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/research.css">
@endsection

@section('body')
    @php
        $pdf = asset('assets/front/files/Research/Innovation-and-Entrepreneurship-Club.pdf');
        $sidebar = [
            ['route' => 'ResearchActivities', 'label' => 'Activities'],
            ['route' => 'ResearchAndDevelopmentCell', 'label' => 'Research and Development Cell'],
            ['route' => 'ResearchActivitiesWithCollaborationMou', 'label' => 'Activities with collaboration/ MoU'],
            ['route' => 'InnovationEntrepreneurshipClub', 'label' => 'Innovation and Entrepreneurship Club'],
            ['route' => 'ResearchCollaborationMou', 'label' => 'Collaboration/MoU'],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page rsc-page">
    <x-mainbanner 
       pagename="Innovation and Entrepreneurship Club" 
       pagedesc="Innovation and Entrepreneurship Club of DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-lightbulb" aria-hidden="true"></i></span>
                                <h3>Innovation and Entrepreneurship Club</h3>
                            </div>

                            <div class="rsc-actions">
                                <a class="rsc-btn" href="{{ $pdf }}" target="_blank" rel="noopener">
                                    <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                    <span>Open PDF</span>
                                </a>
                                <a class="rsc-btn rsc-btn--ghost" href="{{ $pdf }}" download>
                                    <i class="fa-solid fa-download" aria-hidden="true"></i>
                                    <span>Download</span>
                                </a>
                            </div>

                            <iframe class="rsc-pdf" src="{{ $pdf }}" title="Innovation and Entrepreneurship Club" loading="lazy"></iframe>
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <aside class="co-side">
                            <h2 class="co-side__title">Research</h2>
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