@extends('templates.front.main')
@section('metainfo')
    <title>Principal's Message | DPG Degree College</title>
    <meta name="description"
        content="Read the Principal's message at DPG Degree College, Gurugram – on learning, discipline, individual attention to every student and partnership with parents.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    {{-- Same stylesheet as the Chairman's Message page --}}
    <link rel="stylesheet" href="/assets/front/css/chairman-message.css">
@endsection

@section('body')
    @php
        $photo = '/assets/front/imgs/ourteams/DR-S-S-BOKEN.jpeg';
        $hasPhoto = file_exists(public_path($photo));

        $paragraphs = [
            'We are pleased that you have taken the time to visit the DPG Degree website. Our hope is that you find our website to be user-friendly, and after your visit, you will have a good idea of all we have to offer.',
            'As we step into this new academic year, filled with hope and dreams of scaling new heights, I wish to reiterate the importance of few things that we have to keep in mind.',
            'DPG Degree College is a place for students from diverse backgrounds to grow educationally, get involved, and have a meaningful college experience. In every way that schools are measured, whether it is academically, in the fine and performing arts, or athletically, DPG Excels.',
            'Students should always think and review – discover the cause and effect of every event, in which they are involved. Do not surrender or become a slave to youthful fancies and indulgences. Be steady in your studies. Learn to enjoy hard work – particularly your studies. Think wisely, think systematically. Always prepare yourself for next day’s lesson. Be very serious and attentive in class.',
            'Our curriculum, course offerings, co- and extra-curricular offerings are second to none. We strive to create an environment where each and every student is given the attention necessary to achieve his/her individual success.',
            'All of this is made possible by strong partnerships that are developed with our parents. I hope that our website will assist in the endeavor. As always, if you have questions or concerns, please do not hesitate to contact us.',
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
                                <li aria-current="page">Principal's Message</li>
                            </ol>
                        </nav>
                        <h1>Principal's Message</h1>
                        <p>A word from the Principal on learning, discipline and the student experience at DPG Degree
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
                                <img src="/assets/front/imgs/ourteams/DR-S-S-BOKEN.jpeg" alt="Dr. S.S. Boken, Principal of DPG Degree College">
                       
                        </figure>
                        <div class="cm-plate">
                            <h2>Dr. S.S. Boken</h2>
                            <span class="cm-plate__role">Principal</span>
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
                                <strong>Dr. S.S. Boken</strong>
                                <span>Principal, DPG Degree College</span>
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
                    <h2>What the Principal stresses</h2>
                    <p>The key points from the Principal's message.</p>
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