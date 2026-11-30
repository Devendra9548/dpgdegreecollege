@extends('templates.front.main')
@section('metainfo')
<title>About Us | DPG Degree College</title>
<meta name="description" content="DPG Degree College, Gurugram – UGC approved, affiliated to MDU Rohtak and accredited with Grade 'A' by NAAC. Know our campus, courses, recruiters and student experiences.">
@endsection
@section('customcss')
<link rel="stylesheet" href="/assets/front/css/about.css">
@endsection

@section('body')
@php
    $stats = [
        ['20+', 'Years of Existence'],
        ['200+', 'Faculty'],
        ['15000+', 'Alumni'],
        ['50+', 'Placement Partners'],
    ];

    $campus = [
        ['icon' => 'fa-building-columns', 'title' => 'Campus, Infrastructure and Student Life', 'text' => 'Spread across an expansive, green, and environmentally conscious campus in Gurugram, D.P.G. Degree College provides a conducive and technology-enabled academic environment. Its Wi-Fi-enabled campus is designed to facilitate effective teaching, meaningful learning, research, innovation, and the holistic development of students.'],
        ['icon' => 'fa-people-roof', 'title' => 'Smart Classrooms', 'text' => 'Spacious, well-equipped classrooms featuring internet and intranet connectivity, complemented by contemporary audio-visual teaching aids to facilitate interactive and technology-integrated learning experiences.'],
        ['icon' => 'fa-basketball', 'title' => 'Laboratories and Knowledge Resources', 'text' => 'Well-developed Science, Computer, Arts, and Innovation laboratories, alongside a digital Learning Resource Centre comprising a comprehensive library. The institution also houses dedicated seminar halls and auditoriums to facilitate academic deliberations, intellectual exchange, conferences, and institutional activities.'],
        ['icon' => 'fa-building-columns', 'title' => 'Sports and Fitness Facilities', 'text' => 'Dedicated sports courts and playgrounds for cricket, football, volleyball, and badminton, complemented by a modern gymnasium and facilities for indoor games. Additional sporting infrastructure, including athletic tracks and a swimming pool, is forthcoming.'],
        ['icon' => 'fa-people-roof', 'title' => 'Clubs, Societies and Community Engagement', 'text' => 'A vibrant range of cultural clubs and student-led activities, active National Service Scheme (NSS) initiatives, and dedicated career guidance and placement support services that encourage extracurricular participation, social responsibility, leadership, and professional preparedness.'],
        ['icon' => 'fa-basketball', 'title' => 'Comprehensive Campus Amenities', 'text' => 'Separate residential hostels for boys and girls, staff residential facilities,  food courts, transportation facilities, a medical room, and barrier-free campus accessibility, collectively ensuring a comfortable, inclusive, and supportive institutional environment'],
    ];

    $courses = [
        'Engineering & Technology' => ['B.Tech (Computer Science)', 'B.Tech (Mechanical)', 'B.Tech (Civil)', 'B.Tech (Electronics & Comm.)', 'B.Tech (Electrical)', 'Diploma in Engineering', 'M.Tech (Computer Science)', 'M.Tech (Mechanical)'],
        'Computer Science' => ['BCA', 'MCA', 'B.Sc (Computer Science)', 'B.Sc (IT)', 'M.Sc (Computer Science)', 'PGDCA', 'Diploma in Web Designing', 'Certificate in Data Science'],
        'Humanities' => ['B.A (Hons.) English', 'B.A (Hons.) Hindi', 'B.A (Hons.) Political Science', 'B.A (Hons.) History', 'B.A (Hons.) Economics', 'B.A (Hons.) Psychology', 'M.A English', 'M.A Political Science'],
        'Management & Commerce' => ['B.Com (General)', 'B.Com (Hons.)', 'BBA', 'BBA (Finance)', 'M.Com', 'MBA (Marketing)', 'MBA (HR)', 'MBA (Finance)'],
        'Basic & Applied Sciences' => ['B.Sc (Medical)', 'B.Sc (Non Medical)', 'B.Sc Hons. (Physics)', 'B.Sc Hons. (Chemistry)', 'B.Sc Hons. (Maths)', 'M.Sc Botany', 'M.Sc Zoology', 'M.Sc Physics', 'M.Sc Maths', 'M.Sc Chemistry', 'M.Sc Bio-Chemistry'],
        'Journalism & Mass Communication' => ['BJMC', 'MJMC', 'B.A (Journalism)', 'PG Diploma in Digital Media', 'Diploma in Radio & TV', 'Certificate in Video Editing', 'Certificate in Content Writing', 'Certificate in Photography'],
        'Library Science' => ['B.Lib.I.Sc', 'M.Lib.I.Sc', 'Diploma in Library Automation', 'Certificate in Library Science', 'PG Diploma in Information Science', 'Certificate in Digital Archiving'],
    ];

    $recruiters = ['convergys', 'bajaj-capital', 'micromax', 'toyota', 'cognizant', 'icici-bank', 'niit', 'karbon', 'religare', 'deloitte', 'flipkart', 'tata'];

    $advantages = [
        'NAAC Grade ‘A’ Accredited Academic Excellence',
'NEP 2020 Multidisciplinary Curriculum',
'Prime Location in Gurugram’s Corporate Corridor',
'Dedicated Training & Placement Support',
'Expansive 23-Acre Wi-Fi-Enabled Campus',
'Industry-Aligned Value-Added & Certification Courses',
'Experienced & Approachable Faculty',
'Modern Laboratories & Smart Classrooms',
'Rich Central Library & 24/7 E-Library Access',
'Strong Research & Innovation Ecosystem',
'Merit Scholarships & Financial Aid Facilitation',
'Comprehensive UG, PG, Integrated & Open Learning Options',
'Safe On-Campus Hostels & Reliable Transport',
'Vibrant Campus Life, Sports & Social Leadership',
'Student-First Governance & Safe Campus Policies'
    ];

    $testimonials = [
        ['name' => 'Priya Kataria', 'course' => 'B.A 1st Year', 'img' => '1.jpg', 'text' => 'The thing that I fancy most about the college is its serene and tranquil environment. The campus is very captivating and well equipped. The faculty is very approachable. My overall experience has been delightful.'],
        ['name' => 'Gavia', 'course' => 'B.Sc 2nd Year', 'img' => '2.jpg', 'text' => 'I got admission in one of the best colleges in Gurugram. The teachers\' methods make us love their subjects. Infrastructure is beyond perfection and offers an amazing view of the Aravali hills.'],
        ['name' => 'Rahul', 'course' => 'B.Com 2nd Year', 'img' => '3.jpg', 'text' => 'I am pursuing my B.Com from DPG Degree College. I received a scholarship of Rs 5,000 in the college. I thank the college and especially the B.Com faculty for helping me brush up my skills.'],
    ];
@endphp

<main class="banner-page about-page">
    <x-mainbanner 
       pagename="About Us" 
       pagedesc="A premier institution in Gurugram, shaping skilled and confident graduates for over two decades." 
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

    <section class="ab-who">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="ab-who-img">
                        <img src="/assets/front/imgs/about-us/15.jpg" alt="Students of DPG Degree College" loading="lazy">
                        <div class="ab-who-tag">Since 20+ years<br><strong>NAAC 'A'</strong></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <span class="ab-eyebrow">Empowering Minds. Shaping Futures.</span>
                    <h2>About D.P.G. Degree College</h2>
                    <p>Welcome to D.P.G. Degree College, Gurugram—a prestigious NAAC Grade ‘A’ accredited institution affiliated with Maharshi Dayanand University (MDU), Rohtak, recognised under Section 2(f) of the UGC Act, approved by AICTE and NCTE (for teacher education), and aligned with the vision and objectives of the National Education Policy (NEP) 2020.</p>
                    <p>located in Sector 34, along the Delhi–Jaipur Expressway, and functioning under the aegis of the CPSM Trust, the institution offers a dynamic academic environment supported by experienced faculty, contemporary infrastructure, and a vibrant learning community. We are committed to nurturing responsible, ethical, competent, and industry-ready individuals equipped to meet the evolving demands of society and the professional world.</p>
                    <p>Whether pursuing undergraduate programmes, postgraduate specialisations, the Integrated Teacher Education Programme (ITEP), or doctoral research (Ph.D.), students become part of an academic ecosystem that transcends conventional classroom instruction. Our educational approach integrates academic excellence with intellectual exploration, experiential learning, practical skill development, and comprehensive career guidance, enabling students to acquire competencies and perspectives that extend far beyond their formal education.</p>
                    <a href="/admission" class="ab-btn">Apply Now</a>
                </div>
            </div>
        </div>
    </section>

    {{-- STATS --}}
    <section class="ab-stats">
        <div class="container">
            <div class="row g-4 text-center">
                @foreach ($stats as $s)
                    <div class="col-6 col-md-3">
                        <div class="ab-stat">
                            <strong>{{ $s[0] }}</strong>
                            <span>{{ $s[1] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CAMPUS --}}
    <section class="ab-campus">
        <div class="container">
            <div class="ab-head">
                <span class="ab-eyebrow">Campus</span>
                <h2>Our College Campus</h2>
                <p>23 acres of green, Wi-Fi enabled campus with the Aravali hills in view.</p>
            </div>
            <div class="row g-5 align-items-center">
                <div class="col-lg-6 order-lg-2">
                    <div class="ab-campus-img mb-3">
                        <img src="/assets/front/imgs/about-us/19.jpg" alt="DPG Degree College campus building" loading="lazy">
                    </div>
                    <div class="ab-campus-img">
                        <img src="/assets/front/imgs/about-us/19.jpg" alt="DPG Degree College campus building" loading="lazy">
                    </div>
                </div>
                <div class="col-lg-6 order-lg-1">
                    <ul class="ab-campus-list">
                        @foreach ($campus as $c)
                            <li>
                                <span class="ico"><i class="fa-solid {{ $c['icon'] }}"></i></span>
                                <div>
                                    <h3>{{ $c['title'] }}</h3>
                                    <p>{{ $c['text'] }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- COURSES --}}
    <section class="ab-courses">
        <div class="container">
            <div class="ab-head light">
                <span class="ab-eyebrow">Academics</span>
                <h2>Courses We Offer</h2>
                <p>Choose a department to see the programmes available.</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="nav flex-column ab-dept" role="tablist">
                        @foreach (array_keys($courses) as $i => $dept)
                            <button class="nav-link {{ $dept === 'Basic & Applied Sciences' ? 'active' : '' }}"
                                    id="dept-tab-{{ $i }}" data-bs-toggle="pill" data-bs-target="#dept-{{ $i }}"
                                    type="button" role="tab" aria-controls="dept-{{ $i }}">
                                Department of {{ $dept }}
                            </button>
                        @endforeach
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="tab-content ab-programs">
                        @foreach ($courses as $dept => $list)
                            <div class="tab-pane fade {{ $dept === 'Basic & Applied Sciences' ? 'show active' : '' }}"
                                 id="dept-{{ $loop->index }}" role="tabpanel" aria-labelledby="dept-tab-{{ $loop->index }}">
                                <ul class="row g-3">
                                        @foreach ($list as $course)
                                            <li class="col-sm-6"><a href="/admission">{{ $course }}</a></li>
                                        @endforeach
                                    </ul>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- RECRUITERS --}}
    <section class="ab-recruiters">
        <div class="container">
            <div class="ab-head">
                <span class="ab-eyebrow">Placements</span>
                <h2>Our Recruiters</h2>
                <p>50+ placement partners hire from our campus every year.</p>
            </div>
            <ul class="row g-3 row-cols-2 row-cols-md-4">
                @foreach ($recruiters as $key => $r)
                    <li class="col">
                        <div class="ab-logo">
                            <img src="/assets/front/imgs/recruiters/{{$key}}.jpeg" alt="{{ ucwords(str_replace('-', ' ', $r)) }}" loading="lazy">
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ADVANTAGE --}}
    <section class="ab-advantage">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <span class="ab-eyebrow on-dark">Why DPG Degree College?</span>
                    <h2>Why are we the Best Choice for Higher Education?</h2>
                    <!-- <p class="ab-adv-intro">Everything a student needs to learn, grow and get placed, in one campus.</p> -->
                    <ul class="ab-adv-list">
                        @foreach ($advantages as $a)
                            <li><i class="fa-solid fa-circle-check"></i>{{ $a }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="col-lg-5 text-center">
                    <img class="ab-adv-img" src="/assets/front/imgs/about-us/20.webp" alt="DPG students with prospectus" loading="lazy">
                </div>
            </div>
        </div>
    </section>

    {{-- TESTIMONIALS --}}
    <section class="ab-testi">
        <div class="container">
            <div class="ab-head">
                <span class="ab-eyebrow">Student Voices</span>
                <h2>Student Testimonials</h2>
                <p>What our students say about life at DPG.</p>
            </div>
            <div class="row g-4">
                @foreach ($testimonials as $t)
                    <div class="col-md-6 col-lg-4">
                        <figure class="ab-card">
                            <blockquote>{{ $t['text'] }}</blockquote>
                            <figcaption>
                                <img src="/assets/front/imgs/testimonials/{{ $t['img'] }}" alt="{{ $t['name'] }}" loading="lazy">
                                <div>
                                    <strong>{{ $t['name'] }}</strong>
                                    <span>{{ $t['course'] }}</span>
                                </div>
                            </figcaption>
                        </figure>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

</main>
@endsection