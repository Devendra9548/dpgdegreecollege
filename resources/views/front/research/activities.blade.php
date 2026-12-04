@extends('templates.front.main')
@section('metainfo')
    <title>Activities | DPG Degree College</title>
    <meta name="description"
        content="Research activities, workshops and seminars at DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/research.css">
@endsection

@section('body')
    @php
        $activities = [
            ['year' => 2025, 'title' => 'ACTIVITY REPORT HANDS ON TRAINING 2025', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2026/02/ACTIVITY-REPORT-HANDS-ON-TRAINING-2025.pdf'],
            ['year' => 2025, 'title' => 'FDP Report 15-17 october 2025', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2026/02/FDP-Report-15-17-october-2025.pdf'],
            ['year' => 2025, 'title' => 'NCMIS_REPORT 2', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2026/02/NCMIS_REPORT-2.pdf'],
            ['year' => 2025, 'title' => 'Report AICTE VAANI Workshop_compressed', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2026/02/Report-AICTE-VAANI-Workshop_compressed.pdf'],
            ['year' => 2025, 'title' => 'REPORT RAMIR 2024', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2026/02/REPORT-RAMIR-2024.pdf'],
            ['year' => 2025, 'title' => 'AICTE SPONSORED TWO DAY [9th & 10th July 2025] WORKSHOP ON “Exploring the Contribution of Human Societies and Environment for Sustainable Future”', 'url' => 'https://www.dpgdegreecollege.com/other-pages/aicte-sponsored-two-day-9th-10th-july-2025-workshop-on-exploring-the-contribution-of-human-societies-and-environment-for-sustainable-future'],
            ['year' => 2024, 'title' => 'Seminar on Understanding business architecture, Changing HR, How to crack the interview', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/01/4-Seminar-on-Understanding-business-architecture-Changing-HR-How-to-crack-the-interview.pdf'],
            ['year' => 2024, 'title' => 'Workshop on Startup idea and entrepreneurial Skill', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/01/6.Granting-Success-A-Guide-to-Government-Funding-in-Higher-Education.pdf'],
            ['year' => 2024, 'title' => 'The Role of Effective Leadership and Entrepreneurship', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/01/7.The-Role-of-Effective-Leadership-and-Entrepreneurship.pdf'],
            ['year' => 2024, 'title' => 'Seminar on BUDGET Manthan', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/01/8.Seminar-on-BUDGET-Manthan.pdf'],
            ['year' => 2024, 'title' => 'Conference on technical skills and Entrepreneurship', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/01/9.Conference-on-technical-skills-and-Entrepreneurship.pdf'],
            ['year' => 2024, 'title' => 'Awareness Seminar on Semiconductor mission', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/01/10-Awareness-Seminar-on-Semiconductor-mission.pdf'],
            ['year' => 2024, 'title' => 'Research writing and publication strategy', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/01/11.Research-writing-and-publication-strategy.pdf'],
            ['year' => 2024, 'title' => 'Globalization and Sustainable development in research:Interdisciplinary perspectives (GSD IP-24)', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/01/12-Globalization-and-Sustainable-development-in-research-Interdisciplinary-perspectives.pdf'],
            ['year' => 2023, 'title' => 'Workshop on Granting Success: A Guide to Government funding in Higher education.', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/01/6.Granting-Success-A-Guide-to-Government-Funding-in-Higher-Education.pdf'],
            ['year' => 2023, 'title' => 'Workshop on SKILL DEVELOPMENT AND ENTREPRENEURS.', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/01/1-Skill-and-entrepreneurship.pdf'],
            ['year' => 2023, 'title' => 'Basis of Equity & commodity Market and Financial Entrepreneurship', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/01/2.Basis-of-Equity-commodity-Market-and-Financial-Entrepreneurship.pdf'],
            ['year' => 2023, 'title' => 'FDP on Research methadology,Manuscript writing and publication process.', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/01/3-FDP-on-Research-methadologyManuscript-writing-and-publication-process.pdf'],
            ['year' => 2022, 'title' => 'International conference on Emerging trends in Multidisciplinary Research', 'url' => 'https://www.dpgdegreecollege.com/international-conference-on-emerging-trends-in-multidisciplinary-research'],
            ['year' => 2022, 'title' => 'MULTIDISCIPLINARY RESEARCH IN EDUCATION', 'url' => 'https://www.dpgdegreecollege.com/virtual-international-webinar-on-multidisciplinary-research-in-education'],
            ['year' => 2022, 'title' => 'A One Day Workshop on “Planning and Framing of Research Proposal & Research Papers”', 'url' => 'https://www.dpgdegreecollege.com/a-one-day-workshop-on-planning-and-framing-of-research-proposal-research-papers'],
            ['year' => 2022, 'title' => 'ENFORCEMENT OF IPRs', 'url' => 'https://www.dpgdegreecollege.com/enforcement-of-iprs'],
            ['year' => 2022, 'title' => 'BASICS OF ENTREPRENEURSHIP', 'url' => 'https://www.dpgdegreecollege.com/basics-of-entrepreneurship'],
            ['year' => 2022, 'title' => 'TWO DAYS FDP ON “INNOVATION IN RESEARCH METHODOLOGY”', 'url' => 'https://www.dpgdegreecollege.com/two-days-fdp-on-innovation-in-research-methodology'],
            ['year' => 2022, 'title' => 'Workshop on “Referencing in Research”', 'url' => 'https://www.dpgdegreecollege.com/workshop-on-referencing-in-research'],
            ['year' => 2022, 'title' => 'Workshop on ‘Research Methodology’', 'url' => 'https://www.dpgdegreecollege.com/workshop-on-research-methodology'],
            ['year' => 2022, 'title' => 'Workshop on Qualitative Vs Quantitative Research Methodologies', 'url' => 'https://www.dpgdegreecollege.com/workshop-on-qualitative-vs-quantitative-research-methodologies'],
            ['year' => 2022, 'title' => 'WORKSHOP ON ENTREPRENEURSHIP SKILLS', 'url' => 'https://www.dpgdegreecollege.com/workshop-on-entrepreneurship-skills'],
            ['year' => 2022, 'title' => 'SEMINAR ON “RESEARCH METHODOLOGY PRACTICES”', 'url' => 'https://www.dpgdegreecollege.com/seminar-on-research-methodology-practices'],
            ['year' => 2022, 'title' => 'ENTREPRENEURSHIP AND SKILLS DEVELOPMENT PROGRAM', 'url' => 'https://www.dpgdegreecollege.com/entrepreneurship-and-skills-development-program'],
            ['year' => 2022, 'title' => 'WORKSHOP ON RESEARCH METHODOLOGY', 'url' => 'https://www.dpgdegreecollege.com/workshop-on-research-methodology-fundamentals'],
            ['year' => 2022, 'title' => 'INTERNATIONAL CONFERENCE ON “MULTIDISCIPLINARY INNOVATIONS AND RESEARCH” (MIR-2022)', 'url' => 'https://www.dpgdegreecollege.com/international-conference-on-multidisciplinary-innovations-and-research-mir-2022'],
            ['year' => 2022, 'title' => 'ENTREPRENEURSHIP & PERSONALITY DEVELOPMENT', 'url' => 'https://www.dpgdegreecollege.com/entrepreneurship-personality-development'],
            ['year' => 2022, 'title' => 'IPR – COGNIZANCE SCIENTIFIC, TECHNICAL DEVELOPMENT AND ENTRPRENEURSHIP (CSTDE-2022)', 'url' => 'https://www.dpgdegreecollege.com/ipr-cognizance-scientific-technical-development-and-entrepreneurship-cstde-2022'],
            ['year' => 2021, 'title' => 'WORKSHOP ON IPRs', 'url' => 'https://www.dpgdegreecollege.com/workshop-on-iprs'],
            ['year' => 2021, 'title' => 'RESEARCH METHODOLOGY AND DATA ANALYSIS', 'url' => 'https://www.dpgdegreecollege.com/research-methodology-and-data-analysis'],
            ['year' => 2021, 'title' => 'WEBINAR ON CURRENT CHALLENGES IN IPRs', 'url' => 'https://www.dpgdegreecollege.com/webinar-on-current-challenges-in-iprs'],
            ['year' => 2021, 'title' => 'SOFT SKILLS AND ENTREPRENEURSHIP', 'url' => 'https://www.dpgdegreecollege.com/soft-skills-and-entrepreneurship'],
            ['year' => 2021, 'title' => 'FRAMING OF RESEARCH PROPOSAL', 'url' => 'https://www.dpgdegreecollege.com/framing-of-research-proposal'],
            ['year' => 2021, 'title' => 'Entrepreneurship and Skill enhancement workshops', 'url' => 'https://www.dpgdegreecollege.com/entrepreneurship-and-skill-enhancement-workshops'],
            ['year' => 2021, 'title' => 'Multidesciplinary Research Methodology Workshop', 'url' => 'https://www.dpgdegreecollege.com/glimpses-of-multidisciplinary-research-methodology-workshop'],
            ['year' => 2021, 'title' => 'Workshop on Personality Development and enterpreneurship', 'url' => 'https://www.dpgdegreecollege.com/workshop-on-personality-development-and-enterpreneurship'],
            ['year' => 2021, 'title' => 'AWARENESS PROGRAM ON IPRs', 'url' => 'https://www.dpgdegreecollege.com/awareness-program-on-iprs'],
            ['year' => 2020, 'title' => 'IPRs AND RESEARCH ETHICS', 'url' => 'https://www.dpgdegreecollege.com/iprs-and-research-ethics'],
            ['year' => 2020, 'title' => 'CORPORATE AND STRATEGIC ENTREPRENEURSHIP', 'url' => 'https://www.dpgdegreecollege.com/corporate-and-strategic-entrepreneurship'],
            ['year' => 2020, 'title' => 'WORKSHOP ON RESEARCH METHODOLOGY – FUNDAMENTALS', 'url' => 'https://www.dpgdegreecollege.com/workshop-on-research-methodology-fundamentals-2'],
            ['year' => 2020, 'title' => 'SEMINAR ON “FINANCIAL TRAINING AND ENTREPRENEURSHIP”', 'url' => 'https://www.dpgdegreecollege.com/seminar-on-financial-training-and-entrepreneurship'],
            ['year' => 2019, 'title' => 'EMERGING TRENDS IN IPRs', 'url' => 'https://www.dpgdegreecollege.com/emerging-trends-in-iprs'],
            ['year' => 2019, 'title' => 'METHODS AND TECHNIQUES BEHIND RESEARCH METHODOLOGY', 'url' => 'https://www.dpgdegreecollege.com/methods-and-techniques-behind-research-methodology'],
            ['year' => 2019, 'title' => 'ROLE OF IPRs IN GLOBAL ECONOMY', 'url' => 'https://www.dpgdegreecollege.com/role-of-iprs-in-global-economy'],
            ['year' => 2019, 'title' => 'ONE DAY WORKSHOP ON “HOW TO WRITE A RESEARCH PAPER”', 'url' => 'https://www.dpgdegreecollege.com/seminar-on-how-to-write-a-research-paper'],
            ['year' => 2019, 'title' => 'STRUCTURED APPROACH OF METHODS IN RESEARCH', 'url' => 'https://www.dpgdegreecollege.com/structured-approach-of-methods-in-research'],
            ['year' => 2019, 'title' => 'ENTREPRENEURSHIP AND GENDER', 'url' => 'https://www.dpgdegreecollege.com/entrepreneurship-and-gender'],
            ['year' => 2019, 'title' => 'ETHICS IN RESEARCH METHODOLOGY', 'url' => 'https://www.dpgdegreecollege.com/ethics-in-research-methodology'],
            ['year' => 2019, 'title' => 'Seminar on Quantitative Research Methodology', 'url' => 'https://www.dpgdegreecollege.com/seminar-on-quantitive-research-methodology'],
            ['year' => 2019, 'title' => 'Workshop on ‘How to Write Research Proposal’', 'url' => 'https://www.dpgdegreecollege.com/workshop-on-how-to-write-research-proposal'],
            ['year' => 2019, 'title' => 'Workshop on Soft Skills and Entrepreneurship', 'url' => 'https://www.dpgdegreecollege.com/workshop-on-soft-skills-and-entrepreneurship'],
            ['year' => 2018, 'title' => 'ENTREPRENEURSHIP AND INSTITUTION', 'url' => 'https://www.dpgdegreecollege.com/entrepreneurship-and-institution'],
            ['year' => 2018, 'title' => 'National seminar on global research trends in higher education', 'url' => 'https://www.dpgdegreecollege.com/national-seminar-on-global-research-trends-in-higher-education'],
            ['year' => 2018, 'title' => 'Emerging research education in Science', 'url' => 'https://www.dpgdegreecollege.com/workshop-on-emerging-research-education-in-science'],
        ];

        $events = [
            ['title' => 'Glimpses of Youth Parliament organized by Department of Arts & Humanities on 20.10.23', 'text' => '', 'images' => ['https://www.dpgdegreecollege.com/wp-content/uploads/2023/10/img1.jpg', 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/10/img2.jpg'], 'link' => ['label' => 'Youth Parliament report', 'url' => 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/10/youth-parliament.pdf']],
            ['title' => 'Technical workshop on Advanced Excel for Data Analytics', 'text' => '', 'images' => ['https://www.dpgdegreecollege.com/wp-content/uploads/2023/03/dpg1.jpg'], 'link' => null],
            ['title' => 'Glimpse of visit to EMPC Gyandarshana (IGNOU) of BAJMC Department', 'text' => 'Students of the Department of BAJMC visited the Electronic Media Production Centre (EMPC), Gyan Darshan, IGNOU on 22nd November 2022 to gain practical exposure to educational television production.', 'images' => ['https://www.dpgdegreecollege.com/wp-content/uploads/2022/11/activities.jpg'], 'link' => null],
            ['title' => 'G.D. Goenka “Acceleron Fest 19”', 'text' => 'Students of our college also participated in G.D. Goenka “Acceleron Fest 19” and took part actively in various events, including a face-painting competition, in which one of our students won a prize.', 'images' => [], 'link' => null],
            ['title' => 'Explorica', 'text' => 'Students of our college participated in “Explorica” organized by C.P.S.M. College of Education on 5th Feb 2018, in craft, art and comedy events. One student secured second place in stand-up comedy.', 'images' => [], 'link' => null],
            ['title' => 'Students participation in various Inter College Competitions', 'text' => 'A group of first-year students won a consolation prize in an essay writing competition held on 23rd October 2018.', 'images' => [], 'link' => null],
            ['title' => 'Farewell Party “Hasta-la Vista”', 'text' => 'The farewell for the batch 2016-2019 was organized by the committee at college campus, with department-wise farewell titles awarded to students.', 'images' => ['https://www.dpgdegreecollege.com/wp-content/uploads/2019/04/farewell.jpg'], 'link' => null],
            ['title' => 'Annual Function “Arpan”', 'text' => '“Arpan”, the annual function, was organized by the cultural committee on 7th Feb 2019 with the theme “unity in diversity”, featuring cultural performances by students.', 'images' => ['https://www.dpgdegreecollege.com/wp-content/uploads/2019/04/annual.jpg'], 'link' => null],
            ['title' => 'Lohri Function', 'text' => 'Lohri function was organized in the playground on 13th Jan 2019, celebrated with traditional songs and sweets.', 'images' => ['https://www.dpgdegreecollege.com/wp-content/uploads/2019/04/lohari.jpg'], 'link' => null],
            ['title' => 'Diwali Function', 'text' => 'Diwali function for teaching and non-teaching staff was organized in the conference hall of the college on 6th Nov 2019, with games, gifts and sweets.', 'images' => ['https://www.dpgdegreecollege.com/wp-content/uploads/2019/04/diwali.jpg'], 'link' => null],
            ['title' => 'Expert Lecture on “How to write a research paper” by Dr. Satish Arya', 'text' => 'An expert lecture on writing research papers was organized on 17th Apr 2019 for postgraduate students and faculty.', 'images' => ['https://www.dpgdegreecollege.com/wp-content/uploads/2019/04/PHOTO-2019-04-24-19-29-21.jpg'], 'link' => null],
            ['title' => 'Republic Day', 'text' => 'Republic Day celebrated at the college.', 'images' => ['https://www.dpgdegreecollege.com/wp-content/uploads/2018/01/rep.png'], 'link' => null],
            ['title' => 'Second place in Literary Fest', 'text' => 'Students secured second place in the Literary Fest of K.R. Mangalam University.', 'images' => ['https://www.dpgdegreecollege.com/wp-content/uploads/2018/01/kuact.png'], 'link' => null],
            ['title' => 'Faculty of D.P.G. Degree College celebrating Lohri Festival', 'text' => 'Faculty of D.P.G. Degree College celebrating Lohri Festival on 13th Feb 2017.', 'images' => ['https://www.dpgdegreecollege.com/wp-content/uploads/2017/05/act3.jpg'], 'link' => null],
            ['title' => 'Faculty Trip to Partapgarh Farms-Jhajjar', 'text' => 'Faculty trip to Partapgarh Farms, Jhajjar on 9th Feb 2017.', 'images' => ['https://www.dpgdegreecollege.com/wp-content/uploads/2017/05/act2.jpg'], 'link' => null],
            ['title' => 'Department of Sciences Celebrating National Science Day', 'text' => 'Department of Sciences celebrating National Science Day on 28th Feb 2017.', 'images' => ['https://www.dpgdegreecollege.com/wp-content/uploads/2017/05/act1.jpg'], 'link' => null],
            ['title' => 'Fresher’s Party', 'text' => 'Students were welcomed by D.P.G. Degree College by organizing Fresher’s Party “Fiesta De Fresher’s” on 26th Sept 2016.', 'images' => [], 'link' => null],
            ['title' => 'Zonal Level Science Quiz Competition', 'text' => 'After completing the preliminary round in the Inter College Science Quiz Contest, students got a chance to compete at Zonal Level Science Quiz Contest held at Narnaul on 20th October 2016.', 'images' => [], 'link' => null],
            ['title' => 'Annual Sports Meet', 'text' => 'Held from 4th Feb to 7th Feb 2016. A large number of students participated and won medals and trophies.', 'images' => [], 'link' => null],
            ['title' => 'Annual Function', 'text' => 'Annual Function held on 8th Feb 2016 as ARPAN 2016.', 'images' => [], 'link' => null],
            ['title' => 'Tour & Excursion Trips', 'text' => 'A tour to Jim Corbett National Park, Nainital, Almora and Ranikhet was organized by the college.', 'images' => [], 'link' => null],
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
       pagename="Activities" 
       pagedesc="Research activities, workshops and seminars at DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-flask" aria-hidden="true"></i></span>
                                <h3>Activities</h3>
                                <em>60</em>
                            </div>

                            <div class="rsc-table">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Sr. No.</th>
                                            <th>Year</th>
                                            <th>Name of the Workshop / Seminar</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($activities as $activity)
                                            <tr>
                                                <td data-label="Sr. No.">{{ $loop->iteration }}</td>
                                                <td data-label="Year">{{ $activity['year'] }}</td>
                                                <td data-label="Name">
                                                    <a href="{{ $activity['url'] }}" target="_blank" rel="noopener">{{ $activity['title'] }}</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="vac-block">
                            <div class="vac-block__head">
                                <span class="ico"><i class="fa-solid fa-camera" aria-hidden="true"></i></span>
                                <h3>Glimpses of Events</h3>
                                <em>21</em>
                            </div>

                            <div class="rsc-events">
                                @foreach ($events as $event)
                                    <article class="rsc-event">
                                        <h4>{{ $event['title'] }}</h4>
                                        @if ($event['text'])
                                            <p>{{ $event['text'] }}</p>
                                        @endif
                                        @if (count($event['images']))
                                            <div class="rsc-event__imgs">
                                                @foreach ($event['images'] as $image)
                                                    <figure>
                                                        <img src="{{ $image }}" alt="{{ $event['title'] }}" loading="lazy">
                                                    </figure>
                                                @endforeach
                                            </div>
                                        @endif
                                        @if ($event['link'])
                                            <a class="rsc-btn" href="{{ $event['link']['url'] }}" target="_blank" rel="noopener">
                                                <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                                                <span>{{ $event['link']['label'] }}</span>
                                            </a>
                                        @endif
                                    </article>
                                @endforeach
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