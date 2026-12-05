@extends('templates.front.main')
@section('metainfo')
    <title>6.3.2 Faculty Empowerment Strategy Financial Assistance | DPG Degree College</title>
    <meta name="description"
        content="Faculty Empowerment Strategy Financial Assistance (6.3.2) at DPG Degree College, Gurugram.">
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
            ['name' => 'Financial Support to faculty', 'links' => [['label' => 'click here', 'url' => 'https://www.dpgdegreecollege.com/downloads/financial_assistant.pdf', 'ext' => true]]],
            ['name' => 'Audited Balance Sheet', 'links' => [['label' => 'click here', 'url' => 'https://www.dpgdegreecollege.com/downloads/6.3.3_supportive_documents_financial_assistance_income_and_expenditure_statment.pdf', 'ext' => true]]],
            ['name' => 'List of Faculty Provided Financial Support', 'links' => [['label' => 'click here', 'url' => 'https://www.dpgdegreecollege.com/downloads/6_3_2_finacial_assistance_supporting_documents_link.pdf', 'ext' => true]]],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="6.3.2 Faculty Empowerment Strategy Financial Assistance" 
       pagedesc="Faculty Empowerment Strategy Financial Assistance (6.3.2) at DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-hand-holding-dollar" aria-hidden="true"></i></span>
                                <h3>6.3.2 Faculty Empowerment Strategy Financial Assistance</h3>
                            </div>

                            <div class="inf-text">
                                <p><strong>Supportive Documents</strong></p>
                                <p>6.3 Faculty Empowerment strategies</p>
                                <p><em>6.3.2 Percentage of teachers provided with financial support to attend conferences/workshops and towards membership fee of professional bodies during the last five year</em></p>
                            </div>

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
                                        @foreach ($rows as $row)
                                            <tr>
                                                <td data-label="S.NO">{{ $row['no'] ?? $loop->iteration }}</td>
                                                <td data-label="Content">{{ $row['name'] }}</td>
                                                <td data-label="Link">
                                                    @foreach ($row['links'] as $link)
                                                        <a href="{{ $link['url'] }}"@if ($link['ext']) target="_blank" rel="noopener"@endif>{{ $link['label'] }}</a>
                                                    @endforeach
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