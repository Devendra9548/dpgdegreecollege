@extends('templates.front.main')
@section('metainfo')
    <title>Chairman's Message | DPG Degree College</title>
    <meta name="description"
        content="Read the Chairman's message at DPG Degree College, Gurugram – on innovative curriculum, research, industry partnerships and shaping students into responsible citizens.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/chairman-message.css">
@endsection

@section('body')
    @php
        $photo = '/assets/front/imgs/ourteams/chairman.jpg';
        $hasPhoto = file_exists(public_path($photo));

        $paragraphs = [
            'DPG Group of College in a short span of time has gained wide recognition for its remarkable progress and is clearly emerging as one of the premier college of the Nation. It has become a preferred destination in the field of higher education. The College offers undergraduate through innovatively designed curriculum. Our proven teaching methods and strong research orientation has ensured high levels of academic achievements. We are constantly striving for excellence by promoting free thinking and going beyond conventional methods of teaching.',
            'Our aim is to produce graduates and professionals with a sense of confidence and conviction. We tap the young talent and cast them in an appropriate mould through intensive learning programmes. While interacting with the young mind, we lay emphasis on the rigorous education, training and skill development in an inter-disciplinary context. We have well qualified and experienced faculty to act as mentors to our students.',
            'The research and outreach initiatives taken by the teaching fraternity continue to be relevant in the academic world. The publication of research papers in the leading profession journals having high impact factor speak of the quality. Our academic programmes are equally complemented by strong industry partnership programmes like seminars, workshops, guest lectures, internships and placements. It serves the dual purpose of enhancing research expertise as well as producing professionally oriented industry ready graduates.',
            'Besides the academics, the campus offers a vibrant life and offers tremendous opportunities to students for intellectual and personal growth. Our sprawling pollution-free campus in the heart of Gurgaon is equipped with good infrastructural facilities. The College enjoys a sound reputation and is constantly working towards the goal of serving the moral and social needs of the society by imparting quality education and transforming the students into responsible citizens.',
        ];

        $focus = [
            [
                'icon' => 'fa-book-open',
                'title' => 'Innovative curriculum',
                'text' => 'Undergraduate programmes built on an innovatively designed curriculum.',
            ],
            [
                'icon' => 'fa-flask',
                'title' => 'Research orientation',
                'text' => 'Research and outreach by faculty, with papers in high impact factor journals.',
            ],
            [
                'icon' => 'fa-handshake',
                'title' => 'Industry partnerships',
                'text' => 'Seminars, workshops, guest lectures, internships and placements.',
            ],
            [
                'icon' => 'fa-tree',
                'title' => 'A campus to grow in',
                'text' => 'A sprawling, pollution-free campus in the heart of Gurgaon.',
            ],
        ];

        $more = [
            ['href' => '/about-us/principals-message', 'title' => "Principal's Message", 'by' => 'Dr. S.S. Boken'],
            ['href' => '/about-us/registrars-message', 'title' => "Registrar's Message", 'by' => 'Ashok Gogia'],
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
                                <li aria-current="page">Chairman's Message</li>
                            </ol>
                        </nav>
                        <h1>Chairman's Message</h1>
                        <p>A word from the Chairman on the vision that guides DPG Degree College.</p>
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
                                <img src="/assets/front/imgs/ourteams/chairman.jpg" alt="Rajender Gahlot, Chairman of DPG Degree College">
                        </figure>
                        <div class="cm-plate">
                            <h2>Rajender Gahlot</h2>
                            <span class="cm-plate__role">Chairman</span>
                            <span class="cm-plate__org">DPG Degree College, Gurugram</span>
                        </div>
                    </aside>

                    <article class="cm-message">
                        <h2 class="cm-title">Producing graduates with confidence and conviction</h2>

                        <blockquote class="cm-pull">
                            <p>Our aim is to produce graduates and professionals with a sense of confidence and
                                conviction.</p>
                        </blockquote>

                        <div class="cm-body">
                            @foreach ($paragraphs as $p)
                                <p>{{ $p }}</p>
                            @endforeach
                        </div>

                        <div class="cm-welcome">
                            <p class="cm-welcome__line">I extend you all my hearty welcome to this great College.</p>
                            <div class="cm-sign">
                                <strong>Rajender Gahlot</strong>
                                <span>Chairman</span>
                            </div>
                        </div>
                    </article>

                </div>
            </div>
        </section>

        {{-- Priorities drawn from the message --}}
        <section class="cm-focus">
            <div class="container">
                <div class="cm-focus__head">
                    <h2>What the College focuses on</h2>
                    <p>The priorities the Chairman highlights in his message.</p>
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