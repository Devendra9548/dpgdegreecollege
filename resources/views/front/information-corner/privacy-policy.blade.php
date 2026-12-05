@extends('templates.front.main')
@section('metainfo')
    <title>Privacy Policy | DPG Degree College</title>
    <meta name="description"
        content="Privacy policy of the DPG Degree College, Gurugram website.">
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
       pagename="Privacy Policy" 
       pagedesc="Privacy policy of the DPG Degree College, Gurugram website." 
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
                                <span class="ico"><i class="fa-solid fa-user-shield" aria-hidden="true"></i></span>
                                <h3>Privacy Policy</h3>
                            </div>

                            <div class="inf-text">
                                <p><strong>Privacy Policy Summary</strong></p>
                                <p>Thank you for visiting the DPG DEGREE COLLEGE website and reviewing our privacy policy. Our policy is simple: We collect no personal information about you unless you choose to provide that information to us. We do not give, share, sell, or transfer any personal information to a third party. If you want to know more about how we record non-personal information about your visit or how we use information that you voluntarily submit, read on.</p>
                                <h4 class="inf-sub">Non-personal Information We Record</h4>
                                <p>If you do nothing during your visit but browse through the website, read pages, or download information, our website’s operating system will automatically record some general information about your visit.</p>
                                <p>During your visit, our web operating system will record :</p>
                                <ul>
                                    <li>The Internet domain for your Internet service, such as “xyz.com” or “xyz.net” if you use a private Internet access account, or “yourcollege.edu” or “yourcollege.com” if you connect from a college or university domain.</li>
                                    <li>The type of browser (such as “Netscape version X” or “Internet Explorer version X”) that you are using.</li>
                                    <li>The type of operating system that you use (such as Macintosh, Unix, or Windows).</li>
                                    <li>The date and time you visit our site, and the web pages that you visit on our site.</li>
                                    <li>The address of the previous website you were visiting, if you linked to us from another website.</li>
                                </ul>
                                <p>We use this information for statistical analysis, to help us make our site more useful to visitors. This tracking system does not record information about individuals.</p>
                                <h4 class="inf-sub">Cookies</h4>
                                <p>On certain DPG DEGREE COLLEGE’S web pages, we use “cookies” to help you use our websites interactively. A cookie is a small file that a website transfers to your computer’s hard disk, usually to keep track of you while you are connected to that site.</p>
                                <p>The cookies on DPG DEGREE COLLEGE’S web pages do not collect information about you, but only about your browser “session.” The cookie makes it easier for you to use the dynamic features of these web pages, without having to provide the same information again as you move from one page to another.</p>
                                <p>To protect your privacy, be sure to close your browser completely after you have finished conducting business with a website that uses cookies. If you are concerned about the potential use of information gathered from your computer by cookies, you can set your browser to prompt you before it accepts a cookie. Most Internet browsers have settings that let you identify and/or reject cookies.</p>
                                <h4 class="inf-sub">Information from E-mail You Send to Us</h4>
                                <p>If you decide to send us an electronic mail message (e-mail), the message will usually contain your return e-mail address. If you include personally-identifying information in your e-mail because you want us to address issues specific to your situation, we may use that information in responding to your request. Also, e-mail is not necessarily secure against interception. Please send only information necessary to help us process your request.</p>
                                <h4 class="inf-sub">Information Collected from Interactive Forms</h4>
                                <p>On some of our web pages we offer interactive forms that let you voluntarily submit personal information (such as your e-mail address, name, or organization). This occurs when you are registering for online counseling, various tests, quizzes, seminars, workshops, or training sessions offered by DPG DEGREE COLLEGE, downloading admission forms from DPG DEGREE COLLEGE. In those cases, all submitted information is used only for the purposes for which it is intended and is not made available to any third party.</p>
                                <h4 class="inf-sub">Links to Other Sites</h4>
                                <p>Our policy discloses the privacy practices for the DPG DEGREE COLLEGE’S website. But DPG DEGREE COLLEGE provides links to other websites. When you leave the DPG DEGREE COLLEGE’S website (www.dpgdegreecollege.com), you will be going to sites that are beyond our control. These other sites may send their own cookies to users, collect data, or solicit personal information. The privacy policies and procedures described here for DPG DEGREE COLLEGE do not apply to any external links. We encourage you to read the privacy policies of any site you link to from ours, especially if you share any personal information. Be informed. You are the person best qualified to protect your own privacy.</p>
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