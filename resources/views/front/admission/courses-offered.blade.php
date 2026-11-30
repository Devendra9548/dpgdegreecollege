@extends('templates.front.main')
@section('metainfo')
    <title>Courses Offered | DPG Degree College</title>
    <meta name="description"
        content="Explore all undergraduate, postgraduate, B.Tech and diploma courses offered at DPG Degree College, Gurugram – affiliated to MDU Rohtak and accredited with Grade 'A' by NAAC.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
@endsection

@section('body')
    @php
        $groups = [
            [
                'icon' => 'fa-user-graduate',
                'title' => 'Undergraduate Courses',
                'courses' => [
                    'Bachelor of Arts & Humanities',
                    'Bachelor of Commerce',
                    'B.Com. (Hons.)',
                    'B.Sc. (Medical)',
                    'B.Sc. (Non-Medical)',
                    'B.Sc. (Computer Science)',
                    'B.Sc Hons. (Physics)',
                    'B.Sc Hons. (Chemistry)',
                    'B.Sc Hons. (Maths)',
                    'BBA',
                    'BCA',
                    'BAJMC',
                    'BTTM',
                    'B.Lib',
                ],
            ],
            [
                'icon' => 'fa-graduation-cap',
                'title' => 'Postgraduate Courses',
                'courses' => [
                    'MA English',
                    'Master of Arts in History',
                    'Master of Arts in Political Science',
                    'M.Com',
                    'M.Sc. Physics',
                    'M.Sc. Chemistry',
                    'M.Sc. Maths',
                    'M.Sc. in Botany',
                    'M.Sc. in Zoology',
                    'M.Sc Bio-chemistry',
                    'M.Lib',
                    'MBA',
                    'MCA',
                ],
            ],
            [
                'icon' => 'fa-microchip',
                'title' => 'B.Tech Programmes',
                'courses' => ['B.Tech CS', 'B.Tech AIML', 'B.Tech ME', 'B.Tech ECE'],
            ],
            [
                'icon' => 'fa-certificate',
                'title' => 'Diploma Courses',
                'courses' => ['APGDCA'],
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

        $totalCourses = collect($groups)->sum(fn($g) => count($g['courses']));
    @endphp

    <main class="vm-page courses-page">

        {{-- Hero: same as the other pages --}}
        <section class="vm-hero">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-5">
                        <nav aria-label="breadcrumb">
                            <ol class="vm-crumb">
                                <li><a href="/">Home</a></li>
                                <li><a href="/admission">Admission</a></li>
                                <li aria-current="page">Courses Offered</li>
                            </ol>
                        </nav>
                        <h1>Courses Offered</h1>
                        <p>Explore the undergraduate, postgraduate, B.Tech and diploma programmes offered at DPG Degree
                            College.</p>
                        <ul class="vm-badges">
                            <li><span>Approved by</span><strong>UGC</strong></li>
                            <li><span>Affiliated to</span><strong>MDU (Rohtak)</strong></li>
                            <li><span>Accredited with</span><strong>Grade 'A' by NAAC</strong></li>
                        </ul>
                    </div>
                    <div class="col-lg-7">
                        <div class="vm-hero-img">
                            <img src="/assets/front/imgs/about-us/about-us.jpg" alt="DPG Degree College students"
                                loading="lazy">
                            <div class="vm-cap">
                                <strong>20+ Years</strong>
                                <span>Of quality education in Gurugram</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Courses + sidebar --}}
        <section class="co-section">
            <div class="container">
                <div class="row g-5">

                    <div class="col-lg-9">
                        <div class="co-intro">
                            <div>
                                <span class="vm-eyebrow">Admission {{ date('Y') }}</span>
                                <h2>{{ $totalCourses }}+ programmes to choose from</h2>
                            </div>
                            <a class="vm-btn" href="{{ asset('assets/front/CoursesOffered/dummy.pdf') }}"
                                target="_blank" rel="noopener">
                                <i class="fa-solid fa-file-pdf" aria-hidden="true"></i> Courses &amp; Affiliation Letter
                            </a>
                        </div>

                        @foreach ($groups as $g)
                            <div class="co-group">
                                <div class="co-group__head">
                                    <span class="ico"><i class="fa-solid {{ $g['icon'] }}" aria-hidden="true"></i></span>
                                    <h3>{{ $g['title'] }}</h3>
                                    <em>{{ count($g['courses']) }}</em>
                                </div>
                                <ul class="co-grid">
                                    @foreach ($g['courses'] as $course)
                                        <li class="co-card">
                                            <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                                            <span>{{ $course }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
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