@extends('templates.front.main')
@section('metainfo')
    <title>Key Indicator – 1.2 Academic Flexibility (30) | DPG Degree College</title>
    <meta name="description"
        content="Key Indicator 1.2 Academic Flexibility at DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/information-corner.css">
@endsection

@section('body')
    @php
        $metrics = [
            ['metric' => '1.2.1 QnM', 'weight' => '15'],
            ['metric' => '1.2.2 QnM', 'weight' => '15'],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="Key Indicator – 1.2 Academic Flexibility (30)" 
       pagedesc="Key Indicator 1.2 Academic Flexibility at DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-sliders" aria-hidden="true"></i></span>
                                <h3>Key Indicator – 1.2 Academic Flexibility (30)</h3>
                            </div>

                            <div class="inf-table inf-table--metric">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Metric No.</th>
                                            <th>Weightage</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($metrics as $m)
                                            <tr>
                                                <td data-label="Metric No.">{{ $m['metric'] }}</td>
                                                <td data-label="Weightage">{{ $m['weight'] }}</td>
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