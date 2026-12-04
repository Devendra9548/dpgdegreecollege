@php
$f_adm = [
    'Admission 2026-27' => route('OnlineAdmissionForm'),
    'How To Apply'      => route('OnlineAdmissionForm'),
    'List of Courses'   => route('CoursesOffered'),
    'Scholarship'       => route('ScholarshipSchemes'),
    'Brochure'          => route('Prospectus'),
    'FAQ'               => "#",
];
$f_imp = [
    'Anti-Ragging Committee'     => route('AntiRaggingCommittee'),
    'MDU Rohtak'                 => 'https://mdu.ac.in',
    'UGC'                        => 'https://www.ugc.gov.in',
    'AICTE Link for LOA and EOA' => route('InfoAicteLoaEoa'),
    'IGNOU'                      => route('InfoIgnou'),
    'IREED'                      => route('InfoIreed'),
    'Privacy Policy'             => route('privacypolicy'),
];
$f_use = [
    'Subject Combinations'         => route('SubjectCombinations'),
    'How to Reach Us'              => route('InfoHowToReachUs'),
    'Committees'                   => route('Committees'),
    'Student Feedback'             => route('FeedbackStudent'),
    'Faculty Feedback'             => route('FeedbackTeacher'),
    'Online Grievance'             => "#",
    'Grievance & Redressal Cell'   => route('StudentGrievanceRedressalCell'),
    'Internal Complaint Committee' => route('InternalComplaintCommittee'),
];
$f_con = [
    'Contact Us'         => "#",
    'ERP Login'          => route('InfoErpLogin'),
    'Information Corner' => route('InformationCorner'),
    'Feedback'           => route('FeedbackStudent'),
    'IQAC'               => route('IqacAbout'),
    'NAAC'               => route('NaacSsrWithDvv'),
];
$f_grow = [
    'Placements'    => route('PlacementDetails'),
    'Alumni'        => route('AlumniAssociation'),
    'Achievements'  => route('CampusAchievements'),
    'Photo Gallery' => route('PhotoGallery'),
    'Feedback'      => route('FeedbackStudent'),
];
$f_learn = [
    'Research'           => route('ResearchActivities'),
    'Infrastructure'     => route('ClassRooms'),
    'E-Learning'         => route('ELearning'),
    'IGNOU Study Center' => route('IgnouStudyCenter'),
    'ITEP'               => route('InfoItep'),
    'NIRF Data'          => "#",
];
@endphp
<section class="dpg-cta">
    <div class="container dpg-cta__in">
        <div>
            <h2>Admissions Open · Session 2026-27</h2>
            <p>Begin your journey with DPG Degree College today.</p>
        </div>
        <div class="d-flex flex-wrap gap-3">
            <a href="#" class="dpg-cta__btn">Apply Now</a>
            <a href="tel:+919250008494" class="dpg-cta__btn dpg-cta__btn--line"><i class="fa-solid fa-phone"></i> +91-92500-08494</a>
        </div>
    </div>
</section>

<footer class="dpg-footer">
    <div class="container">
        <div class="dpg-footer__news">
            <div><h3>Subscribe to our newsletter</h3><p>Get the latest news and updates from DPG Degree College.</p></div>
            <form class="dpg-footer__form" onsubmit="return false">
                <input type="email" placeholder="Enter your email" aria-label="Email address">
                <button type="submit">Subscribe</button>
            </form>
        </div>

        <div class="dpg-footer__grid">
            @foreach([['Admissions', $f_adm], ['Important Links', $f_imp], ['Useful Links', $f_use], ['Connect With Us', $f_con], ['Grow With Us', $f_grow], ['Learn With Us', $f_learn]] as $col)
            <div>
                <h3 class="dpg-footer__title">{{ $col[0] }}</h3>
                <ul class="dpg-footer__list">@foreach($col[1] as $name => $url)<li><a href="{{ $url }}">{{ $name }}</a></li>@endforeach</ul>
            </div>
            @endforeach
            <div class="dpg-footer__contact">
                <div class="dpg-footer__item"><i class="fa-solid fa-location-dot"></i><div>D.P.G. Degree College, 70A, Delhi-Jaipur Expy, Block A, Sector 34, Gurugram, Haryana<br><a href="#">Campus Map</a> &nbsp;|&nbsp; <a href="#">Get Directions</a></div></div>
                <div class="dpg-footer__item"><i class="fa-solid fa-phone"></i><div>For admission inquiry: <a href="tel:+919250008494">+91-92500-08494</a><br>For Admin/IGNOU: <a href="tel:+919717217335">+91-971-721-7335</a></div></div>
                <div class="dpg-footer__map"><iframe src="https://www.google.com/maps?q=DPG+Degree+College+Gurugram&output=embed" title="DPG Degree College location" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>
            </div>
        </div>

        <div class="dpg-footer__brand">
            <div class="dpg-footer__logo"><img src="/assets/logo.webp" alt="DPG Degree College" loading="lazy"><span>"NAAC Accredited College" · Affiliated to State University</span></div>
            <div class="dpg-footer__social">
                <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                <a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
                <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
            </div>
        </div>
    </div>
    <div class="dpg-footer__bar">
        <div class="container d-flex flex-wrap justify-content-between gap-2">
            <span>Copyrights &copy; {{ date('Y') }} D.P.G. Degree College, Gurugram. All Rights Reserved.</span>
            <span>Website Designed By : <a href="https://inkadvertising.in/" target="_blank">INK Advertising Pvt. Ltd.</a></span>
        </div>
    </div>
</footer>