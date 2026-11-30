@extends('templates.front.main')
@section('metainfo')
    <title>Online Admission 2026-27 | DPG Degree College</title>
    <meta name="description"
        content="Apply online for admission 2026-27 at DPG Degree College, Gurugram – UG, PG and B.Tech programmes, 100% placement assurance, scholarships and on-campus hostel facility.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/online-admission.css">
@endsection

@section('body')
    @php
        $courses = [
            ['title' => 'Bachelor of Arts', 'img' => 'bachelor-of-arts'],
            ['title' => 'Bachelor of Science', 'img' => 'bachelor-of-science'],
            ['title' => 'Bachelor of Commerce', 'img' => 'bachelor-of-commerce'],
            ['title' => 'M.A. in English', 'img' => 'ma-english'],
            ['title' => 'Master of Commerce', 'img' => 'mcom'],
            ['title' => 'M.Sc. Physics', 'img' => 'msc-physics'],
            ['title' => 'M.Sc. Chemistry', 'img' => 'msc-chemistry'],
            ['title' => 'M.Sc. Maths', 'img' => 'msc-maths'],
            ['title' => 'BTTM', 'img' => 'bttm'],
            ['title' => 'BJMC', 'img' => 'bjmc'],
            ['title' => 'APGDCA', 'img' => 'apgdca'],
            ['title' => 'Bachelor of Lib', 'img' => 'blib'],
            ['title' => 'M.Sc. in Botany', 'img' => 'msc-botany'],
            ['title' => 'M.Sc. in Zoology', 'img' => 'msc-zoology'],
            ['title' => 'M.A. in History', 'img' => 'ma-history'],
            ['title' => 'M.A. in Political Science', 'img' => 'ma-political-science'],
            ['title' => 'M.Sc. in Bio Chemistry', 'img' => 'msc-biochemistry'],
            ['title' => 'B.Sc. Hons. (Physics)', 'img' => 'bsc-hons-physics'],
            ['title' => 'B.Sc. Hons. (Chemistry)', 'img' => 'bsc-hons-chemistry'],
            ['title' => 'B.Sc. Hons. (Maths)', 'img' => 'bsc-hons-maths'],
            ['title' => 'B.Com. (Hons.)', 'img' => 'bcom-hons'],
            ['title' => 'M.Lib', 'img' => 'mlib'],
        ];

        $awards = [
            ['icon' => 'fa-award', 'title' => 'Best Award Winning', 'text' => '2019'],
            ['icon' => 'fa-medal', 'title' => 'Quality Education', 'text' => 'Trusted by students'],
            ['icon' => 'fa-trophy', 'title' => 'Excellence Awards', 'text' => 'Winner'],
        ];

        $advantages = [
            ['icon' => 'fa-city', 'text' => 'College is situated in the heart of cyber hub'],
            ['icon' => 'fa-location-dot', 'text' => 'It is just 5-6km away from Huda city centre Gurgaon.'],
            ['icon' => 'fa-building-columns', 'text' => 'World class infrastructure'],
            ['icon' => 'fa-briefcase', 'text' => '100% placement assurance'],
            ['icon' => 'fa-tree', 'text' => '23 acres of sprawling & wifi campus'],
            ['icon' => 'fa-trophy', 'text' => 'Top awarded college in Arts, Science & Commerce'],
            ['icon' => 'fa-hand-holding-dollar', 'text' => 'Scholarship schemes available for meritorious students'],
            ['icon' => 'fa-bed', 'text' => 'On-campus AC/Non-AC hostels facility.'],
        ];

        $glimpse = [
            '/assets/front/imgs/about-us/about-us.jpg',
            '/assets/front/imgs/about-us/about-us.jpg',
            '/assets/front/imgs/about-us/about-us.jpg',
        ];

        $sidebar = [
            ['route' => 'CoursesOffered', 'label' => 'Courses offered', 'blank' => false],
            ['route' => 'FeeStructureEligibilityCriteria', 'label' => 'Fee Structure & Eligibility Criteria', 'blank' => true],
            ['route' => 'SubjectCombinations', 'label' => 'Subject Combinations', 'blank' => false],
            ['route' => 'OnlineAdmissionForm', 'label' => 'Online Admission Form', 'blank' => false],
            ['route' => 'Prospectus', 'label' => 'Prospectus', 'blank' => true],
            ['route' => 'PolicyOfReservationByGovt', 'label' => 'Policy of reservation by Govt', 'blank' => true],
            ['route' => 'FeeRefundPolicy', 'label' => 'Fee Refund Policy', 'blank' => true],
        ];
    @endphp

    <main class="vm-page admission-page">

        {{-- Hero: same as the other pages, form on the right --}}
        <section class="vm-hero">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6">
                        <nav aria-label="breadcrumb">
                            <ol class="vm-crumb">
                                <li><a href="/">Home</a></li>
                                <li><a href="/admission">Admission</a></li>
                                <li aria-current="page">Online Admission Form</li>
                            </ol>
                        </nav>
                        <h1>Registration Open 2026-27</h1>
                        <p>Fill out the form and we will get back to you shortly.</p>
                        <ul class="vm-badges">
                            <li><span>Approved by</span><strong>UGC</strong></li>
                            <li><span>Affiliated to</span><strong>MDU (Rohtak)</strong></li>
                            <li><span>Accredited with</span><strong>Grade 'A' by NAAC</strong></li>
                        </ul>
                        <a class="ad-call" href="tel:+919250008494">
                            <i class="fa-solid fa-phone-volume" aria-hidden="true"></i> +91-925-000-8494
                        </a>
                    </div>

                    <div class="col-lg-6">
                        <form class="ad-form" id="admissionForm" method="POST"
                            action="{{ route('AdmissionEnquirySubmit') }}" novalidate>
                            @csrf
                            <h2>Apply Now</h2>

                            @if (session('success'))
                                <div class="ad-alert" role="status">{{ session('success') }}</div>
                            @endif

                            <div class="ad-field">
                                <label for="adName">Name*</label>
                                <input type="text" id="adName" name="name" value="{{ old('name') }}" required>
                                @error('name') <small>{{ $message }}</small> @enderror
                            </div>
                            <div class="ad-field">
                                <label for="adEmail">E-mail*</label>
                                <input type="email" id="adEmail" name="email" value="{{ old('email') }}" required>
                                @error('email') <small>{{ $message }}</small> @enderror
                            </div>
                            <div class="ad-field">
                                <label for="adPhone">Phone*</label>
                                <input type="tel" id="adPhone" name="phone" value="{{ old('phone') }}" required>
                                @error('phone') <small>{{ $message }}</small> @enderror
                            </div>
                            <div class="ad-field">
                                <label for="adCity">City*</label>
                                <input type="text" id="adCity" name="city" value="{{ old('city') }}" required>
                                @error('city') <small>{{ $message }}</small> @enderror
                            </div>
                            <div class="ad-field">
                                <label for="adCourse">Interested Course*</label>
                                <select id="adCourse" name="course" required>
                                    <option value="">Select Interested Course</option>
                                    @foreach ($courses as $c)
                                        <option value="{{ $c['title'] }}" @selected(old('course') === $c['title'])>
                                            {{ $c['title'] }}</option>
                                    @endforeach
                                </select>
                                @error('course') <small>{{ $message }}</small> @enderror
                            </div>

                            <div class="ad-form__foot">
                                <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
                                <button type="submit" class="vm-btn">
                                    Submit Now <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                                </button>
                            </div>
                            @error('g-recaptcha-response') <small class="ad-error">{{ $message }}</small> @enderror
                        </form>
                    </div>
                </div>
            </div>
        </section>

        {{-- Who we are --}}
        <section class="ad-about">
            <div class="container">
                <div class="vm-head">
                    <span class="vm-eyebrow">Who We Are</span>
                    <h2>A high achieving multicultural community for learning</h2>
                    <p><strong>DPG Degree College</strong> is a leading institution for higher education imparting a
                        comprehensive professional learning established in the year 2015. The institute offers robust
                        learning atmosphere to its pupils to acquire and showcase finesse to achieve their professional
                        goals and hence is considered to be one of the premier private degree colleges in Gurgaon. The
                        vocational and professional under-graduate courses are devoted to the propagation of an overall
                        personality development and educational excellence in the technical sector. Apart from creating a
                        suitable space; we inspires and propagates the acquisition of knowledge by fueling the brain
                        storming in students and foster their imminent skills by encompassing the extra-curricular
                        activities.</p>
                </div>

                <ul class="ad-awards">
                    @foreach ($awards as $a)
                        <li class="ad-award">
                            <span class="ico"><i class="fa-solid {{ $a['icon'] }}" aria-hidden="true"></i></span>
                            <h3>{{ $a['title'] }}</h3>
                            <p>{{ $a['text'] }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- Courses --}}
        <section class="ad-courses">
            <div class="container">
                <div class="vm-head">
                    <span class="vm-eyebrow">Our Specialization</span>
                    <h2>Courses Offered</h2>
                </div>

                <ul class="ad-courses__grid">
                    @foreach ($courses as $c)
                        <li>
                            <a class="ad-course" href="{{ route('CoursesOffered') }}">
                                <div class="ad-course__img">
                                    <img src="/assets/front/imgs/courses/{{ $c['img'] }}.jpg"
                                        alt="{{ $c['title'] }} at DPG Degree College" loading="lazy"
                                        onerror="this.onerror=null;this.src='/assets/front/imgs/about-us/about-us.jpg'">
                                </div>
                                <div class="ad-course__body">
                                    <h3>{{ $c['title'] }}</h3>
                                    <span>Click Here <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                                </div>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- Advantages + sidebar links --}}
        <section class="ad-advantage">
            <div class="container">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-7">
                        <span class="vm-eyebrow">Why Choose Us</span>
                        <h2 class="ad-advantage__title">Advantage @ <em>DPG Degree College</em></h2>
                        <ul class="ad-advantage__list">
                            @foreach ($advantages as $a)
                                <li>
                                    <span class="ico"><i class="fa-solid {{ $a['icon'] }}" aria-hidden="true"></i></span>
                                    <span>{{ $a['text'] }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="col-lg-5">
                        <aside class="co-side">
                            <h2 class="co-side__title">Admission</h2>
                            <ul class="co-side__list">
                                @foreach ($sidebar as $item)
                                    <li>
                                        <a href="{{ route($item['route']) }}"
                                            @if ($item['blank']) target="_blank" rel="noopener" @endif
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

        {{-- Contact + glimpse --}}
        <section class="ad-contact">
            <div class="container">
                <div class="ad-contact__card">
                    <div class="row g-5">
                        <div class="col-lg-6">
                            <h2>Quick Contact Information</h2>
                            <ul class="ad-contact__list">
                                <li>
                                    <span class="ico"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span>
                                    <address>D.P.G. Degree College<br>70A, Delhi-Jaipur Expy, Block A, Sector
                                        34, Gurugram, Haryana 122001</address>
                                </li>
                                <li>
                                    <span class="ico"><i class="fa-solid fa-phone" aria-hidden="true"></i></span>
                                    <a href="tel:+919250008494">+91-925-000-8494</a>
                                </li>
                                <li>
                                    <span class="ico"><i class="fa-solid fa-envelope" aria-hidden="true"></i></span>
                                    <a href="mailto:dpgdegreecollege@gmail.com">dpgdegreecollege@gmail.com</a>
                                </li>
                            </ul>
                        </div>

                        <div class="col-lg-6">
                            <h2>See a Glimpse of Our College Life</h2>
                            <div id="adGlimpse" class="carousel slide ad-glimpse" data-bs-ride="carousel">
                                <div class="carousel-inner">
                                    @foreach ($glimpse as $img)
                                        <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                            <img src="{{ $img }}" alt="DPG Degree College campus life"
                                                loading="lazy">
                                        </div>
                                    @endforeach
                                </div>
                                <button class="carousel-control-prev" type="button" data-bs-target="#adGlimpse"
                                    data-bs-slide="prev" aria-label="Previous">
                                    <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#adGlimpse"
                                    data-bs-slide="next" aria-label="Next">
                                    <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endsection