@extends('templates.front.main')
@section('metainfo')
    <title>Sponsoring Body – CPSM Trust | DPG Degree College</title>
    <meta name="description"
        content="DPG Degree College, Gurugram – premier multidisciplinary institution in Haryana & NCR, affiliated to MDU Rohtak, NAAC 'A' Grade and recognised under Section 2(f) of the UGC Act. Know about our sponsoring body, CPSM Trust.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/chairman-message.css">
    <link rel="stylesheet" href="/assets/front/css/sponsoring.css">
    <style>
    .chairman-page .cm-focus__head h2, .chairman-page .cm-focus__head p{
        color: #00346d !important;
    }
    </style>
@endsection

@section('body')
    @php
        $campus = '/assets/front/imgs/about-us/30.jpg';
        if (!file_exists(public_path($campus))) {
            $campus = '/assets/front/imgs/about-us/about-us.jpg';
        }

        $intro = [
            'Located in the heart of the National Capital Region, DPG Degree College stands as one of the premier institutions in Haryana and the NCR. The college is known for its excellence in education, driven by a strong multidisciplinary approach.',
            'DPG Degree College is affiliated with Maharshi Dayanand University (MDU), Rohtak, and has been accredited with an “A” Grade by NAAC. The institution is also recognized under Section 2(f) of the UGC Act, affirming its status as a multidisciplinary center of higher learning.',
            'With a commitment to academic excellence and holistic development, DPG continues to shape future-ready graduates across various fields.',
        ];

        $empower = [
            'At DPG Degree College, we have diligently cultivated a culture of collective responsibility, aimed at shaping a brighter future for our students. Our mission is to empower learners not just with knowledge, but with employability skills such as intelligence, discipline, etiquette, self-confidence, humility, and perseverance.',
            'Unlike institutions that focus solely on academic output, DPG emphasizes outcome-driven education, preparing students to thrive in dynamic global environments. Our commitment to excellence is reflected in a range of initiatives and features that align with the evolving frontiers of knowledge.',
        ];

        $highlights = [
            ['icon' => 'fa-globe', 'text' => 'Frequent National & International Seminars, Conferences, and Workshops, fostering global exposure.'],
            ['icon' => 'fa-language', 'text' => 'Foreign Language courses like German, French and Spanish.'],
            ['icon' => 'fa-flask', 'text' => 'State-of-the-Art Laboratories equipped with cutting-edge tools and equipment across all engineering and technical disciplines.'],
            ['icon' => 'fa-briefcase', 'text' => 'Comprehensive Employability Enhancement Programs designed to build job-ready skills.'],
            ['icon' => 'fa-mug-hot', 'text' => '24/7 Student Activity Centers featuring amenities such as Net Café, ATM, Stationery Shop, Coffee Shop, and Canteen.'],
            ['icon' => 'fa-microscope', 'text' => 'Research-Oriented Technical Education that bridges theory with practical application.'],
            ['icon' => 'fa-handshake', 'text' => 'Regular Corporate Interactions to connect students with industry leaders and career opportunities.'],
            ['icon' => 'fa-trophy', 'text' => 'Proud host of multidisciplinary competitions like inter-college quiz competition and industrial visits.'],
            ['icon' => 'fa-book-open', 'text' => 'Modern Digital Library with extensive resources and smart learning tools.'],
            ['icon' => 'fa-industry', 'text' => 'Centers of Excellence established in collaboration with industry partners for advanced learning.'],
            ['icon' => 'fa-bus', 'text' => 'Extensive Transport Network with a fleet of Deluxe buses covering all Delhi-NCR region.'],
        ];

        $more = [
            ['href' => '/about-us/organogram', 'title' => 'Organogram', 'by' => 'Organisational structure'],
            ['href' => '/about-us/naac', 'title' => 'NAAC & 2F', 'by' => 'Accreditation & recognition'],
            ['href' => '/about-us/annual-report', 'title' => 'Annual Report', 'by' => 'Financial statements'],
        ];
    @endphp

    <main class="vm-page chairman-page cp-page">

        {{-- Hero: same as the other About Us pages --}}
        <section class="vm-hero">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-5">
                        <nav aria-label="breadcrumb">
                            <ol class="vm-crumb">
                                <li><a href="/">Home</a></li>
                                <li><a href="/about-us">About Us</a></li>
                                <li aria-current="page">Sponsoring Body – CPSM Trust</li>
                            </ol>
                        </nav>
                        <h1>Sponsoring Body – CPSM Trust</h1>
                        <p>One of the premier multidisciplinary institutions in Haryana and the NCR.</p>
                        <ul class="vm-badges">
                            <li><span>Approved by</span><strong>UGC</strong></li>
                            <li><span>Affiliated to</span><strong>MDU (Rohtak)</strong></li>
                            <li><span>Accredited with</span><strong>Grade 'A' by NAAC</strong></li>
                        </ul>
                    </div>
                    <div class="col-lg-7">
                        <div class="vm-hero-img">
                            <img src="/assets/front/imgs/about-us/about-us.jpg" alt="DPG Degree College students"
                                loading="lazy">
                            <div class="vm-cap">
                                <strong>20+ Years</strong>
                                <span>Of quality education in Gurugram</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Intro + campus image --}}
        <section class="cp-intro">
            <div class="container">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-6">
                        <h2 class="cp-title">Shaping future-ready graduates</h2>
                        <div class="cm-body">
                            @foreach ($intro as $p)
                                <p>{{ $p }}</p>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <figure class="cp-campus">
                            <img src="{{ $campus }}" alt="DPG Degree College campus building and lawn" loading="lazy">
                        </figure>
                    </div>
                </div>
            </div>
        </section>

        {{-- Empowering students --}}
        <section class="cp-empower">
            <div class="container">
                <article class="cp-empower__box">
                    <h2 class="cp-title">Empowering Students for a Global Future</h2>
                    <div class="cm-body">
                        @foreach ($empower as $p)
                            <p>{{ $p }}</p>
                        @endforeach
                    </div>
                </article>
            </div>
        </section>

        {{-- Key highlights --}}
        <section class="cp-highlights">
            <div class="container">
                <div class="cm-focus__head">
                    <h2>Key Highlights</h2>
                    <p>What makes DPG Degree College a place to grow.</p>
                </div>
                <ul class="cp-highlights__grid">
                    @foreach ($highlights as $h)
                        <li class="cp-item">
                            <span class="cp-item__ico"><i class="fa-solid {{ $h['icon'] }}" aria-hidden="true"></i></span>
                            <p>{{ $h['text'] }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- Related pages --}}
        <section class="cm-more">
            <div class="container">
                <div class="cm-more__head">
                    <h2>Related Information</h2>
                    <p>More about the college and its recognitions.</p>
                </div>
                <ul class="cm-more__list">
                    @foreach ($more as $item)
                        <li>
                            <a class="cm-link" href="{{ $item['href'] }}">
                                <div>
                                    <strong>{{ $item['title'] }}</strong>
                                    <span>{{ $item['by'] }}</span>
                                </div>
                                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

    </main>
@endsection