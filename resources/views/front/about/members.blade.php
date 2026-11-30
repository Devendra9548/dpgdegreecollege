@extends('templates.front.main')
@section('metainfo')
    <title>Governing Body Members | DPG Degree College</title>
    <meta name="description"
        content="Meet the Governing Body of DPG Degree College, Gurugram – President, Vice Presidents, General Secretary, Treasurer, members, Principal, Registrar and Dean Academics.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/members.css">
    <style>
        /* ---------- Member popup (no Bootstrap JS needed) ---------- */
        button.mb-more {
            background: none;
            border: 0;
            padding: 0;
            font: inherit;
            color: inherit;
            cursor: pointer;
        }

        .mbm {
            position: fixed;
            inset: 0;
            z-index: 1080;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
            background: rgba(15, 23, 42, .6);
        }

        .mbm.is-open {
            display: flex;
        }

        .mbm-dialog {
            position: relative;
            width: 100%;
            max-width: 760px;
            max-height: calc(100vh - 32px);
            overflow-y: auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, .3);
        }

        .mbm-close {
            position: absolute;
            top: 10px;
            right: 12px;
            width: 38px;
            height: 38px;
            border: 0;
            border-radius: 50%;
            background: #f1f1f1;
            font-size: 22px;
            line-height: 1;
            cursor: pointer;
        }

        .mbm-close:hover {
            background: #e2e2e2;
        }

        .mbm-close:focus-visible {
            outline: 2px solid #0d6efd;
            outline-offset: 2px;
        }

        .mbm-body {
            display: grid;
            grid-template-columns: 220px 1fr;
            gap: 28px;
            padding: 32px;
        }

        .mbm-photo {
            width: 220px;
            height: 220px;
            border-radius: 12px;
            overflow: hidden;
            background: #e9eef5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 56px;
            font-weight: 700;
            color: #4b5b73;
        }

        .mbm-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .mbm-name {
            margin: 0 0 4px;
            font-size: 1.5rem;
        }

        .mbm-role {
            display: inline-block;
            margin-bottom: 16px;
            font-weight: 600;
            color: #555;
        }

        .mbm-text {
            margin: 0 0 18px;
            line-height: 1.7;
        }

        .mbm-facts {
            margin: 0;
            padding: 14px 0 0;
            list-style: none;
            border-top: 1px solid #e5e5e5;
        }

        .mbm-facts li {
            display: flex;
            gap: 10px;
            padding: 4px 0;
        }

        .mbm-facts strong {
            min-width: 110px;
        }

        body.mbm-lock {
            overflow: hidden;
        }

        @media (max-width: 640px) {
            .mbm-body {
                grid-template-columns: 1fr;
                padding: 56px 20px 24px;
                text-align: center;
            }

            .mbm-photo {
                margin: 0 auto;
                width: 160px;
                height: 160px;
                font-size: 44px;
            }

            .mbm-facts li {
                flex-direction: column;
                gap: 0;
                text-align: left;
            }
        }
    </style>
@endsection

@section('body')
    @php
        // Photos: put files at /public/assets/front/imgs/members/{slug}.jpg. Missing photo = initials avatar.

        // DUMMY DATA: jab tak kisi member ka apna data nahi daalte, sabko ye default dikhega.
        // Real data ke liye member ke array me 'bio', 'qualification', 'experience', 'since' me se
        // jo bhi key chahiye add kar do, wo dummy ko override kar degi.
        $dummy = [
            'bio' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore.',
            'qualification' => 'M.A., Ph.D. (Dummy)',
            'experience' => '20+ years (Dummy)',
            'since' => '2005 (Dummy)',
        ];

        $groups = [
            'Office Bearers' => [
                'text' => 'The President, Vice Presidents, General Secretary and Treasurer who lead the society.',
                'members' => [
                    [
                        'slug' => 'rajender-singh',
                        'name' => 'Sh. Rajender Singh',
                        'role' => 'President',
                        'initials' => 'RS',
                    ],
                    [
                        'slug' => 'deepak-gahlot',
                        'name' => 'Sh. Deepak Gahlot',
                        'role' => 'Vice President',
                        'initials' => 'DG',
                    ],
                    [
                        'slug' => 'priya-shukla',
                        'name' => 'Dr. Priya Shukla',
                        'role' => 'Vice President',
                        'initials' => 'PS',
                    ],
                    [
                        'slug' => 'narender-singh',
                        'name' => 'Sh. Narender Singh',
                        'role' => 'General Secretary',
                        'initials' => 'NS',
                    ],
                    ['slug' => 'bimla-devi', 'name' => 'Smt. Bimla Devi', 'role' => 'Treasurer', 'initials' => 'BD'],
                ],
            ],
            'Members' => [
                'text' => 'Members of the governing body, including the nominee of the university.',
                'members' => [
                    ['slug' => 'rahul-gahlot', 'name' => 'Sh. Rahul Gahlot', 'role' => 'Member', 'initials' => 'RG'],
                    ['slug' => 'nirmala-devi', 'name' => 'Mrs. Nirmala Devi', 'role' => 'Member', 'initials' => 'ND'],
                    ['slug' => 'mithlesh', 'name' => 'Mrs. Mithlesh', 'role' => 'Member', 'initials' => 'M'],
                    ['slug' => 'meenakshi', 'name' => 'Mrs. Meenakshi', 'role' => 'Member', 'initials' => 'M'],
                    [
                        'slug' => 'arun-nanda',
                        'name' => 'Dr. Arun Nanda',
                        'role' => 'University Member',
                        'initials' => 'AN',
                    ],
                ],
            ],
            'College Administration' => [
                'text' => 'Senior academic and administrative heads who run the college day to day.',
                'members' => [
                    ['slug' => 'ss-boken', 'name' => 'Dr. S.S. Boken', 'role' => 'Principal', 'initials' => 'SB'],
                    [
                        'slug' => 'ashok-kumar-gogia',
                        'name' => 'Sh. Ashok Kumar Gogia',
                        'role' => 'Registrar',
                        'initials' => 'AG',
                    ],
                    [
                        'slug' => 'dharmbir-singh',
                        'name' => 'Dr. Dharmbir Singh',
                        'role' => 'Dean Academics',
                        'initials' => 'DS',
                    ],
                ],
            ],
        ];

        // Dummy merge + photo check, aur JS ke liye slug => data map
        $memberData = [];
        foreach ($groups as $gTitle => $g) {
            foreach ($g['members'] as $i => $m) {
                $m = array_merge($dummy, $m);
                $m['photo'] = file_exists(public_path('/assets/front/imgs/members/' . $m['slug'] . '.jpg'))
                    ? '/assets/front/imgs/members/' . $m['slug'] . '.jpg'
                    : null;
                $groups[$gTitle]['members'][$i] = $m;
                $memberData[$m['slug']] = $m;
            }
        }
    @endphp

    <main class="vm-page members-page">

        <section class="vm-hero">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-5">
                        <nav aria-label="breadcrumb">
                            <ol class="vm-crumb">
                                <li><a href="/">Home</a></li>
                                <li><a href="/about-us">About Us</a></li>
                                <li aria-current="page">Governing Body</li>
                            </ol>
                        </nav>
                        <h1>Governing Body</h1>
                        <p>The people who guide DPG Degree College and keep it committed to quality education.</p>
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

        <section class="mb-intro">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-9 text-center">
                        <span class="mb-eyebrow">Who Guides Us</span>
                        <h2>DPG Degree College Governing Body Members</h2>
                        <p>The governing body sets the direction of the college. It brings together the society's office
                            bearers, a nominee of the university and the senior academic heads of the college.</p>
                    </div>
                </div>
                <img src="/assets/front/imgs/about-us/about-us.jpg" alt="DPG Degree College students" loading="lazy">
            </div>
        </section>

        @foreach ($groups as $title => $group)
            <section class="mb-group {{ $loop->even ? 'alt' : '' }}">
                <div class="container">
                    <div class="mb-head">
                        <h2>{{ $title }}</h2>
                        <p>{{ $group['text'] }}</p>
                    </div>

                    <ul class="row g-4 justify-content-center">
                        @foreach ($group['members'] as $m)
                            <li class="col-md-6 col-lg-4">
                                <article class="mb-card">
                                    <div class="mb-avatar">
                                        @if ($m['photo'])
                                            <img src="{{ $m['photo'] }}" alt="{{ $m['name'] }}" loading="lazy">
                                        @else
                                            <span aria-hidden="true">{{ $m['initials'] }}</span>
                                        @endif
                                    </div>
                                    <div class="mb-info">
                                        <h3>{{ $m['name'] }}</h3>
                                        <span class="mb-role">{{ $m['role'] }}</span>
                                        <button type="button" class="mb-more" data-member="{{ $m['slug'] }}"
                                            aria-haspopup="dialog" aria-label="Read more about {{ $m['name'] }}">Read
                                            more <i class="fa-solid fa-arrow-right"></i></button>
                                    </div>
                                </article>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </section>
        @endforeach

    </main>

    {{-- Member popup --}}
    <div class="mbm" id="memberModal" aria-hidden="true">
        <div class="mbm-dialog" role="dialog" aria-modal="true" aria-labelledby="mbmName" tabindex="-1">
            <button type="button" class="mbm-close" data-mbm-close aria-label="Close">&times;</button>
            <div class="mbm-body">
                <div class="mbm-photo" id="mbmPhoto"></div>
                <div>
                    <h2 class="mbm-name" id="mbmName"></h2>
                    <span class="mbm-role" id="mbmRole"></span>
                    <p class="mbm-text" id="mbmBio"></p>
                    <ul class="mbm-facts">
                        <li><strong>Qualification</strong><span id="mbmQual"></span></li>
                        <li><strong>Experience</strong><span id="mbmExp"></span></li>
                        <li><strong>With us since</strong><span id="mbmSince"></span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('customjs')
    <script>
        (function() {
            var members = @json($memberData);
            var modal = document.getElementById('memberModal');
            var dialog = modal.querySelector('.mbm-dialog');
            var lastTrigger = null;

            function fill(m) {
                document.getElementById('mbmName').textContent = m.name;
                document.getElementById('mbmRole').textContent = m.role;
                document.getElementById('mbmBio').textContent = m.bio;
                document.getElementById('mbmQual').textContent = m.qualification;
                document.getElementById('mbmExp').textContent = m.experience;
                document.getElementById('mbmSince').textContent = m.since;

                var photo = document.getElementById('mbmPhoto');
                photo.innerHTML = '';
                if (m.photo) {
                    var img = document.createElement('img');
                    img.src = m.photo;
                    img.alt = m.name;
                    photo.appendChild(img);
                } else {
                    photo.textContent = m.initials;
                }
            }

            function openModal(slug, trigger) {
                if (!members[slug]) return;
                fill(members[slug]);
                lastTrigger = trigger;
                modal.classList.add('is-open');
                modal.setAttribute('aria-hidden', 'false');
                document.body.classList.add('mbm-lock');
                dialog.focus();
            }

            function closeModal() {
                modal.classList.remove('is-open');
                modal.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('mbm-lock');
                if (lastTrigger) lastTrigger.focus();
            }

            document.addEventListener('click', function(e) {
                var btn = e.target.closest('[data-member]');
                if (btn) {
                    openModal(btn.getAttribute('data-member'), btn);
                    return;
                }
                // overlay ya close button pe click
                if (e.target === modal || e.target.closest('[data-mbm-close]')) closeModal();
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && modal.classList.contains('is-open')) closeModal();
            });
        })();
    </script>
@endsection