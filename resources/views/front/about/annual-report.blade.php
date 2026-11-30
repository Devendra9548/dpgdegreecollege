@extends('templates.front.main')
@section('metainfo')
    <title>Annual Report | DPG Degree College</title>
    <meta name="description"
        content="Download the Annual Reports of DPG Degree College, Gurugram – yearly academic, research, co-curricular and financial highlights in PDF format.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/chairman-message.css">
    <link rel="stylesheet" href="/assets/front/css/annual.css">
@endsection

@section('body')
    @php
        // Naya report aane par sirf is list me sabse upar ek line add karein (latest first).
        // 'file' ka path apni PDF ke hisaab se badlein.
        $reports = [
            [
                'year' => '2023-2024',
                'title' => 'Annual Report 2023-24',
                'file' => '/assets/front/annual-reports/Annual-Report-23-24-1.pdf',
                'size' => 'PDF',
                'latest' => true,
            ],
            [
                'year' => '2022-2023',
                'title' => 'Annual Report 2022-23',
                'file' => '/assets/front/annual-reports/updated-new-annual-report-22-23.pdf',
                'size' => 'PDF',
                'latest' => false,
            ],
            [
                'year' => '2021-2022',
                'title' => 'Annual Report 2021-22',
                'file' => '/assets/front/annual-reports/annual_report_2021-22-new.pdf',
                'size' => 'PDF',
                'latest' => false,
            ],
        ];

        $more = [
            ['href' => '/about-us/organogram', 'title' => 'Organogram', 'by' => 'Organisational structure'],
            ['href' => '/about-us/naac', 'title' => 'NAAC & 2F', 'by' => 'Accreditation & recognition'],
            ['href' => '/about-us/annual-report', 'title' => 'Annual Report', 'by' => 'Financial statements'],
        ];
    @endphp

    <main class="vm-page chairman-page ar-page">

        {{-- Hero: same as the other About Us pages --}}
        <section class="vm-hero">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-5">
                        <nav aria-label="breadcrumb">
                            <ol class="vm-crumb">
                                <li><a href="/">Home</a></li>
                                <li><a href="/about-us">About Us</a></li>
                                <li aria-current="page">Annual Report</li>
                            </ol>
                        </nav>
                        <h1>Annual Report</h1>
                        <p>Yearly highlights of academics, research, co-curricular activities and achievements at DPG
                            Degree College.</p>
                        <ul class="vm-badges">
                            <li><span>Approved by</span><strong>UGC</strong></li>
                            <li><span>Affiliated to</span><strong>MDU (Rohtak)</strong></li>
                            <li><span>Accredited with</span><strong>Grade 'A' by NAAC</strong></li>
                        </ul>
                    </div>
                    <div class="col-lg-7">
                        <div class="vm-hero-img">
                            <img src="/assets/front/imgs/about-us/about-us.jpg" alt="DPG Degree College campus"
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

        {{-- Annual report list --}}
        <section class="ar-list">
            <div class="container">
                <div class="ar-list__head">
                    <h2>Download Annual Reports</h2>
                    <p>Select a year to open or download the report (PDF). Latest report is shown first.</p>
                </div>

                <ul class="ar-list__grid">
                    @foreach ($reports as $r)
                        <li class="ar-card {{ $r['latest'] ? 'is-latest' : '' }}">
                            @if ($r['latest'])
                                <span class="ar-card__tag">Latest</span>
                            @endif
                            <div class="ar-card__icon">
                                <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                            </div>
                            <h3>{{ $r['title'] }}</h3>
                            <span class="ar-card__year">Session {{ $r['year'] }}</span>
                            <div class="ar-card__actions">
                                <a class="vm-btn" href="{{ $r['file'] }}" target="_blank" rel="noopener"
                                    aria-label="View {{ $r['title'] }} (opens in new tab)">
                                    <i class="fa-solid fa-eye" aria-hidden="true"></i> View
                                </a>
                                <a class="vm-btn ar-btn-outline" href="{{ $r['file'] }}" download
                                    aria-label="Download {{ $r['title'] }}">
                                    <i class="fa-solid fa-download" aria-hidden="true"></i> Download
                                </a>
                            </div>
                            <small class="ar-card__meta">{{ $r['size'] }}</small>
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
                    <p>More documents and disclosures of the college.</p>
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