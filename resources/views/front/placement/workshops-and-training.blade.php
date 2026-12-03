@extends('templates.front.main')
@section('metainfo')
    <title>Workshops and Training | DPG Degree College</title>
    <meta name="description"
        content="Workshops, training programmes and pre-placement talks at DPG Degree College.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/placement.css">
@endsection

@section('body')
    @php
        $groups = [
            [
                'title' => 'Training for Resume Building',
                'icon' => 'fa-file-lines',
                'items' => [
                    [
                        'file' => 'resume-training-1.jpg',
                        'caption' => 'Training for Resume Building',
                    ],
                    [
                        'file' => 'resume-training-2.jpg',
                        'caption' => 'Training for Resume Building',
                    ],
                ],
            ],
            [
                'title' => 'Training Programs',
                'icon' => 'fa-chalkboard-user',
                'items' => [
                    [
                        'file' => 'training-program-1.jpg',
                        'caption' => 'Training Programs',
                    ],
                    [
                        'file' => 'training-program-2.jpg',
                        'caption' => 'Training Programs',
                    ],
                    [
                        'file' => 'training-program-3.jpg',
                        'caption' => 'Training Programs',
                    ],
                    [
                        'file' => 'training-program-4.jpg',
                        'caption' => 'Training Programs',
                    ],
                ],
            ],
            [
                'title' => 'Skill Development and Pre-Placement Talk',
                'icon' => 'fa-lightbulb',
                'items' => [
                    [
                        'file' => 'skill-workshop-1.jpg',
                        'caption' => 'Skill Development Workshop',
                    ],
                    [
                        'file' => 'pre-placement-talk.jpg',
                        'caption' => 'Pre-Placement Talk',
                    ],
                    [
                        'file' => 'skill-workshop-2.jpg',
                        'caption' => 'Skill Development Workshop by Corporate Trainer Srishti Gulati',
                    ],
                ],
            ],
        ];

        $sidebar = [
            ['route' => 'PlacementDetails', 'label' => 'Placement Details'],
            ['route' => 'PlacementOverview', 'label' => 'Overview'],
            ['route' => 'PlacementMembers', 'label' => 'Members'],
            ['route' => 'PlacementRegistration', 'label' => 'Registration'],
            ['route' => 'SkillEnhancementActivities', 'label' => 'Skill Enhancement Activities'],
            ['route' => 'OurRecruiters', 'label' => 'Our Recruiters'],
            ['route' => 'WorkshopsAndTraining', 'label' => 'Workshops and Training'],
            ['route' => 'PlacementActivities', 'label' => 'Placement Activities'],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page plc-page">
    <x-mainbanner 
       pagename="Workshops and Training" 
       pagedesc="Workshops, training programmes and pre-placement talks at DPG Degree College." 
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

                        @foreach ($groups as $group)
                            <div class="vac-block">
                                <div class="vac-block__head">
                                    <span class="ico"><i class="fa-solid {{ $group['icon'] }}" aria-hidden="true"></i></span>
                                    <h3>{{ $group['title'] }}</h3>
                                    <em>{{ count($group['items']) }}</em>
                                </div>

                                <div class="plc-gallery">
                                    @foreach ($group['items'] as $item)
                                        <figure>
                                            <img src="{{ asset('assets/front/imgs/placement/' . $item['file']) }}"
                                                alt="{{ $item['caption'] }} at DPG Degree College" loading="lazy">
                                            <figcaption>{{ $item['caption'] }}</figcaption>
                                        </figure>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach

                    </div>

                    <div class="col-lg-3">
                        <aside class="co-side">
                            <h2 class="co-side__title">Placement</h2>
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