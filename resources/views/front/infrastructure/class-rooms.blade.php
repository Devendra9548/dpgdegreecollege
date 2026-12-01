@extends('templates.front.main')
@section('metainfo')
    <title>Class Rooms | DPG Degree College</title>
    <meta name="description"
        content="Spacious, internet-enabled classrooms at DPG Degree College.">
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
            'The Classrooms provide the most conducive atmosphere for dynamic and focused discussion and are a significant factor in creating harmony in the teacher student relationship. The spacious classrooms have been designed to propel an enquiry based learning that fosters liberation of mind and eagerness to learn. The classrooms with internet connectivity are well equipped with Hi-tech multimedia and audiovisual equipment to facilitate effective learning which sets the tone in stimulating discussions. The classrooms are the platforms where the students imbibe the virtues of hard work, discipline, ethical practices & achieve the high standards of excellence in every sphere of life.',
        ];

        $images = [
            '/assets/front/imgs/infrastructure/class1.jpg',
            '/assets/front/imgs/infrastructure/class2.jpg',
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
       pagename="Class Rooms" 
       pagedesc="Spacious, internet-enabled classrooms at DPG Degree College." 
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
                                <span class="ico"><i class="fa-solid fa-chalkboard-user" aria-hidden="true"></i></span>
                                <h3>Class Rooms</h3>
                            </div>

                            <div class="inf-text">
                                @foreach ($paragraphs as $paragraph)
                                    <p>{{ $paragraph }}</p>
                                @endforeach
                            </div>

                            <div class="inf-gallery">
                                @foreach ($images as $image)
                                    <figure>
                                        <img src="{{ $image }}" alt="Class Rooms at DPG Degree College - photo {{ $loop->iteration }}"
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