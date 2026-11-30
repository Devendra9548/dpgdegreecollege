@extends('templates.front.main')
@section('metainfo')
    <title>Affiliated University | DPG Degree College</title>
    <meta name="description"
        content="DPG Degree College, Gurugram is affiliated with Maharshi Dayanand University (MDU), Rohtak – a NAAC 'A+' grade teaching-cum-affiliating university established in 1976.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/chairman-message.css">
    <link rel="stylesheet" href="/assets/front/css/affiliated-university.css">
@endsection

@section('body')
    @php
        $logo = '/assets/front/imgs/mdu-logo.jpg';
        $hasLogo = file_exists(public_path($logo));

        $paragraphs = [
            'DPG Degree College is affiliated with Maharshi Dayanand University (MDU), Rohtak. It was established in 1976 as a residential University with the objective of promoting inter-disciplinary higher education and research with special emphasis on studies of environmental, ecological and life sciences. It is making rapid progress to emerge as a leading educational institution of the nation. Now it is a teaching-cum-affiliating university with a formidable track record in academics, research, literacy and cultural activities, and sports.',
            'The overall progress made by the University in all fields resulted in the University receiving the ‘A+’ grade from NAAC in March 2019. The University, with its large campus, provides excellent infrastructural facilities and necessary student support services, benefiting the students.',
        ];

        $facts = [
            ['icon' => 'fa-calendar-days', 'title' => 'Established 1976', 'text' => 'Set up as a residential University at Rohtak, Haryana.'],
            ['icon' => 'fa-award', 'title' => 'NAAC ‘A+’ Grade', 'text' => 'Accredited with ‘A+’ grade by NAAC in March 2019.'],
            ['icon' => 'fa-building-columns', 'title' => 'Teaching-cum-Affiliating', 'text' => 'A university with a strong record in academics, research and sports.'],
            ['icon' => 'fa-seedling', 'title' => 'Research focus', 'text' => 'Special emphasis on environmental, ecological and life sciences.'],
        ];

        $more = [
            ['href' => '/about-us/organogram', 'title' => 'Organogram', 'by' => 'Organisational structure'],
            ['href' => '/about-us/naac', 'title' => 'NAAC & 2F', 'by' => 'Accreditation & recognition'],
            ['href' => '/about-us/annual-report', 'title' => 'Annual Report', 'by' => 'Financial statements'],
        ];
    @endphp

    <main class="vm-page chairman-page au-page">

        {{-- Hero: same as the other About Us pages --}}
        <section class="vm-hero">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-5">
                        <nav aria-label="breadcrumb">
                            <ol class="vm-crumb">
                                <li><a href="/">Home</a></li>
                                <li><a href="/about-us">About Us</a></li>
                                <li aria-current="page">Affiliated University</li>
                            </ol>
                        </nav>
                        <h1>Affiliated University</h1>
                        <p>DPG Degree College is affiliated with Maharshi Dayanand University, Rohtak.</p>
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

        {{-- About the university --}}
        <section class="cm-letter">
            <div class="container">
                <div class="cm-letter__grid">

                    <aside class="cm-aside">
                        <figure class="cm-portrait au-logo">
                            @if ($hasLogo)
                                <img src="{{ $logo }}" alt="Maharshi Dayanand University, Rohtak logo">
                            @else
                                <div class="cm-portrait__fallback" aria-hidden="true">MDU</div>
                            @endif
                        </figure>
                        <div class="cm-plate">
                            <h2>Maharshi Dayanand University</h2>
                            <span class="cm-plate__role">Rohtak, Haryana</span>
                            <span class="cm-plate__org">NAAC ‘A+’ Grade University</span>
                        </div>
                    </aside>

                    <article class="cm-message">
                        <h2 class="cm-title">Maharshi Dayanand University, Rohtak</h2>

                        <blockquote class="cm-pull">
                            <p>A teaching-cum-affiliating university with a formidable track record in academics,
                                research, literacy and cultural activities, and sports.</p>
                        </blockquote>

                        <div class="cm-body">
                            @foreach ($paragraphs as $p)
                                <p>{{ $p }}</p>
                            @endforeach
                        </div>

                        <div class="au-link">
                            <span>MDU Website Link</span>
                            <a class="vm-btn" href="https://mdu.ac.in/" target="_blank" rel="noopener">
                                Visit mdu.ac.in <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                            </a>
                        </div>
                    </article>

                </div>
            </div>
        </section>

        {{-- Key facts --}}
        <section class="cm-focus">
            <div class="container">
                <div class="cm-focus__head">
                    <h2>About MDU at a glance</h2>
                    <p>Key highlights of our affiliating university.</p>
                </div>
                <ul class="cm-focus__list">
                    @foreach ($facts as $f)
                        <li class="cm-focus-item">
                            <i class="fa-solid {{ $f['icon'] }}" aria-hidden="true"></i>
                            <h3>{{ $f['title'] }}</h3>
                            <p>{{ $f['text'] }}</p>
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