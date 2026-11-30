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

    // Jab tak real page nahi bana, sab isi dummy view par jayenge.
// Page banne par us function me apna view naam daal dena.
private function comingSoon(string $title)
{
    return view('front.academics.placeholder', ['title' => $title]);
}

// ---------- Value Added Courses ----------
function ValueAddedCourses(){ return view('front.academics.value-added-courses'); }

// ---------- Departments ----------
function Departments(){ return $this->comingSoon('Departments'); }

function PhysicalScienceDepartment(){ return $this->comingSoon('Physical Science Department'); }
function PhysicalScienceActivities(){ return $this->comingSoon('Physical Science Activities'); }

function LifeScienceDepartment(){ return $this->comingSoon('Life Science Department'); }
function LifeScienceProfile(){ return $this->comingSoon('Life Science Department Profile'); }
function LifeScienceActivities(){ return $this->comingSoon('Life Science Activities'); }
function LifeScienceFaculty(){ return $this->comingSoon('Life Science Faculty'); }
function LifeScienceCoursesOffered(){ return $this->comingSoon('Life Science Courses Offered'); }

function ComputerScienceDepartment(){ return $this->comingSoon('Computer Science Department'); }
function ComputerProfile(){ return $this->comingSoon('Computer Science Department Profile'); }
function ComputerFaculty(){ return $this->comingSoon('Computer Science Faculty'); }
function ComputerActivities(){ return $this->comingSoon('Computer Science Activities'); }

function ManagementDepartment(){ return $this->comingSoon('Management Department'); }
function ManagementProfile(){ return $this->comingSoon('Management Department Profile'); }
function ManagementFaculty(){ return $this->comingSoon('Management Faculty'); }

function ArtsDepartment(){ return $this->comingSoon('Arts & Humanities Department'); }
function ArtsProfile(){ return $this->comingSoon('Arts & Humanities Department Profile'); }
function ArtsFaculty(){ return $this->comingSoon('Arts & Humanities Faculty'); }
function ArtsActivities(){ return $this->comingSoon('Arts & Humanities Activities'); }

function CommerceDepartment(){ return $this->comingSoon('Commerce Department'); }
function CommerceProfile(){ return $this->comingSoon('Commerce Department Profile'); }
function CommerceFaculty(){ return $this->comingSoon('Commerce Faculty'); }
function CommerceActivities(){ return $this->comingSoon('Commerce Activities'); }

function JournalismDepartment(){ return $this->comingSoon('Journalism and Mass Communication'); }
function JournalismProfile(){ return $this->comingSoon('Journalism Department Profile'); }
function JournalismFaculty(){ return $this->comingSoon('Journalism Faculty'); }

// ---------- Academic Calendar ----------
function AcademicCalendar(){ return $this->comingSoon('Academic Calendar'); }

// ---------- Programme and Course Outcomes ----------
function ProgrammeCourseOutcomes(){ return $this->comingSoon('Programme and Course Outcomes'); }
function OutcomesArtsDepartment(){ return $this->comingSoon('Outcomes: Arts and Humanities'); }
function OutcomesArtsPG(){ return $this->comingSoon('PG Arts and Humanities Outcomes'); }
function OutcomesArtsUG(){ return $this->comingSoon('UG Arts and Humanities Outcomes'); }
function OutcomesCommerceDepartment(){ return $this->comingSoon('Outcomes: Commerce'); }
function OutcomesCommerceUG(){ return $this->comingSoon('UG Commerce Outcomes'); }
function OutcomesComputerScience(){ return $this->comingSoon('Computer Science Outcomes'); }
function OutcomesManagement(){ return $this->comingSoon('Management Outcomes'); }
function OutcomesScienceDepartment(){ return $this->comingSoon('Outcomes: Science'); }
function OutcomesSciencePG(){ return $this->comingSoon('PG Science Outcomes'); }
function OutcomesScienceUG(){ return $this->comingSoon('UG Science Outcomes'); }
function OutcomesScienceUGHons(){ return $this->comingSoon('UG Science (Hons) Outcomes'); }

// ---------- Faculty ----------
function Faculty(){ return $this->comingSoon('Faculty'); }
function FacultyAdministrative(){ return $this->comingSoon('Administrative Staff'); }
function FacultyTeaching(){ return $this->comingSoon('Teaching Staff'); }
function FacultyNonTeaching(){ return $this->comingSoon('Non-Teaching Staff'); }

// ---------- Others ----------
function LessonPlan(){ return $this->comingSoon('Lesson Plan'); }
function TimeTable(){ return $this->comingSoon('Time Table'); }

// ---------- Committees ----------
function Committees(){ return $this->comingSoon('Committees'); }
function Committee202526(){ return $this->comingSoon('Committee 2025-26'); }
function StatutoryCommittees(){ return $this->comingSoon('Statutory Committees'); }

function ScholarshipSchemes(){ return $this->comingSoon('Scholarship Schemes'); }


}