@extends('templates.front.main')
@section('metainfo')
    <title>IGNOU | DPG Degree College</title>
    <meta name="description"
        content="IGNOU Study Centre 38044 at DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/information-corner.css">
@endsection

@section('body')

    <main class="banner-page vm-page courses-page vac-page inf-page">
    <x-mainbanner 
       pagename="IGNOU" 
       pagedesc="IGNOU Study Centre 38044 at DPG Degree College, Gurugram." 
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
                                <span class="ico"><i class="fa-solid fa-graduation-cap" aria-hidden="true"></i></span>
                                <h3>IGNOU</h3>
                            </div>

                            <div class="inf-text">
                                <h4 class="inf-sub">IGNOU Study Centre – 38044</h4>
                                <p>Our institution proudly serves as an authorized study center of Indira Gandhi National Open University (IGNOU), one of the largest and most respected open universities in the world. Established with the aim of providing accessible and quality higher education to all sections of society, IGNOU offers flexible learning opportunities through distance and open education.</p>
                                <p>As Study Centre 38044, we provide academic support, counseling sessions, assignment guidance, and examination assistance to enrolled learners. Our goal is to help students successfully pursue their education while balancing personal and professional commitments.</p>
                                <h4 class="inf-sub">Courses Offered</h4>
                                <p>We offer academic support for the following IGNOU programs:</p>
                                <ul>
                                    <li><strong>Master of Science (M.Sc.)</strong>
                                        <ul>
                                            <li>Zoology</li>
                                            <li>Physics</li>
                                        </ul>
                                    </li>
                                    <li><strong>Bachelor’s Degree Programs</strong>
                                        <ul>
                                            <li>B.Sc. (General)</li>
                                            <li>B.A. (Bachelor of Arts)</li>
                                            <li>B.Com (Bachelor of Commerce)</li>
                                            <li>BCA (Bachelor of Computer Applications)</li>
                                        </ul>
                                    </li>
                                    <li><strong>Postgraduate &amp; Diploma Programs</strong>
                                        <ul>
                                            <li>PGDCA (Post Graduate Diploma in Computer Applications)</li>
                                            <li>MHD (Master of Arts in Hindi)</li>
                                            <li>MEG (Master of Arts in English)</li>
                                        </ul>
                                    </li>
                                </ul>
                                <h4 class="inf-sub">Study Centre Timings</h4>
                                <p><strong>Opening Timings:</strong></p>
                                <ul>
                                    <li>Monday to Friday (2:00 pm – 5:00 pm)</li>
                                    <li>Saturday (10:00 am – 12:00 pm)</li>
                                    <li>Sunday (9:00 am – 4:00 pm)</li>
                                </ul>
                                <h4 class="inf-sub">Information &amp; Queries</h4>
                                <ul>
                                    <li><strong>For Pending Assignment Cases:</strong><br>Dr. Lalit – <a href="tel:9582046552">9582046552</a></li>
                                    <li><strong>For Any Other Queries:</strong><br>Mr. Anil – <a href="tel:9467713971">9467713971</a><br>Ms. Babita – <a href="tel:7011728372">7011728372</a><br>Mr. Satyender – <a href="tel:9999122100">9999122100</a></li>
                                </ul>
                                <p>For additional details, please visit: <a href="{{ route('home') }}">www.dpgdegreecollege.com</a></p>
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