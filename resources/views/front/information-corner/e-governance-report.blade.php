@extends('templates.front.main')
@section('metainfo')
    <title>E-Governance Report | DPG Degree College</title>
    <meta name="description"
        content="E-Governance reports of DPG Degree College, Gurugram, approved by the Governing Body.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/information-corner.css">
@endsection

@section('body')
    @php
        $docs = [
            ['name' => 'E-Governance report 2021-22', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/e_governance_report_2021_22.pdf'],
            ['name' => 'E-Governance Report 2020-21', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/e-governance_report_2020-21.pdf'],
            ['name' => 'E-Governance report 2019-20', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/e-governance_report_2019-20.pdf'],
            ['name' => 'E-Governance report 2018-19', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/e-governance_report_2018-19.pdf'],
            ['name' => 'E-Governance report 2017-18', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/e-governance_report_2017-18.pdf'],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="E-Governance Report" 
       pagedesc="E-Governance reports of DPG Degree College, Gurugram, approved by the Governing Body." 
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
                                <span class="ico"><i class="fa-solid fa-laptop-file" aria-hidden="true"></i></span>
                                <h3>E-Governance Report</h3>
                                <em>{{ count($docs) }}</em>
                            </div>

                            <p class="inf-note">E-Governance Report Approved by Governing Body</p>

                            <div class="inf-table">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>S.NO</th>
                                            <th>Content</th>
                                            <th>Link</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($docs as $doc)
                                            <tr>
                                                <td data-label="S.NO">{{ $loop->iteration }}</td>
                                                <td data-label="Content">{{ $doc['name'] }}</td>
                                                <td data-label="Link">
                                                    <a href="{{ $doc['url'] }}" target="_blank" rel="noopener">click here</a>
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