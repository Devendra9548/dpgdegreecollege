<?php

namespace App\Http\Controllers;

use App\Models\AdmissionEnquiry;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Models\AdminInfo;
use App\Models\Blog;
use App\Models\BlogsCategory;
use App\Models\BlogSeo;
use App\Models\GlobalSeo;
use App\Models\category_blog_seo;
use App\Models\PageSeo;
use App\Models\Contact;
use App\Models\EnquireLead;
use App\Models\HomePage;
use App\Models\Career;
use App\Models\Booking;
use Illuminate\Support\Facades\DB;
use App\Mail\ContactMail;
use App\Mail\BookingMail;
use App\Mail\EnquireLeadMail;
use App\Models\ClientReview;
use Intervention\Image\Facades\Image;
use App\Mail\CareerMail;

class frontendController extends Controller
{
    function home(){
        $homepage = HomePage::all();
        $blogs = DB::table('blogs as b')
        ->select('b.id', 'b.title', 'bc.bcname', 'b.description', 'b.file', 'b.slug', 'bc.bcslug')
        ->join('blogs_categories as bc', 'b.category', '=', 'bc.id')
        ->orderBy('b.id', 'desc')
        ->get();
        return view('front.home', ['blogs'=>$blogs, 'homepage'=>$homepage]);
    }

    function ourMembers(){
        return view('front.about.members');
    }
    function DeanMessage(){
        return view('front.about.dean-message');
    }
    function about(){
        return view('front.about.about');
    }
    function naac(){
        return view('front.about.naac');
    }
    function AnnualAccounts(){
        return redirect(asset('assets/front/AnnualAccounts/Annual-Accounts.pdf'));
    }
    function InstitutionaldevelopmentPlan(){
        return redirect(asset('assets/front/InstitutionaldevelopmentPlan/Institutional-Development-Plan.pdf'));
    }
    function AffiliatedUniversity(){
        return view('front.about.affiliated-university');
    }
    function ProspectivePlan(){
        return redirect(asset('assets/front/ProspectivePlan/prospective_plan_6.2.pdf'));
    }
    function SponsoringbodyCPSMTrust(){
        return view('front.about.sponsoring-body-cpsm-trust');
    }
    function UndertakingUGCGuidelines(){
        return redirect(asset('assets/front/UndertakingUGCGuidelines/Undertaking.pdf'));
    }
    function aboutvision(){
        return view('front.about.vision-mission');
    }
    function ChairmanMessage(){
        return view('front.about.chairman-message');
    }
    function PrincipalMessage(){
        return view('front.about.principal-message');
    }
    function RegistrarMessage(){
        return view('front.about.registrar-message');
    }
    function AnnualReport(){
        return view('front.about.annual-report');
    }
    function Organogram(){
        return view('front.about.organogram');
    }
    function blogs(){
        $pageseo = PageSeo::where('pagename', 'blog')->get();
        $homepageseo = PageSeo::where('pagename', 'blog')->first();
        $gseo = GlobalSeo::find(1);
        $blog = Blog::latest()->paginate(9);
        return view('front.blogs', ['blog'=>$blog, 'pageseo'=>$pageseo,'gseo'=>$gseo,'homepageseo'=>$homepageseo]);
    }

    function CoursesOffered(){
        return view('front.admission.courses-offered');
    }
    function SubjectCombinations(){
        return view('front.admission.subject-combinations');
    }
    
function FeeStructureEligibilityCriteria(){
    return redirect(asset('assets/front/files/Fee-Structure-Eligibility-Criteria/fee-structure-2026-updated-with-eligibilty-and-intake-1-1.pdf'));
}

function OnlineAdmissionForm(){
    return view('front.admission.online-admission-form');
}

function AdmissionEnquirySubmit(Request $request)
{
    // 1. Validation
    $validated = $request->validate([
        'name'                 => ['required', 'string', 'max:100'],
        'email'                => ['required', 'email', 'max:150'],
        'phone'                => ['required', 'regex:/^[0-9+\-\s]{10,15}$/'],
        'city'                 => ['required', 'string', 'max:100'],
        'course'               => ['required', 'string', 'max:150'],
        'g-recaptcha-response' => ['required'],
    ], [
        'name.required'                 => 'Please enter your name.',
        'email.required'                => 'Please enter your e-mail.',
        'email.email'                   => 'Please enter a valid e-mail address.',
        'phone.required'                => 'Please enter your phone number.',
        'phone.regex'                   => 'Please enter a valid phone number.',
        'city.required'                 => 'Please enter your city.',
        'course.required'               => 'Please select a course.',
        'g-recaptcha-response.required' => 'Please verify that you are not a robot.',
    ]);

    // 2. reCAPTCHA verify (server side)
    $captcha = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
        'secret'   => config('services.recaptcha.secret_key'),
        'response' => $request->input('g-recaptcha-response'),
        'remoteip' => $request->ip(),
    ]);

    if (! $captcha->successful() || ! $captcha->json('success')) {
        return back()
            ->withInput()
            ->withErrors(['g-recaptcha-response' => 'reCAPTCHA verification failed. Please try again.']);
    }

    // 3. Save in database
    $enquiry = AdmissionEnquiry::create([
        'name'       => $validated['name'],
        'email'      => $validated['email'],
        'phone'      => $validated['phone'],
        'city'       => $validated['city'],
        'course'     => $validated['course'],
        'ip_address' => $request->ip(),
    ]);

    // 4. Mail to college admin (failure se form submit nahi rukega)
    try {
        $body = "New admission enquiry received\n\n"
            . "Name   : {$enquiry->name}\n"
            . "E-mail : {$enquiry->email}\n"
            . "Phone  : {$enquiry->phone}\n"
            . "City   : {$enquiry->city}\n"
            . "Course : {$enquiry->course}\n"
            . "Date   : " . $enquiry->created_at->format('d M Y, h:i A');

        Mail::raw($body, function ($message) use ($enquiry) {
            $message->to(config('mail.admission_to', 'dpgdegreecollege@gmail.com'))
                ->replyTo($enquiry->email, $enquiry->name)
                ->subject('New Admission Enquiry - ' . $enquiry->course);
        });
    } catch (\Throwable $e) {
        Log::error('Admission enquiry mail failed: ' . $e->getMessage());
    }

    // 5. Redirect back with success message
    return redirect()
        ->route('OnlineAdmissionForm')
        ->with('success', 'Thank you! Your enquiry has been submitted. We will contact you shortly.');
}

function Prospectus(){
    return redirect(asset('assets/front/files/Prospectus/DPG-Degree-Prospectus-2024-25.pdf#new_tab.pdf'));
}

function PolicyOfReservationByGovt(){
    return redirect(asset('assets/front/files/Policy-Of-Reservation-By-Govt/2.1.2-POLICY-OF-RESEVATION-BY-GOV.pdf'));
}

function FeeRefundPolicy(){
    return redirect(asset('assets/front/files/Fee-Refund-Policy/Fee-Refund-Policy.pdf#new_tab'));
}

    function contact(){
        $pageseo = PageSeo::where('pagename', 'contact-us')->get();
        $homepageseo = PageSeo::where('pagename', 'contact-us')->first();
        $gseo = GlobalSeo::find(1);
        return view('front.contact', ['pageseo'=>$pageseo,'gseo'=>$gseo,'homepageseo'=>$homepageseo]);
    }

    function termsConditions(){
        $pageseo = PageSeo::where('pagename', 'terms-and-conditions')->get();
        $homepageseo = PageSeo::where('pagename', 'terms-and-conditions')->first();
        $gseo = GlobalSeo::find(1);
        return view('front.terms-conditions', ['pageseo'=>$pageseo,'gseo'=>$gseo,'homepageseo'=>$homepageseo]);
    }
  
    
    function privacypolicy(){
        $pageseo = PageSeo::where('pagename', 'privacy-policy')->get();
        $homepageseo = PageSeo::where('pagename', 'privacy-policy')->first();
        $gseo = GlobalSeo::find(1);
        return view('front.privacy-policy', ['pageseo'=>$pageseo,'gseo'=>$gseo,'homepageseo'=>$homepageseo]);
    }

    function career(){
        $pageseo = PageSeo::where('pagename', 'career')->get();
        $homepageseo = PageSeo::where('pagename', 'career')->first();
        $gseo = GlobalSeo::find(1);
        return view('front.career', ['pageseo'=>$pageseo,'gseo'=>$gseo,'homepageseo'=>$homepageseo]);
    }
    function doctors(){
        $pageseo = PageSeo::where('pagename', 'doctors')->get();
        $homepageseo = PageSeo::where('pagename', 'doctors')->first();
        $gseo = GlobalSeo::find(1);
        return view('front.doctor', ['pageseo'=>$pageseo,'gseo'=>$gseo,'homepageseo'=>$homepageseo]);
    }
    function doctor(){
        $pageseo = PageSeo::where('pagename', 'doctor')->get();
        $homepageseo = PageSeo::where('pagename', 'doctor')->first();
        $gseo = GlobalSeo::find(1);
        return view('front.doctor-single', ['pageseo'=>$pageseo,'gseo'=>$gseo,'homepageseo'=>$homepageseo]);
    }
    function casestudies(){
        $pageseo = PageSeo::where('pagename', 'case-studies')->get();
        $homepageseo = PageSeo::where('pagename', 'case-studies')->first();
        $gseo = GlobalSeo::find(1);
        $allblog = Blog::latest()->paginate(6);
        return view('front.case-studies', ['allblog'=>$allblog, 'pageseo'=>$pageseo,'gseo'=>$gseo,'homepageseo'=>$homepageseo]);
    }

    function singleblog($slug){
        $gseo = GlobalSeo::find(1);
        $blog = Blog::where('slug', $slug)->get();
        $allblog = Blog::latest()->paginate(9);
        $pageseo = PageSeo::where('pagename', $slug)->get();
        $homepageseo = PageSeo::where('pagename', $slug)->get();
        return view('front.single-blog', ['allblog'=>$allblog, 'blog'=>$blog, 'pageseo'=>$pageseo,'gseo'=>$gseo,'homepageseo'=>$homepageseo]);
    }

    function gallery(){
        $pageseo = PageSeo::where('pagename', 'gallery')->get();
        $homepageseo = PageSeo::where('pagename', 'gallery')->get();
        $gseo = GlobalSeo::find(1);
        return view('front.gallery', ['pageseo'=>$pageseo,'gseo'=>$gseo,'homepageseo'=>$homepageseo]);
    }

    function thankyou(){
        $pageseo = PageSeo::where('pagename', 'thank-you')->get();
        $homepageseo = PageSeo::where('pagename', 'thank-you')->first();
        $gseo = GlobalSeo::find(1);
        return view('front.thank-you', ['pageseo'=>$pageseo,'gseo'=>$gseo,'homepageseo'=>$homepageseo]);
    }
    
    function submitcareer(Request $req)
    {
        $dbs = new Career();
        $name = $req->name;
        $email = $req->email;
        $phone = $req->phone;
        $designation = $req->designation;
        $dbs->name = $name;
        $dbs->email = $email;
        $dbs->phone = $phone;
        $dbs->designation = $designation;
        $origname = '';
        $originalFileName = '';

        if ($req->hasFile('cv')) {
            $file = $req->file('cv');
            $allowedExtensions = ['pdf', 'doc', 'docx'];
            $extension = strtolower($file->getClientOriginalExtension());
            if (!in_array($extension, $allowedExtensions)) {
                return back()->with('error', 'Only PDF, DOC and DOCX files are allowed.');
            }
    
            $t = time();
            $d = date('Y-m-d', $t);
    
            $originalFileName = $file->getClientOriginalName();
    
            $origname = $d . '-' . $t . '-' . $originalFileName;
    
            $customFolderPath = public_path('cv');
    
            if (!file_exists($customFolderPath)) {
                mkdir($customFolderPath, 0755, true);
            }
    
            $file->move($customFolderPath, $origname);
    
            $dbs->cv = $origname;
        }
    
        $dbs->save();
    
        $mailData = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'designation' => $designation,
            'origname' => $origname,
        ];
    
      

        if (function_exists('fastcgi_finish_request')) {

        // Browser ko response bhej do
        echo true;

        if (ob_get_level() > 0) {
            ob_end_flush();
        }

        flush();

        fastcgi_finish_request();

        // Ab mail send hoga
        $mail = Mail::to(['shubhanuforwebsite@gmail.com','Shubhnauhospital@gmail.com']);

        if (!empty($origname)) {

            $mail->send(
                (new CareerMail($mailData))
                    ->attach(public_path('cv/' . $origname), [
                        'as' => $originalFileName,
                        'mime' => mime_content_type(
                            public_path('cv/' . $origname)
                        ),
                    ])
            );

        } else {

            $mail->send(
                new CareerMail($mailData)
            );
        }

        return;
        }

    

        $mail = Mail::to(['shubhanuforwebsite@gmail.com','Shubhnauhospital@gmail.com']);

        if (!empty($origname)) {

        $mail->send(
            (new CareerMail($mailData))
                ->attach(public_path('cv/' . $origname), [
                    'as' => $originalFileName,
                    'mime' => mime_content_type(
                        public_path('cv/' . $origname)
                    ),
                ])
        );

        } else {

        $mail->send(
            new CareerMail($mailData)
        );
        }

        return true;
    }

    
    public function SubmitBooking(Request $req)
    {
        $req->validate([
           'name'       => 'required|string|max:255',
           'email'      => 'required|email|max:255',
           'phone'      => 'nullable|string|max:20',
           'service'    => 'nullable|string|max:255',
           'date'       => 'nullable',
           'comment'    => 'nullable|string|max:2000',
        ]);

        $dbs = new Booking();
    
        $dbs->name = $req->name;
        $dbs->email = $req->email;
        $dbs->phone = $req->phone;
        $dbs->service = $req->service;
        $dbs->date = $req->date;
        $dbs->comment = $req->comment;
    
        $dbs->save();
        
        $mailData = [
            'name'    => $req->name,
            'email'   => $req->email,
            'phone'   => $req->phone,
            'service' => $req->service,
            'date'    => $req->date,
            'comment' => $req->comment,
        ];
    
        if (function_exists('fastcgi_finish_request')) {
            echo true;

        if (ob_get_level() > 0) {
            ob_end_flush();
        }

        flush();
        fastcgi_finish_request();

        Mail::to(['shubhanuforwebsite@gmail.com','Shubhnauhospital@gmail.com'])
            ->send(new BookingMail($mailData));

        return;
        }
    
        Mail::to(['shubhanuforwebsite@gmail.com','Shubhnauhospital@gmail.com'])
            ->send(new BookingMail($mailData));
    
        return true;
    }

    function SubmitContact(Request $req)
    {
        $req->validate([
            'fullname'       => 'required|string|max:255',
            'email'      => 'required|email|max:255',
            'phone'      => 'nullable|string|max:20',
            'subject'    => 'nullable|string|max:255',
            'message'    => 'nullable|string|max:2000',
         ]);
 
         $dbs = new Contact();
     
         $dbs->fullname = $req->fullname;
         $dbs->email = $req->email;
         $dbs->phone = $req->phone;
         $dbs->subject = $req->subject;
         $dbs->message = $req->message;
     
         $dbs->save();
         
         $mailData = [
             'fullname' => $req->fullname,
             'email'    => $req->email,
             'phone'    => $req->phone,
             'subject'  => $req->subject,
             'message'  => $req->message,
         ];
     
         if (function_exists('fastcgi_finish_request')) {
             echo true;
 
         if (ob_get_level() > 0) {
             ob_end_flush();
         }
 
         flush();
         fastcgi_finish_request();
 
         Mail::to(['shubhanuforwebsite@gmail.com','Shubhnauhospital@gmail.com'])
             ->send(new ContactMail($mailData));
 
         return;
         }
     
         Mail::to(['shubhanuforwebsite@gmail.com','Shubhnauhospital@gmail.com'])
             ->send(new ContactMail($mailData));
     
         return true;

    }

private function comingSoon(string $title)
{
    return view('front.academics.placeholder', ['title' => $title]);
}

function ValueAddedCourses(){ return view('front.academics.value-added-courses'); }

function Departments(){ return view('front.academics.departments.department'); }

function PhysicalScienceDepartment(){ return view('front.academics.departments.physical-science-departments'); }
function LifeScienceDepartment(){ return view('front.academics.departments.life-science-departments'); }
function ComputerScienceDepartment(){ return view('front.academics.departments.computer-science-departments'); }
function ManagementDepartment(){ return view('front.academics.departments.management-science-departments'); }
function ArtsDepartment(){ return view('front.academics.departments.arts-science-departments'); }
function CommerceDepartment(){ return view('front.academics.departments.commerce-science-departments'); }
function JournalismDepartment(){ return view('front.academics.departments.journalism-science-departments'); }

function AcademicCalendar(){ return view('front.academics.academic-calendar'); }

// ---------- Programme and Course Outcomes ----------
function ProgrammeCourseOutcomes(){ return view('front.academics.programme-and-course-outcomes.programme-and-course-outcomes'); }

function OutcomesArtsDepartment(){ return view('front.academics.programme-and-course-outcomes.department-of-arts-and-humanities'); }
function OutcomesCommerceDepartment(){ return view('front.academics.programme-and-course-outcomes.department-of-commerce'); }
function OutcomesComputerScience(){ return view('front.academics.programme-and-course-outcomes.department-of-computer-science'); }
function OutcomesManagement(){ return view('front.academics.programme-and-course-outcomes.department-of-management'); }
function OutcomesScienceDepartment(){ return view('front.academics.programme-and-course-outcomes.department-of-science'); }

function Faculty(){ return view('front.academics.faculty'); }

function LessonPlan(){ return view('front.academics.lesson-plan'); }
function TimeTable(){ return view('front.academics.time-table'); }

function Committees(){ return view('front.academics.committees'); }
function ScholarshipSchemes(){ return view('front.academics.scholarship-schemes'); }

function ClassRooms(){ return view('front.infrastructure.class-rooms'); }
function ComputerLab(){ return view('front.infrastructure.computer-lab'); }
function Library(){ return view('front.infrastructure.library'); }
function ELibrary(){ return view('front.infrastructure.e-library'); }
function ScienceArtsLab(){ return view('front.infrastructure.science-arts-lab'); }
function Sports(){ return view('front.infrastructure.sports'); }
function InnovativeLaboratories(){ return view('front.infrastructure.innovative-laboratories'); }
function TransportFacilities(){ return view('front.infrastructure.transport-facilities'); }
function MedicalFacilities(){ return view('front.infrastructure.medical-facilities'); }

function PlacementDetails(){ return view('front.placement.placement-details'); }
function PlacementOverview(){ return view('front.placement.overview'); }
function PlacementMembers(){ return view('front.placement.members'); }
function PlacementRegistration(){ return view('front.placement.registration'); }
function SkillEnhancementActivities(){ return view('front.placement.skill-enhancement-activities'); }
function OurRecruiters(){ return view('front.placement.our-recruiters'); }
function WorkshopsAndTraining(){ return view('front.placement.workshops-and-training'); }
function PlacementActivities(){ return view('front.placement.placement-activities'); }

function IqacAbout(){ return view('front.iqac.about'); }
function IqacVisionMission(){ return view('front.iqac.vision-and-mission'); }
function IqacMembers(){ return view('front.iqac.iqac-members'); }
function IqacQualityInitiatives(){ return view('front.iqac.quality-initiatives-activities'); }
function IqacBestPractices(){ return view('front.iqac.best-practices'); }
function IqacPolicy(){ return view('front.iqac.policy'); }
function IqacCodeOfConduct(){ return view('front.iqac.code-of-conduct'); }
function IqacCircular(){ return view('front.iqac.circular'); }
function IqacMinutesOfMeeting(){ return view('front.iqac.minutes-of-meeting'); }
function IqacActionTakenReport(){ return view('front.iqac.action-taken-report'); }
function IqacAnnualReport(){ return view('front.iqac.annual-report'); }
function IqacInstitutionalDistinctiveness(){ return view('front.iqac.institutional-distinctiveness'); }

public function CampusAchievements()
{
    return view('front.campus-life.achievements');
}

public function NssActivity()
{
    return view('front.campus-life.nss-activity');
}

public function Hostels()
{
    return view('front.campus-life.hostels');
}

public function CanteenCafetaria()
{
    return view('front.campus-life.canteen-and-cafetaria');
}

public function DifferentlyAbledFacilities()
{
    return view('front.campus-life.differently-abled-facilities');
}

public function CampusSports()
{
    return view('front.campus-life.sports');
}

public function CampusMedicalFacility()
{
    return view('front.campus-life.medical-facility');
}

public function EqualOpportunityCell()
{
    return view('front.campus-life.equal-opportunity-cell');
}

public function TrainingPlacementCell()
{
    return view('front.campus-life.training-and-placement-cell');
}

public function AntiRaggingCommittee()
{
    return view('front.campus-life.anti-ragging-committee');
}

public function InternalComplaintCommittee()
{
    return view('front.campus-life.internal-complaint-committee');
}

public function StudentGrievanceRedressalCell()
{
    return view('front.campus-life.student-grievance-redressal-cell');
}

public function InstitutionInnovationCouncil()
{
    return view('front.campus-life.institution-innovation-council');
}

    public function InformationCorner()
    {
        return view('front.information-corner.index');
    }

    public function AlumniAssociation()
    {
        return view('front.alumni.alumni-association');
    }

    public function AlumniMemorandumOfAssociation()
    {
        return view('front.alumni.memorandum-of-association');
    }

    public function AlumniDissolutionOfSociety()
    {
        return view('front.alumni.dissolution-of-the-society');
    }

    public function AlumniAmalgamationOfSociety()
    {
        return view('front.alumni.amalgamation-of-the-society');
    }

    public function AlumniOfficeBearers()
    {
        return view('front.alumni.office-bearers');
    }

    public function ProudAlumni()
    {
        return view('front.alumni.proud-alumni');
    }

    public function AlumniGallery()
    {
        return view('front.alumni.gallery');
    }

    public function AlumniList()
    {
        return view('front.alumni.alumni-list');
    }

    public function AlumniFeedback()
    {
        return view('front.alumni.alumni-feedback');
    }

    public function ResearchActivities()
    {
        return view('front.research.activities');
    }

    public function ResearchAndDevelopmentCell()
    {
        return view('front.research.research-and-development-cell');
    }

    public function ResearchActivitiesWithCollaborationMou()
    {
        return view('front.research.activities-with-collaboration-mou');
    }

    public function InnovationEntrepreneurshipClub()
    {
        return view('front.research.innovation-and-entrepreneurship-club');
    }

    public function ResearchCollaborationMou()
    {
        return view('front.research.collaboration-mou');
    }

    public function NaacSsrWithDvv()
    {
        return view('front.naac.ssr-with-dvv');
    }

    public function NaacGradeACertificate()
    {
        return view('front.naac.grade-a-certificate-of-accreditation');
    }

    public function NaacAqar202223()
    {
        return view('front.naac.aqar-2022-23');
    }

    public function NaacAqar202324()
    {
        return view('front.naac.aqar-2023-24');
    }

    public function FeedbackStudent()
    {
        return view('front.feedback.student');
    }

    public function FeedbackTeacher()
    {
        return view('front.feedback.teacher');
    }

    public function FeedbackAlumni()
    {
        return view('front.feedback.alumni');
    }

    public function FeedbackEmployer()
    {
        return view('front.feedback.employer');
    }

    public function StudentSatisfactionSurvey()
    {
        return view('front.feedback.student-satisfaction-survey');
    }

    public function FeedbackActionTakenStudent()
    {
        return view('front.feedback.action-taken-report.student');
    }

    public function FeedbackActionTakenTeacher()
    {
        return view('front.feedback.action-taken-report.teacher');
    }

    public function FeedbackQuestionnaire()
    {
        return view('front.feedback.questionnaire');
    }

    public function ExaminationSyllabus()
    {
        return view('front.examination.syllabus');
    }

    public function ExaminationDatesheet()
    {
        return view('front.examination.datesheet');
    }

    public function ExaminationResult()
    {
        return view('front.examination.result');
    }

    public function InternalAssessment()
    {
        return view('front.examination.internal-assessment');
    }

    public function PhotoGallery()
    {
        return view('front.gallery.photo-gallery');
    }

    public function VideoGallery()
    {
        return view('front.gallery.video-gallery');
    }

    public function InfoEGovernanceReport()
    {
        return view('front.information-corner.e-governance-report');
    }

    public function InfoAntiRaggingCommittee()
    {
        return view('front.information-corner.anti-ragging-committee');
    }

    public function InfoErpLogin()
    {
        return view('front.information-corner.erp-login-links');
    }

    public function InfoVacancy2024()
    {
        return view('front.information-corner.vacancy-2024');
    }

    public function InfoItep()
    {
        return view('front.information-corner.itep');
    }

    public function InfoDvvClarification122()
    {
        return view('front.information-corner.dvv-clarification-1-2-2');
    }

    public function InfoAzadiKaAmritMahotsav()
    {
        return view('front.information-corner.azadi-ka-amrit-mahotsav');
    }

    public function InfoFacultyEmpowermentFinancialAssistance632()
    {
        return view('front.information-corner.faculty-empowerment-financial-assistance-6-3-2');
    }

    public function InfoFacultyEmpowermentParticipation633()
    {
        return view('front.information-corner.faculty-empowerment-participation-6-3-3');
    }

    public function InfoIqacQualityAssurance652()
    {
        return view('front.information-corner.iqac-quality-assurance-initiative-6-5-2');
    }

    public function InfoInternalComplaintCommittee()
    {
        return view('front.information-corner.internal-complaint-committee');
    }

    public function InfoErpTraining622()
    {
        return view('front.information-corner.erp-training-6-2-2');
    }

    public function InfoExtendedProfile()
    {
        return view('front.information-corner.extended-profile');
    }

    public function InfoKeyIndicator61()
    {
        return view('front.information-corner.key-indicator-6-1');
    }

    public function InfoHowToReachUs()
    {
        return view('front.information-corner.how-to-reach-us');
    }

    public function InfoBtechAiml()
    {
        return view('front.information-corner.btech-aiml');
    }

    public function InfoBtechCs()
    {
        return view('front.information-corner.btech-cs');
    }

    public function InfoBtechMe()
    {
        return view('front.information-corner.btech-me');
    }

    public function InfoBtechEce()
    {
        return view('front.information-corner.btech-ece');
    }

    public function InfoKeyIndicator11()
    {
        return view('front.information-corner.key-indicator-1-1');
    }

    public function InfoCampusTour()
    {
        return view('front.information-corner.campus-tour');
    }

    public function InfoIgnou()
    {
        return view('front.information-corner.ignou');
    }

    public function InfoKeyIndicator12()
    {
        return view('front.information-corner.key-indicator-1-2');
    }

    public function InfoKeyIndicator13()
    {
        return view('front.information-corner.key-indicator-1-3');
    }

    public function InfoKeyIndicator14()
    {
        return view('front.information-corner.key-indicator-1-4');
    }

    public function InfoSessional()
    {
        return view('front.information-corner.sessional');
    }

    public function InfoInstitutionalValues71()
    {
        return view('front.information-corner.institutional-values-7-1');
    }

    public function InfoFacilitiesInitiatives712()
    {
        return view('front.information-corner.facilities-and-initiatives-7-1-2');
    }

    public function InfoQualityAudits713()
    {
        return view('front.information-corner.quality-audits-7-1-3');
    }

    public function InfoInclusionHumanValues714()
    {
        return view('front.information-corner.inclusion-human-values-7-1-4');
    }

    public function InfoBestPractices72()
    {
        return view('front.information-corner.best-practices-7-2');
    }

    public function InfoInstitutionalDistinctiveness73()
    {
        return view('front.information-corner.institutional-distinctiveness-7-3');
    }

    public function InfoKeyIndicator31()
    {
        return view('front.information-corner.key-indicator-3-1');
    }

    public function InfoKeyIndicator32()
    {
        return view('front.information-corner.key-indicator-3-2');
    }

    public function InfoKeyIndicator33()
    {
        return view('front.information-corner.key-indicator-3-3');
    }

    public function InfoKeyIndicator34()
    {
        return view('front.information-corner.key-indicator-3-4');
    }

    public function InfoKeyIndicator35()
    {
        return view('front.information-corner.key-indicator-3-5');
    }

    public function InfoKeyIndicator41()
    {
        return view('front.information-corner.key-indicator-4-1');
    }

    public function InfoSupportingDocument()
    {
        return view('front.information-corner.supporting-document');
    }

    public function InfoStrategyDevelopment621()
    {
        return view('front.information-corner.strategy-development-deployment-6-2-1');
    }

    public function InfoLibraryLearningResource42()
    {
        return view('front.information-corner.library-as-learning-resource-4-2');
    }

    public function InfoFacultyWelfareMeasures631()
    {
        return view('front.information-corner.faculty-welfare-measures-6-3-1');
    }

    public function InfoSsrMasterLink()
    {
        return view('front.information-corner.ssr-master-link');
    }

    public function InfoEGovernanceImplementation622()
    {
        return view('front.information-corner.implementation-of-e-governance-6-2-2');
    }

    public function InfoItInfrastructure43()
    {
        return view('front.information-corner.it-infrastructure-4-3');
    }

    public function InfoCampusMaintenance44()
    {
        return view('front.information-corner.campus-infrastructure-maintenance-4-4');
    }

    public function InfoKeyIndicator21()
    {
        return view('front.information-corner.key-indicator-2-1');
    }

    public function InfoKeyIndicator22()
    {
        return view('front.information-corner.key-indicator-2-2');
    }

    public function InfoKeyIndicator23()
    {
        return view('front.information-corner.key-indicator-2-3');
    }

    public function InfoKeyIndicator24()
    {
        return view('front.information-corner.key-indicator-2-4');
    }

    public function InfoKeyIndicator25()
    {
        return view('front.information-corner.key-indicator-2-5');
    }

    public function InfoKeyIndicator26()
    {
        return view('front.information-corner.key-indicator-2-6');
    }

    public function InfoKeyIndicator27()
    {
        return view('front.information-corner.key-indicator-2-7');
    }

    public function InfoGrievanceRedressalCell()
    {
        return view('front.information-corner.grievance-redressal-cell');
    }

    public function InfoBlog()
    {
        return view('front.information-corner.blog');
    }

    public function InfoMathematicsDepartment()
    {
        return view('front.information-corner.mathematics-department');
    }

    public function InfoPhysicsDepartment()
    {
        return view('front.information-corner.physics-department');
    }

    public function InfoChemistryDepartment()
    {
        return view('front.information-corner.chemistry-department');
    }

    public function InfoZoologyDepartment()
    {
        return view('front.information-corner.zoology-department');
    }

    public function InfoBotanyDepartment()
    {
        return view('front.information-corner.botany-department');
    }

    public function InfoBioChemistryDepartment()
    {
        return view('front.information-corner.bio-chemistry-department');
    }

    public function InfoAlumniRegistration()
    {
        return view('front.information-corner.alumni-registration');
    }

    public function InfoCriteria3()
    {
        return view('front.information-corner.criteria-3');
    }

    public function InfoAicteLoaEoa()
    {
        return view('front.information-corner.aicte-loa-eoa');
    }

    public function InfoAicteWorkshop2025()
    {
        return view('front.information-corner.aicte-workshop-july-2025');
    }

    public function InfoAnnualReport()
    {
        return view('front.information-corner.annual-report');
    }

    public function InfoIreed()
    {
        return view('front.information-corner.ireed');
    }

    public function InfoPhdAdmission202627()
    {
        return view('front.information-corner.phd-admission-2026-27');
    }

    public function InfoPrivacyPolicy()
    {
        return view('front.information-corner.privacy-policy');
    }

    public function ELearning()
    {
        return view('front.other-pages.e-learning');
    }

    public function IgnouStudyCenter()
    {
        return view('front.other-pages.ignou-study-center');
    }

    public function ContactUs()
    {
        return view('front.other-pages.contact-us');
    }

}