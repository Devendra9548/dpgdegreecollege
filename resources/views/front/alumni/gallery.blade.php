@extends('templates.front.main')
@section('metainfo')
    <title>Gallery | DPG Degree College</title>
    <meta name="description"
        content="Alumni meet photo gallery of DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/alumni.css">
@endsection

@section('body')
    @php
        $albums = [
            ['title' => 'Alumni Meet - Dost 4.0', 'count' => 5, 'cover' => 'https://www.dpgdegreecollege.com/wp-content/gallery/alumni-meet-dost-4-0-11/cache/pic3.jpg-nggid03541-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpg', 'url' => 'https://www.dpgdegreecollege.com/alumni/gallery/nggallery/album/alumni-meet-dost-4-0-16'],
            ['title' => 'Alumni Meet', 'count' => 10, 'cover' => null, 'url' => 'https://www.dpgdegreecollege.com/alumni/gallery/nggallery/album/alumni-meet'],
            ['title' => '2023-24 Alumni Meet', 'count' => 4, 'cover' => 'https://www.dpgdegreecollege.com/wp-content/gallery/2023-24-alumni-meet/cache/IMG-20250116-WA0017.jpg-nggid03429-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpg', 'url' => 'https://www.dpgdegreecollege.com/alumni/gallery/nggallery/album/2023-24-alumni-meet'],
        ];
        $sidebar = [
            ['label' => 'Alumni Association', 'route' => 'AlumniAssociation'],
            ['label' => 'Memorandum of Association', 'route' => 'AlumniMemorandumOfAssociation'],
            ['label' => 'Dissolution of the Society', 'route' => 'AlumniDissolutionOfSociety'],
            ['label' => 'Amalgamation of the society', 'route' => 'AlumniAmalgamationOfSociety'],
            ['label' => 'Office Bearers', 'route' => 'AlumniOfficeBearers'],
            ['label' => 'Proud Alumni', 'route' => 'ProudAlumni'],
            ['label' => 'Alumni Registration', 'url' => 'https://eiimspro.h3-technologies.com:448/Placement/Reg_alumni.aspx'],
            ['label' => 'Gallery', 'route' => 'AlumniGallery'],
            ['label' => 'Alumni List', 'route' => 'AlumniList'],
            ['label' => 'Alumni Feedback', 'route' => 'AlumniFeedback'],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page alm-page">
    <x-mainbanner 
       pagename="Gallery" 
       pagedesc="Alumni meet photo gallery of DPG Degree College, Gurugram." 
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

        <section class="co-section">
            <div class="container">
                <div class="row g-5">

                    <div class="col-lg-9">

                        <div class="vac-block">
                            <div class="vac-block__head">
                                <span class="ico"><i class="fa-solid fa-images" aria-hidden="true"></i></span>
                                <h3>Photo Gallery</h3>
                                <em>3</em>
                            </div>

                            <div class="alm-albums">
                                @foreach ($albums as $album)
                                    <a class="alm-album" href="{{ $album['url'] }}" target="_blank" rel="noopener">
                                        <span class="alm-album__img">
                                            @if ($album['cover'])
                                                <img src="{{ $album['cover'] }}" alt="{{ $album['title'] }}" loading="lazy">
                                            @else
                                                <i class="fa-solid fa-images" aria-hidden="true"></i>
                                            @endif
                                        </span>
                                        <span class="alm-album__info">
                                            <strong>{{ $album['title'] }}</strong>
                                            <em>{{ $album['count'] }} Photos</em>
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <aside class="co-side">
                            <h2 class="co-side__title">Alumni</h2>
                            <ul class="co-side__list">
                                @foreach ($sidebar as $item)
                                    <li>
                                        @if (isset($item['url']))
                                            <a href="{{ $item['url'] }}" target="_blank" rel="noopener">
                                                <i class="fa-solid fa-angles-right" aria-hidden="true"></i>
                                                <span>{{ $item['label'] }}</span>
                                            </a>
                                        @else
                                            <a href="{{ route($item['route']) }}"
                                                class="{{ request()->routeIs($item['route']) ? 'active' : '' }}">
                                                <i class="fa-solid fa-angles-right" aria-hidden="true"></i>
                                                <span>{{ $item['label'] }}</span>
                                            </a>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </aside>
                    </div>

                </div>
            </div>
        </section>

    </main>

@endsection