@extends('templates.front.main')
@section('metainfo')
    <title>6.2.1 Strategy Development and Deployment | DPG Degree College</title>
    <meta name="description"
        content="Strategy development and deployment at DPG Degree College, Gurugram (6.2.1).">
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
                'intro' => '6.2.1 The institutional perspective plan is effectively deployed and functioning of the institutional bodies is effective and efficient as visible from policies, administrative setup, appointment and service rules, procedures, etc',
                'rows' => [
                    ['name' => 'Policies', 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/06/conduct_rule_ploicy.pdf', 'ext' => true]]],
                    ['name' => 'Organogram', 'links' => [['label' => 'Click Here', 'url' => route('Organogram'), 'ext' => false]]],
                    ['name' => 'Prospective plan', 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/06/prospective_plan_6.2.pdf', 'ext' => true]]],
                ],
            ],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="6.2.1 Strategy Development and Deployment" 
       pagedesc="Strategy development and deployment at DPG Degree College, Gurugram (6.2.1)." 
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
                                <span class="ico"><i class="fa-solid fa-chess" aria-hidden="true"></i></span>
                                <h3>6.2.1 Strategy Development and Deployment</h3>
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
                                                    <th>Content</th>
                                                    <th>Link</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($section['rows'] as $row)
                                                    <tr>
                                                        <td data-label="S.NO">{{ $row['no'] ?? $loop->iteration }}</td>
                                                        <td data-label="Content">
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