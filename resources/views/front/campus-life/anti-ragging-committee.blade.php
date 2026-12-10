@extends('templates.front.main')
@section('metainfo')
    <title>Anti- Ragging Committee | DPG Degree College</title>
    <meta name="description"
        content="Anti-Ragging Committee of DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/campus-life.css">
@endsection

@section('body')
    @php
        $paragraphs = [
            'The College has constituted an Anti-Ragging Committee in accordance with the UGC Regulations on Curbing the Menace of Ragging in Higher Educational Institutions, 2009.',
        ];

        $objectives = [
            'To prohibit, prevent and punish ragging in all its forms.',
            'To promote a democratic and friendly campus environment.',
            'To inform students about their rights and duties.',
            'To help students with their personal and academic problems.',
            'To build an institution-friendly and student-friendly atmosphere.',
            'To support the overall growth of the institution.',
        ];

        $definition = 'Ragging means any act of rude, indecent or humiliating conduct towards students, especially freshers or juniors, including teasing, rowdy behaviour, or forcing a student to do any act that causes or is likely to cause shame, fear or harm.';

        $offences = [
            'Abetment to ragging and criminal conspiracy',
            'Rioting and public nuisance',
            'Acts of indecency and obscene behaviour',
            'Causing hurt, wrongful restraint or wrongful confinement',
            'Use of criminal force and assault',
            'Sexual offences and unnatural offences',
            'Extortion and criminal trespass',
            'Offences against property',
            'Criminal intimidation',
        ];

        $penalties = [
            'Suspension from attending classes',
            'Debarring from appearing in examinations',
            'Debarring from representing the college in any event',
            'Suspension or expulsion from the hostel',
            'Cancellation of admission',
            'Rustication from the college for one to four semesters',
            'Expulsion from the college',
            'Fine from ₹25,000 to ₹1,00,000',
        ];

        $membersPdf = '/assets/front/files/Campus-Life/Anti-Ragging-Committee-Members/Anti-Ragging-Committee.pdf';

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
       pagename="Anti- Ragging Committee" 
       pagedesc="Anti-Ragging Committee of DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i></span>
                                <h3>Anti- Ragging Committee</h3>
                            </div>

                            <div class="cmp-text">
                                @foreach ($paragraphs as $paragraph)
                                    <p>{{ $paragraph }}</p>
                                @endforeach
                            </div>
                            <h4 class="cmp-sub">Objectives</h4>
                            <ul class="cmp-points">
                                @foreach ($objectives as $point)
                                    <li>
                                        <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                                        <span>{{ $point }}</span>
                                    </li>
                                @endforeach
                            </ul>                            <h4 class="cmp-sub">What is ragging</h4>
                            <blockquote class="cmp-quote">{{ $definition }}</blockquote>
                            <h4 class="cmp-sub">Punishable offences</h4>
                            <ul class="cmp-points">
                                @foreach ($offences as $point)
                                    <li>
                                        <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                                        <span>{{ $point }}</span>
                                    </li>
                                @endforeach
                            </ul>                            <h4 class="cmp-sub">Penalties by the college</h4>
                            <ul class="cmp-points">
                                @foreach ($penalties as $point)
                                    <li>
                                        <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                                        <span>{{ $point }}</span>
                                    </li>
                                @endforeach
                            </ul>
                            <div class="cmp-actions">
                                <a class="cmp-btn" href="{{ asset($membersPdf) }}" target="_blank" rel="noopener">
                                    <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                                    <span>Anti-Ragging Committee Members</span>
                                </a>
                            </div>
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