@extends('templates.front.main')
@section('metainfo')
    <title>NSS Activity | DPG Degree College</title>
    <meta name="description"
        content="NSS activities and reports of DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/campus-life.css">
@endsection

@section('body')
    @php
        $years = [
            [
                'year' => '2023-2024',
                'items' => [
                    ['name' => 'CYBER SURAKSHA KAWACH REPORT', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2023-2024/CYBER-REPORT-1.pdf'],
                    ['name' => 'NSS ELECTION DUTY', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2023-2024/NSS-election-duty-2025.pdf'],
                    ['name' => 'OLD AGE HOME VISIT', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2023-2024/old-age-home-visit-2025.pdf'],
                    ['name' => 'PODHA ROPAN DRIVE', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2023-2024/podha-ropan-drive-2025.pdf'],
                    ['name' => 'RED CROSS DAY', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2023-2024/red-cross-day.pdf'],
                    ['name' => 'REPORT OF PLANTATION DRIVE', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2023-2024/REPORT-OF-PLANTATION-DRIVE-2025.pdf'],
                    ['name' => 'REPORT ON SANITARY NAPKIN', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2023-2024/REPORT-ON-SANITARY-NAPKIN-1.pdf'],
                    ['name' => 'REPORT ON STATIONARY DONATION DRIVE', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2023-2024/REPORT-ON-STATIONARY-DONATION-DRIVE-2025.pdf'],
                    ['name' => 'REPORT ON BLOOD CAMP', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2023-2024/REPORT-ON-BLOOD-CAMP.pdf'],
                    ['name' => 'REPORT ON CLOTH DRIVE', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2023-2024/report-on-cloth-drive-1.pdf'],
                    ['name' => 'REPORT ON NUKKAD NATAK', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2023-2024/report-on-nukkad-natak-1.pdf'],
                    ['name' => 'REPORT ON SWACHH BHARAT ABHIYAN', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2023-2024/REPORT-ON-SWACHH-BHARAT-ABHIYAN-2025.pdf'],
                    ['name' => 'REPORT SWACHHTA ABHIYAN', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2023-2024/report-swachhta-abhiyan.pdf'],
                    ['name' => 'VISIT TO ISLAMPUR REPORT', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2023-2024/visit-to-Islampur-report.pdf'],
                    ['name' => 'WELLNESS SESSION', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2023-2024/WELLNESS-SESSION-2025.pdf'],
                    ['name' => 'WELLNESS SESSION', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2023-2024/wellness-session.pdf'],
                    ['name' => 'YOGA SESSION BY NSS VOLUNTEERS', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2023-2024/YOGA-SESSION-BY-NSS-VOLUNTEERS-2025.pdf'],
                ],
                'camp' => [
                ],
            ],
            [
                'year' => '2022-2023',
                'items' => [
                    ['name' => 'Plantation Drive on “Environmental Conversation”', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2022-2023/1.pdf'],
                    ['name' => 'Food Distribution to underprivileged people', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2022-2023/2.pdf'],
                    ['name' => 'Oath for Organ Donation to mankind', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2022-2023/3.pdf'],
                    ['name' => 'Bharat Raksha Parv', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2022-2023/4.pdf'],
                    ['name' => 'Training Program for Yoga', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2022-2023/5.pdf'],
                    ['name' => 'Blood donation drive', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2022-2023/blood_donation_camp.pdf'],
                    ['name' => 'Plantation Drive', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2022-2023/plantation_drive.pdf'],
                    ['name' => 'International Yoga day', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2022-2023/international_yoga_day.pdf'],
                    ['name' => 'Traffic rules Awareness Programme', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2022-2023/traffic_awareness_program.pdf'],
                    ['name' => 'Awareness Campaign against social media effects', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2022-2023/awareness_campaign_against_social_media_effects.pdf'],
                    ['name' => 'Swachhata Pakhwada Campaign', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2022-2023/6.pdf'],
                    ['name' => 'Rally for Plastic Free Environment', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2022-2023/7.pdf'],
                ],
                'camp' => [
                ],
            ],
            [
                'year' => '2021-2022',
                'items' => [
                    ['name' => 'Awareness program Management of Kitchen waste', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2021-2022/awareness_program_management_of_kitchen_waste.pdf'],
                    ['name' => 'Food distribution Program', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2021-2022/food_distribution_program.pdf'],
                    ['name' => 'Blood donation Camp', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2021-2022/blood-donation-camp.pdf'],
                    ['name' => 'Street Play on the Awareness of Gender Equality', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2021-2022/street_play_on_the_awareness_of_gender_equality.pdf'],
                    ['name' => 'Awareness Campaign against social media effects', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2021-2022/awareness_campaign_against_social_media_effects.pdf'],
                    ['name' => 'Rally against Plastic Use', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2021-2022/rally_against_plastic_use.pdf'],
                    ['name' => 'In Campus Cashless Transaction Training', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2021-2022/in_campus_cashless_transaction_training.pdf'],
                    ['name' => 'Drug Addiction', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2021-2022/drug_addiction.pdf'],
                    ['name' => 'International Girl Child Day', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2021-2022/international_girl_child_day.pdf'],
                    ['name' => 'Rastriya Ekta Divas', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2021-2022/rastriya_ekta_divas.pdf'],
                    ['name' => 'Sanitization And Cleaning Drive', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2021-2022/sanitization_and_cleaning_drive.pdf'],
                    ['name' => 'Flag day celebration', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2021-2022/flag_day_celebration.pdf'],
                    ['name' => 'Stationary Distribution on Basant pancham', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2021-2022/stationary_distribution_on_basant_pancham.pdf'],
                    ['name' => 'Swachatta Pledge Taking Ceremony', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2021-2022/swachhta_and_pledge_taking_ceremony.pdf'],
                    ['name' => 'Jagrukta Abhiyan by Flag distribution (Har Ghar tiranga)', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2021-2022/Jagrukta-Abhiyan-by-Flag-distribution-Har-Ghar-tiranga.pdf'],
                    ['name' => 'Online Debate on Women rights and their role in society', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2021-2022/online_debate_on_women_rights_and_their_role_in_society.pdf'],
                    ['name' => 'Awareness about PCOD & HYPOTHYROIDISM', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2021-2022/awaeness_about_pcod_and_hypothyroidism.pdf'],
                    ['name' => 'Plantation Drive :Vrikha ropan', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2021-2022/plantation_drive_vrikha_ropan.pdf'],
                    ['name' => 'Visit to Blind school', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2021-2022/visit_to_blind_school.pdf'],
                    ['name' => 'Bird and Bowl activity', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2021-2022/bird_and_bowl_activity.pdf'],
                    ['name' => 'Ban on use of Plastic', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2021-2022/ban_on_use_of_plastic.pdf'],
                    ['name' => 'Swachhta Abhiyan', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2021-2022/swachhta_abhiyan_new.pdf'],
                    ['name' => 'Tree sapling plantation', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2021-2022/tree_sapling_plantation.pdf'],
                ],
                'camp' => [
                    ['name' => 'DPG Degree College held special camp for NSS Volunteers of 07 days from 18/12/2021 to 24/12/2021. Under this camp NSS Volunteers adopted village Islampur and provide their services at Govt. School, village Islampur.', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2021-2022/dpg_degree_college_held_special_camp_for_nss.pdf'],
                ],
            ],
            [
                'year' => '2020-2021',
                'items' => [
                    ['name' => 'Mask distribution Program', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2020-2021/mask_distribution_program.pdf'],
                    ['name' => 'Cyber Security Awareness Session', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2020-2021/cyber_security_awareness_session.pdf'],
                ],
                'camp' => [
                ],
            ],
            [
                'year' => '2019-2020',
                'items' => [
                    ['name' => 'Swatchta Drive by NSS Volunteers', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2019-2020/swatchta_drive_by_nss_volunteers.pdf'],
                    ['name' => 'Environmental Awareness on solar energy', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2019-2020/environmental_awareness_on_solar_energy.pdf'],
                    ['name' => 'Pledge to Plant, Adopt & Protect a Tree Campaign', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2019-2020/pledge_to_plant_adopt_and_protect_a_tree_campaign.pdf'],
                    ['name' => 'Cancer Awareness Program', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2019-2020/cancer_awareness_program.pdf'],
                    ['name' => 'Beti Bachao Abhiyan', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2019-2020/beti_bachao_abhiyan.pdf'],
                    ['name' => 'AIDS Awareness Program', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2019-2020/aids_awareness_program.pdf'],
                    ['name' => 'Food distribution By NSS volunteers', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2019-2020/food_distribution_by_nss_volunteers.pdf'],
                    ['name' => 'Earth day', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2019-2020/earth_day.pdf'],
                    ['name' => 'Woolen Collection & Distribution Drive by NSS volunteers', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2019-2020/woolen_collection_and_distribution_drive_by_nss_volunteers.pdf'],
                    ['name' => 'Swachhta Abhiyan Programme', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2019-2020/swachhta_abhiyan_programme.pdf'],
                    ['name' => 'Beti Bachao Abhiyan', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2019-2020/beti_bachao_abhiyan1.pdf'],
                    ['name' => 'First Aid and Home Nursing Training Session', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2019-2020/first_aid_and_home_nursing_training_session.pdf'],
                    ['name' => 'Awareness program on women empowerment', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2019-2020/awareness_program_on_women_empowerment.pdf'],
                    ['name' => 'Constitution Day Celebration', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2019-2020/constitution_day_celebration.pdf'],
                    ['name' => 'Disaster Management Talk', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2019-2020/disaster_management_talk.pdf'],
                    ['name' => 'E-waste Re-cycling Drives', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2019-2020/e-waste_re-cycling_drives.pdf'],
                    ['name' => 'Plastic Free Campus', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2019-2020/plastic_free_campus.pdf'],
                    ['name' => 'Shramdaan', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2019-2020/shramdaan.pdf'],
                    ['name' => 'E-waste Management Drive', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2019-2020/e_waste.pdf'],
                    ['name' => 'Sapling Plantation Drive', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2019-2020/sapling_plantation.pdf'],
                    ['name' => 'Awareness Against the use of plastic.', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2019-2020/awareness_against_the_use_of_plastic.pdf'],
                    ['name' => 'Tobacco awareness program', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2019-2020/tobacco_awareness_program.pdf'],
                    ['name' => 'Cashless Transaction Training under Digital India.', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2019-2020/cashless_transaction_training_under_digital_india.pdf'],
                    ['name' => 'The street play was organized on the theme of Gender Equity and created awareness about the fairness of treatment for women and men.', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2019-2020/the_street_play_was_organized_on_the_theme_of_gender_equity.pdf'],
                    ['name' => 'Cleanliness Awareness Seminar', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2019-2020/cleanliness_awareness_seminar.pdf'],
                ],
                'camp' => [
                    ['name' => 'N.S.S. Special Camp', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2019-2020/nss_special_camp.pdf'],
                ],
            ],
            [
                'year' => '2018-2019',
                'items' => [
                    ['name' => 'Report of Blood Donation Camp', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2018-2019/report_of_blood_donation_camp.pdf'],
                    ['name' => 'Report of Science day', 'url' => '/assets/front/files/Campus-Life/NSS-Activity-2018-2019/report_of_science_day.pdf'],
                ],
                'camp' => [
                ],
            ],
        ];

        $images = [
            '/assets/front/imgs/campus-life/nss-activity/nac1.jpg',
            '/assets/front/imgs/campus-life/nss-activity/nac2.jpg',
            '/assets/front/imgs/campus-life/nss-activity/nac3.jpg',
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
       pagename="NSS Activity" 
       pagedesc="NSS activities and reports of DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-hands-holding-circle" aria-hidden="true"></i></span>
                                <h3>NSS Activity</h3>
                            </div>


                            <div class="cmp-gallery mb-3">
                                @foreach ($images as $image)
                                    <figure>
                                        <img src="{{ $image }}" alt="NSS activity at DPG Degree College - photo {{ $loop->iteration }}" loading="lazy">
                                    </figure>
                                @endforeach
                            </div>

                            @foreach ($years as $group)
                                <details class="cmp-acc" @if ($loop->first) open @endif>
                                    <summary>
                                        <i class="fa-solid fa-calendar-days" aria-hidden="true"></i>
                                        <span>NSS Activity {{ $group['year'] }}</span>
                                        <em>{{ count($group['items']) + count($group['camp']) }}</em>
                                    </summary>
                                    <ol class="cmp-docs">
                                        @foreach ($group['items'] as $doc)
                                            <li>
                                                <a href="{{ $doc['url'] }}" target="_blank" rel="noopener">
                                                    <span>{{ $doc['name'] }}</span>
                                                    <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ol>
                                    @if (count($group['camp']))
                                        <h5 class="cmp-acc__sub">Annual Camp for one week</h5>
                                        <ol class="cmp-docs" start="{{ count($group['items']) + 1 }}">
                                            @foreach ($group['camp'] as $doc)
                                                <li>
                                                    <a href="{{ $doc['url'] }}" target="_blank" rel="noopener">
                                                        <span>{{ $doc['name'] }}</span>
                                                        <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ol>
                                    @endif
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