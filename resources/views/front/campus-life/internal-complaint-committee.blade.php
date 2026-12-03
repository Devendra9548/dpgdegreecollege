@extends('templates.front.main')
@section('metainfo')
    <title>Internal Complaint Committee | DPG Degree College</title>
    <meta name="description"
        content="Internal Complaints Committee (ICC) of DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/campus-life.css">
@endsection

@section('body')
    @php
        $sections = [
            [
                'title' => 'Introduction',
                'points' => [
                    'DPG Degree College is a co-educational institution with zero tolerance for sexual harassment. The Internal Complaints Committee (ICC) was formed in 2019 under the Sexual Harassment of Women at Workplace Act, 2013 and the UGC regulations, to prevent harassment, promote gender amity and maintain a safe campus.',
                ],
            ],
            [
                'title' => 'Composition',
                'points' => [
                    'A Presiding Officer, who is a senior woman employee.',
                    'Employee members, drawn from teaching and non-teaching staff.',
                    'Two students, one undergraduate and one postgraduate.',
                    'One external member from an NGO, a women\'s association or a person experienced in these issues.',
                    'At least half of the members are women.',
                ],
            ],
            [
                'title' => 'Filing a complaint',
                'points' => [
                    'Complaints must be in writing and include the complainant\'s full name and details of the incident.',
                    'A complaint should be filed within three months of the incident or the last in a series. The committee may extend this period if circumstances justify it.',
                    'Complaints can be sent to the Presiding Officer or any member by email.',
                    'Relatives or legal heirs can file for a victim who is unable to do so. A third party can file, but the victim must submit the written complaint.',
                    'Complaints should include facts and evidence.',
                ],
            ],
            [
                'title' => 'Inquiry process',
                'points' => [
                    'The Presiding Officer convenes the committee promptly.',
                    'The respondent receives a copy within 7 working days and has 10 working days to reply.',
                    'Both parties are heard and natural justice is followed. Legal practitioners cannot represent either party.',
                    'The inquiry is completed within 90 days of receipt of the complaint.',
                    'Interim relief may include a transfer, leave of up to three months or an order restraining the respondent from reporting on the complainant\'s performance.',
                ],
            ],
            [
                'title' => 'Possible actions',
                'points' => [
                    'For employees: from warnings and apologies up to suspension, demotion or dismissal.',
                    'For students: from warnings and bonds of good behaviour up to suspension, debarment from exams or campus, withholding of results or expulsion.',
                    'The penalty is proportionate to the seriousness of the incident.',
                ],
            ],
            [
                'title' => 'Appeals and oversight',
                'points' => [
                    'An aggrieved party may appeal to the Vice Chancellor of Maharishi Dayanand University, Rohtak, within 15 days. That decision is final.',
                    'Higher college authorities supervise the ICC.',
                    'The committee meets every six months and whenever needed.',
                ],
            ],
        ];

        $sidebar = [
            ['route' => 'CampusAchievements', 'label' => 'Achievements'],
            ['route' => 'NssActivity', 'label' => 'NSS Activity'],
            ['route' => 'Hostels', 'label' => 'Hostels'],
            ['route' => 'CanteenCafetaria', 'label' => 'Canteen & Cafetaria'],
            ['route' => 'DifferentlyAbledFacilities', 'label' => 'Facilities for the differently Abled Persons'],
            ['route' => 'CampusSports', 'label' => 'Sports'],
            ['route' => 'CampusMedicalFacility', 'label' => 'Medical Facility'],
            ['route' => 'EqualOpportunityCell', 'label' => 'Equal Opportunity Cell'],
            ['route' => 'TrainingPlacementCell', 'label' => 'Training and Placement Cell'],
            ['route' => 'AntiRaggingCommittee', 'label' => 'Anti- Ragging Committee'],
            ['route' => 'InternalComplaintCommittee', 'label' => 'Internal Complaint Committee'],
            ['route' => 'StudentGrievanceRedressalCell', 'label' => 'Student Grievance Redressal Cell'],
            ['route' => 'InstitutionInnovationCouncil', 'label' => 'Institution Innovation Council (IIC)'],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page cmp-page">
    <x-mainbanner 
       pagename="Internal Complaint Committee" 
       pagedesc="Internal Complaints Committee (ICC) of DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-user-shield" aria-hidden="true"></i></span>
                                <h3>Internal Complaint Committee</h3>
                            </div>

                            @foreach ($sections as $section)
                                <details class="cmp-acc" @if ($loop->first) open @endif>
                                    <summary>
                                        <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                                        <span>{{ $section['title'] }}</span>
                                    </summary>
                                    <ul class="cmp-points cmp-points--in">
                                        @foreach ($section['points'] as $point)
                                            <li>
                                                <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                                                <span>{{ $point }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </details>
                            @endforeach
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <aside class="co-side">
                            <h2 class="co-side__title">Campus Life</h2>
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