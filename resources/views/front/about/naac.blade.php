@extends('templates.front.main')
@section('metainfo')
    <title>NAAC & 2F | DPG Degree College</title>
    <meta name="description"
        content="Download the NAAC & 2F of DPG Degree College, Gurugram – yearly academic, research, co-curricular and financial highlights in PDF format.">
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
                'title' => 'NAAC Certificate',
                'file' => '/assets/front/NAAC/NAAC-Certificate.pdf.pdf',
                'size' => 'PDF',
                'latest' => true,
            ],
            [
                'year' => '2022-2023',
                'title' => 'Recognition of College under sec2(f) of UGC Act',
                'file' => '/assets/front/NAAC/Recognition-of-College-under-sec2f-of-UGC-Act.pdf',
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

    <main class="banner-page vm-page chairman-page ar-page">
    <x-mainbanner 
       pagename="NAAC & 2F" 
       pagedesc="Yearly highlights of academics, research, co-curricular activities and achievements at DPG Degree College."
       pointOneText="Approved by"
       pointOneHighlightText="UGC"
       pointTwoText="Affiliated to"
       pointTwoHighlightText="MDU (Rohtak)"
       pointThreeText="Accredited with"
       pointThreeHighlightText="Grade 'A' by NAAC"
       imgurl="/assets/front/imgs/about-us/about-us.jpg"
       imgpoints="20+ Years"
       imgheading="Of quality education in Gurugram"
    />

        <section class="ar-list">
            <div class="container">
                <div class="ar-list__head">
                    <h2>Download NAAC & 2Fs</h2>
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