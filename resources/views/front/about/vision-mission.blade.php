@extends('templates.front.main')
@section('metainfo')
<title>Vision & Mission | DPG Degree College</title>
<meta name="description" content="Vision and Mission of DPG Degree College, Gurugram – academic excellence, value-based and outcome-based holistic education for all.">
@endsection
@section('customcss')
<link rel="stylesheet" href="/assets/front/css/vision-mission.css">
@endsection

@section('body')
@php
    $mission = [
        ['icon' => 'fa-universal-access', 'title' => 'Inclusive education', 'text' => 'To provide inclusive and value-based quality education by making it accessible to all sections of the society.'],
        ['icon' => 'fa-graduation-cap', 'title' => 'Outcome-based learning', 'text' => 'To impart outcome-based holistic education through multi-disciplinary learning.'],
        ['icon' => 'fa-brain', 'title' => 'Healthy and strong minds', 'text' => 'To nurture an environment that promotes healthy and strong minds by synergizing the benefits of curricular, co-curricular and extra-curricular activities.'],
        ['icon' => 'fa-earth-asia', 'title' => 'Responsible citizens', 'text' => 'To inculcate human values and enable students to be responsible citizens at national and global levels.'],
    ];

    $values = [
        ['fa-award', 'Academic Excellence', 'High standards in teaching, learning and research.'],
        ['fa-hand-holding-heart', 'Human Values', 'Respect, integrity and care in everything we do.'],
        ['fa-people-group', 'Inclusiveness', 'Quality education open to every section of society.'],
        ['fa-seedling', 'Better Society', 'A holistic concern for life, environment and community.'],
    ];
@endphp

<main class="vm-page">

    {{-- HERO --}}
    <section class="vm-hero">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5">
                    <nav aria-label="breadcrumb">
                        <ol class="vm-crumb">
                            <li><a href="/">Home</a></li>
                            <li><a href="/about-us">About Us</a></li>
                            <li aria-current="page">Vision & Mission</li>
                        </ol>
                    </nav>
                    <h1>Vision & Mission</h1>
                    <p>What we aim to be, and the work we do every day to get there.</p>
                    <ul class="vm-badges">
                        <li><span>Approved by</span><strong>UGC</strong></li>
                        <li><span>Affiliated to</span><strong>MDU (Rohtak)</strong></li>
                        <li><span>Accredited with</span><strong>Grade 'A' by NAAC</strong></li>
                    </ul>
                </div>
                <div class="col-lg-7">
                    <div class="vm-hero-img">
                        <img src="/assets/front/imgs/about-us/about-us.jpg" alt="DPG Degree College students" loading="lazy">
                        <div class="vm-cap">
                            <strong>20+ Years</strong>
                            <span>Of quality education in Gurugram</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- VISION --}}
    <section class="vm-vision">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="vm-photo">
                        <img src="/assets/front/imgs/about-us/22.webp" alt="Student working on a futuristic project" loading="lazy">
                    </div>
                </div>
                <div class="col-lg-6">
                    <span class="vm-eyebrow">Our Vision</span>
                    <h2>Where we want to be</h2>
                    <blockquote class="vm-quote">
                        <i class="fa-solid fa-quote-left" aria-hidden="true"></i>
                        <p>To be an Institution of academic excellence with total commitment to quality education, research and improvement in human values with a holistic concern for better life, environment and society.</p>
                    </blockquote>
                </div>
            </div>
        </div>
    </section>

    {{-- MISSION --}}
    <section class="vm-mission">
        <div class="container">
            <div class="vm-head">
                <span class="vm-eyebrow">Our Mission</span>
                <h2>How we get there</h2>
                <p>Four commitments that guide our teaching, campus life and student support.</p>
            </div>
            <div class="row g-5 align-items-center">
                <div class="col-lg-6 order-lg-2">
                    <div class="vm-photo">
                        <img src="/assets/front/imgs/about-us/21.webp" alt="Student with a building model" loading="lazy">
                    </div>
                </div>
                <div class="col-lg-6 order-lg-1">
                    <ul class="vm-mission-list">
                        @foreach ($mission as $m)
                            <li>
                                <span class="ico"><i class="fa-solid {{ $m['icon'] }}"></i></span>
                                <div>
                                    <h3>{{ $m['title'] }}</h3>
                                    <p>{{ $m['text'] }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- VALUES --}}
    <section class="vm-values">
        <div class="container">
            <div class="vm-head light">
                <span class="vm-eyebrow">Core Values</span>
                <h2>What we stand for</h2>
                <p>The values behind our vision and mission.</p>
            </div>
            <div class="row g-4">
                @foreach ($values as $v)
                    <div class="col-sm-6 col-lg-3">
                        <div class="vm-value">
                            <i class="fa-solid {{ $v[0] }}"></i>
                            <h3>{{ $v[1] }}</h3>
                            <p>{{ $v[2] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

</main>
@endsection