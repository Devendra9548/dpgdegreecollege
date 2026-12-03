@extends('templates.front.main')
@section('metainfo')
    <title>About | DPG Degree College</title>
    <meta name="description"
        content="About the Internal Quality Assurance Cell (IQAC) of DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/iqac.css">
@endsection

@section('body')
    @php

        $sidebar = [
            ['route' => 'IqacAbout', 'label' => 'About'],
            ['route' => 'IqacVisionMission', 'label' => 'Vision and Mission'],
            ['route' => 'IqacMembers', 'label' => 'IQAC Members'],
            ['route' => 'IqacQualityInitiatives', 'label' => 'Quality Initiatives/Activities'],
            ['route' => 'IqacBestPractices', 'label' => 'Best Practices'],
            ['route' => 'IqacPolicy', 'label' => 'Policy'],
            ['route' => 'IqacCodeOfConduct', 'label' => 'Code of Conduct'],
            ['route' => 'IqacCircular', 'label' => 'Circular'],
            ['route' => 'IqacMinutesOfMeeting', 'label' => 'Minutes of Meeting'],
            ['route' => 'IqacActionTakenReport', 'label' => 'Action Taken Report'],
            ['route' => 'IqacAnnualReport', 'label' => 'Annual Report'],
            ['route' => 'IqacInstitutionalDistinctiveness', 'label' => 'Institutional Distinctiveness'],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page iqc-page">
    <x-mainbanner 
       pagename="About" 
       pagedesc="About the Internal Quality Assurance Cell (IQAC) of DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-circle-info" aria-hidden="true"></i></span>
                                <h3>About</h3>
                            </div>

                            <div class="iqc-text">
                                <p>One of the transpire provocation faced by any higher educational institution is the development, application and maintenance of quality benchmarks in all its key performance areas. To maintain the process of quality sustenance and enhancement, the Internal Quality Assurance Cell (IQAC) has been established in the College. The IQAC in the college came into existence in 2019. The IQAC works for ensuring continuous improvement in the entire operations of the institution, and assuring all the stakeholders (i.e. students, parents, teachers, staff, funding agencies and society in general) connected with higher education. IQAC is utilized to generate good academic ideas and practices. It seeks to work for planning, implementing, and measuring the outcome of academic and administrative performance of the institution.</p>
                            </div>

                            <h4 class="iqc-sub">Objective</h4>
                            <div class="iqc-text">
                                <p>The primary aim of the IQAC is to develop a system for conscious, consistent and catalytic action to improve the academic and administrative performance of the institution. It aims at fulfillment of the mission and the vision of the university in the light of its quality policy.</p>
                            </div>
                        </div>

                    </div>

                    <div class="col-lg-3">
                        <aside class="co-side">
                            <h2 class="co-side__title">IQAC</h2>
                            <ul class="co-side__list">
                                @foreach ($sidebar as $item)
                                    <li>
                                        <a href="{{ route($item['route']) }}"
                                            class="{{ request()->routeIs($item['route']) ? 'active' : '' }}">
                                            <i class="fa-solid fa-angles-right" aria-hidden="true"></i>
                                            <span>{{ $item['label'] }}</span>
                                        </a>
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