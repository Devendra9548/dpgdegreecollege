@extends('templates.front.main')
@section('metainfo')
    <title>7.1.2 The Institution has facilities and initiatives | DPG Degree College</title>
    <meta name="description"
        content="Facilities and initiatives of DPG Degree College, Gurugram (7.1.2).">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/information-corner.css">
@endsection

@section('body')
    @php
        $groups = [
            ['title' => 'Alternate sources of energy and energy conservation measures', 'items' => [
                ['label' => '7.1.2 (A1) Solar Energy', 'url' => 'https://www.dpgdegreecollege.com/downloads/7-1-2-alternate-souce-of-energy-conservation.pdf'],
                ['label' => '7.1.2 (A2) Use of LED Bulbs', 'url' => 'https://www.dpgdegreecollege.com/downloads/7-1-2-a2-use-of--led-bulbs.pdf'],
                ['label' => '7.1.2 (A3) Sensor Based Energy', 'url' => 'https://www.dpgdegreecollege.com/downloads/7-1-2-sensor-based-energy.pdf'],
            ]],
            ['title' => 'Management of the various types of degradable and non-degradable waste', 'items' => [
                ['label' => '(B1) Solid Waste Management', 'url' => 'https://www.dpgdegreecollege.com/downloads/7-1-2-B1-SOLID-WASTE-MANAGEMENT.pdf'],
                ['label' => '(B2) Liquid Waste Management', 'url' => 'https://www.dpgdegreecollege.com/downloads/7-1-2-B2-LIQUID-WASTE-AND-AGGREMENT.pdf'],
                ['label' => '(B3) E Waste Management', 'url' => 'https://www.dpgdegreecollege.com/downloads/7-1-2-B3-E-WASTE-AND-MOU.pdf'],
                ['label' => '(B4) Hazardous Waste Management', 'url' => 'https://www.dpgdegreecollege.com/downloads/7-1-2-B4-HAZARDOUS-WASTE-MANAGEMENT.pdf'],
            ]],
            ['title' => 'Water Conservation', 'items' => [
                ['label' => '(C1) Rain Water Harvesting', 'url' => 'https://www.dpgdegreecollege.com/downloads/7_1_2_c1.pdf'],
                ['label' => '(C2) Waste Water Recycling', 'url' => 'https://www.dpgdegreecollege.com/downloads/7-1-2-C2-WASTE-WATAR%20RECYCLIG-AND-RO-BILL.pdf'],
                ['label' => '(C3) Construction of water tanks and bunds', 'url' => 'https://www.dpgdegreecollege.com/downloads/7-1-2-C3-CONSTRUCTION-OF-WATER-TANK-AND-BUNDS.pdf'],
                ['label' => '(C4) Maintenance of water bodies and distribution system in the campus', 'url' => 'https://www.dpgdegreecollege.com/downloads/7-1-2-C4-MAINTENANCE-OF-WATER-BODIES-AND-DISTRIBUTION.pdf'],
            ]],
            ['title' => 'Green Campus Initiatives', 'items' => [
                ['label' => '(D1) Green campus', 'url' => 'https://www.dpgdegreecollege.com/downloads/7_1_2_d1_green_campus.pdf'],
                ['label' => '(D2) Green campus restricted automobiles', 'url' => 'https://www.dpgdegreecollege.com/downloads/7_1_2_d2_restricted_entry_of_automoblies.pdf'],
                ['label' => '(D3) Landscaping with trees and plants', 'url' => 'https://www.dpgdegreecollege.com/downloads/7_1_2_d3_landscaping_with_trees_and_plants.pdf'],
                ['label' => '(D4) Ban on use of single Plastic', 'url' => 'https://www.dpgdegreecollege.com/downloads/7_1_2_d4_ban_use_of_single_plastic.pdf'],
            ]],
            ['title' => 'Disabled Friendly barrier free environment', 'items' => [
                ['label' => 'E1 Signage including tactile path', 'url' => 'https://www.dpgdegreecollege.com/downloads/e1_signage_including_tactile_path.pdf'],
                ['label' => 'E2 Built environment with Ramp', 'url' => 'https://www.dpgdegreecollege.com/downloads/e2_built_environment_with_ramp.pdf'],
            ]],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="7.1.2 The Institution has facilities and initiatives" 
       pagedesc="Facilities and initiatives of DPG Degree College, Gurugram (7.1.2)." 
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
                                <span class="ico"><i class="fa-solid fa-leaf" aria-hidden="true"></i></span>
                                <h3>7.1.2 The Institution has facilities and initiatives</h3>
                            </div>

                            <div class="inf-table inf-table--group">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>S. No.</th>
                                            <th>Content</th>
                                            <th>Link</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($groups as $group)
                                            <tr class="inf-group">
                                                <td data-label="S. No.">{{ $loop->iteration }}</td>
                                                <td data-label="Content" colspan="2">{{ $group['title'] }}</td>
                                            </tr>
                                            @foreach ($group['items'] as $item)
                                                <tr>
                                                    <td class="inf-blank"></td>
                                                    <td data-label="Content">{{ $item['label'] }}</td>
                                                    <td data-label="Link">
                                                        <a href="{{ $item['url'] }}" target="_blank" rel="noopener">Click Here</a>
                                                    </td>
                                                </tr>
                                            @endforeach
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