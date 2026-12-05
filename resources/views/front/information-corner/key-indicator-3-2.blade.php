@extends('templates.front.main')
@section('metainfo')
    <title>Key Indicator 3.2 Innovation Ecosystem | DPG Degree College</title>
    <meta name="description"
        content="Key Indicator 3.2 Innovation Ecosystem at DPG Degree College, Gurugram.">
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
                'intro' => '3.2.1 Institution has created an ecosystem for innovations and has initiatives for creation and transfer of knowledge',
                'rows' => [
                    ['name' => 'Patent (Annexure C2A)', 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/patents.pdf', 'ext' => true]]],
                    ['name' => 'Research and Extension committee (Annexure C2B)', 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/research_and_extension_committee.pdf', 'ext' => true]]],
                    ['name' => 'In house incubation centre (Annexure C2C)', 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/in_house_incubation_centre.pdf', 'ext' => true]]],
                    ['name' => 'Supporting Doc', 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/3_2_1_supporting_documents.pdf', 'ext' => true]]],
                ],
            ],
            [
                'intro' => '3.2.2 (Research Activities)',
                'rows' => [
                    ['name' => 'Supporting Documents (Annexure) – C2D', 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/3_2_2_supporting_documents.pdf', 'ext' => true]]],
                ],
            ],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="Key Indicator 3.2 Innovation Ecosystem" 
       pagedesc="Key Indicator 3.2 Innovation Ecosystem at DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-lightbulb" aria-hidden="true"></i></span>
                                <h3>Key Indicator 3.2 Innovation Ecosystem</h3>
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
                                                    <th>S.NO</th>
                                                    <th>Particulars</th>
                                                    <th>Relevant Link</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($section['rows'] as $row)
                                                    <tr>
                                                        <td data-label="S.NO">{{ $row['no'] ?? $loop->iteration }}</td>
                                                        <td data-label="Particulars">
                                                            {{ $row['name'] }}
                                                            @if (!empty($row['sub']))
                                                                <ul class="inf-subs">
                                                                    @foreach ($row['sub'] as $sub)
                                                                        <li>{{ $sub }}</li>
                                                                    @endforeach
                                                                </ul>
                                                            @endif
                                                        </td>
                                                        <td data-label="Relevant Link">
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