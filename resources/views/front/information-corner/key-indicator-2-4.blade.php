@extends('templates.front.main')
@section('metainfo')
    <title>Key Indicator -2.4 Teacher Profile and Quality | DPG Degree College</title>
    <meta name="description"
        content="Key Indicator 2.4 Teacher Profile and Quality at DPG Degree College, Gurugram.">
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
                    ['name' => 'Average Percentage of Full time Teachers against sanctioned posts during the last five years.', 'no' => '2.4.1', 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/2.4.1-sanction-letters.pdf', 'ext' => true]]],
                    ['name' => 'Average percentage of full time teachers with NET/SET/SLET/ Ph. D/D.M/M.Ch./D.N.B Superspeciality /D.sc/ D.Litt. during the last five years', 'no' => '2.4.2', 'sub' => ['Highest degree upload link'], 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/2.2-2.4-full-time-teachers-for-5-years-1.pdf', 'ext' => true], ['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/2-4-2-b-highest-degree-merged.pdf', 'ext' => true]]],
                ],
            ],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="Key Indicator -2.4 Teacher Profile and Quality" 
       pagedesc="Key Indicator 2.4 Teacher Profile and Quality at DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-user-tie" aria-hidden="true"></i></span>
                                <h3>Key Indicator -2.4 Teacher Profile and Quality</h3>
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