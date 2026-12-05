@extends('templates.front.main')
@section('metainfo')
    <title>1.2.2 DVV Clarification | DPG Degree College</title>
    <meta name="description"
        content="1.2.2 DVV Clarification of DPG Degree College, Gurugram.">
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
            ['no' => '1', 'name' => 'VAC Enrolment List for 5 years', 'links' => [['label' => 'click here', 'url' => 'https://www.dpgdegreecollege.com/downloads/vac_enrollment_list_for_5_years_for_dvv1.pdf', 'ext' => true]]],
            ['no' => '2', 'name' => '10% VAC Attendance Sheet for Last 5 Years', 'links' => [['label' => 'click here', 'url' => 'https://www.dpgdegreecollege.com/downloads/10_vac_attendance_compressed.pdf', 'ext' => true]]],
            ['no' => '3.1', 'name' => '2021-22 VAC CERTIFICATES', 'links' => [['label' => 'click here', 'url' => 'https://www.dpgdegreecollege.com/downloads/2021-22_vac_certificates.pdf', 'ext' => true]]],
            ['no' => '3.2', 'name' => '2020-21 VAC CERTIFICATES', 'links' => [['label' => 'click here', 'url' => 'https://www.dpgdegreecollege.com/downloads/2020-21_vac_certificates.pdf', 'ext' => true]]],
            ['no' => '3.3', 'name' => '2019-20 VAC CERTIFICATES', 'links' => [['label' => 'click here', 'url' => 'https://www.dpgdegreecollege.com/downloads/2019-20_vac_certificates_dynamics.pdf', 'ext' => true]]],
            ['no' => '3.4', 'name' => '2018-19 VAC CERTIFICATES', 'links' => [['label' => 'click here', 'url' => 'https://www.dpgdegreecollege.com/downloads/2018_19_vac_certificates.pdf', 'ext' => true]]],
            ['no' => '3.5', 'name' => '2017-18 VAC CERTIFICATES', 'links' => [['label' => 'click here', 'url' => 'https://www.dpgdegreecollege.com/downloads/2017-18_vac_certificate_ms_office.pdf', 'ext' => true]]],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="1.2.2 DVV Clarification" 
       pagedesc="1.2.2 DVV Clarification of DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-file-circle-check" aria-hidden="true"></i></span>
                                <h3>1.2.2 DVV Clarification</h3>
                            </div>

                            <div class="inf-table inf-table--idx">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Sr. No.</th>
                                            <th>Particular</th>
                                            <th>Relevant Link</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($rows as $row)
                                            <tr>
                                                <td data-label="Sr. No.">{{ $row['no'] ?? $loop->iteration }}</td>
                                                <td data-label="Particular">{{ $row['name'] }}</td>
                                                <td data-label="Relevant Link">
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