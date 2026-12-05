@extends('templates.front.main')
@section('metainfo')
    <title>6.2.2 Implementation of E Governance | DPG Degree College</title>
    <meta name="description"
        content="Implementation of e-governance at DPG Degree College, Gurugram (6.2.2).">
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
                    ['name' => 'ERP Policies', 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/6.2.2_e-governance_policy.pdf', 'ext' => true]]],
                    ['name' => 'E Governance Report', 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/6.2.2_e-governance_report.pdf', 'ext' => true]]],
                    ['name' => 'ERP Screen Shots', 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/6.2.2_screenshots_of_erp_functions.pdf', 'ext' => true]]],
                    ['name' => 'User interface link', 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/implementational_e-governace_user_interface.pdf', 'ext' => true]]],
                    ['name' => 'ERP Bills', 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/supportive_documents_erp_bills.pdf', 'ext' => true]]],
                    ['name' => 'Expenditure on ERP', 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/supportive_documents_of_income_and_exhenditure_for_erp.pdf', 'ext' => true]]],
                    ['name' => 'ERP Login', 'links' => [['label' => 'Click Here', 'url' => route('InfoErpLogin'), 'ext' => false]]],
                ],
            ],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="6.2.2 Implementation of E Governance" 
       pagedesc="Implementation of e-governance at DPG Degree College, Gurugram (6.2.2)." 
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
                                <span class="ico"><i class="fa-solid fa-laptop-code" aria-hidden="true"></i></span>
                                <h3>6.2.2 Implementation of E Governance</h3>
                            </div>

                            <div class="inf-text">
                                <p><strong>Supporting Documents</strong></p>
                                <p><em>6.2.2 Implementation of e-governance in areas of operation</em></p>
                                <ol>
                                    <li>Administration</li>
                                    <li>Finance and Accounts</li>
                                    <li>Student Admission and Support</li>
                                    <li>Examination</li>
                                </ol>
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