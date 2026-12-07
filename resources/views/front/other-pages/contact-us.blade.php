@extends('templates.front.main')
@section('metainfo')
    <title>Contact Us | DPG Degree College</title>
    <meta name="description"
        content="Contact D.P.G. Degree College, Sector 34, Gurugram, Haryana.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/top-pages.css">
@endsection

@section('body')

    <main class="banner-page vm-page courses-page vac-page top-page">
    <x-mainbanner 
       pagename="Contact Us" 
       pagedesc="Contact D.P.G. Degree College, Sector 34, Gurugram, Haryana." 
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

                    <div class="col-12">

                        <div class="vac-block">
                            <div class="vac-block__head">
                                <span class="ico"><i class="fa-solid fa-address-book" aria-hidden="true"></i></span>
                                <h3>Contact Us</h3>
                            </div>
                            <div class="tp-contact">
                                <div class="tp-contact__item">
                                    <span class="tp-contact__ico"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span>
                                    <div>
                                        <h4>D.P.G. Degree College</h4>
                                        <p>70A, Delhi-Jaipur Expy, Block A, Sector 34,<br>Gurugram, Haryana 122001</p>
                                    </div>
                                </div>
                                <div class="tp-contact__item">
                                    <span class="tp-contact__ico"><i class="fa-solid fa-phone" aria-hidden="true"></i></span>
                                    <div>
                                        <h4>Mobile</h4>
                                        <p><a href="tel:+919250008494">+91-9250008494</a></p>
                                    </div>
                                </div>
                                <div class="tp-contact__item">
                                    <span class="tp-contact__ico"><i class="fa-solid fa-headset" aria-hidden="true"></i></span>
                                    <div>
                                        <h4>For admission inquiry</h4>
                                        <p><a href="tel:9250008494">9250008494</a></p>
                                    </div>
                                </div>
                                <div class="tp-contact__item">
                                    <span class="tp-contact__ico"><i class="fa-solid fa-user-gear" aria-hidden="true"></i></span>
                                    <div>
                                        <h4>For Admin/IGNOU</h4>
                                        <p><a href="tel:9717217335">9717217335</a></p>
                                    </div>
                                </div>
                                <div class="tp-contact__item">
                                    <span class="tp-contact__ico"><i class="fa-solid fa-briefcase" aria-hidden="true"></i></span>
                                    <div>
                                        <h4>Training &amp; Placement Cell</h4>
                                        <p><a href="tel:9667677079">9667677079</a></p>
                                    </div>
                                </div>
                                <div class="tp-contact__item">
                                    <span class="tp-contact__ico"><i class="fa-solid fa-globe" aria-hidden="true"></i></span>
                                    <div>
                                        <h4>Website</h4>
                                        <p><a href="https://www.dpgdegreecollege.com" target="_blank" rel="noopener">www.dpgdegreecollege.com</a></p>
                                    </div>
                                </div>
                                <div class="tp-contact__item">
                                    <span class="tp-contact__ico"><i class="fa-solid fa-envelope" aria-hidden="true"></i></span>
                                    <div>
                                        <h4>Email</h4>
                                        <p><a href="mailto:dpgdegreecollege@gmail.com">dpgdegreecollege@gmail.com</a></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </section>

    </main>

@endsection