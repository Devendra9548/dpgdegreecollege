@extends('templates.front.main')
@section('metainfo')
    <title>Library | DPG Degree College</title>
    <meta name="description"
        content="Fully computerized library with books, journals and e-resources at DPG Degree College.">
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
            'The library of the College is fully computerized, is a veritable storehouse of information with ample number of text and reference books, national and international periodicals & journals, thesis & dissertations. The library has a special collection of prescribed text books called ‘Book Bank’. The library provides latest research and reference material in print and audio-visual formats along with the facility to refer to e-journals, CDs, project reports, Government publications, reports and newsletters, back volumes related to management, information technology, mass communication and design, hospitality management, fashion, science, engineering, law, architecture etc. for the reference of the students and the faculty which help them in strengthening teaching and learning process.',
            'The library, Keeping in mind the needs of the students, the multiple copies of the standard textbooks and books by well-known authors have been stocked. Distinctive and well stocked individual libraries have also been developed for different programmes in different fields of studies.',
        ];

        $images = [
            '/assets/front/imgs/infrastructure/library.jpg',
        ];

        $resources = [
            'National Digital Library of India' => 'https://ndl.iitkgp.ac.in/',
            'JGATE' => 'https://jgateplus.com/home/',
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
       pagename="Library" 
       pagedesc="Fully computerized library with books, journals and e-resources at DPG Degree College." 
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
                                <span class="ico"><i class="fa-solid fa-book" aria-hidden="true"></i></span>
                                <h3>Library</h3>
                            </div>

                            <div class="inf-links">
                                <strong>E resources:</strong>
                                @foreach ($resources as $name => $url)
                                    <a href="{{ $url }}" target="_blank" rel="noopener">
                                        <span>{{ $name }}</span>
                                        <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                    </a>
                                @endforeach
                            </div>

                            <div class="inf-text">
                                @foreach ($paragraphs as $paragraph)
                                    <p>{{ $paragraph }}</p>
                                @endforeach
                            </div>

                            <div class="inf-gallery">
                                @foreach ($images as $image)
                                    <figure>
                                        <img src="{{ $image }}" alt="Library at DPG Degree College - photo {{ $loop->iteration }}"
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