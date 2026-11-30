@extends('templates.front.main')
@section('metainfo')
    <title>Subject Combinations | DPG Degree College</title>
    <meta name="description"
        content="Subject combinations for B.A. and B.Sc. Part I, II and III at DPG Degree College, Gurugram – compulsory subjects, elective groups, medical and non-medical streams.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    {{-- Sidebar + section styles are shared with the Courses Offered page --}}
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/subject-combinations.css">
@endsection

@section('body')
    @php
        // B.A. Part I, II & III
        $baCompulsory = ['Hindi', 'English'];

        $baGroups = [
            ['name' => 'Group I', 'subjects' => ['Economics'], 'note' => null],
            ['name' => 'Group II', 'subjects' => ['Mathematics', 'Sociology'], 'note' => 'Choose only one'],
            ['name' => 'Group III', 'subjects' => ['Pol Sci.', 'Phy Edu.'], 'note' => 'Choose only one'],
            ['name' => 'Group IV', 'subjects' => ['Geography'], 'note' => null],
            ['name' => 'Group V', 'subjects' => ['History'], 'note' => null],
        ];

        // B.Sc. Part I, II & III
        $bscCompulsory = [
            ['label' => 'Compulsory', 'text' => 'English'],
            ['label' => 'Language (Part I & II)', 'text' => 'Hindi / Punjabi / Sanskrit / Urdu / Adult English'],
        ];

        $bscStreams = [
            ['icon' => 'fa-dna', 'title' => 'Medical Group', 'text' => 'Botany, Zoology and Chemistry'],
            ['icon' => 'fa-atom', 'title' => 'Non-Medical Group', 'text' => 'Physics, Chemistry and Mathematics'],
        ];

        $bscGroups = [
            ['name' => 'Group I', 'subjects' => ['Mathematics', 'Botany']],
            ['name' => 'Group II', 'subjects' => ['Physics', 'Zoology']],
            [
                'name' => 'Group III',
                'subjects' => [
                    'Chemistry',
                    'Computer Science',
                    'Information Tech.',
                    'Electronics',
                    'Statistics',
                    'Geology',
                ],
            ],
        ];

        $sidebar = [
            ['route' => 'CoursesOffered', 'label' => 'Courses offered', 'blank' => false],
            ['route' => 'FeeStructureEligibilityCriteria', 'label' => 'Fee Structure & Eligibility Criteria', 'blank' => true],
            ['route' => 'SubjectCombinations', 'label' => 'Subject Combinations', 'blank' => false],
            ['route' => 'OnlineAdmissionForm', 'label' => 'Online Admission Form', 'blank' => false],
            ['route' => 'Prospectus', 'label' => 'Prospectus', 'blank' => true],
            ['route' => 'PolicyOfReservationByGovt', 'label' => 'Policy of reservation by Govt', 'blank' => true],
            ['route' => 'FeeRefundPolicy', 'label' => 'Fee Refund Policy', 'blank' => true],
        ];
    @endphp

    <main class="banner-page vm-page courses-page subject-page">
    <x-mainbanner 
       pagename="Subject Combinations" 
       pagedesc="Compulsory and elective subject groups for B.A. and B.Sc. Part I, II and III at DPG Degree College." 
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

                        {{-- B.A. --}}
                        <div class="sc-block">
                            <div class="co-intro">
                                <div>
                                    <span class="vm-eyebrow">Arts</span>
                                    <h2>B.A. Part – I, II &amp; III</h2>
                                </div>
                            </div>

                            <div class="sc-compulsory">
                                <div class="sc-compulsory__label">
                                    <i class="fa-solid fa-book" aria-hidden="true"></i>
                                    <h3>Compulsory Subjects</h3>
                                </div>
                                <ul class="sc-tags">
                                    @foreach ($baCompulsory as $s)
                                        <li>{{ $s }}</li>
                                    @endforeach
                                </ul>
                            </div>

                            <h3 class="sc-sub">Elective Subjects</h3>
                            <ul class="sc-groups sc-groups--five">
                                @foreach ($baGroups as $g)
                                    <li class="sc-group">
                                        <div class="sc-group__head">{{ $g['name'] }}</div>
                                        <ul class="sc-group__list">
                                            @foreach ($g['subjects'] as $s)
                                                <li>
                                                    <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                                                    <span>{{ $s }}</span>
                                                </li>
                                                @if (!$loop->last)
                                                    <li class="sc-or">or</li>
                                                @endif
                                            @endforeach
                                        </ul>
                                        @if ($g['note'])
                                            <p class="sc-group__note">({{ $g['note'] }})</p>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        {{-- B.Sc. --}}
                        <div class="sc-block">
                            <div class="co-intro">
                                <div>
                                    <span class="vm-eyebrow">Science</span>
                                    <h2>B.Sc. Part – I, II &amp; III</h2>
                                </div>
                            </div>

                            <div class="sc-compulsory sc-compulsory--stack">
                                <div class="sc-compulsory__label">
                                    <i class="fa-solid fa-book" aria-hidden="true"></i>
                                    <h3>Compulsory Subjects</h3>
                                </div>
                                <ul class="sc-lines">
                                    @foreach ($bscCompulsory as $c)
                                        <li>
                                            <span>{{ $c['label'] }}</span>
                                            <strong>{{ $c['text'] }}</strong>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <h3 class="sc-sub">Streams</h3>
                            <ul class="sc-streams">
                                @foreach ($bscStreams as $st)
                                    <li class="sc-stream">
                                        <span class="ico"><i class="fa-solid {{ $st['icon'] }}" aria-hidden="true"></i></span>
                                        <div>
                                            <h4>{{ $st['title'] }}</h4>
                                            <p>{{ $st['text'] }}</p>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>

                            <h3 class="sc-sub">Elective Groups</h3>
                            <ul class="sc-groups sc-groups--three">
                                @foreach ($bscGroups as $g)
                                    <li class="sc-group">
                                        <div class="sc-group__head">{{ $g['name'] }}</div>
                                        <ul class="sc-group__list">
                                            @foreach ($g['subjects'] as $s)
                                                <li>
                                                    <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                                                    <span>{{ $s }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                    </div>

                    <div class="col-lg-3">
                        <aside class="co-side">
                            <h2 class="co-side__title">Admission</h2>
                            <ul class="co-side__list">
                                @foreach ($sidebar as $item)
                                    <li>
                                        <a href="{{ route($item['route']) }}"
                                            @if ($item['blank']) target="_blank" rel="noopener" @endif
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