@extends('templates.front.main')
@section('metainfo')
    <title>Members | DPG Degree College</title>
    <meta name="description"
        content="Members and student co-ordinators of the Placement Cell of DPG Degree College.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/placement.css">
@endsection

@section('body')
    @php
        $members = ['Dr. Priya Shukla', 'Dr. Preeti Garg', 'Ms. Saloni Parmar', 'Ms. Nonika'];

        $headings = ['Sr. No.', 'Name', 'Course', 'Year'];

        $students = [
            ['Alish', 'BA', '3'],
            ['Chankita', 'B.Com', '3'],
            ['Khushi', 'B.Sc.', '3'],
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
       pagename="Members" 
       pagedesc="Members and student co-ordinators of the Placement Cell of DPG Degree College." 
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
                                <span class="ico"><i class="fa-solid fa-people-group" aria-hidden="true"></i></span>
                                <h3>Placement Cell Members</h3>
                                <em>{{ count($members) }}</em>
                            </div>

                            <ul class="plc-people">
                                @foreach ($members as $member)
                                    <li>
                                        <span class="plc-avatar"><i class="fa-solid fa-user" aria-hidden="true"></i></span>
                                        <span>{{ $member }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="vac-block">
                            <div class="vac-block__head">
                                <span class="ico"><i class="fa-solid fa-user-graduate" aria-hidden="true"></i></span>
                                <h3>Student Co-ordinators</h3>
                                <em>{{ count($students) }}</em>
                            </div>

                            <div class="plc-table">
                                <table>
                                    <thead>
                                        <tr>
                                            @foreach ($headings as $heading)
                                                <th scope="col">{{ $heading }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($students as $row)
                                            <tr>
                                                <td data-label="{{ $headings[0] }}">{{ $loop->iteration }}</td>
                                                <td data-label="{{ $headings[1] }}">{{ $row[0] }}</td>
                                                <td data-label="{{ $headings[2] }}">{{ $row[1] }}</td>
                                                <td data-label="{{ $headings[3] }}">{{ $row[2] }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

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