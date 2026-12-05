@extends('templates.front.main')
@section('metainfo')
    <title>Anti-Ragging Committee | DPG Degree College</title>
    <meta name="description"
        content="Anti-Ragging Committee of DPG Degree College, Gurugram, as per UGC Regulations 2009.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/information-corner.css">
@endsection

@section('body')
    @php
        $members = 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/05/Anti-Ragging-Committee-Members.pdf';
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="Anti-Ragging Committee" 
       pagedesc="Anti-Ragging Committee of DPG Degree College, Gurugram, as per UGC Regulations 2009." 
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
                                <span class="ico"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i></span>
                                <h3>Anti-Ragging Committee</h3>
                            </div>

                            <div class="inf-text">
                                <p>College has constituted Anti ragging committee according to the UGC Regulation on Curbing the Menace of Ragging in Higher Educational Institutions, 2009 In Exercise of The Powers Conferred by Clause (G) Of Sub-Section (1) Of Section 26 Of The University Grants Commission Act.</p>

                                <h4 class="inf-sub">1. Objective</h4>
                                <p>To root out ragging in DPG Degree College by prohibiting it by law, preventing its occurrence by following the provisions of regulations provided by UGC and punishing those who indulge in ragging as provided by the law appropriate law in force.</p>
                                <ul>
                                    <li>To ensure a democratic environment in the campus.</li>
                                    <li>To acquaint all the students about their rights and duties</li>
                                    <li>To solve the various personal and academic related problem of the students.</li>
                                    <li>To create the institutional and student friendly environment.</li>
                                    <li>To ensure the qualitative as well as quantitative development of the college.</li>
                                </ul>

                                <h4 class="inf-sub">2. Ragging Concept</h4>
                                <p>“Ragging” means the following:</p>
                                <ul>
                                    <li>Any conduct whether by words spoken or written or by an act which has the effect of teasing, treating or handling with rudeness any other student.</li>
                                    <li>Indulging in rowdy or undisciplined activities which causes or is likely to cause annoyance, hardship or psychological harm or to raise fear or apprehension thereof in a fresher or a junior student or asking the students to do any act or perform something which such student will not in the ordinary course and which has the effect of causing or generating a sense of shame or embarrassment so as to adversely affect the physique or psyche of a fresher or a junior student.</li>
                                </ul>

                                <h4 class="inf-sub">3. Punishable Ingredients of Ragging</h4>
                                <ul>
                                    <li>Abetment to ragging</li>
                                    <li>Criminal conspiracy to rag</li>
                                    <li>Unlawful assembly and rioting while ragging</li>
                                    <li>Public nuisance created during ragging</li>
                                    <li>Violation of decency and morals through ragging</li>
                                    <li>Injury to body, causing hurt or grievous hurt</li>
                                    <li>Wrongful restraint</li>
                                    <li>Wrongful confinement</li>
                                    <li>Use of criminal force</li>
                                    <li>Assault as well as sexual offences or unnatural offenses</li>
                                    <li>Extortion</li>
                                    <li>Criminal trespass</li>
                                    <li>Offences against property</li>
                                    <li>Criminal intimidation</li>
                                </ul>

                                <h4 class="inf-sub">4. Punishment at the College Level</h4>
                                <p>At the college level punishment depends upon the nature and gravity of the offence. The possible punishments for those found guilty of Ragging, the Anti-Ragging Committee of the college follow the guidelines given by the Anti regulation Act 2009 for any one or any combination of the following:</p>
                                <ul>
                                    <li>Suspension from attending classes and academic privileges</li>
                                    <li>Debarring from appearing for any test/ examination or other evaluation process</li>
                                    <li>Debarring from representing the college in any regional, national or international meet, tournament, youth festival, etc.</li>
                                    <li>Suspension/ expulsion from the hostel</li>
                                    <li>Cancellation of admission</li>
                                    <li>Rustication from the college for period ranging from. 1 to 4 semesters expulsion from the institution and consequent debarring from admission to any other institution for a specified period</li>
                                    <li>Fine ranging between Rupees 25,000/- and Rupees 1 lakh</li>
                                    <li>Attempts to commit any or all of the above-mentioned offences against the victim(s)</li>
                                    <li>Physical or psychological humiliation</li>
                                    <li>All other offences following from the definition of “Ragging”.</li>
                                </ul>
                            </div>

                            <div class="inf-actions">
                                <a class="inf-btn" href="{{ $members }}" target="_blank" rel="noopener">
                                    <i class="fa-solid fa-users" aria-hidden="true"></i>
                                    <span>Anti-Ragging Committee Members</span>
                                </a>
                                <a class="inf-btn inf-btn--ghost" href="{{ $members }}" download>
                                    <i class="fa-solid fa-download" aria-hidden="true"></i>
                                    <span>Download</span>
                                </a>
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