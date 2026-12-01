@extends('templates.front.main')
@section('metainfo')
    <title>Sports | DPG Degree College</title>
    <meta name="description"
        content="Sports ground and sports facilities at DPG Degree College.">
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
            'With lush green campus, sports ground becomes the very beautiful place to rejuvenate inner self. Advanced sports equipment is provided to students so that they exuberantly participate in various events.',
        ];

        $images = [
            '/assets/front/imgs/infrastructure/sports04.jpg',
            '/assets/front/imgs/infrastructure/sports03.jpg',
            '/assets/front/imgs/infrastructure/sports02.jpg',
            '/assets/front/imgs/infrastructure/sports01.jpg',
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
       pagename="Sports" 
       pagedesc="Sports ground and sports facilities at DPG Degree College." 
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
                                <span class="ico"><i class="fa-solid fa-futbol" aria-hidden="true"></i></span>
                                <h3>Sports</h3>
                            </div>

                            <div class="inf-text">
                                @foreach ($paragraphs as $paragraph)
                                    <p>{{ $paragraph }}</p>
                                @endforeach
                            </div>

                            <div class="inf-gallery">
                                @foreach ($images as $image)
                                    <figure>
                                        <img src="{{ $image }}" alt="Sports at DPG Degree College - photo {{ $loop->iteration }}"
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