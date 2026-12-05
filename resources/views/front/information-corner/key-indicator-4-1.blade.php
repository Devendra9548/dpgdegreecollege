@extends('templates.front.main')
@section('metainfo')
    <title>Key Indicator-4.1 Physical Facilities | DPG Degree College</title>
    <meta name="description"
        content="Key Indicator 4.1 Physical Facilities at DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/information-corner.css">
@endsection

@section('body')
    @php
        $rows = [
            ['code' => '4.1.1 (1)', 'label' => 'ICT Enabled Classrooms', 'url' => 'https://www.dpgdegreecollege.com/downloads/4_1_1_1_ict_enabled_classrooms.pdf'],
            ['code' => '4.1.1 (2)', 'label' => 'SEMINAR HALL, CONFERENCE ROOM & AUDITORIUM', 'url' => 'https://www.dpgdegreecollege.com/downloads/4_1_1_2_seminar_hall.pdf'],
            ['code' => '4.1.1 (3)', 'label' => 'LABORATORIES AND STUDIO', 'url' => 'https://www.dpgdegreecollege.com/downloads/4_1_1_3_laboratories.pdf'],
            ['code' => '4.1.1 (4)', 'label' => 'Computer Facility', 'url' => 'https://www.dpgdegreecollege.com/downloads/4_1_1_4_computers.pdf'],
            ['code' => '4.1.1 (5)', 'label' => 'Canteen/Cafeteria', 'url' => 'https://www.dpgdegreecollege.com/downloads/4_1_1_5_canteen.pdf'],
            ['code' => '4.1.1 (6)', 'label' => 'Digital/E-Library', 'url' => 'https://www.dpgdegreecollege.com/downloads/4_1_1_6_e-library.pdf'],
            ['code' => '4.1.1 (7)', 'label' => 'Hostel and Mess', 'url' => 'https://www.dpgdegreecollege.com/downloads/4_1_1_7_hostel_mess.pdf'],
            ['code' => '4.1.1 (8)', 'label' => 'Medical Facilities', 'url' => 'https://www.dpgdegreecollege.com/downloads/4_1_1_8_medical_facility.pdf'],
            ['code' => '4.1.1 (9)', 'label' => 'Administrative Block', 'url' => 'https://www.dpgdegreecollege.com/downloads/4_1_1_9_administrative_block.pdf'],
            ['code' => '4.1.1 (10)', 'label' => 'High Speed Internet/WiFi Enabled Campus', 'url' => 'https://www.dpgdegreecollege.com/downloads/4_1_1_10_high_speed_internet.pdf'],
            ['code' => '4.1.1 (11)', 'label' => 'Sports Facilities', 'url' => 'https://www.dpgdegreecollege.com/downloads/4_1_1_11_sports_facility.pdf'],
            ['code' => '4.1.1 (12)', 'label' => 'Transport Facilities', 'url' => 'https://www.dpgdegreecollege.com/downloads/4_1_1_12_transport_facility.pdf'],
            ['code' => '4.1.1 (13)', 'label' => 'N.S.S. Office- Office with Social Responsibility', 'url' => 'https://www.dpgdegreecollege.com/downloads/4_1_1_13_nss_office.pdf'],
            ['code' => '4.1.1 (14)', 'label' => 'Correspondence Offices and Centre’s', 'url' => 'https://www.dpgdegreecollege.com/downloads/4_1_1_14_correspondence_office.pdf'],
            ['code' => '4.1.1 (15)', 'label' => 'Examination Offices and Centre’s', 'url' => 'https://www.dpgdegreecollege.com/downloads/4_1_1_15_examination_office.pdf'],
            ['code' => '4.1.1 (16)', 'label' => 'Extracurricular Activities (Open Stage & Auditorium)', 'url' => 'https://www.dpgdegreecollege.com/downloads/4_1_1_16_extracurricular_activities.pdf'],
            ['code' => '4.1.1 (17)', 'label' => 'IQAC OFFICE and BOARD ROOM', 'url' => 'https://www.dpgdegreecollege.com/downloads/4_1_1_17_iqac_office.pdf'],
            ['code' => '4.1.1 (18)', 'label' => 'Counsellor’s Room', 'url' => 'https://www.dpgdegreecollege.com/downloads/4_1_1_18_counsellors_room.pdf'],
            ['code' => '4.1.1 (19)', 'label' => 'Training and Placement Office', 'url' => 'https://www.dpgdegreecollege.com/downloads/4_1_1_19_training_and_placement_office.pdf'],
            ['code' => '4.1.1 (20)', 'label' => 'Power Backup (Generator Set)', 'url' => 'https://www.dpgdegreecollege.com/downloads/4_1_1_20_powerbackup.pdf'],
            ['code' => '4.1.1 (21)', 'label' => 'Solar Panel and R.O. Machine', 'url' => 'https://www.dpgdegreecollege.com/downloads/4_1_1_21_solar_panel.pdf'],
            ['code' => '4.1.1 (22)', 'label' => 'Infrastructure and Physical Facilities/Amenities', 'url' => 'https://www.dpgdegreecollege.com/downloads/4_1_1_22_infrastructure_and_physical_facilities.pdf'],
            ['code' => '4.1.2 QnM', 'label' => 'Percentage of expenditure for infrastructure augmentation, excluding salary year wise during last five years (INR in lakhs)', 'url' => 'https://www.dpgdegreecollege.com/downloads/expenditure.pdf', 'extra' => 'https://www.dpgdegreecollege.com/downloads/4_1_2_additional_info.pdf'],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="Key Indicator-4.1 Physical Facilities" 
       pagedesc="Key Indicator 4.1 Physical Facilities at DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-building" aria-hidden="true"></i></span>
                                <h3>Key Indicator-4.1 Physical Facilities</h3>
                                <em>{{ count($rows) }}</em>
                            </div>

                            <div class="inf-table inf-table--two">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Code</th>
                                            <th>Facility</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($rows as $row)
                                            <tr>
                                                <td data-label="Code">{{ $row['code'] }}</td>
                                                <td data-label="Facility">
                                                    <a href="{{ $row['url'] }}" target="_blank" rel="noopener">{{ $row['label'] }}</a>
                                                    @if (!empty($row['extra']))
                                                        <a class="inf-extra" href="{{ $row['extra'] }}" target="_blank" rel="noopener">Additional Link</a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>

                    <div class="col-lg-3">
                        @include('front.information-corner.sidebar')
                    </div>

                </div>
            </div>
        </section>

    </main>

@endsection