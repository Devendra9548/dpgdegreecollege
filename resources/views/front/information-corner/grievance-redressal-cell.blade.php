@extends('templates.front.main')
@section('metainfo')
    <title>Grievance & Redressal Cell | DPG Degree College</title>
    <meta name="description"
        content="Grievance and Redressal Cell of DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/information-corner.css">
@endsection

@section('body')
    @php
        $cells = 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/part.jpg';
        $ways = 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/part1.jpg';
        $portal = 'https://dpgdegreecollege.edugrievance.com/';
        $members = 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/05/Session-2024-25-GRC-Memebers.pdf';
        $links = [
            ['name' => 'MDU', 'url' => 'https://mdu.ac.in/Department/OfficeMain.aspx?Dept=48'],
            ['name' => 'UGC', 'url' => 'https://samadhaan.ugc.ac.in/'],
            ['name' => 'MoE', 'url' => 'https://www.education.gov.in/'],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="Grievance & Redressal Cell" 
       pagedesc="Grievance and Redressal Cell of DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-scale-balanced" aria-hidden="true"></i></span>
                                <h3>Grievance & Redressal Cell</h3>
                            </div>

                            <div class="inf-text">
                                <p>Grievances and Redressal Cell is committed with the authority to resolve any type of grievances raised by the students, teachers and non-teaching staff of the college. The students are ought to lodge their grievances to their respective class-in charge, and they report the matter to the committee for further necessary action. Students are not encouraged to appeal the principal, initially. They have to avail the process conveyed by the grievance redressal cell and then to the principal, if the grievances are not redressed. G&amp;R Cell has further three cell coordinated and operated under the G&amp;R Cell.</p>
                            </div>

                            <figure class="inf-figure">
                                <img src="{{ $cells }}" alt="Cells coordinated under the Grievance and Redressal Cell" loading="lazy">
                            </figure>

                            <div class="inf-text">
                                <h4 class="inf-sub">Grievance:</h4>
                                <ul>
                                    <li>A complaint or a strong feeling that have been treated unfairly.</li>
                                </ul>
                                <h4 class="inf-sub">Objectives</h4>
                                <ul>
                                    <li>To ensure a democratic environment in the campus.</li>
                                    <li>To acquaint all the students about their rights and duties.</li>
                                    <li>To solve the various personal and academic related grievances of the students.</li>
                                    <li>To create the institutional and student friendly environment.</li>
                                    <li>To ensure the qualitative as well as quantitative development of the institution through the grievances and redressal cell.</li>
                                </ul>
                                <h4 class="inf-sub">REDRESSAL MECHANISM</h4>
                                <p>Selected Members from the institutions will constitute this Cell under chairmanship of Principal. Dean Academics is the in charge in this cell.</p>
                                <ol>
                                    <li>Grievances and Redressal cell ensures relationship based on trust between students and institutions. In case of any situation that may adversely affect this respectful and cordial relationship administration will take necessary steps and keep a watch on it.</li>
                                    <li>Any grievances received in manner specified by the G&amp;R Cell from the stakeholders will be treated sympathetic and full consideration. Also the parents or guardian will be informed by the committee through telephonic/post/letter/mail.</li>
                                    <li>G&amp;R Cell will treat these issues fairly and in transparent manner. The member will be actively engaged in the redressal process.</li>
                                    <li>Students can approach to authorities of college before approaching directly to G&amp;R Cell in case of any issue relating arbitrary action or personal grudges.</li>
                                    <li>G&amp;R Cell follows the principal of natural justice in the proceeding to ensure the appropriate dealing with grievances.</li>
                                    <li>G&amp;R Cell will hold the meeting quarterly for the continuous improvement and for smooth functioning.</li>
                                    <li>G&amp;R Cell will maintain the proper documentation of proceedings and compliances.</li>
                                    <li>Grievance redressal cell (GRC) shall consider only individual grievances of specific nature of students and staff.</li>
                                    <li>The GRC shall not consider any grievance of general applicability or of collective nature of raised collectively by more than one employee/student.</li>
                                    <li>Post receipt of the complaint/application the committee will decide on the merit of case regarding scope of further discussion investigation and act promptly.</li>
                                    <li>The GRC may mediate between complainant and defendant against who the complaint has been made, it required.</li>
                                    <li>GRC shall consider redressing of grievances within a reasonable time.</li>
                                </ol>
                                <h4 class="inf-sub">Procedure of Lodging Complaint:</h4>
                                <p>The College is sensitive towards its stakeholders and applies sufficient efforts to ensure their satisfaction. The GR Cell overview the status of problems and co-ordinates all the activities in consultation with higher authorities.</p>
                                <p>Grievances redressal mechanism accept the grievances in prescribed ways:</p>
                            </div>

                            <figure class="inf-figure">
                                <img src="{{ $ways }}" alt="Ways to lodge a grievance" loading="lazy">
                            </figure>

                            <div class="inf-text">
                                <ul>
                                    <li>Students can get their grievances by filling grievances and redressal form available on College Website: <a href="{{ $portal }}" target="_blank" rel="noopener"><strong>{{ $portal }}</strong></a></li>
                                    <li>Students can approach to their Mentor in case of any grievances</li>
                                    <li>In order to give opportunity to students to express their problems &amp; to communicate the same to the concern authorities of the College, suggestion boxes are placed in every wing of the college to facilitate student, teachers &amp; employees to drop their suggestions/grievances in the prescribed format. Students are free to personally approach to the higher authorities for the Redressal of their problem.</li>
                                    <li>The GR Cell collects all the complaints on every Friday from the suggestion boxes, Departmental GR Cell, IQAC, Guardian Tutor Meet, classified them according to their nature &amp; properly recorded them according to their nature.</li>
                                    <li>And further remedial actions and suggestions were taken by the members including Principal, judiciously &amp; notified the same on the notice board also.</li>
                                    <li>There is freedom to students that can inform about his/her grievances to the Cell in any other way considered appropriate by the institution.</li>
                                </ul>
                            </div>

                            <div class="inf-actions">
                                <a class="inf-btn" href="{{ $members }}" target="_blank" rel="noopener">
                                    <i class="fa-solid fa-users" aria-hidden="true"></i>
                                    <span>Session 2024-25 GRC Members</span>
                                </a>
                            </div>

                            <div class="inf-text">
                                <h4 class="inf-sub">Link for online grievance at college website:</h4>
                                <p><a href="{{ $portal }}" target="_blank" rel="noopener">{{ $portal }}</a></p>
                            </div>

                            <h4 class="inf-sub">Links for more details</h4>
                            <ul class="vac-years inf-list">
                                @foreach ($links as $link)
                                    <li>
                                        <a href="{{ $link['url'] }}" target="_blank" rel="noopener">
                                            <i class="fa-solid fa-link" aria-hidden="true"></i>
                                            <span>{{ $link['name'] }}</span>
                                            <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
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