@extends('templates.front.main')
@section('metainfo')
    <title>Internal Assessment | DPG Degree College</title>
    <meta name="description"
        content="Criterion for Internal Assessment at DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/examination.css">
@endsection

@section('body')
    @php
        $docs = [
            ['name' => 'Criterion for Internal Assessment', 'url' => 'https://www.dpgdegreecollege.com/downloads/old_ordinance_of_mdu_for_internal_exam.pdf'],
        ];

        $sidebar = [
            ['label' => 'Syllabus', 'url' => 'http://mdu.ac.in/admin/EventPage.aspx?id=3', 'external' => true],
            ['label' => 'Datesheet', 'url' => 'http://mdu.ac.in/admin/EventPage.aspx?id=2', 'external' => true],
            ['label' => 'Result', 'url' => 'https://result.mdu.ac.in/postexam/result.aspx', 'external' => true],
            ['label' => 'Internal Assessment', 'route' => 'InternalAssessment', 'external' => false],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page exm-page">
    <x-mainbanner 
       pagename="Internal Assessment" 
       pagedesc="Criterion for Internal Assessment at DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-clipboard-check" aria-hidden="true"></i></span>
                                <h3>Internal Assessment</h3>
                                <em>{{ count($docs) }}</em>
                            </div>

                            <ul class="vac-years exm-list">
                                @foreach ($docs as $doc)
                                    <li>
                                        <a href="{{ $doc['url'] }}" target="_blank" rel="noopener">
                                            <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                                            <span>{{ $doc['name'] }}</span>
                                            <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                    </div>

                    <div class="col-lg-3">
                        <aside class="co-side">
                            <h2 class="co-side__title">Examination</h2>
                            <ul class="co-side__list">
                                @foreach ($sidebar as $item)
                                    <li>
                                        @if ($item['external'])
                                            <a href="{{ $item['url'] }}" target="_blank" rel="noopener">
                                                <i class="fa-solid fa-angles-right" aria-hidden="true"></i>
                                                <span>{{ $item['label'] }}</span>
                                            </a>
                                        @else
                                            <a href="{{ route($item['route']) }}"
                                                class="{{ request()->routeIs($item['route']) ? 'active' : '' }}">
                                                <i class="fa-solid fa-angles-right" aria-hidden="true"></i>
                                                <span>{{ $item['label'] }}</span>
                                            </a>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </aside>
                    </div>

                </div>
            </div>
        </section>

    </main>

@endsection