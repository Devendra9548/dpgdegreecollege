@extends('templates.front.main')
@section('metainfo')
    <title>Memorandum of Association | DPG Degree College</title>
    <meta name="description"
        content="Memorandum of Association of the DPG Degree College Alumni Association.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/alumni.css">
@endsection

@section('body')
    @php
        $details = [
            ['label' => 'Name', 'text' => 'The name of the association shall be DPG Degree College Alumni Association.'],
            ['label' => 'Registered Office', 'text' => 'DPG Degree College, Sector-34, Behind Marble market, Gurgaon'],
            ['label' => 'Jurisdiction', 'text' => 'Gurgaon.'],
        ];

        $intro = 'The aims and objects of the Association shall be:-';

        $aims = [
            'To bring together all the old students and the faculty of DPG Degree College to share their experiences with each other.',
            'To maintain and update the data base of all the alumni of the college and to interact with them.',
            'To utilize the rich experiences of old students of the college for the benefit and progress of the present students.',
            'To provide guidance to the present students in their endeavor for better employment and higher studies.',
            'To promote the campus placements through the old students working in reputed industries in India and abroad.',
            'To get the valuable advices of the Alumni in the overall development of the college.',
            'To arrange seminars, debates, workshops and also to arrange cultural and social welfare programs.',
            'To provide financial assistance to the needed alumni members pursuing higher studies based on merit and means.',
            'To arrange donations to the poor students either by way of cash or in kind for their education purpose.',
        ];
        $sidebar = [
            ['label' => 'Alumni Association', 'route' => 'AlumniAssociation'],
            ['label' => 'Memorandum of Association', 'route' => 'AlumniMemorandumOfAssociation'],
            ['label' => 'Dissolution of the Society', 'route' => 'AlumniDissolutionOfSociety'],
            ['label' => 'Amalgamation of the society', 'route' => 'AlumniAmalgamationOfSociety'],
            ['label' => 'Office Bearers', 'route' => 'AlumniOfficeBearers'],
            ['label' => 'Proud Alumni', 'route' => 'ProudAlumni'],
            ['label' => 'Alumni Registration', 'url' => 'https://eiimspro.h3-technologies.com:448/Placement/Reg_alumni.aspx'],
            ['label' => 'Gallery', 'route' => 'AlumniGallery'],
            ['label' => 'Alumni List', 'route' => 'AlumniList'],
            ['label' => 'Alumni Feedback', 'route' => 'AlumniFeedback'],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page alm-page">
    <x-mainbanner 
       pagename="Memorandum of Association" 
       pagedesc="Memorandum of Association of the DPG Degree College Alumni Association." 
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
                                <span class="ico"><i class="fa-solid fa-file-contract" aria-hidden="true"></i></span>
                                <h3>Memorandum of Association</h3>
                            </div>

                            <dl class="alm-details">
                                @foreach ($details as $detail)
                                    <div>
                                        <dt>{{ $detail['label'] }}</dt>
                                        <dd>{{ $detail['text'] }}</dd>
                                    </div>
                                @endforeach
                            </dl>

                            <h4 class="alm-sub">Aims &amp; Objects</h4>
                            <div class="alm-text">
                                <p>{{ $intro }}</p>
                            </div>

                            <ul class="alm-points">
                                @foreach ($aims as $point)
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
                            <h2 class="co-side__title">Alumni</h2>
                            <ul class="co-side__list">
                                @foreach ($sidebar as $item)
                                    <li>
                                        @if (isset($item['url']))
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