@extends('templates.front.main')
@section('metainfo')
    <title>Key Indicator- 6.1 Institutional Vision and Leadership | DPG Degree College</title>
    <meta name="description"
        content="Key Indicator 6.1 Institutional Vision and Leadership at DPG Degree College, Gurugram.">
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
            ['name' => 'Vision & Mission', 'links' => [['label' => 'click here', 'url' => route('aboutvision'), 'ext' => false]]],
            ['name' => 'Functioning Committee', 'links' => [['label' => 'click here', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/06/functional_committees.pdf', 'ext' => true]]],
            ['name' => 'Statutory Committee', 'links' => [['label' => 'click here', 'url' => route('StatutoryCommittees'), 'ext' => false]]],
            ['name' => 'Governing body', 'links' => [['label' => 'click here', 'url' => 'https://www.dpgdegreecollege.com/about-us/governing-body/', 'ext' => true]]],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="Key Indicator- 6.1 Institutional Vision and Leadership" 
       pagedesc="Key Indicator 6.1 Institutional Vision and Leadership at DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-landmark" aria-hidden="true"></i></span>
                                <h3>Key Indicator- 6.1 Institutional Vision and Leadership</h3>
                            </div>

                            <div class="inf-text">
                                <p><em>6.1.1 The governance and leadership is in accordance with vision and mission of the institution and it is visible in various institutional practices such as decentralization and participation in the institutional governance</em></p>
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