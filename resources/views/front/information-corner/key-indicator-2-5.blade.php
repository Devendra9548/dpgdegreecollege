@extends('templates.front.main')
@section('metainfo')
    <title>Key Indicator-2.5 Evaluation Process and Reforms | DPG Degree College</title>
    <meta name="description"
        content="Key Indicator 2.5 Evaluation Process and Reforms at DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/information-corner.css">
@endsection

@section('body')
    @php
        $sections = [
            [
                'rows' => [
                    ['name' => '(1)Mechanism of Internal/external assessment is transparent and grievances redressal system is time-bound and efficient', 'no' => '2.5.1', 'sub' => ['Ordinance', '2) Mechanism of Internal/external assessment(A)', '3) Mechanism of Internal/external assessment(B)'], 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/internal-marks.pdf', 'ext' => true], ['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/old_ordinance_of_mdu_for_internal_exam.pdf', 'ext' => true], ['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/2_5_1.pdf', 'ext' => true], ['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/2_5_1.pdf', 'ext' => true]]],
                ],
            ],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="Key Indicator-2.5 Evaluation Process and Reforms" 
       pagedesc="Key Indicator 2.5 Evaluation Process and Reforms at DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-clipboard-check" aria-hidden="true"></i></span>
                                <h3>Key Indicator-2.5 Evaluation Process and Reforms</h3>
                            </div>

                            @foreach ($sections as $section)
                                <div class="inf-section">
                                    @if (!empty($section['intro']))
                                        <p class="inf-lead">{{ $section['intro'] }}</p>
                                    @endif
                                    <div class="inf-table inf-table--idx">
                                        <table>
                                            <thead>
                                                <tr>
                                                    <th>Metric No.</th>
                                                    <th>Description</th>
                                                    <th>Link</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($section['rows'] as $row)
                                                    <tr>
                                                        <td data-label="Metric No.">{{ $row['no'] ?? $loop->iteration }}</td>
                                                        <td data-label="Description">
                                                            {{ $row['name'] }}
                                                            @if (!empty($row['sub']))
                                                                <ul class="inf-subs">
                                                                    @foreach ($row['sub'] as $sub)
                                                                        <li>{{ $sub }}</li>
                                                                    @endforeach
                                                                </ul>
                                                            @endif
                                                        </td>
                                                        <td data-label="Link">
                                                            @foreach ($row['links'] as $link)
                                                                @if ($link['url'] === '#')
                                                                    <span class="inf-dash">&mdash;</span>
                                                                @else
                                                                    <a href="{{ $link['url'] }}"@if ($link['ext']) target="_blank" rel="noopener"@endif>{{ $link['label'] }}</a>
                                                                @endif
                                                            @endforeach
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endforeach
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