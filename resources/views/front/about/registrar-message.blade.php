@extends('templates.front.main')
@section('metainfo')
    <title>Registrar’s Message | DPG Degree College</title>
    <meta name="description"
        content="Read the Registrar’s Message at DPG Degree College, Gurugram – on learning, discipline, individual attention to every student and partnership with parents.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/chairman-message.css">
@endsection

@section('body')
    @php
        $photo = '/assets/front/imgs/ourteams/Registrar-Message.jpg';
        $hasPhoto = file_exists(public_path($photo));

        $paragraphs = [
            'DPG Degree College, It is my proud privilege to welcome you to the DPG Degree college.',
            'Our objective is to become leader in providing world class education to under graduate courses supported by extra curricular activities for all round development of students.',
            'DPG Degree college is committed towards providing highest quality teaching education.',
            'It’s major strength of well qualified and dedicated faculty and well equipped laboratories, extra academic activities like lectures/conferences/worshops and faculty development programs are organised on regular basis.',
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
            ['href' => '/about-us/dean-message', 'title' => "Dean's Message", 'by' => 'Dr. Priyanka Kumari'],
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
                                <li aria-current="page">Registrar’s Message</li>
                            </ol>
                        </nav>
                        <h1>Registrar’s Message</h1>
                        <p>A word from the Registrar on learning, discipline and the student experience at DPG Degree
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
                                <img src="/assets/front/imgs/ourteams/Registrar-Message.jpg" alt="Ashok Gogia, Registrar of DPG Degree College">
                       
                        </figure>
                        <div class="cm-plate">
                            <h2>Ashok Gogia</h2>
                            <span class="cm-plate__role">Registrar</span>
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
                                <strong>Ashok Gogia</strong>
                                <span>Registrar, DPG Degree College</span>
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
                    <h2>What the Registrar stresses</h2>
                    <p>The key points from the Registrar’s Message.</p>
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