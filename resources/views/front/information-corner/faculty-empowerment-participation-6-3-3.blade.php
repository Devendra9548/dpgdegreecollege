@extends('templates.front.main')
@section('metainfo')
    <title>6.3.3 Faculty Empowerment Strategy Percentage of Teaching & Non-teaching Participated in FPD & Training | DPG Degree College</title>
    <meta name="description"
        content="Faculty Empowerment Strategy 6.3.3 at DPG Degree College, Gurugram.">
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
            ['name' => 'Refresher course Faculty/ Orientation /FDP as per UGC / AICTE guide lines', 'links' => [['label' => 'click here', 'url' => 'https://www.dpgdegreecollege.com/downloads/supportive_documents_refresher_course_faculty_orientation_and_other_programme_as_per_ugc-aicte.pdf', 'ext' => true]]],
            ['name' => 'FDP/ Workshop/Refresher course Certificate teaching faculty', 'links' => [['label' => 'click here', 'url' => 'https://www.dpgdegreecollege.com/downloads/supportive_documents_for_teaching_faculty_fpdworkshop_orientation_program_refresher_course_and_training_program.pdf', 'ext' => true]]],
            ['name' => 'Certificate of Training program for Non teaching staff', 'links' => [['label' => 'click here', 'url' => 'https://www.dpgdegreecollege.com/downloads/supportive_documents_for_non_teaching_training_program.pdf', 'ext' => true]]],
            ['name' => 'Annual Report', 'links' => [['label' => 'click here', 'url' => route('AnnualReport'), 'ext' => false]]],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="6.3.3 Faculty Empowerment Strategy Percentage of Teaching & Non-teaching Participated in FPD & Training" 
       pagedesc="Faculty Empowerment Strategy 6.3.3 at DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-people-group" aria-hidden="true"></i></span>
                                <h3>6.3.3 Faculty Empowerment Strategy Percentage of Teaching & Non-teaching Participated in FPD & Training</h3>
                            </div>

                            <div class="inf-text">
                                <p><strong>Supporting documents</strong></p>
                                <p>6.3 Faculty Empowerment Strategies</p>
                                <p><em>6.3.3 Percentage of teaching and non-teaching staff participating in Faculty development Programmes (FDP), professional development /administrative training programs during the last five years</em></p>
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