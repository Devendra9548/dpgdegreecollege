@extends('templates.front.main')
@section('metainfo')
    <title>6.5.2 IQAC Quality assurance Initiative | DPG Degree College</title>
    <meta name="description"
        content="IQAC Quality assurance Initiative (6.5.2) at DPG Degree College, Gurugram.">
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
            ['name' => 'IQAC MOM', 'links' => [['label' => 'click here', 'url' => route('IqacMinutesOfMeeting'), 'ext' => false]]],
            ['name' => 'IQAC ATR', 'links' => [['label' => 'click here', 'url' => route('IqacActionTakenReport'), 'ext' => false]]],
            ['name' => 'Feedback and Action taken Report', 'links' => [['label' => 'click here', 'url' => route('FeedbackActionTakenReport'), 'ext' => false]]],
            ['name' => 'Annual Audit Report', 'links' => [['label' => 'Audit Report I (2021-22)', 'url' => 'https://www.dpgdegreecollege.com/downloads/iqac_audit_I_2021-2022.pdf', 'ext' => true], ['label' => 'Audit Report II (2021-22)', 'url' => 'https://www.dpgdegreecollege.com/downloads/iqac_audit_II_2021-2022.pdf', 'ext' => true], ['label' => 'Quality Initiative', 'url' => 'https://www.dpgdegreecollege.com/downloads/iqac_quality_incitative.pdf', 'ext' => true]]],
            ['name' => 'Collaborative quality initiatives with other institution MOUs', 'links' => [['label' => 'click here', 'url' => route('ResearchActivitiesWithCollaborationMou'), 'ext' => false]]],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="6.5.2 IQAC Quality assurance Initiative" 
       pagedesc="IQAC Quality assurance Initiative (6.5.2) at DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-award" aria-hidden="true"></i></span>
                                <h3>6.5.2 IQAC Quality assurance Initiative</h3>
                            </div>

                            <div class="inf-text">
                                <p><strong>Supporting Documents</strong></p>
                                <p><em>6.5.2 Quality assurance initiatives of the institution include:</em></p>
                                <ol>
                                    <li>Regular meeting of Internal Quality Assurance Cell (IQAC); Feedback collected, analysed and used for improvements</li>
                                    <li>Collaborative quality initiatives with other institution(s)/ membership of international networks</li>
                                    <li>Participation in NIRF</li>
                                    <li>any other quality audit/accreditation recognized by state, national or international agencies such as NAAC, NBA, ISO Certification etc</li>
                                </ol>
                                <p><strong>INDEX 6.5.2 Quality assurance initiatives of the institution include:</strong></p>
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