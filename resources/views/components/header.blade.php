<div class="dpg-topbar">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between py-2 gap-3">
            <a href="tel:+917065046229"><i class="fa-solid fa-phone me-1"
                    style="color:var(--dpg-yellow)"></i>+91-70650-46229</a>
            <div class="d-flex align-items-center gap-3">
                <ul class="top-links list-unstyled d-none d-xl-flex flex-wrap mb-0">
                    <li><a href="/">Home</a></li>
                    <li><a href="#">Information Corner</a></li>
                    <li><a href="#">ERP Login</a></li>
                    <li><a href="#">E-Learning</a></li>
                    <li><a href="#">Gallery</a></li>
                    <li><a href="#">IGNOU Study Center</a></li>
                    <li><a href="#">ITEP</a></li>
                    <li><a href="#">Examination</a></li>
                    <li><a href="#">Placement</a></li>
                </ul>
                <div class="social d-flex gap-2">
                    <a href="#" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                    <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>

<header class="dpg-header sticky-top">
    <div class="container">
        <nav class="navbar navbar-expand-xl py-2">
            <a class="navbar-brand dpg-brand d-flex align-items-center gap-3 me-3" href="/"
                aria-label="DPG Universe - Sector 34 Gurugram">
                <img src="/assets/logo.webp" alt="DPG Universe - NAAC Accredited College">
                <span class="divider"></span>
                <span class="address">
                    <span class="l1">Sector -34</span>
                    <span class="l2">Gurugram</span>
                </span>
            </a>

            <div class="d-flex align-items-center gap-2 ms-auto order-xl-last">
                <a href="{{ route('OnlineAdmissionForm') }}" class="btn btn-dpg">Apply Now</a>
                <a href="#" class="btn btn-search d-none d-sm-inline-block" aria-label="Search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </a>

                {{-- Hamburger: menu khulne par cross ban jata hai --}}
                <button class="navbar-toggler dpg-toggler border-0 shadow-none" type="button"
                    data-bs-toggle="collapse" data-bs-target="#dpgNav" aria-controls="dpgNav"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <i class="fa-solid fa-bars icon-open" aria-hidden="true"></i>
                    <i class="fa-solid fa-xmark icon-close" aria-hidden="true"></i>
                </button>
            </div>

            <div class="collapse navbar-collapse justify-content-xl-center dpg-nav" id="dpgNav">
                <ul class="navbar-nav align-items-xl-center">

                    {{-- ================= ABOUT US ================= --}}
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="{{ route('about') }}" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">About Us</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('about') }}">About DPG</a></li>
                            <li><a class="dropdown-item" href="{{ route('aboutvision') }}">Vision &amp; Mission</a></li>
                            <li><a class="dropdown-item" href="{{ route('ourMembers') }}">Governing Body Members</a></li>
                            <li><a class="dropdown-item" href="{{ route('ChairmanMessage') }}">Chairman Message</a></li>
                            <li><a class="dropdown-item" href="{{ route('PrincipalMessage') }}">Principal Message</a></li>
                            <li><a class="dropdown-item" href="{{ route('RegistrarMessage') }}">Registrar Message</a></li>
                            <li><a class="dropdown-item" href="{{ route('DeanMessage') }}">Dean’s Message</a></li>
                            <li><a class="dropdown-item" href="{{ route('AnnualReport') }}">Annual Report</a></li>
                            <li><a class="dropdown-item" href="{{ route('Organogram') }}">Organogram</a></li>
                            <li><a class="dropdown-item" href="{{ route('naac') }}">NAAC &amp; 2F</a></li>
                            <li><a class="dropdown-item" href="{{ route('InstitutionaldevelopmentPlan') }}">Institutional development Plan</a></li>
                            <li><a class="dropdown-item" href="{{ route('AffiliatedUniversity') }}">Affiliated University</a></li>
                            <li><a class="dropdown-item" href="{{ route('ProspectivePlan') }}">Prospective Plan</a></li>
                            <li><a class="dropdown-item" href="{{ route('SponsoringbodyCPSMTrust') }}">Sponsoring body – CPSM Trust</a></li>
                            <li><a class="dropdown-item" href="{{ route('UndertakingUGCGuidelines') }}">Undertaking – UGC Guidelines</a></li>
                            <li><a class="dropdown-item" href="{{ route('AnnualAccounts') }}">Annual Accounts</a></li>
                        </ul>
                    </li>

                    {{-- ================= ADMISSION ================= --}}
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">Admission</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('CoursesOffered') }}">Courses offered</a></li>
                            <li><a class="dropdown-item" target="_blank" rel="noopener" href="{{ route('FeeStructureEligibilityCriteria') }}">Fee Structure &amp; Eligibility Criteria</a></li>
                            <li><a class="dropdown-item" href="{{ route('SubjectCombinations') }}">Subject Combinations</a></li>
                            <li><a class="dropdown-item" href="{{ route('OnlineAdmissionForm') }}">Online Admission Form</a></li>
                            <li><a class="dropdown-item" target="_blank" rel="noopener" href="{{ route('Prospectus') }}">Prospectus</a></li>
                            <li><a class="dropdown-item" target="_blank" rel="noopener" href="{{ route('PolicyOfReservationByGovt') }}">Policy of reservation by Govt</a></li>
                            <li><a class="dropdown-item" target="_blank" rel="noopener" href="{{ route('FeeRefundPolicy') }}">Fee Refund Policy</a></li>
                        </ul>
                    </li>

                    {{-- ================= ACADEMICS ================= --}}
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">Academics</a>
                        <ul class="dropdown-menu">

                            <li><a class="dropdown-item" href="{{ route('ValueAddedCourses') }}">Value Added Courses</a></li>

                            {{-- Departments --}}
                            <li class="dropdown-submenu">
                                <a class="dropdown-item submenu-toggle" href="{{ route('Departments') }}">Departments</a>
                                <ul class="dropdown-menu">

                                    <li class="dropdown-submenu">
                                        <a class="dropdown-item submenu-toggle" href="{{ route('PhysicalScienceDepartment') }}">Physical Science Department</a>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="{{ route('PhysicalScienceActivities') }}">Activities</a></li>
                                        </ul>
                                    </li>

                                    <li class="dropdown-submenu">
                                        <a class="dropdown-item submenu-toggle" href="{{ route('LifeScienceDepartment') }}">Life Science Department</a>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="{{ route('LifeScienceProfile') }}">Department Profile</a></li>
                                            <li><a class="dropdown-item" href="{{ route('LifeScienceActivities') }}">Activities</a></li>
                                            <li><a class="dropdown-item" href="{{ route('LifeScienceFaculty') }}">Faculty</a></li>
                                            <li><a class="dropdown-item" href="{{ route('LifeScienceCoursesOffered') }}">Courses Offered</a></li>
                                        </ul>
                                    </li>

                                    <li class="dropdown-submenu">
                                        <a class="dropdown-item submenu-toggle" href="{{ route('ComputerScienceDepartment') }}">Computer Science Department</a>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="{{ route('ComputerProfile') }}">Department Profile</a></li>
                                            <li><a class="dropdown-item" href="{{ route('ComputerFaculty') }}">Faculty</a></li>
                                            <li><a class="dropdown-item" href="{{ route('ComputerActivities') }}">Activities</a></li>
                                        </ul>
                                    </li>

                                    <li class="dropdown-submenu">
                                        <a class="dropdown-item submenu-toggle" href="{{ route('ManagementDepartment') }}">Management Department</a>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="{{ route('ManagementProfile') }}">Department Profile</a></li>
                                            <li><a class="dropdown-item" href="{{ route('ManagementFaculty') }}">Faculty</a></li>
                                        </ul>
                                    </li>

                                    <li class="dropdown-submenu">
                                        <a class="dropdown-item submenu-toggle" href="{{ route('ArtsDepartment') }}">Arts &amp; Humanities Department</a>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="{{ route('ArtsProfile') }}">Department Profile</a></li>
                                            <li><a class="dropdown-item" href="{{ route('ArtsFaculty') }}">Faculty</a></li>
                                            <li><a class="dropdown-item" href="{{ route('ArtsActivities') }}">Activities</a></li>
                                        </ul>
                                    </li>

                                    <li class="dropdown-submenu">
                                        <a class="dropdown-item submenu-toggle" href="{{ route('CommerceDepartment') }}">Commerce Department</a>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="{{ route('CommerceProfile') }}">Department Profile</a></li>
                                            <li><a class="dropdown-item" href="{{ route('CommerceFaculty') }}">Faculty</a></li>
                                            <li><a class="dropdown-item" href="{{ route('CommerceActivities') }}">Activities</a></li>
                                        </ul>
                                    </li>

                                    <li class="dropdown-submenu">
                                        <a class="dropdown-item submenu-toggle" href="{{ route('JournalismDepartment') }}">Department of Journalism and Mass Communication</a>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="{{ route('JournalismProfile') }}">Department Profile</a></li>
                                            <li><a class="dropdown-item" href="{{ route('JournalismFaculty') }}">Faculty</a></li>
                                        </ul>
                                    </li>
                                </ul>
                            </li>

                            <li><a class="dropdown-item" href="{{ route('AcademicCalendar') }}">Academic Calendar</a></li>

                            {{-- Programme and Course Outcomes --}}
                            <li class="dropdown-submenu">
                                <a class="dropdown-item submenu-toggle" href="{{ route('ProgrammeCourseOutcomes') }}">Programme and Course Outcomes</a>
                                <ul class="dropdown-menu">

                                    <li class="dropdown-submenu">
                                        <a class="dropdown-item submenu-toggle" href="{{ route('OutcomesArtsDepartment') }}">Department of Arts and Humanities</a>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="{{ route('OutcomesArtsPG') }}">PG Department of Arts and Humanities</a></li>
                                            <li><a class="dropdown-item" href="{{ route('OutcomesArtsUG') }}">UG Department of Arts and Humanities</a></li>
                                            <li><a class="dropdown-item" target="_blank" rel="noopener" href="{{ asset('uploads/pdf/Bachelor-of-Arts-Journalism-Mass-Communication.pdf') }}">Bachelor of Arts Journalism &amp; Mass Communication</a></li>
                                            <li><a class="dropdown-item" target="_blank" rel="noopener" href="{{ asset('uploads/pdf/Bachelor-of-Tourism-and-Travel-Management.pdf') }}">Bachelor of Tourism and Travel Management</a></li>
                                        </ul>
                                    </li>

                                    <li class="dropdown-submenu">
                                        <a class="dropdown-item submenu-toggle" href="{{ route('OutcomesCommerceDepartment') }}">Department of Commerce</a>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="{{ route('OutcomesCommerceUG') }}">UG Department of Commerce</a></li>
                                            <li><a class="dropdown-item" target="_blank" rel="noopener" href="{{ asset('uploads/pdf/Master-of-Commerce.pdf') }}">Master of Commerce</a></li>
                                        </ul>
                                    </li>

                                    <li><a class="dropdown-item" href="{{ route('OutcomesComputerScience') }}">Department of Computer Science</a></li>
                                    <li><a class="dropdown-item" href="{{ route('OutcomesManagement') }}">Department of Management</a></li>

                                    <li class="dropdown-submenu">
                                        <a class="dropdown-item submenu-toggle" href="{{ route('OutcomesScienceDepartment') }}">Department of Science</a>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="{{ route('OutcomesSciencePG') }}">PG Science</a></li>
                                            <li><a class="dropdown-item" href="{{ route('OutcomesScienceUG') }}">UG Science</a></li>
                                            <li><a class="dropdown-item" href="{{ route('OutcomesScienceUGHons') }}">UG Science (Hons)</a></li>
                                        </ul>
                                    </li>

                                    <li><a class="dropdown-item" target="_blank" rel="noopener" href="{{ asset('uploads/pdf/Masters-of-Library-and-Information-Science.pdf') }}">Master of Library and Information Science</a></li>
                                </ul>
                            </li>

                            {{-- Faculty --}}
                            <li class="dropdown-submenu">
                                <a class="dropdown-item submenu-toggle" href="{{ route('Faculty') }}">Faculty</a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('FacultyAdministrative') }}">Administrative</a></li>
                                    <li><a class="dropdown-item" href="{{ route('FacultyTeaching') }}">Teaching Staff</a></li>
                                    <li><a class="dropdown-item" href="{{ route('FacultyNonTeaching') }}">Non-Teaching Staff</a></li>
                                </ul>
                            </li>

                            <li><a class="dropdown-item" href="{{ route('LessonPlan') }}">Lesson Plan</a></li>
                            <li><a class="dropdown-item" href="{{ route('TimeTable') }}">Time Table</a></li>

                            {{-- Committees --}}
                            <li class="dropdown-submenu">
                                <a class="dropdown-item submenu-toggle" href="{{ route('Committees') }}">Committees</a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" target="_blank" rel="noopener" href="{{ asset('uploads/pdf/Committee-2024-25.pdf') }}">Committee 2024-25</a></li>
                                    <li><a class="dropdown-item" target="_blank" rel="noopener" href="{{ asset('uploads/pdf/Committee-2023-24.pdf') }}">Committee 2023-24</a></li>
                                    <li class="dropdown-submenu">
                                        <a class="dropdown-item submenu-toggle" href="{{ route('Committee202526') }}">Committee 2025-26</a>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" target="_blank" rel="noopener" href="{{ asset('uploads/pdf/functional_committees.pdf') }}">Functional Committees</a></li>
                                            <li><a class="dropdown-item" href="{{ route('StatutoryCommittees') }}">Statutory Committees</a></li>
                                        </ul>
                                    </li>
                                </ul>
                            </li>

                            <li><a class="dropdown-item" href="{{ route('ScholarshipSchemes') }}">Scholarship Schemes</a></li>
                        </ul>
                    </li>

                    <li class="nav-item"><a class="nav-link" href="#">Infrastructure</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">IQAC</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Alumni</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Research</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">NAAC</a></li>
                </ul>

                <div class="dpg-nav__quick d-xl-none">
                    <p class="dpg-nav__quick-title">Quick Links</p>
                    <ul class="list-unstyled row row-cols-2 g-2 mb-0">
                        <li class="col"><a href="/">Home</a></li>
                        <li class="col"><a href="#">Information Corner</a></li>
                        <li class="col"><a href="#">ERP Login</a></li>
                        <li class="col"><a href="#">E-Learning</a></li>
                        <li class="col"><a href="#">Gallery</a></li>
                        <li class="col"><a href="#">IGNOU Study Center</a></li>
                        <li class="col"><a href="#">ITEP</a></li>
                        <li class="col"><a href="#">Examination</a></li>
                        <li class="col"><a href="#">Placement</a></li>
                        <li class="col"><a href="#">Feedback</a></li>
                        <li class="col"><a href="#">Contact Us</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </div>
</header>
<script>
(function () {
    var desktop = window.matchMedia('(min-width: 1200px)');
    var nav = document.getElementById('dpgNav');

    // Mobile/tablet: pehle tap par submenu khulega, doosre tap par page.
    // Desktop: hover Sass se hota hai, click par seedha page khulta hai.
    document.querySelectorAll('.dropdown-submenu').forEach(function (li) {
        var link = li.querySelector(':scope > .submenu-toggle');
        var menu = li.querySelector(':scope > .dropdown-menu');
        if (!link || !menu) return;

        link.addEventListener('click', function (e) {
            e.stopPropagation();
            if (desktop.matches) return;

            if (!menu.classList.contains('show')) {
                e.preventDefault();
                li.parentElement
                    .querySelectorAll(':scope > .dropdown-submenu > .dropdown-menu.show')
                    .forEach(function (m) { m.classList.remove('show'); });
                menu.classList.add('show');
            }
        });
    });

    // Mobile menu band hone par saare khule submenu reset
    if (nav) {
        nav.addEventListener('hidden.bs.collapse', function () {
            nav.querySelectorAll('.dropdown-menu.show').forEach(function (m) {
                m.classList.remove('show');
            });
        });
    }
})();
</script>