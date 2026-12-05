@extends('templates.front.main')
@section('metainfo')
    <title>Key Indicator – 1.1 Curricular Planning and Implementation | DPG Degree College</title>
    <meta name="description"
        content="Key Indicator 1.1 Curricular Planning and Implementation at DPG Degree College, Gurugram.">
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
            ['name' => '1.1.1 Annexure A1 (Prospectus)', 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/dpg-degreep-prospectus2021-22.pdf', 'ext' => true]]],
            ['name' => 'Annexure A3 (D.P.G. Academic Calendar)', 'links' => [['label' => 'Click Here', 'url' => route('AcademicCalendar'), 'ext' => false]]],
            ['name' => 'Annexure A4 (Time Table)', 'links' => [['label' => 'Click Here', 'url' => route('TimeTable'), 'ext' => false]]],
            ['name' => 'Annexure A5 (Lesson Plan)', 'links' => [['label' => 'Click Here', 'url' => route('LessonPlan'), 'ext' => false]]],
            ['name' => 'Annexure A6 (Curriculum)', 'links' => [['label' => 'Courses Offered', 'url' => route('CoursesOffered'), 'ext' => false], ['label' => 'Examination', 'url' => route('ExaminationSyllabus'), 'ext' => false]]],
            ['name' => 'Annexure A7 (MOM)', 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/annexure-a7-mom.pdf', 'ext' => true]]],
            ['name' => 'Annexure A8 (Sessional Date sheet and Internal Marks)', 'links' => [['label' => 'Sessional Date Sheet', 'url' => route('InfoSessional'), 'ext' => false], ['label' => 'Internal Marks', 'url' => 'https://www.dpgdegreecollege.com/downloads/internal-marks.pdf', 'ext' => true]]],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="Key Indicator – 1.1 Curricular Planning and Implementation" 
       pagedesc="Key Indicator 1.1 Curricular Planning and Implementation at DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-book-open-reader" aria-hidden="true"></i></span>
                                <h3>Key Indicator – 1.1 Curricular Planning and Implementation</h3>
                            </div>

                            <div class="inf-table inf-table--idx">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Sr. No.</th>
                                            <th>Particular</th>
                                            <th>Relevant Link</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($rows as $row)
                                            <tr>
                                                <td data-label="Sr. No.">{{ $row['no'] ?? $loop->iteration }}</td>
                                                <td data-label="Particular">{{ $row['name'] }}</td>
                                                <td data-label="Relevant Link">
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