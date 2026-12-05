@extends('templates.front.main')
@section('metainfo')
    <title>4.2 Library as a learning Resource | DPG Degree College</title>
    <meta name="description"
        content="Library as a learning resource at DPG Degree College, Gurugram (4.2).">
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
            ['code' => 'ANNEXURE 1', 'label' => 'Accession register', 'url' => 'https://www.dpgdegreecollege.com/downloads/annexure_1_library_data.pdf'],
            ['code' => 'ANNEXURE 2', 'label' => 'Library software', 'url' => 'https://www.dpgdegreecollege.com/downloads/annexure_2_erp.pdf'],
            ['code' => 'ANNEXURE 3', 'label' => 'Library policy', 'url' => 'https://www.dpgdegreecollege.com/downloads/annexure_3_policy.pdf'],
            ['code' => 'ANNEXURE 4', 'label' => 'DELNET', 'url' => 'https://www.dpgdegreecollege.com/downloads/annexure_4_delnet.pdf'],
            ['code' => 'ANNEXURE 5', 'label' => 'J-gate', 'url' => 'https://www.dpgdegreecollege.com/downloads/annexure_5_j-gate.pdf'],
            ['code' => 'ANNEXURE 6', 'label' => 'NDLI', 'url' => 'https://www.dpgdegreecollege.com/downloads/annexure_6_ndli.pdf'],
            ['code' => 'ANNEXURE 7', 'label' => 'Print resources (Journals)', 'url' => 'https://www.dpgdegreecollege.com/downloads/annexure_7_print_resources.pdf'],
            ['code' => 'ANNEXURE 8', 'label' => 'Library services', 'url' => 'https://www.dpgdegreecollege.com/downloads/annexure_8_library_services.pdf'],
            ['code' => 'ANNEXURE 9', 'label' => 'E-library', 'url' => 'https://www.dpgdegreecollege.com/downloads/annexure_9_e_library.pdf'],
            ['code' => 'ANNEXURE 10', 'label' => 'E-pg pathshala', 'url' => 'https://www.dpgdegreecollege.com/downloads/annexure_10_e-pg_pathshala.pdf'],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="4.2 Library as a learning Resource" 
       pagedesc="Library as a learning resource at DPG Degree College, Gurugram (4.2)." 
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
                                <span class="ico"><i class="fa-solid fa-book-open-reader" aria-hidden="true"></i></span>
                                <h3>4.2 Library as a learning Resource</h3>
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