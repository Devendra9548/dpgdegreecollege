@extends('templates.front.main')
@section('metainfo')
    <title>7.1.3 Quality audits on environment and energy regularly undertaken by the Institution | DPG Degree College</title>
    <meta name="description"
        content="Quality audits on environment and energy at DPG Degree College, Gurugram (7.1.3).">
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
            ['no' => '1', 'name' => 'The institutional environment and energy initiatives are confirmed through the following Green audit/ Environment audit', 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/7_1_3_green_environment_audit.pdf', 'ext' => true]]],
            ['no' => '2', 'name' => 'Energy Audit', 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/energy_audit.pdf', 'ext' => true]]],
            ['no' => '3', 'name' => 'Clean and green campus initiatives', 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/clean_and_green_campus.pdf', 'ext' => true]]],
            ['no' => '4', 'name' => 'Beyond the campus environment promotion activities', 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/7_1_3_beyond_environmental.pdf', 'ext' => true]]],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="7.1.3 Quality audits on environment and energy regularly undertaken by the Institution" 
       pagedesc="Quality audits on environment and energy at DPG Degree College, Gurugram (7.1.3)." 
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
                                <span class="ico"><i class="fa-solid fa-solar-panel" aria-hidden="true"></i></span>
                                <h3>7.1.3 Quality audits on environment and energy regularly undertaken by the Institution</h3>
                            </div>

                            <div class="inf-table inf-table--idx">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>S. No.</th>
                                            <th>Content</th>
                                            <th>Link</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($rows as $row)
                                            <tr>
                                                <td data-label="S. No.">{{ $row['no'] ?? $loop->iteration }}</td>
                                                <td data-label="Content">{{ $row['name'] }}</td>
                                                <td data-label="Link">
                                                    @foreach ($row['links'] as $link)
                                                        <a href="{{ $link['url'] }}"@if ($link['ext']) target="_blank" rel="noopener"@endif>{{ $link['label'] }}</a>
                                                    @endforeach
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