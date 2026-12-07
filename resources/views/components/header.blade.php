<div class="dpg-topbar">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between py-2 gap-3">
            <a href="tel:+917065046229"><i class="fa-solid fa-phone me-1"
                    style="color:var(--dpg-yellow)"></i>+91-70650-46229</a>
            <div class="d-flex align-items-center gap-3">
                <ul class="top-links list-unstyled d-none d-xl-flex flex-wrap mb-0">
                    <li><a href="{{ route('InformationCorner') }}">Information Corner</a></li>
                    <li><a href="{{ route('InfoErpLogin') }}">ERP Login</a></li>
                    <li><a href="{{ route('ELearning') }}">E-Learning</a></li>
                    <li><a href="{{ route('PhotoGallery') }}">Gallery</a></li>
                    <li><a href="{{ route('IgnouStudyCenter') }}">IGNOU Study Center</a></li>
                    <li><a href="{{ route('InfoItep') }}">ITEP</a></li>
                    <li><a href="{{ route('InternalAssessment') }}">Examination</a></li>
                    <li><a href="{{ route('AlumniAssociation') }}">Alumni</a></li>
                    <li><a href="{{ route('NaacSsrWithDvv') }}">NAAC</a></li>
                    <li><a href="{{route('ContactUs')}}">Contact Us</a></li>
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
                <button class="navbar-toggler dpg-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
                    data-bs-target="#dpgNav" aria-controls="dpgNav" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <i class="fa-solid fa-bars icon-open" aria-hidden="true"></i>
                    <i class="fa-solid fa-xmark icon-close" aria-hidden="true"></i>
                </button>
            </div>

            <div class="collapse navbar-collapse justify-content-xl-center dpg-nav" id="dpgNav">
                <ul class="navbar-nav align-items-xl-center">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="{{ route('about') }}" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">About Us</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('about') }}">About DPG</a></li>
                            <li><a class="dropdown-item" href="{{ route('aboutvision') }}">Vision &amp; Mission</a></li>
                            <li><a class="dropdown-item" href="{{ route('ourMembers') }}">Governing Body Members</a>
                            </li>
                            <li><a class="dropdown-item" href="{{ route('ChairmanMessage') }}">Chairman Message</a></li>
                            <li><a class="dropdown-item" href="{{ route('PrincipalMessage') }}">Principal Message</a>
                            </li>
                            <li><a class="dropdown-item" href="{{ route('RegistrarMessage') }}">Registrar Message</a>
                            </li>
                            <li><a class="dropdown-item" href="{{ route('DeanMessage') }}">Dean’s Message</a></li>
                            <li><a class="dropdown-item" href="{{ route('AnnualReport') }}">Annual Report</a></li>
                            <li><a class="dropdown-item" href="{{ route('Organogram') }}">Organogram</a></li>
                            <li><a class="dropdown-item" href="{{ route('naac') }}">NAAC &amp; 2F</a></li>
                            <li><a class="dropdown-item"
                                    href="{{ route('InstitutionaldevelopmentPlan') }}">Institutional development
                                    Plan</a></li>
                            <li><a class="dropdown-item" href="{{ route('AffiliatedUniversity') }}">Affiliated
                                    University</a></li>
                            <li><a class="dropdown-item" href="{{ route('ProspectivePlan') }}">Prospective Plan</a></li>
                            <li><a class="dropdown-item" href="{{ route('SponsoringbodyCPSMTrust') }}">Sponsoring body –
                                    CPSM Trust</a></li>
                            <li><a class="dropdown-item" href="{{ route('UndertakingUGCGuidelines') }}">Undertaking –
                                    UGC Guidelines</a></li>
                            <li><a class="dropdown-item" href="{{ route('AnnualAccounts') }}">Annual Accounts</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">Admission</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('CoursesOffered') }}">Courses offered</a></li>
                            <li><a class="dropdown-item" target="_blank" rel="noopener"
                                    href="{{ route('FeeStructureEligibilityCriteria') }}">Fee Structure &amp;
                                    Eligibility Criteria</a></li>
                            <li><a class="dropdown-item" href="{{ route('SubjectCombinations') }}">Subject
                                    Combinations</a></li>
                            <li><a class="dropdown-item" href="{{ route('OnlineAdmissionForm') }}">Online Admission
                                    Form</a></li>
                            <li><a class="dropdown-item" target="_blank" rel="noopener"
                                    href="{{ route('Prospectus') }}">Prospectus</a></li>
                            <li><a class="dropdown-item" target="_blank" rel="noopener"
                                    href="{{ route('PolicyOfReservationByGovt') }}">Policy of reservation by Govt</a>
                            </li>
                            <li><a class="dropdown-item" target="_blank" rel="noopener"
                                    href="{{ route('FeeRefundPolicy') }}">Fee Refund Policy</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">Academics</a>
                        <ul class="dropdown-menu">

                            <li><a class="dropdown-item" href="{{ route('ValueAddedCourses') }}">Value Added Courses</a>
                            </li>
                            <li class="dropdown-submenu">
                                <a class="dropdown-item submenu-toggle"
                                    href="{{ route('Departments') }}">Departments</a>
                                <ul class="dropdown-menu">

                                    <li class="dropdown-submenu">
                                        <a class="dropdown-item"
                                            href="{{ route('ComputerScienceDepartment') }}">Computer Science
                                            Department</a>
                                    </li>

                                    <li class="dropdown-submenu">
                                        <a class="dropdown-item"
                                            href="{{ route('PhysicalScienceDepartment') }}">Physical Science
                                            Department</a>
                                    </li>

                                    <li class="dropdown-submenu">
                                        <a class="dropdown-item" href="{{ route('LifeScienceDepartment') }}">Life
                                            Science Department</a>
                                    </li>

                                    <li class="dropdown-submenu">
                                        <a class="dropdown-item" href="{{ route('ManagementDepartment') }}">Management
                                            Department</a>
                                    </li>

                                    <li class="dropdown-submenu">
                                        <a class="dropdown-item" href="{{ route('ArtsDepartment') }}">Arts &amp;
                                            Humanities Department</a>
                                    </li>

                                    <li class="dropdown-submenu">
                                        <a class="dropdown-item" href="{{ route('CommerceDepartment') }}">Commerce
                                            Department</a>
                                    </li>

                                    <li class="dropdown-submenu">
                                        <a class="dropdown-item" href="{{ route('JournalismDepartment') }}">Journalism
                                            and Mass Communication</a>
                                    </li>
                                </ul>
                            </li>

                            <li><a class="dropdown-item" href="{{ route('AcademicCalendar') }}">Academic Calendar</a>
                            </li>

                            {{-- Programme and Course Outcomes --}}
                            <li class="dropdown-submenu">
                                <a class="dropdown-item submenu-toggle"
                                    href="{{ route('ProgrammeCourseOutcomes') }}">Programme and Course Outcomes</a>
                                <ul class="dropdown-menu">

                                    <li class="dropdown-submenu">
                                        <a class="dropdown-item" href="{{ route('OutcomesArtsDepartment') }}">Department
                                            of Arts and Humanities</a>
                                    </li>

                                    <li class="dropdown-submenu">
                                        <a class="dropdown-item"
                                            href="{{ route('OutcomesCommerceDepartment') }}">Department of Commerce</a>
                                    </li>

                                    <li><a class="dropdown-item"
                                            href="{{ route('OutcomesComputerScience') }}">Department of Computer
                                            Science</a></li>
                                    <li><a class="dropdown-item" href="{{ route('OutcomesManagement') }}">Department of
                                            Management</a></li>

                                    <li class="dropdown-submenu">
                                        <a class="dropdown-item"
                                            href="{{ route('OutcomesScienceDepartment') }}">Department of Science</a>
                                    </li>

                                    <li><a class="dropdown-item" target="_blank" rel="noopener"
                                            href="{{ asset('/assets/front/files/programme-course-outcomes/Masters-of-Library-and-Information-Science.pdf') }}">Master
                                            of Library and Information Science</a></li>
                                </ul>
                            </li>

                            <li><a class="dropdown-item" href="{{ route('Faculty') }}">Faculty</a></li>
                            <li><a class="dropdown-item" href="{{ route('LessonPlan') }}">Lesson Plan</a></li>
                            <li><a class="dropdown-item" href="{{ route('TimeTable') }}">Time Table</a></li>
                            <li><a class="dropdown-item" href="{{ route('Committees') }}">Committees</a></li>
                            <li><a class="dropdown-item" href="{{ route('ScholarshipSchemes') }}">Scholarship
                                    Schemes</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">Infrastructure</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('ClassRooms') }}">Class Rooms</a></li>
                            <li><a class="dropdown-item" href="{{ route('ComputerLab') }}">Computer Lab</a></li>
                            <li><a class="dropdown-item" href="{{ route('Library') }}">Library</a></li>
                            <li><a class="dropdown-item" href="{{ route('ELibrary') }}">E-library</a></li>
                            <li><a class="dropdown-item" href="{{ route('ScienceArtsLab') }}">Science &amp; Arts Lab</a>
                            </li>
                            <li><a class="dropdown-item" href="{{ route('Sports') }}">Sports</a></li>
                            <li><a class="dropdown-item" href="{{ route('InnovativeLaboratories') }}">Innovative
                                    Laboratories</a></li>
                            <li><a class="dropdown-item" href="{{ route('TransportFacilities') }}">Transport
                                    Facilities</a></li>
                            <li><a class="dropdown-item" href="{{ route('MedicalFacilities') }}">Medical Facilities</a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Campus Life
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('CampusAchievements') }}">Achievements</a></li>
                            <li><a class="dropdown-item" href="{{ route('NssActivity') }}">NSS Activity</a></li>
                            <li><a class="dropdown-item" href="{{ route('Hostels') }}">Hostels</a></li>
                            <li><a class="dropdown-item" href="{{ route('CanteenCafetaria') }}">Canteen &amp;
                                    Cafetaria</a></li>
                            <li><a class="dropdown-item" href="{{ route('DifferentlyAbledFacilities') }}">Facilities for
                                    the differently Abled Persons</a></li>
                            <li><a class="dropdown-item" href="{{ route('CampusSports') }}">Sports</a></li>
                            <li><a class="dropdown-item" href="{{ route('CampusMedicalFacility') }}">Medical
                                    Facility</a></li>
                            <li><a class="dropdown-item" href="{{ route('EqualOpportunityCell') }}">Equal Opportunity
                                    Cell</a></li>
                            <li><a class="dropdown-item" href="{{ route('TrainingPlacementCell') }}">Training and
                                    Placement Cell</a></li>
                            <li><a class="dropdown-item" href="{{ route('AntiRaggingCommittee') }}">Anti- Ragging
                                    Committee</a></li>
                            <li><a class="dropdown-item" href="{{ route('InternalComplaintCommittee') }}">Internal
                                    Complaint Committee</a></li>
                            <li><a class="dropdown-item" href="{{ route('StudentGrievanceRedressalCell') }}">Student
                                    Grievance Redressal Cell</a></li>
                            <li><a class="dropdown-item" href="{{ route('InstitutionInnovationCouncil') }}">Institution
                                    Innovation Council (IIC)</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">Placement</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('PlacementDetails') }}">Placement Details</a>
                            </li>
                            <li><a class="dropdown-item" href="{{ route('PlacementOverview') }}">Overview</a></li>
                            <li><a class="dropdown-item" href="{{ route('PlacementMembers') }}">Members</a></li>
                            <li><a class="dropdown-item" href="{{ route('PlacementRegistration') }}">Registration</a>
                            </li>
                            <li><a class="dropdown-item" href="{{ route('SkillEnhancementActivities') }}">Skill
                                    Enhancement Activities</a></li>
                            <li><a class="dropdown-item" href="{{ route('OurRecruiters') }}">Our Recruiters</a></li>
                            <li><a class="dropdown-item" href="{{ route('WorkshopsAndTraining') }}">Workshops and
                                    Training</a></li>
                            <li><a class="dropdown-item" href="{{ route('PlacementActivities') }}">Placement
                                    Activities</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">IQAC</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('IqacAbout') }}">About</a></li>
                            <li><a class="dropdown-item" href="{{ route('IqacVisionMission') }}">Vision and Mission</a>
                            </li>
                            <li><a class="dropdown-item" href="{{ route('IqacMembers') }}">IQAC Members</a></li>
                            <li><a class="dropdown-item" href="{{ route('IqacQualityInitiatives') }}">Quality
                                    Initiatives/Activities</a></li>
                            <li><a class="dropdown-item" href="{{ route('IqacBestPractices') }}">Best Practices</a></li>
                            <li><a class="dropdown-item" href="{{ route('IqacPolicy') }}">Policy</a></li>
                            <li><a class="dropdown-item" href="{{ route('IqacCodeOfConduct') }}">Code of Conduct</a>
                            </li>
                            <li><a class="dropdown-item" href="{{ route('IqacCircular') }}">Circular</a></li>
                            <li><a class="dropdown-item" href="{{ route('IqacMinutesOfMeeting') }}">Minutes of
                                    Meeting</a></li>
                            <li><a class="dropdown-item" href="{{ route('IqacActionTakenReport') }}">Action Taken
                                    Report</a></li>
                            <li><a class="dropdown-item" href="{{ route('IqacAnnualReport') }}">Annual Report</a></li>
                            <li><a class="dropdown-item"
                                    href="{{ route('IqacInstitutionalDistinctiveness') }}">Institutional
                                    Distinctiveness</a></li>
                        </ul>
                    </li>
                </ul>

                <div class="dpg-nav__quick d-xl-none">
                    <p class="dpg-nav__quick-title">Quick Links</p>
                    <ul class="list-unstyled row row-cols-2 g-2 mb-0">
                        <li class="col"><a href="/">Home</a></li>
                        <li class="col"><a href="{{ route('InformationCorner') }}">Information Corner</a></li>
                        <li class="col"><a href="{{ route('InfoErpLogin') }}">ERP Login</a></li>
                        <li class="col"><a href="{{ route('ELearning') }}">E-Learning</a></li>
                        <li class="col"><a href="{{ route('PhotoGallery') }}">Gallery</a></li>
                        <li class="col"><a href="{{ route('IgnouStudyCenter') }}">IGNOU Study Center</a></li>
                        <li class="col"><a href="{{ route('InfoItep') }}">ITEP</a></li>
                        <li class="col"><a href="{{ route('InternalAssessment') }}">Examination</a></li>
                        <li class="col"><a href="{{ route('PlacementDetails') }}">Placement</a></li>
                        <li class="col"><a href="{{ route('FeedbackStudent') }}">Feedback</a></li>
                        <li class="col"><a href="{{route('ContactUs')}}">Contact Us</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </div>
</header>
<script>
(function() {
    var desktop = window.matchMedia('(min-width: 1200px)');
    var nav = document.getElementById('dpgNav');

    // Mobile/tablet: pehle tap par submenu khulega, doosre tap par page.
    // Desktop: hover Sass se hota hai, click par seedha page khulta hai.
    document.querySelectorAll('.dropdown-submenu').forEach(function(li) {
        var link = li.querySelector(':scope > .submenu-toggle');
        var menu = li.querySelector(':scope > .dropdown-menu');
        if (!link || !menu) return;

        link.addEventListener('click', function(e) {
            e.stopPropagation();
            if (desktop.matches) return;

            if (!menu.classList.contains('show')) {
                e.preventDefault();
                li.parentElement
                    .querySelectorAll(':scope > .dropdown-submenu > .dropdown-menu.show')
                    .forEach(function(m) {
                        m.classList.remove('show');
                    });
                menu.classList.add('show');
            }
        });
    });

    // Mobile menu band hone par saare khule submenu reset
    if (nav) {
        nav.addEventListener('hidden.bs.collapse', function() {
            nav.querySelectorAll('.dropdown-menu.show').forEach(function(m) {
                m.classList.remove('show');
            });
        });
    }
})();
</script>