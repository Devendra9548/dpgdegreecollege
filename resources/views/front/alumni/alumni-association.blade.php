@extends('templates.front.main')
@section('metainfo')
    <title>Alumni Association | DPG Degree College</title>
    <meta name="description"
        content="Alumni Association of DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/alumni.css">
@endsection

@section('body')
    @php
        $paragraphs = [
            'To nurture a deep sense of fraternity among the alumni of the college, and create a platform for sharing profound knowledge and experience; thus contributing towards continuous improvement and learning; to achieve significant results.',
        ];

        $logo = 'https://www.dpgdegreecollege.com/wp-content/uploads/2022/07/logo.jpg';

        $logoPoints = [
            'The logo is symbolic.',
            'Each viewer interprets its message as relevant to him/herself.',
            'Friends signifies itself bond and connection between themselves and with college.',
        ];

        $members = [
            ['name' => 'Ms Nidhi Jain', 'occupation' => 'Assistant Professor', 'designation' => 'President'],
            ['name' => 'Ms Pooja Goel', 'occupation' => 'Assistant Professor', 'designation' => 'General Secretary'],
            ['name' => 'Ms Nonika', 'occupation' => 'Assistant Professor', 'designation' => 'Joint Secretary'],
            ['name' => 'Ms Deepika', 'occupation' => 'Assistant Professor', 'designation' => 'Treasurer'],
            ['name' => 'Ms Sheela Jakhad', 'occupation' => 'Assistant Professor', 'designation' => 'Member'],
            ['name' => 'Mr Abhishek Kumar Singh', 'occupation' => 'Alumna', 'designation' => 'Member'],
            ['name' => 'Dr Smita Sharma', 'occupation' => 'Assistant Professor', 'designation' => 'Member'],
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
       pagename="Alumni Association" 
       pagedesc="Alumni Association of DPG Degree College, Gurugram." 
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
                                <h3>Alumni Association</h3>
                            </div>

                            <h4 class="alm-sub">Mission</h4>
                            <div class="alm-text">
                                @foreach ($paragraphs as $paragraph)
                                    <p>{{ $paragraph }}</p>
                                @endforeach
                            </div>
                            <h4 class="alm-sub">About Logo</h4>
                            <figure class="alm-logo">
                                <img src="{{ $logo }}" alt="DPG Old Student's Team (DOST) alumni logo" loading="lazy">
                            </figure>

                            <ul class="alm-points">
                                @foreach ($logoPoints as $point)
                                    <li>
                                        <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                                        <span>{{ $point }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            <h4 class="alm-sub">Managing Committee</h4>
                            <div class="alm-table">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>S.N</th>
                                            <th>Name</th>
                                            <th>Occupation</th>
                                            <th>Designation</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($members as $member)
                                            <tr>
                                                <td data-label="S.N">{{ $loop->iteration }}</td>
                                                <td data-label="Name">{{ $member['name'] }}</td>
                                                <td data-label="Occupation">{{ $member['occupation'] }}</td>
                                                <td data-label="Designation">{{ $member['designation'] }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <p class="alm-note">Mostly members are currently employed at the “DPG DEGREE COLLEGE” SEC 34, GURUGRAM.</p>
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