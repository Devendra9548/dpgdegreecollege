@extends('templates.front.main')
@section('metainfo')
    <title>Dean’s Message | DPG Degree College</title>
    <meta name="description"
        content="Read the Dean’s Message at DPG Degree College, Gurugram – on learning, discipline, individual attention to every student and partnership with parents.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/chairman-message.css">
@endsection

@section('body')
    @php
        $photo = '/assets/front/imgs/ourteams/dean.jpg';
        $hasPhoto = file_exists(public_path($photo));

        $paragraphs = [
            'We are delighted to welcome you on our college website. The College’s academic programs include various courses in Arts, Commerce and Science both at Undergraduate and Post Graduate level. The College also offers allied courses such as Advance Post Graduate Diploma in Computer Applications (APGDCA), Bachelor of Library and Information Science (B. Lib), Bachelor of Arts in Journalism and Mass Communication (BAJMC) and Bachelor of Tourism and Travel Management (BTTM).',
            'DPG Degree College is located in the prime location of Gurugram city. Our students and faculties are actively engaged in high quality academic programs, research and various co-curricular activities that make an instantaneous impact on the quality of education in Delhi NCR region. High academic standards and outcomes can be found in each of the academic programs offered by the college. You will find our renowned faculty to be highly focused on student success. The faculties are devoted to bringing real life experiences into the classroom to enhance the learning outcomes of the students.',
            'We are very proud of our Students. All of our students have found success across the country in various fields. We invite you to take a closer look at the academic programs, detailed on this website. Each program site has the admission requirements and eligibility criteria.',
            'Best Wishes in Your Academic Career with us.',
            ];

        $focus = [
            [
                'icon' => 'fa-user-graduate',
                'title' => 'Every student counts',
                'text' => 'Each student gets the attention needed to achieve individual success.',
            ],
            [
                'icon' => 'fa-book-open',
                'title' => 'Steady study',
                'text' => 'Hard work, daily preparation and full attention in class.',
            ],
            [
                'icon' => 'fa-lightbulb',
                'title' => 'Think systematically',
                'text' => 'Think wisely and understand the cause and effect of every event.',
            ],
            [
                'icon' => 'fa-handshake',
                'title' => 'Partnership with parents',
                'text' => 'Strong partnerships with parents make all of this possible.',
            ],
        ];

        $more = [
            ['href' => '/about-us/chairmans-message', 'title' => "Chairman's Message", 'by' => 'Rajender Gahlot'],
            ['href' => '/about-us/principals-message', 'title' => "Principal's Message", 'by' => 'Dr. S.S Boken'],
            ['href' => '/about-us/registrars-message', 'title' => "Registrar's Message", 'by' => 'Ashok Gogia'],
        ];
    @endphp

    <main class="vm-page chairman-page">

        {{-- Hero: same as the other About Us pages --}}
        <section class="vm-hero">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-5">
                        <nav aria-label="breadcrumb">
                            <ol class="vm-crumb">
                                <li><a href="/">Home</a></li>
                                <li><a href="/about-us">About Us</a></li>
                                <li aria-current="page">Dean’s Message</li>
                            </ol>
                        </nav>
                        <h1>Dean’s Message</h1>
                        <p>A word from the Dean Academics on learning, discipline and the student experience at DPG Degree
                            College.</p>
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

        {{-- The message --}}
        <section class="cm-letter">
            <div class="container">
                <div class="cm-letter__grid">

                    <aside class="cm-aside">
                        <figure class="cm-portrait">
                                <img src="/assets/front/imgs/ourteams/dean.jpg" alt="Dr. Priyanka Kumari, Dean Academics of DPG Degree College">
                           
                        </figure>
                        <div class="cm-plate">
                            <h2>Dr. Priyanka Kumari</h2>
                            <span class="cm-plate__role">Dean Academics</span>
                            <span class="cm-plate__org">DPG Degree College, Gurugram</span>
                        </div>
                    </aside>

                    <article class="cm-message">
                        <h2 class="cm-title">A place to grow, get involved and excel</h2>

                        <blockquote class="cm-pull">
                            <p>DPG Degree College is a place for students from diverse backgrounds to grow
                                educationally, get involved, and have a meaningful college experience.</p>
                        </blockquote>

                        <div class="cm-body">
                            @foreach ($paragraphs as $p)
                                <p>{{ $p }}</p>
                            @endforeach
                        </div>

                        <div class="cm-welcome">
                            <div class="cm-sign">
                                <strong>Dr. Priyanka Kumari</strong>
                                <span>Dean Academics, DPG Degree College</span>
                            </div>
                        </div>
                    </article>

                </div>
            </div>
        </section>

        {{-- Points drawn from the message --}}
        <section class="cm-focus">
            <div class="container">
                <div class="cm-focus__head">
                    <h2>What the Dean Academics stresses</h2>
                    <p>The key points from the Dean’s Message.</p>
                </div>
                <ul class="cm-focus__list">
                    @foreach ($focus as $f)
                        <li class="cm-focus-item">
                            <i class="fa-solid {{ $f['icon'] }}" aria-hidden="true"></i>
                            <h3>{{ $f['title'] }}</h3>
                            <p>{{ $f['text'] }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- Other leadership messages --}}
        <section class="cm-more">
            <div class="container">
                <div class="cm-more__head">
                    <h2>More from the leadership</h2>
                    <p>Read what the heads of the college have to say.</p>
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




	
