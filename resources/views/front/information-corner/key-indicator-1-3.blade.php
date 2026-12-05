@extends('templates.front.main')
@section('metainfo')
    <title>Key Indicator- 1.3 | DPG Degree College</title>
    <meta name="description"
        content="Key Indicator 1.3 of DPG Degree College, Gurugram.">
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
            ['name' => 'BBA Field work', 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/bba_field_work.pdf', 'ext' => true]]],
            ['name' => 'M.Sc. (Biochemistry & Zoology) field work', 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/msc_bio_chem_zoology_field_work.pdf', 'ext' => true]]],
            ['name' => 'B.com field work', 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/b_com_field_work.pdf', 'ext' => true]]],
            ['name' => 'M.com field work', 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/mcom_field_work.pdf', 'ext' => true]]],
            ['name' => 'M.Sc Physics Field work', 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/msc_physics_field_work.pdf', 'ext' => true]]],
            ['name' => 'M.Sc Life sciences Field work', 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/msc_life_science_field_work.pdf', 'ext' => true]]],
            ['name' => 'B.Sc. field work', 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/bsc_field_work.pdf', 'ext' => true]]],
            ['name' => 'M.Sc Botany Project work', 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/msc_botany_project_work.pdf', 'ext' => true]]],
            ['name' => 'M.Sc Zoology Project work', 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/msc_zoology_project_work.pdf', 'ext' => true]]],
            ['name' => 'B.A. EVS field study', 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/ba_evs_field_study.pdf', 'ext' => true]]],
            ['name' => 'B.Sc. EVS field study', 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/bsc_evs_field_study.pdf', 'ext' => true]]],
            ['name' => 'B.Com. EVS field study', 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/bcom_evs_field_study.pdf', 'ext' => true]]],
            ['name' => 'BCA EVS field study', 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/bca_evs_field_study.pdf', 'ext' => true]]],
            ['name' => 'BAJMC field study', 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/bajmc_evs_field_study.pdf', 'ext' => true]]],
            ['name' => 'MCA project work', 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/mca_project_work.pdf', 'ext' => true]]],
            ['name' => 'MBA Internship', 'links' => [['label' => 'Click Here', 'url' => 'https://www.dpgdegreecollege.com/downloads/mba_internship.pdf', 'ext' => true]]],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="Key Indicator- 1.3" 
       pagedesc="Key Indicator 1.3 of DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-seedling" aria-hidden="true"></i></span>
                                <h3>Key Indicator- 1.3</h3>
                                <em>{{ count($rows) }}</em>
                            </div>

                            <div class="inf-table inf-table--idx">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Sr. No.</th>
                                            <th>Particular</th>
                                            <th>Relevant link</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($rows as $row)
                                            <tr>
                                                <td data-label="Sr. No.">{{ $row['no'] ?? $loop->iteration }}</td>
                                                <td data-label="Particular">{{ $row['name'] }}</td>
                                                <td data-label="Relevant link">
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