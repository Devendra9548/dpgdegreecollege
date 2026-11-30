<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\backendController;
use App\Http\Controllers\frontendController;
use App\Http\Controllers\InstagramController;
use App\Livewire\Back\Dashboard;
use App\Livewire\Back\Blogs;
use App\Livewire\Back\BlogCategory;
use App\Livewire\Back\Messages;
use App\Livewire\Back\Profile;
use App\Livewire\Back\Settings;
use App\Livewire\Back\Users;
use App\Models\Blog;
use Carbon\Carbon;

Route::get('/', [frontendController::class, 'home'])->name('home');
Route::get('about-us', [frontendController::class, 'about'])->name('about');
Route::get('about-us/vision-and-mission', [frontendController::class, 'aboutvision'])->name('aboutvision');
Route::get('about-us/our-members', [frontendController::class, 'ourMembers'])->name('ourMembers');
Route::get('about-us/chairmans-message', [frontendController::class, 'ChairmanMessage'])->name('ChairmanMessage');
Route::get('about-us/principals-message/', [frontendController::class, 'PrincipalMessage'])->name('PrincipalMessage');
Route::get('about-us/registrars-message', [frontendController::class, 'RegistrarMessage'])->name('RegistrarMessage');
Route::get('about-us/naac', [frontendController::class, 'naac'])->name('naac');
Route::get('about-us/dean-message', [frontendController::class, 'DeanMessage'])->name('DeanMessage');
Route::get('about-us/annual-report', [frontendController::class, 'AnnualReport'])->name('AnnualReport');
Route::get('about-us/annual-accounts', [frontendController::class, 'AnnualAccounts'])->name('AnnualAccounts');
Route::get('about-us/institutional-development-plan', [frontendController::class, 'InstitutionaldevelopmentPlan'])->name('InstitutionaldevelopmentPlan');
Route::get('about-us/affiliated-university', [frontendController::class, 'AffiliatedUniversity'])->name('AffiliatedUniversity');
Route::get('about-us/prospective-plan', [frontendController::class, 'ProspectivePlan'])->name('ProspectivePlan');
Route::get('about-us/sponsoring-body-cpsm-trust', [frontendController::class, 'SponsoringbodyCPSMTrust'])->name('SponsoringbodyCPSMTrust');
Route::get('about-us/undertaking-ugc-guidelines', [frontendController::class, 'UndertakingUGCGuidelines'])->name('UndertakingUGCGuidelines');
Route::get('about-us/organogram', [frontendController::class, 'Organogram'])->name('Organogram');
Route::get('admission/courses-offered', [frontendController::class, 'CoursesOffered'])->name('CoursesOffered');
Route::get('admission/fee-structure-2026-updated-with-eligibilty-and-intake-1-1', [frontendController::class, 'FeeStructureEligibilityCriteria'])->name('FeeStructureEligibilityCriteria');
Route::get('admission/subject-combinations', [frontendController::class, 'SubjectCombinations'])->name('SubjectCombinations');
Route::get('admission', [frontendController::class, 'OnlineAdmissionForm'])->name('OnlineAdmissionForm');
Route::post('admission/enquiry-submit', [frontendController::class, 'AdmissionEnquirySubmit'])
    ->middleware('throttle:5,1')
    ->name('AdmissionEnquirySubmit');
Route::get('admission/DPG-Degree-Prospectus-2024-25', [frontendController::class, 'Prospectus'])->name('Prospectus');
Route::get('admission/2.1.2-POLICY-OF-RESEVATION-BY-GOV', [frontendController::class, 'PolicyOfReservationByGovt'])->name('PolicyOfReservationByGovt');
Route::get('admission/Fee-Refund-Policy', [frontendController::class, 'FeeRefundPolicy'])->name('FeeRefundPolicy');

Route::prefix('academics')->controller(frontendController::class)->group(function () {

    Route::get('value-added-courses', 'ValueAddedCourses')->name('ValueAddedCourses');

    // Departments
    Route::get('departments', 'Departments')->name('Departments');

    Route::get('departments/physical-science', 'PhysicalScienceDepartment')->name('PhysicalScienceDepartment');
    Route::get('departments/physical-science/activities', 'PhysicalScienceActivities')->name('PhysicalScienceActivities');

    Route::get('departments/life-science', 'LifeScienceDepartment')->name('LifeScienceDepartment');
    Route::get('departments/life-science/profile', 'LifeScienceProfile')->name('LifeScienceProfile');
    Route::get('departments/life-science/activities', 'LifeScienceActivities')->name('LifeScienceActivities');
    Route::get('departments/life-science/faculty', 'LifeScienceFaculty')->name('LifeScienceFaculty');
    Route::get('departments/life-science/courses-offered', 'LifeScienceCoursesOffered')->name('LifeScienceCoursesOffered');

    Route::get('departments/computer-science', 'ComputerScienceDepartment')->name('ComputerScienceDepartment');
    Route::get('departments/computer-science/profile', 'ComputerProfile')->name('ComputerProfile');
    Route::get('departments/computer-science/faculty', 'ComputerFaculty')->name('ComputerFaculty');
    Route::get('departments/computer-science/activities', 'ComputerActivities')->name('ComputerActivities');

    Route::get('departments/management', 'ManagementDepartment')->name('ManagementDepartment');
    Route::get('departments/management/profile', 'ManagementProfile')->name('ManagementProfile');
    Route::get('departments/management/faculty', 'ManagementFaculty')->name('ManagementFaculty');

    Route::get('departments/arts-humanities', 'ArtsDepartment')->name('ArtsDepartment');
    Route::get('departments/arts-humanities/profile', 'ArtsProfile')->name('ArtsProfile');
    Route::get('departments/arts-humanities/faculty', 'ArtsFaculty')->name('ArtsFaculty');
    Route::get('departments/arts-humanities/activities', 'ArtsActivities')->name('ArtsActivities');

    Route::get('departments/commerce', 'CommerceDepartment')->name('CommerceDepartment');
    Route::get('departments/commerce/profile', 'CommerceProfile')->name('CommerceProfile');
    Route::get('departments/commerce/faculty', 'CommerceFaculty')->name('CommerceFaculty');
    Route::get('departments/commerce/activities', 'CommerceActivities')->name('CommerceActivities');

    Route::get('departments/journalism-mass-communication', 'JournalismDepartment')->name('JournalismDepartment');
    Route::get('departments/journalism-mass-communication/profile', 'JournalismProfile')->name('JournalismProfile');
    Route::get('departments/journalism-mass-communication/faculty', 'JournalismFaculty')->name('JournalismFaculty');

    // Academic Calendar
    Route::get('academic-calendar', 'AcademicCalendar')->name('AcademicCalendar');

    // Programme and Course Outcomes
    Route::get('programme-and-course-outcomes', 'ProgrammeCourseOutcomes')->name('ProgrammeCourseOutcomes');
    Route::get('programme-and-course-outcomes/arts-humanities', 'OutcomesArtsDepartment')->name('OutcomesArtsDepartment');
    Route::get('programme-and-course-outcomes/arts-humanities/pg', 'OutcomesArtsPG')->name('OutcomesArtsPG');
    Route::get('programme-and-course-outcomes/arts-humanities/ug', 'OutcomesArtsUG')->name('OutcomesArtsUG');
    Route::get('programme-and-course-outcomes/commerce', 'OutcomesCommerceDepartment')->name('OutcomesCommerceDepartment');
    Route::get('programme-and-course-outcomes/commerce/ug', 'OutcomesCommerceUG')->name('OutcomesCommerceUG');
    Route::get('programme-and-course-outcomes/computer-science', 'OutcomesComputerScience')->name('OutcomesComputerScience');
    Route::get('programme-and-course-outcomes/management', 'OutcomesManagement')->name('OutcomesManagement');
    Route::get('programme-and-course-outcomes/science', 'OutcomesScienceDepartment')->name('OutcomesScienceDepartment');
    Route::get('programme-and-course-outcomes/science/pg', 'OutcomesSciencePG')->name('OutcomesSciencePG');
    Route::get('programme-and-course-outcomes/science/ug', 'OutcomesScienceUG')->name('OutcomesScienceUG');
    Route::get('programme-and-course-outcomes/science/ug-hons', 'OutcomesScienceUGHons')->name('OutcomesScienceUGHons');

    // Faculty
    Route::get('faculty', 'Faculty')->name('Faculty');
    Route::get('faculty/administrative', 'FacultyAdministrative')->name('FacultyAdministrative');
    Route::get('faculty/teaching-staff', 'FacultyTeaching')->name('FacultyTeaching');
    Route::get('faculty/non-teaching-staff', 'FacultyNonTeaching')->name('FacultyNonTeaching');

    // Others
    Route::get('lesson-plan', 'LessonPlan')->name('LessonPlan');
    Route::get('time-table', 'TimeTable')->name('TimeTable');

    // Committees
    Route::get('committees', 'Committees')->name('Committees');
    Route::get('committees/2025-26', 'Committee202526')->name('Committee202526');
    Route::get('committees/2025-26/statutory-committees', 'StatutoryCommittees')->name('StatutoryCommittees');

    Route::get('scholarship-schemes', 'ScholarshipSchemes')->name('ScholarshipSchemes');
});

Route::get('contact-us', [frontendController::class, 'contact'])->name('contact');
Route::get('career', [frontendController::class, 'career'])->name('career');
Route::post('career', [frontendController::class, 'submitcareer']);
Route::post('booking', [frontendController::class, 'SubmitBooking']);
Route::post('submit-form', [frontendController::class, 'SubmitContact']);
Route::get('gallery', [frontendController::class, 'gallery'])->name('gallery');
Route::get('case-studies', [frontendController::class, 'casestudies'])->name('casestudies');
Route::get('privacy-policy', [frontendController::class, 'privacypolicy'])->name('privacypolicy');
Route::get('doctors', [frontendController::class, 'doctors'])->name('doctors');
Route::get('/doctors/{slug}', [frontendController::class, 'doctor'])->name('doctor.single');
Route::get('thank-you', [frontendController::class, 'thankyou'])->name('thankyou');
Route::get('terms-and-conditions', [frontendController::class, 'termsConditions'])->name('termsConditions');
Route::get('blog', [frontendController::class, 'blogs'])->name('blogs');
Route::get('blog/{slug}', [frontendController::class, 'singleblog'])->name('singleblog');
Route::get('/sitemap.xml', function () {
    $blogs = Blog::where('status', 1)->latest()->get();

    $staticLastmod = '2026-10-06T18:30:00+00:00';

    // [url, priority]
    $pages = [
        ['/',                    '1.0000'],
        ['/contact-us',          '0.8000'],
        ['/about',               '0.8000'],
        ['/gallery',             '0.8000'],
        ['/case-studies',        '0.8000'],
        ['/blog',                '0.8000'],
        ['/career',              '0.8000'],
        ['/terms-and-conditions','0.8000'],
        ['/privacy-policy',      '0.8000'],
    ];

    $xml  = '<' . '?xml version="1.0" encoding="UTF-8"?' . '>' . "\n\n";
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n\n";

    foreach ($pages as [$path, $priority]) {
        $xml .= "  <url>\n";
        $xml .= '       <loc>' . e(url($path)) . "</loc>\n";
        $xml .= '       <lastmod>' . $staticLastmod . "</lastmod>\n";
        $xml .= '       <priority>' . $priority . "</priority>\n";
        $xml .= "  </url>\n";
    }

    foreach ($blogs as $blog) {
      try {
        $lastmod = $blog->updated_at
            ? Carbon::parse($blog->updated_at)->utc()->format('Y-m-d\TH:i:sP')
            : $staticLastmod;
    } catch (\Exception $e) {
        $lastmod = $staticLastmod;
    }

        $xml .= "  <url>\n";
        $xml .= '       <loc>' . e(url('/blog/' . $blog->slug)) . "</loc>\n";
        $xml .= '       <lastmod>' . $lastmod . "</lastmod>\n";
        $xml .= "       <priority>0.6000</priority>\n";
        $xml .= "  </url>\n";
    }

    $xml .= '</urlset>';

    return response($xml, 200)->header('Content-Type', 'application/xml');
});

Route::get('/instagram-feed', [InstagramController::class, 'feed'])
    ->name('instagram.feed');

Route::prefix('ds-admin')->group(function(){
  Route::get('/', [backendController::class, 'login'])->name('login');
  Route::post('/', [backendController::class, 'checklogin']);
  Route::get('dashboard', Dashboard::class)->name('dashboard')->middleware('auth');
  Route::get('blogs', Blogs::class)->name('admin.blogs')->middleware('auth');
  Route::get('blogs-category', BlogCategory::class)->name('admin.blogcategory')->middleware('auth');
  Route::post('add-blog-category', [backendController::class, 'addBlogCategory'])->middleware('auth');
  Route::post('delete-blog-category', [backendController::class, 'deleteBlogCategory'])->middleware('auth');
  Route::post('update-blog-category', [backendController::class, 'updateBlogCategory'])->middleware('auth');
  Route::get('messages', Messages::class)->name('admin.messages')->middleware('auth');
  Route::get('profile', Profile::class)->name('admin.profile')->middleware('auth');
  Route::get('settings', Settings::class)->name('admin.settings')->middleware('auth');
  Route::get('users', Users::class)->name('admin.users')->middleware('auth');
  Route::get('logout', [backendController::class, 'logout'])->name('logout');
  Route::post('add-blog', [backendController::class, 'addBlog']);
  Route::post('update-blog', [backendController::class, 'updateBlog']);
  Route::post('delete-blog', [backendController::class, 'deleteBlog']);
});



