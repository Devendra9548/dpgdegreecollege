@extends('templates.front.main')
@section('metainfo')
    <title>4.4 Maintenance of Campus Infrastructure | DPG Degree College</title>
    <meta name="description"
        content="Maintenance of campus infrastructure at DPG Degree College, Gurugram (4.4).">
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
            ['code' => '4.4.1', 'label' => '4.4.1 Percentage of expenditure incurred on maintenance of infrastructure (physical and academic support facilities) excluding salary component during the last five years (INR in Lakhs)', 'url' => 'https://www.dpgdegreecollege.com/downloads/4-4-1-expenditure-made-on-infrastructure-maintenance.pdf'],
            ['code' => '4.4.2', 'label' => 'Additional Link', 'url' => 'https://www.dpgdegreecollege.com/downloads/4_4_1_additional_info.pdf'],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="4.4 Maintenance of Campus Infrastructure" 
       pagedesc="Maintenance of campus infrastructure at DPG Degree College, Gurugram (4.4)." 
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
                                <span class="ico"><i class="fa-solid fa-screwdriver-wrench" aria-hidden="true"></i></span>
                                <h3>4.4 Maintenance of Campus Infrastructure</h3>
                            </div>

                            <div class="inf-table inf-table--two">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Details</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($rows as $row)
                                            <tr>
                                                <td data-label="No.">{{ $row['code'] }}</td>
                                                <td data-label="Details">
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