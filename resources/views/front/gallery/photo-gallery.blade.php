@extends('templates.front.main')
@section('metainfo')
    <title>Gallery | DPG Degree College</title>
    <meta name="description"
        content="Photo gallery of events, sports meets and celebrations at DPG Degree College, Gurugram.">
@endsection
@section('customcss')
    <link rel="stylesheet" href="/assets/front/css/vision-mission.css">
    <link rel="stylesheet" href="/assets/front/css/courses-offered.css">
    <link rel="stylesheet" href="/assets/front/css/value-added-courses.css">
    <link rel="stylesheet" href="/assets/front/css/top-pages.css">
@endsection

@section('body')
    @php
        $albums = [
            ['title' => '“SPARDHA” - Annual sports meet 2026', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/spardha-annual-sports-meet-2026', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/spardha-annual-sports-meet-2026/cache/WhatsApp-Image-2026-03-02-at-10.45.07-AM.jpeg-nggid03573-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpeg'],
            ['title' => 'SAARANG - Annual Day Celebration 2026', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/saarang-annual-day-celebration-2026', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/saarang-annual-day-celebration-2026/cache/WhatsApp-Image-2026-02-25-at-12.28.42-PM-1.jpeg-nggid03572-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpeg'],
            ['title' => 'Blood Donation Camp', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/blood-donation-camp', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/blood-donation-camp/cache/WhatsApp-Image-2025-11-20-at-10.39.22-AM-1.jpeg-nggid03561-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpeg'],
            ['title' => 'AICTE SPONSORED TWO DAY WORKSHOP (9 & 10 JULY 2025) On Exploring the Contribution of Human Societies and Environment For Sustainable Future', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/aicte-sponsored-two-day-workshop-9-10-july-2025-on-exploring-the-contribution-of-human-societies-and-environment-for-sustainable-future', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/aicte-sponsored-two-day-workshop-9-10-july-2025-on-exploring-the-contribution-of-human-societies-and-environment-for-sustainable-future/cache/WhatsApp-Image-2025-07-21-at-10.39.53-AM-1.jpeg-nggid03555-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpeg'],
            ['title' => '11th International Yoga Day Celebration - "Yoga for One Earth, One Health"', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/11th-international-yoga-day-celebration-yoga-for-one-earth-one-health', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/11th-international-yoga-day-celebration-yoga-for-one-earth-one-health/cache/WhatsApp-Image-2025-07-21-at-10.36.43-AM-2.jpeg-nggid03547-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpeg'],
            ['title' => 'Alumni meet - Dost 4.0', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/alumni-meet-dost-4-0-10', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/alumni-meet-dost-4-0-6/cache/pic5.jpg-nggid03536-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpg'],
            ['title' => 'Manali Trip - 2025', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/manali-trip-2025', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/manali-trip-2025/cache/image001.jpg-nggid03506-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpg'],
            ['title' => 'Annual Day - Upastuti 2025', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/annual-day-upastuti-2025', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/annual-day-upastuti-2025/cache/image003.jpg-nggid03492-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpg'],
            ['title' => 'SPORTS MEET 2025', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/sports-meet-2025', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/sports-meet-2025/cache/P1069175.jpg-nggid03453-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpg'],
            ['title' => 'Cultural Activities', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/cultural-activities', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/cultural-activities/cache/IMG-20240713-WA0018.jpg-nggid03435-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpg'],
            ['title' => 'Day 2 Annual Sports Meet', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/day-2-annual-sports-meet', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/day-2-annual-sports-meet/cache/DAY-2-SPORTS-1.jpg-nggid03285-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpg'],
            ['title' => 'Day 3 Annual Sports Meet', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/day-3-annual-sports-meet', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/day-3-annual-sports-meet/cache/Day-3-Annual-Sports-Meet-1.jpg-nggid03305-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpg'],
            ['title' => 'Day 4 Annual Sports Meet', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/day-4-annual-sports-meet', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/day-4-annual-sports-meet/cache/Day-4-Annual-Sports-Meet-1.jpg-nggid03327-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpg'],
            ['title' => 'Day 5 Annual Sports Meet', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/day-5-annual-sports-meet', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/day-5-annual-sports-meet/cache/Day-5-Annual-Sports-Meet-1.jpg-nggid03356-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpg'],
            ['title' => 'Day 6 Annual Sports Meet', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/day-6-annual-sports-meet', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/day-6-annual-sports-meet/cache/Day-6-Annual-Sports-Meet-1.jpg-nggid03375-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpg'],
            ['title' => 'Day 7 Annual Sports Meet', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/day-7-annual-sports-meet', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/day-7-annual-sports-meet/cache/Day-7-Annual-Sports-Meet-1-organized-1.jpg-nggid03390-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpg'],
            ['title' => 'Day 8 Annual Sports Meet', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/day-8-annual-sports-meet', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/day-8-annual-sports-meet/cache/Day-8-Annual-Sports-Meet-1.jpg-nggid03404-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpg'],
            ['title' => 'Alumni meet \'Dost 3.0 \'', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/alumni-meet-dost-3-0', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/alumni-meet-dost-3-0/cache/WhatsApp-Image-2024-07-22-at-2.06.34-PM.jpeg-nggid03425-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpeg'],
            ['title' => 'One Day workshop on Planning and Framing of Research Proposal & Research Papers on 6th August 2022', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/one-day-workshop-on-planning-and-framing-of-research-proposal-research-papers-on-6th-august-2022', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/one-day-workshop-on-planning-and-framing-of-research-proposal-research-papers-on-6th-august-2022/cache/1.jpg-nggid03243-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpg'],
            ['title' => 'International Dance Day Celebration', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/international-dance-day-celebration', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/international-dance-day-celebration/cache/1.jpg-nggid03151-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpg'],
            ['title' => 'Glimpses of Alumni meet -2022', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/glimpses-of-alumni-meet-2022', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/glimpses-of-alumni-meet-2022/cache/1.jpg-nggid03147-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpg'],
            ['title' => 'Har Ghar Tiranga', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/har-ghar-tiranga', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/har-ghar-tiranga/cache/image001.jpg-nggid03247-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpg'],
            ['title' => 'Glimpses of MIR-2022', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/glimpses-of-mir-2022', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/glimpses-of-mir-2022/cache/1.jpg-nggid03140-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpg'],
            ['title' => 'Annual Function 2022', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/annual-function-2022', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/annual-function-2022/cache/1.jpg-nggid03157-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpg'],
            ['title' => 'Fiesta 2022 (Fresher\'s Party)', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/fiesta-2022-freshers-party', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/fiesta-2022-freshers-party/cache/image001.jpg-nggid03267-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpg'],
            ['title' => 'Glimpse of Aagaz 2022 Freshers Party', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/glimpse-of-aagaz-2022-freshers-party', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/glimpse-of-aagaz-2022-freshers-party/cache/image001.jpg-nggid03262-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpg'],
            ['title' => 'Annual function 2021', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/annual-function-2021', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/annual-function-2021/cache/1.jpg-nggid03195-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpg'],
            ['title' => 'Sports Meet 2020-21', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/sports-meet-2020-21', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/sports-meet-2020-21/cache/1.jpg-nggid03112-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpg'],
            ['title' => 'Annual function 2020', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/annual-function-2020', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/annual-function-2020/cache/2.jpg-nggid03184-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpg'],
            ['title' => 'Sports Meet 2019', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/sports-meet-2019', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/sports-meet-2019/cache/DSC_2813.jpg-nggid011-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpg'],
            ['title' => 'Sports Meet 2017-18', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/sports-meet-2017-18', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/sports-meet-2017-18/cache/1.jpg-nggid03132-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpg'],
            ['title' => 'Sports Meet 2016-2017', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/sports-meet-2016-2017', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/sports-meet-2016-2017/cache/1.jpg-nggid03210-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpg'],
            ['title' => 'Photo Gallery', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/photo-gallery', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/photo-gallery/cache/WhatsApp-Image-2021-09-03-at-11.34.32-AM.jpeg-nggid0280-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpeg'],
            ['title' => 'Fresher\'s 2019', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/freshers-2019', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/freshers-2019/cache/DSC_4470.jpg-nggid0215-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpg'],
            ['title' => 'Sports Infrastructure', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/sports-infrastructure', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/sports-infrastructure/cache/0Z4A0343.jpg-nggid0226-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpg'],
            ['title' => 'Placement 2019-20', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/placement-2019-20', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/placement-2019-20/cache/WhatsApp-Image-2021-09-03-at-11.34.32-AM.jpeg-nggid0288-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpeg'],
            ['title' => 'Poster Making & Poetry Acting Competition', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/poster-making-poetry-acting-competition', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/poster-making-poetry-acting-competition/cache/1.jpg-nggid03104-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpg'],
            ['title' => 'Sports Meet 2016-17', 'url' => 'https://www.dpgdegreecollege.com/gallery/nggallery/album/sports-meet-2016-17', 'img' => 'https://www.dpgdegreecollege.com/wp-content/gallery/sports-meet-2016-17/cache/1.jpg-nggid03125-ngg0dyn-240x160x100-00f0w010c011r110f110r010t010.jpg'],
        ];
    @endphp

    <main class="banner-page vm-page courses-page vac-page top-page">
    <x-mainbanner 
       pagename="Gallery" 
       pagedesc="Photo gallery of events, sports meets and celebrations at DPG Degree College, Gurugram." 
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
                                <h3>Gallery</h3>
                            </div>
                            <div class="tp-albums">
                                @foreach ($albums as $album)
                                    <a class="tp-album" href="{{ $album['url'] }}" target="_blank" rel="noopener">
                                        <span class="tp-album__img">
                                            <img src="{{ $album['img'] }}" alt="{{ $album['title'] }}" loading="lazy">
                                        </span>
                                        <span class="tp-album__title">{{ $album['title'] }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>

                    </div>

                    <div class="col-lg-3">
                        @include('front.gallery.sidebar')
                    </div>

                </div>
            </div>
        </section>

    </main>

@endsection