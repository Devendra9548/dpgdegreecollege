@extends('templates.front.main')
@section('metainfo')
    <title>Key Indicator -2.6 Student Performance and Learning Outcome (90) | DPG Degree College</title>
    <meta name="description"
        content="Key Indicator 2.6 Student Performance and Learning Outcome at DPG Degree College, Gurugram.">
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
                    ['name' => 'Programme outcomes (pos) and course outcomes (cos) for all Programmes offered by the institution are stated and Displayed on website and attainment of Pos and Cos are evaluated.', 'no' => '2.6.1', 'sub' => ['Additional information'], 'links' => [['label' => 'Click here', 'url' => route('ProgrammeCourseOutcomes'), 'ext' => false]]],
                    ['name' => 'Programme outcomes (pos) and course outcomes evaluated', 'no' => '2.6.2', 'links' => [['label' => 'Click here', 'url' => '#', 'ext' => false]]],
                    ['name' => 'Average Pass Percentage of Students during last five years', 'no' => '2.6.3', 'sub' => ['Passed Student in Last five years'], 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/2_6_3_pass_student_in_last_5_years.pdf', 'ext' => true]]],
                ],
            ],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="Key Indicator -2.6 Student Performance and Learning Outcome (90)" 
       pagedesc="Key Indicator 2.6 Student Performance and Learning Outcome at DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-chart-line" aria-hidden="true"></i></span>
                                <h3>Key Indicator -2.6 Student Performance and Learning Outcome (90)</h3>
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