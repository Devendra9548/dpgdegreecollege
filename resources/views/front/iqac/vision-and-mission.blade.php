@extends('templates.front.main')
@section('metainfo')
    <title>Vision and Mission | DPG Degree College</title>
    <meta name="description"
        content="Vision and Mission of the IQAC of DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/iqac.css">
@endsection

@section('body')
    @php
        $mission = [
            'To provide inclusive and value-based quality education by making it accessible to all sections of the society.',
            'To impart outcome-based holistic education through multi-disciplinary learning.',
            'To nurture an environment that promotes healthy and strong minds by synergizing the benefits of curricular, co-curricular and extra-curricular activities.',
            'To inculcate human values and enable students to be responsible citizens at national and global levels.',
        ];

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
       pagename="Vision and Mission" 
       pagedesc="Vision and Mission of the IQAC of DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-bullseye" aria-hidden="true"></i></span>
                                <h3>Vision and Mission</h3>
                            </div>

                            <h4 class="iqc-sub">Vision</h4>
                            <blockquote class="iqc-quote">
                                To be an Institution of academic excellence with total commitment to quality education, research and improvement in human values with a holistic concern for better life, environment and society.
                            </blockquote>

                            <h4 class="iqc-sub">Mission</h4>
                            <ul class="iqc-points">
                                @foreach ($mission as $point)
                                    <li>
                                        <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                                        <span>{{ $point }}</span>
                                    </li>
                                @endforeach
                            </ul>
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