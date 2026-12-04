@extends('templates.front.main')
@section('metainfo')
    <title>Collaboration/MoU | DPG Degree College</title>
    <meta name="description"
        content="Collaborations and MoUs of DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/research.css">
@endsection

@section('body')
    @php
        $mous = [
            ['name' => 'MoU for Academic Activities', 'agency' => 'The Institute of Cost Accountants of India (ICMAI) – Gurgaon Chapter', 'year' => '2025', 'duration' => '5 years', 'activities' => 'Training classes', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/07/MOU-CMA.pdf'],
            ['name' => 'Linkage for On-the-Job Training', 'agency' => 'AECC New Delhi', 'year' => '2022', 'duration' => '1 year (extended)', 'activities' => 'Seminar on Roadmap to overseas, Seminar by AECC', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/no-1.pdf'],
            ['name' => 'MoU for Academic and Research Activities', 'agency' => 'Govt. College for Girls, Sec. 14, Gurugram', 'year' => '2022', 'duration' => '3 years', 'activities' => 'Workshop, Seminar by AECC', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/no_2.pdf'],
            ['name' => 'MoU for Academic and Research Activities', 'agency' => 'Dronacharya Govt. College, Sec. 8, Gurugram', 'year' => '2022', 'duration' => '1 year', 'activities' => 'Seminar on Research Methodology', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/no_3.pdf'],
            ['name' => 'MoU for Academic and Research Activities', 'agency' => 'Govt. College, Sec. 9, Gurugram', 'year' => '2022', 'duration' => '1 year', 'activities' => 'Seminar on “Research Methodology Practices”', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/no_4.pdf'],
            ['name' => 'MoU for On-the-Job Training', 'agency' => 'V5 Global Services Private Limited, New Delhi', 'year' => '2022', 'duration' => '5 years', 'activities' => 'Workshop on Entrepreneurship Skills', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/no_5.pdf'],
            ['name' => 'MoU for On-the-Job Training', 'agency' => 'Vigilante Digital Education Pvt. Ltd., Gurugram', 'year' => '2022', 'duration' => '3 years', 'activities' => 'Workshop on “Skill Development Program”', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/no_6.pdf'],
            ['name' => 'MoU for On-the-Job Training', 'agency' => 'Alsorg Village, Bcgumpur Khatola, Gurugram', 'year' => '2022', 'duration' => '3 years', 'activities' => 'Workshop on “Coaching for Recruitment”', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/no_7.pdf'],
            ['name' => 'MoU for Field Trip', 'agency' => 'Sultanpur National Park, Gurugram', 'year' => '2022', 'duration' => '5 years', 'activities' => 'Visit to Sultanpur National Park', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/no_8.pdf'],
            ['name' => 'MoU for Academic and Research Activities', 'agency' => 'PRIME LABS, Faridabad, Haryana', 'year' => '2022', 'duration' => '3 years', 'activities' => 'Visit to Prime Labs', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/no_9.pdf'],
            ['name' => 'MoU for On-the-Job Training', 'agency' => 'SAGE & Gurugram IAS Academy, Gurugram', 'year' => '2019-2022 & 2022-25', 'duration' => '3 years', 'activities' => 'Seminar preparation for UPSC exams', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/no_10.pdf'],
            ['name' => 'MoU for Academic and Research Activities', 'agency' => 'Research Solution Global, Manesar, Gurugram', 'year' => '2022', 'duration' => '1 year (extended)', 'activities' => 'Activity 1 – Guest Lecture, Activity 2 – Seminar', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/no-11.pdf'],
            ['name' => 'MoU for On-the-Job Training', 'agency' => 'Space Groups, Sector-31, Gurugram', 'year' => '2022', 'duration' => '3 years', 'activities' => 'Workshop', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/no_12.pdf'],
            ['name' => 'Agreement for On-the-Job Training', 'agency' => 'Sunstone Education Technology Private Limited, Gurugram', 'year' => '2022', 'duration' => '1 year (extended)', 'activities' => 'Activity 1 – Training Program, Activity 2 – Soft skill and aptitude training', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/no-13.pdf'],
            ['name' => 'MoU for Academic and Research Activities', 'agency' => 'ATP School, Sec 10, Gurugram', 'year' => '2022', 'duration' => '3 years', 'activities' => 'Aptitude Training', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/no_14.pdf'],
            ['name' => 'MoU for Academic and Research Activities', 'agency' => 'A2Z Edu Learning Hub LLP, Kerala', 'year' => '2022', 'duration' => '3 years', 'activities' => 'Activity 1 – Guest Lecture, Activity 2 – International Webinar, Activity 3 – Workshop', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/no-15.pdf'],
            ['name' => 'MoU for Academic and Research Activities', 'agency' => 'AIC – EMPI (Atal Incubation Centre – EMPI), New Delhi', 'year' => '2021', 'duration' => '3 years', 'activities' => 'Workshop on “Awareness Program on IPRs”', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/no_16.pdf'],
            ['name' => 'MoU for On-the-Job Training', 'agency' => 'Youth Campus, Bhikaji Cama Place, New Delhi', 'year' => '2021', 'duration' => '3 years', 'activities' => 'Workshop on Soft Skills and Aptitude Training', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/no_17.pdf'],
            ['name' => 'MoU for On-the-Job Training', 'agency' => 'Aptron Solutions Pvt Ltd, New Delhi', 'year' => '2021', 'duration' => '5 years', 'activities' => 'Workshop', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/no_18.pdf'],
            ['name' => 'MoU for On-the-Job Training', 'agency' => 'HDFC Bank, Sec. 40, Gurugram', 'year' => '2020', 'duration' => '3 years', 'activities' => 'Seminar', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/no_19.pdf'],
            ['name' => 'MoU for Academic and Research Activities', 'agency' => 'Ram Chameli Chadha Vishvas Girls College, Ghaziabad', 'year' => '2020', 'duration' => '2 years', 'activities' => 'Activity 1 – Workshop, Activity 2 – Webinar, Activity 3 – International Conference', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/no_20.pdf'],
            ['name' => 'MoU for On-the-Job Training', 'agency' => 'H3 InfoTech Pvt. Ltd., Greater Noida', 'year' => '2018', 'duration' => '5 years', 'activities' => 'Hands on training', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/no_21.pdf'],
        ];
        $sidebar = [
            ['route' => 'ResearchActivities', 'label' => 'Activities'],
            ['route' => 'ResearchAndDevelopmentCell', 'label' => 'Research and Development Cell'],
            ['route' => 'ResearchActivitiesWithCollaborationMou', 'label' => 'Activities with collaboration/ MoU'],
            ['route' => 'InnovationEntrepreneurshipClub', 'label' => 'Innovation and Entrepreneurship Club'],
            ['route' => 'ResearchCollaborationMou', 'label' => 'Collaboration/MoU'],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page rsc-page">
    <x-mainbanner 
       pagename="Collaboration/MoU" 
       pagedesc="Collaborations and MoUs of DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-file-signature" aria-hidden="true"></i></span>
                                <h3>Collaboration/MoU</h3>
                                <em>22</em>
                            </div>

                            <div class="rsc-table rsc-table--mou">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Sl. No.</th>
                                            <th>Name of the MoU / Collaboration / linkage</th>
                                            <th>Name of the collaborating agency / institution / industry / corporate house</th>
                                            <th>Year of signing</th>
                                            <th>Duration</th>
                                            <th>Activities under MoU</th>
                                            <th>MoU Link</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($mous as $mou)
                                            <tr>
                                                <td data-label="Sl. No.">{{ $loop->iteration }}</td>
                                                <td data-label="MoU">{{ $mou['name'] }}</td>
                                                <td data-label="Agency">{{ $mou['agency'] }}</td>
                                                <td data-label="Year">{{ $mou['year'] }}</td>
                                                <td data-label="Duration">{{ $mou['duration'] }}</td>
                                                <td data-label="Activities">{{ $mou['activities'] }}</td>
                                                <td data-label="MoU Link">
                                                    <a class="rsc-btn" href="{{ $mou['url'] }}" target="_blank" rel="noopener">
                                                        <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                                                        <span>View</span>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <aside class="co-side">
                            <h2 class="co-side__title">Research</h2>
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