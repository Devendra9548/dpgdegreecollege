@extends('templates.front.main')
@section('metainfo')
    <title>IREED | DPG Degree College</title>
    <meta name="description"
        content="IREED collaboration with DPG Degree College, Gurugram: PGDREM real estate management programme.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/information-corner.css">
@endsection

@section('body')
    @php
        $brochure = 'https://www.dpgdegreecollege.com/downloads/ireed.pdf';
    @endphp

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="IREED" 
       pagedesc="IREED collaboration with DPG Degree College, Gurugram: PGDREM real estate management programme." 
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
                                <span class="ico"><i class="fa-solid fa-city" aria-hidden="true"></i></span>
                                <h3>IREED</h3>
                            </div>

                            <div class="inf-text">
                                <h4 class="inf-sub">About IREED</h4>
                                <p>The Institute of Real Estate Education &amp; Entrepreneurship Development (IREED) is a specialized institute focused on real estate education, entrepreneurship development, industry-oriented training, and career readiness. In collaboration with DPG Degree College, IREED offers industry-driven academic programs designed to bridge the gap between classroom learning and real-world real estate practices.</p>
                                <p>The collaboration aims to provide students with practical exposure, professional mentorship, live projects, internships, and placement opportunities within the real estate and allied sectors. The curriculum has been co-created with leading real estate professionals and industry experts to ensure students gain relevant market-oriented skills.</p>
                                <h4 class="inf-sub">About the Collaboration with DPG Degree College</h4>
                                <p>DPG Degree College and Institute of Real Estate Education &amp; Entrepreneurship Development have collaborated to introduce a professionally designed program that combines academic excellence with industry exposure.</p>
                                <h4 class="inf-sub">Key Highlights of the Collaboration</h4>
                                <ul>
                                    <li>Industry co-created curriculum developed with leading real estate professionals</li>
                                    <li>Weekly industry workshops and seminars by corporate leaders</li>
                                    <li>Distinguished faculty members and experienced mentors</li>
                                    <li>Hands-on learning through live projects and internships</li>
                                    <li>Practical training on current real estate tools, regulations, and compliance frameworks</li>
                                    <li>100% placement support across the real estate sector and allied industries</li>
                                    <li>Access to 200+ industry partners and professional networks</li>
                                </ul>
                                <p>The program focuses on transforming students into industry-ready professionals while accelerating career growth and reducing employer training time.</p>
                                <h4 class="inf-sub">Course Offered</h4>
                                <p><strong>Post Graduate Diploma in Real Estate Management (PGDREM)</strong></p>
                                <h4 class="inf-sub">Duration</h4>
                                <ul>
                                    <li>1 Year Full-Time Program</li>
                                </ul>
                                <h4 class="inf-sub">Learning Structure</h4>
                                <p>The program includes both campus-based academic learning and industry-based practical training.</p>
                                <ul>
                                    <li>770 Hours of Campus Learning</li>
                                    <li>840 Hours of Industry-Based Learning</li>
                                    <li>Structured internships and on-the-job training (OJT)</li>
                                    <li>Open-book practical examinations</li>
                                    <li>Industry projects and final internship reports</li>
                                </ul>
                                <h4 class="inf-sub">Curriculum Overview</h4>
                                <p>The PGDREM program covers diverse and industry-relevant subjects including:</p>
                                <p><strong>Core Real Estate Education</strong></p>
                                <ul>
                                    <li>Real Estate Fundamentals</li>
                                    <li>Real Estate Laws, Taxation &amp; Compliance</li>
                                    <li>RERA Framework</li>
                                    <li>Urban Planning &amp; Infrastructure Development</li>
                                    <li>Sustainability &amp; ESG in Real Estate</li>
                                </ul>
                                <p><strong>Specialized Modules</strong></p>
                                <ul>
                                    <li>CRM in Real Estate</li>
                                    <li>Luxury Real Estate Market</li>
                                    <li>Smart Homes &amp; Real Estate Technology</li>
                                    <li>Architecture &amp; Vastu</li>
                                </ul>
                                <h4 class="inf-sub">Student Opportunities</h4>
                                <p>Students enrolled in the program receive multiple industry exposure and career development opportunities, including:</p>
                                <ul>
                                    <li>Live industry projects</li>
                                    <li>Structured internships</li>
                                    <li>Corporate workshops and seminars</li>
                                    <li>Direct interaction with industry experts</li>
                                    <li>Placement assistance</li>
                                    <li>Career mentorship</li>
                                    <li>Industry networking opportunities</li>
                                </ul>
                                <p>Access to hidden job opportunities through the IREED Job Channel</p>
                                <h4 class="inf-sub">Achievements &amp; Industry Presence</h4>
                                <p><strong>IREED Achievements</strong></p>
                                <ul>
                                    <li>100+ Corporate Workshops conducted across India</li>
                                    <li>1000+ IREED professionals working across major Indian cities</li>
                                    <li>200+ Industry Partners</li>
                                    <li>2000+ Students Trained</li>
                                    <li>25+ Industry Tie-Ups</li>
                                </ul>
                                <p>Students and professionals associated with IREED are placed and working in cities including Delhi, Bengaluru, Goa, Kolkata, Jaipur, Ahmedabad, Hyderabad, Chandigarh, and many more.</p>
                                <h4 class="inf-sub">Infrastructure &amp; Campus Facilities</h4>
                                <p>Students benefit from the modern campus infrastructure available at DPG Degree College, including:</p>
                                <ul>
                                    <li>Fully air-conditioned classrooms</li>
                                    <li>Free Wi-Fi campus</li>
                                    <li>Large green campus spread over 15 acres</li>
                                    <li>International standard day &amp; night sports ground</li>
                                </ul>
                                <h4 class="inf-sub">Leadership &amp; Faculty</h4>
                                <p>The Institute is guided by experienced professionals and academic leaders from reputed institutions including Delhi University, IIT Patna, IMI Delhi, XLRI, and CCS University.</p>
                                <p><strong>Key Leadership Members</strong></p>
                                <ul>
                                    <li>Mr. Bhaswar Paul – Founder &amp; CEO</li>
                                    <li>Mr. Harsha Jasrotia – COO &amp; Lead Trainer</li>
                                    <li>Mr. Vimal Kumaar – National Head, Growth &amp; Expansion</li>
                                    <li>Mr. Kunal Behrani – Academic Advisor</li>
                                    <li>Ms. Ruchika Barua – Sr. Lead Partnerships &amp; Trainer</li>
                                </ul>
                                <h4 class="inf-sub">Contact Details</h4>
                                <p><strong>IREED India</strong></p>
                                <ul>
                                    <li>Website: <a href="https://www.ireedindia.com" target="_blank" rel="noopener">www.ireedindia.com</a></li>
                                    <li>Email: <a href="mailto:info&#64;ireedindia.com">info&#64;ireedindia.com</a></li>
                                    <li>Contact Number: +91 90906 04013</li>
                                </ul>
                                <p><strong>DPG Degree College</strong></p>
                                <p>DPG Degree College<br>Near Hero Honda Chowk, Near Marble Market,<br>Sector-34, Gurgaon – 122001, Haryana, India</p>
                            </div>

                            <div class="inf-actions">
                                <a class="inf-btn" href="{{ $brochure }}" target="_blank" rel="noopener">
                                    <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                                    <span>Download the brochure for complete course and admission details</span>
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