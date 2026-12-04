@extends('templates.front.main')
@section('metainfo')
    <title>Activities with collaboration/ MoU | DPG Degree College</title>
    <meta name="description"
        content="Activities under MoU and collaborations of DPG Degree College, Gurugram.">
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
            [
                'name' => 'Linkage for On-the-Job Training',
                'agency' => 'AECC New Delhi',
                'year' => '2022',
                'duration' => '1 year (extended)',
                'links' => [
                    ['label' => 'Seminar on Roadmap to overseas', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/aecc_activity_1.pdf'],
                    ['label' => 'Seminar by AECC', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/aecc_activity_2.pdf'],
                ],
            ],
            [
                'name' => 'MoU for Academic and Research Activities',
                'agency' => 'Govt. College for Girls, Sec. 14, Gurugram',
                'year' => '2022',
                'duration' => '3 years',
                'links' => [
                    ['label' => 'Workshop', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/sec_14_activity_1.pdf'],
                    ['label' => 'Seminar by AECC', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/aecc_activity_2.pdf'],
                ],
            ],
            [
                'name' => 'MoU for Academic and Research Activities',
                'agency' => 'Dronacharya Govt. College, Sec. 8, Gurugram',
                'year' => '2022',
                'duration' => '1 year',
                'links' => [
                    ['label' => 'Seminar on Research Methodology', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/06/dronacharya_govt_college_sec_8.pdf'],
                ],
            ],
            [
                'name' => 'MoU for Academic and Research Activities',
                'agency' => 'Govt. College, Sec. 9, Gurugram',
                'year' => '2022',
                'duration' => '1 year',
                'links' => [
                    ['label' => 'Seminar on “Research Methodology Practices”', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/06/govt_college_sec_9_gurugram_sec_9.pdf'],
                ],
            ],
            [
                'name' => 'MoU for On-the-Job Training',
                'agency' => 'V5 Global Services Private Limited, New Delhi',
                'year' => '2022',
                'duration' => '5 years',
                'links' => [
                    ['label' => 'Workshop on Entrepreneurship Skills', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/06/v5_global_services_private_limited.pdf'],
                ],
            ],
            [
                'name' => 'MoU for On-the-Job Training',
                'agency' => 'Vigilante Digital Education Pvt. Ltd., Gurugram',
                'year' => '2022',
                'duration' => '3 years',
                'links' => [
                    ['label' => 'Workshop on “Skill Development Program”', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/06/vigilante_digital_education_pvt_ltd.pdf'],
                ],
            ],
            [
                'name' => 'MoU for On-the-Job Training',
                'agency' => 'Alsorg Village, Bcgumpur Khatola, Gurugram',
                'year' => '2022',
                'duration' => '3 years',
                'links' => [
                    ['label' => 'Workshop on “Coaching for Recruitment”', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/06/alsorg_village_bcgumpur_khatola.pdf'],
                ],
            ],
            [
                'name' => 'MoU for Field Trip',
                'agency' => 'Sultanpur National Park, Gurugram',
                'year' => '2022',
                'duration' => '5 years',
                'links' => [
                    ['label' => 'Visit to Sultanpur National Park', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/06/sultanpur_national_park_gurgaon.pdf'],
                ],
            ],
            [
                'name' => 'MoU for Academic and Research Activities',
                'agency' => 'PRIME LABS, Faridabad, Haryana',
                'year' => '2022',
                'duration' => '3 years',
                'links' => [
                    ['label' => 'Visit to Prime Labs', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/06/prime_labsc8.pdf'],
                ],
            ],
            [
                'name' => 'MoU for On-the-Job Training',
                'agency' => 'SAGE & Gurugram IAS Academy, Gurugram',
                'year' => '2019-2022 & 2022-25',
                'duration' => '3 years',
                'links' => [
                    ['label' => 'Seminar preparation for UPSC exams', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/sage_activity.pdf'],
                ],
            ],
            [
                'name' => 'MoU for Academic and Research Activities',
                'agency' => 'Research Solution Global, Manesar, Gurugram',
                'year' => '2022',
                'duration' => '1 year (extended)',
                'links' => [
                    ['label' => 'Activity 1 – Guest Lecture', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/research_global_activity_1.pdf'],
                    ['label' => 'Activity 2 – Seminar', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/research_global_activity_2.pdf'],
                ],
            ],
            [
                'name' => 'MoU for On-the-Job Training',
                'agency' => 'Space Groups, Sector-31, Gurugram',
                'year' => '2022',
                'duration' => '3 years',
                'links' => [
                    ['label' => 'Workshop', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/06/space_groups.pdf'],
                ],
            ],
            [
                'name' => 'Agreement for On-the-Job Training',
                'agency' => 'Sunstone Education Technology Private Limited, Gurugram',
                'year' => '2022',
                'duration' => '1 year (extended)',
                'links' => [
                    ['label' => 'Activity 1 – Training Program', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/sunstone_activity_1.pdf'],
                    ['label' => 'Activity 2 – Soft skill and aptitude training', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/sunstone_activity_2.pdf'],
                ],
            ],
            [
                'name' => 'MoU for Academic and Research Activities',
                'agency' => 'ATP School, Sec 10, Gurugram',
                'year' => '2022',
                'duration' => '3 years',
                'links' => [
                    ['label' => 'Aptitude Training', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/06/atp_school.pdf'],
                ],
            ],
            [
                'name' => 'MoU for Academic and Research Activities',
                'agency' => 'A2Z Edu Learning Hub LLP, Kerala',
                'year' => '2022',
                'duration' => '3 years',
                'links' => [
                    ['label' => 'Activity 1 – Guest Lecture', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/a2z_edu_activity_1.pdf'],
                    ['label' => 'Activity 2 – International Webinar', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/a2z_edu_activity_2_new.pdf'],
                    ['label' => 'Activity 3 – Workshop', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/a2z_edu_activity_3.pdf'],
                ],
            ],
            [
                'name' => 'MoU for Academic and Research Activities',
                'agency' => 'AIC – EMPI (Atal Incubation Centre – EMPI), New Delhi',
                'year' => '2021',
                'duration' => '3 years',
                'links' => [
                    ['label' => 'Workshop on “Awareness Program on IPRs”', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/06/aic_empi_atal_incubation_centre_empi.pdf'],
                ],
            ],
            [
                'name' => 'MoU for On-the-Job Training',
                'agency' => 'Youth Campus, Bhikaji Cama Place, New Delhi',
                'year' => '2021',
                'duration' => '3 years',
                'links' => [
                    ['label' => 'Workshop on Soft Skills and Aptitude Training', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/06/youth_campus_b22,smdut_chamber.pdf'],
                ],
            ],
            [
                'name' => 'MoU for On-the-Job Training',
                'agency' => 'Aptron Solutions Pvt Ltd, New Delhi',
                'year' => '2021',
                'duration' => '5 years',
                'links' => [
                    ['label' => 'Workshop', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/aptron_activity.pdf'],
                ],
            ],
            [
                'name' => 'MoU for On-the-Job Training',
                'agency' => 'HDFC Bank, Sec. 40, Gurugram',
                'year' => '2020',
                'duration' => '3 years',
                'links' => [
                    ['label' => 'Seminar', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/06/hdfc_bank_sec_40_gurugram.pdf'],
                ],
            ],
            [
                'name' => 'MoU for Academic and Research Activities',
                'agency' => 'Ram Chameli Chadha Vishvas Girls College, Ghaziabad',
                'year' => '2020',
                'duration' => '2 years',
                'links' => [
                    ['label' => 'Activity 1 – Workshop', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/rcvv_activity_1.pdf'],
                    ['label' => 'Activity 2 – Webinar', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/rcvv_activity_2.pdf'],
                    ['label' => 'Activity 3 – International Conference', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/rcvv_activity_3.pdf'],
                ],
            ],
            [
                'name' => 'MoU for On-the-Job Training',
                'agency' => 'H3 InfoTech Pvt. Ltd., Greater Noida',
                'year' => '2018',
                'duration' => '5 years',
                'links' => [
                    ['label' => 'Hands on training', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/h3_infotech_activity.pdf'],
                ],
            ],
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
       pagename="Activities with collaboration/ MoU" 
       pagedesc="Activities under MoU and collaborations of DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-handshake" aria-hidden="true"></i></span>
                                <h3>Activities with collaboration/ MoU</h3>
                                <em>21</em>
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
                                            <th>Activities under MoU and web links</th>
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
                                                <td data-label="Activities">
                                                    <ul class="rsc-links">
                                                        @foreach ($mou['links'] as $link)
                                                            <li>
                                                                <a href="{{ $link['url'] }}" target="_blank" rel="noopener">
                                                                    <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                                                                    <span>{{ $link['label'] }}</span>
                                                                </a>
                                                            </li>
                                                        @endforeach
                                                    </ul>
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