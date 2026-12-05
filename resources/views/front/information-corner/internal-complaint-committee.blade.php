@extends('templates.front.main')
@section('metainfo')
    <title>Internal Complaint Committee | DPG Degree College</title>
    <meta name="description"
        content="Internal Complaint Committee of DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/information-corner.css">
@endsection

@section('body')
    @php
        $flow = 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/part2.jpg';
        $modes = 'https://www.dpgdegreecollege.com/wp-content/uploads/2023/07/part3.jpg';
        $members = 'https://www.dpgdegreecollege.com/wp-content/uploads/2025/05/Internal-Complaint-Committee-2024-25.pdf';
        $links = [
            ['name' => 'MDU', 'url' => 'https://mdu.ac.in/Department/OfficeMain.aspx?Dept=48'],
            ['name' => 'UGC', 'url' => 'https://samadhaan.ugc.ac.in/'],
            ['name' => 'MoE', 'url' => 'https://www.education.gov.in/'],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="Internal Complaint Committee" 
       pagedesc="Internal Complaint Committee of DPG Degree College, Gurugram." 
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
                                <h3>Internal Complaint Committee</h3>
                            </div>

                            <div class="inf-text">
                                <p>DPG Degree college is a co-educational institution providing equal opportunities to all. Men and women work together in a congenial atmosphere, however if there are any complaints involving physical contacts or sexual favours any unwelcome physical, verbal or nonverbal expressions of a sexual nature; it is addressed and appropriate action is taken.</p>
                                <p>DPG Degree college advocates the empowerment of women &amp; has zero tolerance for sexual harassment. For this college constituted an Internal complaint Committee in the year 2019, as per UGC Regulation on Sexual Harassment of women at workplace (Prevention, Harassment &amp; Redressal) Act 2013 to prevent Sexual Harassment. This proactive action on the part of our college clearly evidences the seriousness with which the management of the college &amp; ICC views complaints of sexual misconduct of any nature. ICC looks swiftly &amp; diligently into the matters related to sexual harassment. Complaint boxes have been placed at college premise for reporting of grievances. We have also displayed details of the members of the committee on our College notice board.</p>
                                <p>ICC aims at sensitizing the students and staff to work diligently to prevent sexual harassment in the college. Complaints of sexual harassment shall be lodged with the Committee and appropriate disciplinary action is initiated by the members in accordance to the rules and regulations of the college.</p>
                                <p>DPG Degree College has committed itself to provide a congenial and conducive atmosphere in which students, teachers and supporting staff can work together in an environment free of violence, harassment, exploitation, and intimidation. This includes all forms of gender violence, sexual harassment, and discrimination on the basis of gender. Every member is expected to be aware of the commitment to the right to freedom of expression and association; it strongly supports gender equality and opposes any form of gender discrimination and violence.</p>
                                <p>At College level, all complaints of this nature are to be routed through the Internal Complaints Committee, to be comprised of:</p>
                                <ol>
                                    <li>A Presiding Officer – a woman employed at a senior level at the workplace from amongst the employees.</li>
                                    <li>Two Members – from amongst the employees (2 from Teaching &amp; 2 from Non-Teaching).</li>
                                    <li>Two Students – from amongst Students (1 From Undergraduate Program, 1 From Post Graduate Program).</li>
                                    <li>One Member – from amongst NGOs or associations committed to the cause of women OR a person familiar with issues relating to sexual harassment. [Sec.4 (2) (c)]</li>
                                </ol>
                                <p><strong>Note:</strong> One half of the total Members nominated should be women. [Sec.4 (2) (c)].</p>
                                <p>The College Internal Complaints Committee (ICC) constituted will carry out its responsibilities as contained in Chapters (IV) and (V) of the Act 2013.</p>
                                <h4 class="inf-sub">Functions of ICC</h4>
                                <ul>
                                    <li>To prevent sexual harassment at workplace.</li>
                                    <li>To prevent discrimination and sexual harassment.</li>
                                    <li>To promote gender amity among students and employees</li>
                                    <li>To provide conducive environment and congenial atmosphere.</li>
                                </ul>
                                <h4 class="inf-sub">Procedure for filing a complaint and conducting the enquiry</h4>
                                <p>There is a linear complaint mechanism through which the complaints get filed and the ICC performs its functions, thereby required actions are taken.</p>
                                <ol>
                                    <li>The complainant is supposed to file the complaint in writing and submit the same before the ICC within three months of the date of the incident or the series of incidents in which the last one happened. The Chairperson is empowered to obtain the complaint in writing by providing all assistance to the complainant.</li>
                                    <li>The complainant can also extend the time limit to more than three months for filing the complaint in writing, only if it is satisfied by the circumstances due to which it might not be possible for the complainant to do the same within the said period.</li>
                                    <li>The complainant can also send the complaint to any committee member via email.</li>
                                    <li>Filing of a written complaint is mandatory which should include full name with other necessary details of the incident(s) of sexual harassment.</li>
                                    <li>In case the complainant is not able to file a complaint by herself, her legal heirs, spouse, or parents can file the same.</li>
                                    <li>A third person can also be the complainant provided that a written complaint must be filed by the one who has been subject to sexual harassment.</li>
                                </ol>
                            </div>

                            <figure class="inf-figure">
                                <img src="{{ $flow }}" alt="Internal Complaint Committee process flow" loading="lazy">
                            </figure>

                            <div class="inf-text">
                                <h4 class="inf-sub">Jurisdiction</h4>
                                <p>The committee at college shall have the jurisdiction to entertain the complaints of Sexual Harassment on the campus.</p>
                                <h4 class="inf-sub">Procedure to lodge complaint</h4>
                                <p>The complaint may be made by any stakeholders against anyone from the institution in writing before the committee. The complaint shall contain the facts and specific allegations supported by evidence. The complaint is made to the Presiding officer of the Committee.</p>
                            </div>

                            <figure class="inf-figure">
                                <img src="{{ $modes }}" alt="Ways to lodge a complaint" loading="lazy">
                            </figure>

                            <div class="inf-text">
                                <p><strong>Note:</strong> A legal heir or a person prescribed can make a complaint on behalf of the aggrieved if the aggrieved is unable to do so on account of physical, mental capacity or death.</p>
                                <h4 class="inf-sub">Inquiry &amp; Redressal Process</h4>
                                <p>After receiving the complaint, the meeting of the committee shall be convened by the presiding officer at the earliest. The complaint shall be placed before the committee. After considering the complaint, the committee shall follow the procedure as considered just and appropriate to meet the ends of justice. The burden of proving the allegation shall lie on the complainant(s).</p>
                                <ul>
                                    <li>The ICC must, within 7 working days after receiving the complaint, needs to forward one copy each to the respondent and ask for his response</li>
                                    <li>The respondent would have 10 working days to submit his response to the complaint and he can also attach some relevant documents or witnesses to his reply.</li>
                                    <li>The ICC shall hear both the complainant and the respondent on the stipulated date(s) and the principles of natural justice will be followed accordingly. Neither of the parties can represent themselves by a legal practitioner.</li>
                                    <li>The process of enquiry shall be completed by the ICC within 90 days from the date on which the complaint was received.</li>
                                </ul>
                                <p>During the procedure of the inquiry, the ICC may recommend the employer /Management to provide some interim relief to the victim as per her request only. The committee can ask the employer/Management to transfer her to some other workplace, or grant her leave for not more than 3 months, or to restrain the respondent from reporting on the performance of the complainant.</p>
                                <p><strong>Note:</strong> No decision shall be taken by the committee against anyone without giving the opportunity of hearing</p>
                                <h4 class="inf-sub">Punishment/Action</h4>
                                <p>The committee shall decide the complaints at the earliest and recommend the punishment /action to the chairperson of the committee. The punishment/action shall be commensurate with the nature or gravity of incidents.</p>
                                <p><strong>A. In case of employees:</strong> disciplinary action may be in the form of:</p>
                                <ul>
                                    <li>Warning</li>
                                    <li>Written apology</li>
                                    <li>Bond of good behaviour</li>
                                    <li>Adverse remarks in the Confidential Report</li>
                                    <li>Debarring from supervisory duties</li>
                                    <li>Denial of membership of statutory bodies</li>
                                    <li>Denial of re-employment</li>
                                    <li>Stopping of increments / promotion</li>
                                    <li>Reverting, demotion</li>
                                    <li>Suspension</li>
                                    <li>Dismissal</li>
                                    <li>Any other punishment as may be warranted by the case.</li>
                                </ul>
                                <p><strong>B. In case of students:</strong> disciplinary action may be in the form of:</p>
                                <ul>
                                    <li>Warning</li>
                                    <li>Written apology</li>
                                    <li>Bond of good behaviour</li>
                                    <li>Debarring entry into a hostel / campus</li>
                                    <li>Suspension for a specified period of time</li>
                                    <li>Withholding results</li>
                                    <li>Debarring from exams</li>
                                    <li>Debarring from holding posts</li>
                                    <li>Expulsion</li>
                                    <li>Denial of admission</li>
                                </ul>
                                <h4 class="inf-sub">Appeal</h4>
                                <p>Any person / member dissatisfied / aggrieved by the decision of the committee may make an appeal to the Vice Chancellor (Maharishi Dayanand University, Rohtak) within 15 days from the date of notification or communication of decision to him. The Vice-Chancellor may give opportunity to the concerned persons/ members and decide the matter accordingly. The decision of Vice-Chancellor shall be final.</p>
                                <h4 class="inf-sub">Administrative Control</h4>
                                <p>The Higher authorities of the institution shall have the supervisory and administrative control over the committee at college level.</p>
                                <h4 class="inf-sub">Removal of Difficulties</h4>
                                <p>If any difficulty arises in giving effect to the provision of these rules the Presiding officer/chairperson may remove the difficulties.</p>
                                <h4 class="inf-sub">Savings</h4>
                                <p>No officer / member shall be liable for any legal proceedings for anything done in good faith in discharge of duties under these rules.</p>
                                <h4 class="inf-sub">Frequency of Meeting</h4>
                                <p>Once in every 6 month and whenever needed on any requirement.</p>
                            </div>

                            <div class="inf-actions">
                                <a class="inf-btn" href="{{ $members }}" target="_blank" rel="noopener">
                                    <i class="fa-solid fa-users" aria-hidden="true"></i>
                                    <span>Members of Internal Complaint Committee 2024-25</span>
                                </a>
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