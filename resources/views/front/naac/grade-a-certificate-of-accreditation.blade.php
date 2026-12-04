@extends('templates.front.main')
@section('metainfo')
    <title>Grade -“A”, Certificate of Accreditation by NAAC | DPG Degree College</title>
    <meta name="description"
        content="Grade A Certificate of Accreditation by NAAC awarded to DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/naac.css">
@endsection

@section('body')
    @php
        $file = 'https://www.dpgdegreecollege.com/wp-content/uploads/2024/05/naac-certificate.jpg';
        $sidebar = [
            ['route' => 'NaacSsrWithDvv', 'label' => 'SSR with DVV'],
            ['route' => 'NaacGradeACertificate', 'label' => 'Grade -“A”, Certificate of Accreditation by NAAC'],
            ['route' => 'NaacAqar202223', 'label' => 'AQAR 2022-23'],
            ['route' => 'NaacAqar202324', 'label' => 'AQAR 2023-24'],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page nac-page">
    <x-mainbanner 
       pagename="Grade -“A”, Certificate of Accreditation by NAAC" 
       pagedesc="Grade A Certificate of Accreditation by NAAC awarded to DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-award" aria-hidden="true"></i></span>
                                <h3>Grade -“A”, Certificate of Accreditation by NAAC</h3>
                            </div>

                            <div class="nac-actions">
                                <a class="nac-btn" href="{{ $file }}" target="_blank" rel="noopener">
                                    <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                    <span>Open</span>
                                </a>
                                <a class="nac-btn nac-btn--ghost" href="{{ $file }}" download>
                                    <i class="fa-solid fa-download" aria-hidden="true"></i>
                                    <span>Download</span>
                                </a>
                            </div>

                            <figure class="nac-cert">
                                <img src="{{ $file }}" alt="Grade A Certificate of Accreditation by NAAC, DPG Degree College" loading="lazy">
                            </figure>
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <aside class="co-side">
                            <h2 class="co-side__title">NAAC</h2>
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