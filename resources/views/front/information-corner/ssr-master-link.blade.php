@extends('templates.front.main')
@section('metainfo')
    <title>SSR Master Link | DPG Degree College</title>
    <meta name="description"
        content="SSR Master Link of DPG Degree College, Gurugram.">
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
                    ['name' => 'students benefited by scholarships and freeships provided by the Government and Non-Government agencies and philanthropists during last five years', 'no' => '5.1', 'links' => [['label' => 'Click here', 'url' => 'https://www.dpgdegreecollege.com/downloads/5-1-1-scholarship-sanction%20order-link.pdf', 'ext' => true]]],
                    ['name' => 'Capacity building and skills enhancement initiatives taken by the institution include the following', 'no' => '5.1.2', 'sub' => ['A.Life Skills', 'B.ICT Skills'], 'links' => [['label' => 'Click here', 'url' => route('SkillEnhancementActivities'), 'ext' => false]]],
                    ['name' => 'Percentage of students benefitted by guidance for competitive examinations and career counseling offered by the Institution during the last five years', 'no' => '5.1.3', 'links' => [['label' => 'Click here', 'url' => '#', 'ext' => false]]],
                    ['name' => 'The Institution has a transparent mechanism for timely redressal of student grievances including sexual harassment and ragging cases', 'no' => '5.1.4', 'sub' => ['A.GRC', 'B.ICC', 'C.Antiragging', 'D.Composition', 'E.Grievences'], 'links' => [['label' => 'Click here', 'url' => '#', 'ext' => false]]],
                    ['name' => 'Percentage of placement of outgoing students and students progressing to higher education during the last five years', 'no' => '5.2.1', 'links' => [['label' => 'Click here', 'url' => '#', 'ext' => false]]],
                    ['name' => 'Percentage of students qualifying in state/national/ international level examinations during the last five years (eg: JAM/CLAT/GATE/ GMAT/ CAT/ GRE/ TOEFL/ Civil Services/State government examinations)', 'no' => '5.2.2', 'links' => [['label' => 'Click here', 'url' => '#', 'ext' => false]]],
                    ['name' => 'Number of awards/medals for outstanding performance in sports/cultural activities at University/state/ national / international level (award for a team event should be counted as one) year wise during the last five years', 'no' => '5.3.1', 'links' => [['label' => 'Click here', 'url' => '#', 'ext' => false]]],
                    ['name' => 'Average number of sports and cultural programs in which students of the Institution participated during last five years (organised by the institution/other institutions)', 'no' => '5.3.2', 'links' => [['label' => 'Click here', 'url' => '#', 'ext' => false]]],
                    ['name' => 'There is a registered Alumni Association that contributes significantly to the development of the institution through financial and/or other support services', 'no' => '5.4.1', 'links' => [['label' => 'Click here', 'url' => '#', 'ext' => false]]],
                ],
            ],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="SSR Master Link" 
       pagedesc="SSR Master Link of DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-link" aria-hidden="true"></i></span>
                                <h3>SSR Master Link</h3>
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
                                                    <th>S.no.</th>
                                                    <th>Name</th>
                                                    <th>Link</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($section['rows'] as $row)
                                                    <tr>
                                                        <td data-label="S.no.">{{ $row['no'] ?? $loop->iteration }}</td>
                                                        <td data-label="Name">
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