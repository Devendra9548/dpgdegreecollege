@extends('templates.front.main')
@section('metainfo')
    <title>Science &amp; Arts Lab | DPG Degree College</title>
    <meta name="description"
        content="Well equipped science and arts laboratories at DPG Degree College.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/infrastructure.css">
@endsection

@section('body')
    @php
        $paragraphs = [
            'Well equipped with new, latest and extremely advanced instruments our science labs are must watch. Science labs includes Chemistry Lab, Physics Lab, Zoology Lab, Botany Lab and Arts labs includes Geology Lab, Geography Lab etc. All labs are spacious and well built.',
        ];

        $images = [
            '/assets/front/imgs/infrastructure/science02.jpg',
            '/assets/front/imgs/infrastructure/science01.jpg',
        ];

        $sidebar = [
            ['route' => 'ClassRooms', 'label' => 'Class Rooms'],
            ['route' => 'ComputerLab', 'label' => 'Computer Lab'],
            ['route' => 'Library', 'label' => 'Library'],
            ['route' => 'ELibrary', 'label' => 'E-library'],
            ['route' => 'ScienceArtsLab', 'label' => 'Science & Arts Lab'],
            ['route' => 'Sports', 'label' => 'Sports'],
            ['route' => 'InnovativeLaboratories', 'label' => 'Innovative Laboratories'],
            ['route' => 'TransportFacilities', 'label' => 'Transport Facilities'],
            ['route' => 'MedicalFacilities', 'label' => 'Medical Facilities'],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="Science &amp; Arts Lab" 
       pagedesc="Well equipped science and arts laboratories at DPG Degree College." 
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
                                <span class="ico"><i class="fa-solid fa-flask" aria-hidden="true"></i></span>
                                <h3>Science &amp; Arts Lab</h3>
                            </div>

                            <div class="inf-text">
                                @foreach ($paragraphs as $paragraph)
                                    <p>{{ $paragraph }}</p>
                                @endforeach
                            </div>

                            <div class="inf-gallery">
                                @foreach ($images as $image)
                                    <figure>
                                        <img src="{{ $image }}" alt="Science &amp; Arts Lab at DPG Degree College - photo {{ $loop->iteration }}"
                                            loading="lazy">
                                    </figure>
                                @endforeach
                            </div>
                        </div>

                    </div>

                    <div class="col-lg-3">
                        <aside class="co-side">
                            <h2 class="co-side__title">Infrastructure</h2>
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