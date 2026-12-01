@extends('templates.front.main')
@section('metainfo')
    <title>Transport Facilities | DPG Degree College</title>
    <meta name="description"
        content="College transport buses covering nearby areas of Gurugram.">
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
            'College’s network of transport buses cover all nearby neighborhood, including local communities and townships lying within the radius of 50km. It is designed for the convenience of our students and staff members who are residing outside the campus. This ensures their personal safety, travel reliability and punctuality on the campus.',
        ];

        $images = [
            '/assets/front/imgs/infrastructure/transport.jpg',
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
       pagename="Transport Facilities" 
       pagedesc="College transport buses covering nearby areas of Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-bus" aria-hidden="true"></i></span>
                                <h3>Transport Facilities</h3>
                            </div>

                            <div class="inf-text">
                                @foreach ($paragraphs as $paragraph)
                                    <p>{{ $paragraph }}</p>
                                @endforeach
                            </div>

                            <div class="inf-gallery">
                                @foreach ($images as $image)
                                    <figure>
                                        <img src="{{ $image }}" alt="Transport Facilities at DPG Degree College - photo {{ $loop->iteration }}"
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