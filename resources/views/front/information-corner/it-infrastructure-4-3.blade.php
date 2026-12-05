@extends('templates.front.main')
@section('metainfo')
    <title>4.3 IT Infrastructure | DPG Degree College</title>
    <meta name="description"
        content="IT infrastructure of DPG Degree College, Gurugram (4.3).">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/information-corner.css">
@endsection

@section('body')
    @php
        $rows = [
            ['code' => 'Annexure a', 'label' => 'Internet', 'url' => 'https://www.dpgdegreecollege.com/downloads/annexure-a.pdf'],
            ['code' => 'Annexure b', 'label' => 'Software', 'url' => 'https://www.dpgdegreecollege.com/downloads/annexure-b.pdf'],
            ['code' => 'Annexure c', 'label' => 'DESKTOPS', 'url' => 'https://www.dpgdegreecollege.com/downloads/annexure-c.pdf'],
            ['code' => 'Annexure d', 'label' => 'LCD PROJECTORS', 'url' => 'https://www.dpgdegreecollege.com/downloads/annexure-d.pdf'],
            ['code' => 'Annexure e', 'label' => 'I/O devices', 'url' => 'https://www.dpgdegreecollege.com/downloads/annexure-e.pdf'],
            ['code' => 'Annexure f', 'label' => 'ROUTERS', 'url' => 'https://www.dpgdegreecollege.com/downloads/annexure-f.pdf'],
            ['code' => 'Annexure g', 'label' => 'CCTV', 'url' => 'https://www.dpgdegreecollege.com/downloads/annexure-g.pdf'],
            ['code' => 'Annexure h', 'label' => 'Photocopier machine', 'url' => 'https://www.dpgdegreecollege.com/downloads/annexure-h.pdf'],
        ];
    @endphp
    @php
        $ratio = 'https://www.dpgdegreecollege.com/downloads/4-3-2-student-computer-data.pdf';
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="4.3 IT Infrastructure" 
       pagedesc="IT infrastructure of DPG Degree College, Gurugram (4.3)." 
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
                                <span class="ico"><i class="fa-solid fa-network-wired" aria-hidden="true"></i></span>
                                <h3>4.3 IT Infrastructure</h3>
                            </div>

                            <div class="inf-text">
                                <p><strong>4.3.1 IT Infrastructure</strong></p>
                            </div>

                            <div class="inf-table inf-table--two">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Annexure</th>
                                            <th>Document</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($rows as $row)
                                            <tr>
                                                <td data-label="Annexure">{{ $row['code'] }}</td>
                                                <td data-label="Document">
                                                    <a href="{{ $row['url'] }}" target="_blank" rel="noopener">{{ $row['label'] }}</a>
                                                    @if (!empty($row['extra']))
                                                        <a class="inf-extra" href="{{ $row['extra'] }}" target="_blank" rel="noopener">Additional Link</a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="inf-actions">
                                <a class="inf-btn" href="{{ $ratio }}" target="_blank" rel="noopener">
                                    <i class="fa-solid fa-computer" aria-hidden="true"></i>
                                    <span>4.3.2 Student-Computer Ratio</span>
                                </a>
                            </div>
                        </div>

                    </div>

                    <div class="col-lg-3">
                        @include('front.information-corner.sidebar')
                    </div>

                </div>
            </div>
        </section>

    </main>

@endsection