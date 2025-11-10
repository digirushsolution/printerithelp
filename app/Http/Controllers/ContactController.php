<?php
namespace App\Http\Controllers;

use App\Models\AllContact;
use App\Models\Blog;
use App\Models\BrandSeries;
use App\Models\Code;
use App\Models\Contact;
use App\Models\Faq;
use App\Models\Package;
use App\Models\Review;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Vlog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;


class ContactController extends Controller
{
    public function contactpage()
    {
        $codes = Code::orderByRaw("CASE WHEN country = 'USA' THEN 0 ELSE 1 END")->orderBy('country')->get();
        $settings = setting::all()->keyBy('type');
        $metatitle = $settings['title_Contact-us']->value ?? '';
        $metaDescription = $settings['description_Contact-us']->value ?? '';
        $metaKeywords = $settings['keyword_Contact-us']->value ?? '';
        return view('frontend.contact', compact('metatitle', 'metaDescription', 'metaKeywords', 'codes'));
    }

    //new function as per updated layout 1may,25

    public function submitAllContacts(Request $request)
    {
         dd($request);
        $validate = $request->validate([
            'brand' => 'required',
            'model' => 'required',
            'name' => 'required',
            'email' => 'required|email',
            'code' => 'nullable',
            'phone' => 'required',
            'issue' => 'nullable',
        ]);
        $brand = $request->brand ?? 'N/A';
        $model = $request->model ?? 'N/A';
        $name = $request->name ?? 'N/A';
        $email = $request->email ?? 'N/A';
        $code = $request->code ?? 'N/A';
        $phone = $request->phone ?? 'N/A';
        $issue = $request->issue ?? 'N/A';

        $contact = new AllContact();
        $contact->brand = $brand;
        $contact->model = $model;
        $contact->name = $name;
        $contact->email = $email;
        $contact->phone = $code . $phone;
        $contact->issue = $issue;
        $contact->save();

        try {
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host = 'server326.web-hosting.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'support@printerithelp.com';
            $mail->Password = 'Support_@78688';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port = 465;

            $mail->setFrom('support@printerithelp.com');
            $mail->addAddress('support@printerithelp.com');
            // $mail->addAddress('manpreet.digirush@gmail.com');

            $mail->Subject = 'New Contact Form Submission';
            $mail->Body = 'You have a new contact form submission from: ' . "\n\n" .
                'Name: ' . $name . "\n" .
                'Contact: ' . $request->code . $request->phone . "\n" .
                'Brand: ' . $brand . "\n" .
                'Email: ' . $email . "\n" .
                'Model Number: ' . $model . "\n" .
                'Issue: ' . $issue . "\n";
            $mail->send();
        } catch (Exception $e) {
            return back()->with('error', 'There was an error sending your email. Please try again.');
        }

        return back()->with('success', 'Enquiry Sent Successfully!');
    }

  public function sendOtp_old(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|email|max:100',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Validation failed',
                    'errors'  => $validator->errors(),
                ], 422);
            }

             $email = $request->email;
            $otp   = rand(100000, 999999);
            $model = strtoupper(Str::random(8));

            $oldemail = AllContact::where('email', $email)->where('brand', 'N/A')->first();

            if ($oldemail) {
                   dd($oldemail);
                $oldemail->update(
                    [
                        'otp' => $otp,
                    ]
                );
            } else {
                AllContact::create(
                    [
                        'brand'        => 'N/A',
                        'email'        => $email,
                        'otp'          => $otp,
                        'model'        => $model,
                        'name'         => 'N/A',
                        'issue'        => 'N/A',
                        'phone'        => 'N/A',
                        'model_number' => 'N/A',
                    ]
                );
            }
            // Send OTP via email
            Mail::raw("Your OTP is: $otp", function ($message) use ($email) {
                $message->to($email)
                    ->subject('Your OTP - Printer IT Help');
            });

            return response()->json([
                'status'  => true,
                'message' => 'OTP sent successfully!',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Email sending failed',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }


    public function sendOtp(Request $request)
    {
       
            $validator = Validator::make($request->all(), [
                'email' => 'required|email|max:100',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Validation failed',
                    'errors'  => $validator->errors(),
                ], 422);
            }

            $email = $request->email;
            $otp   = rand(100000, 999999);
            $model = strtoupper(Str::random(8));

            $existing = AllContact::where('email', $email)->first();
            if ($existing) {
                // 🔁 Email already used before, do not send OTP again
                return response()->json([
                    'status'  => false,
                    'message' => 'You have already entered this email.',
                ], 422);
            }

            // Save new contact with OTP
            AllContact::create([
                'brand'        => 'N/A',
                'email'        => $email,
                'otp'          => $otp,
                'model'        => $model,
                'name'         => 'N/A',
                'issue'        => 'N/A',
                'phone'        => 'N/A',
                'model_number' => 'N/A',
            ]);

            // Send OTP via email
            Mail::raw("Your OTP is: $otp", function ($message) use ($email) {
                $message->to($email)
                        ->subject('Your OTP - Printer IT Help');
            });

            return response()->json([
                'status'  => true,
                'message' => 'OTP sent successfully!',
            ]);

    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp'   => 'required',
        ]);

        $contact = AllContact::where('email', $request->email)->first();

        if ($contact && $contact->otp == $request->otp) {
            $contact->email_verified_at = now();
            $contact->save();

            session([
                'email_verified' => true,
                'otp_email'      => $request->email,
            ]);

            return response()->json(['success' => true, 'message' => 'OTP verified successfully.']);
        } else {
            return response()->json(['success' => false, 'message' => 'Invalid OTP']);
        }
    }
    public function submitAllServices(Request $request)
    {

        $request->validate([
            'brand'  => 'required',
            'model'  => 'required|unique:all_contacts,model',
            'name'   => ['required', 'regex:/^[a-zA-Z\s]+$/'],
            'email'  => 'required|email',
            'code'   => 'required',
            'phone'  => 'required|unique:all_contacts,phone',
            'Issues' => 'required',
        ]);

          if (! session('email_verified') || session('otp_email') !== $request->email) {
            return response()->json(['error' => 'Please verify your email before submitting the form.'], 422);
        }

        $fullPhone = $request->code . $request->phone;

        // Verify phone via API
        // $accessKey = '46e100d907e74ce07c389d2743833e58';
        $accessKey = 'e97128ac0867c4f22657fd8607c6dd20';
        $verifyUrl = "https://apilayer.net/api/validate?access_key=$accessKey&number=" . urlencode($fullPhone);

        $response  = Http::get($verifyUrl);
        $phoneData = $response->json();

        if (! $phoneData['valid'] || $phoneData['line_type'] !== 'mobile') {
            return response()->json(['error' => 'Please enter a valid mobile phone number.'], 422);
        }

        $contact = AllContact::where('email', $request->email)->first();
        if (! $contact) {
            return response()->json(['error' => 'Something went wrong. Try again.'], 500);
        }

        $contact->brand = $request->brand;
        $contact->model = $request->model;
        $contact->name  = $request->name;
        $contact->phone = $fullPhone;
        $contact->issue = $request->Issues;
        $contact->save();

        try {
            if($contact->mail_sent == '0'){
              $subject = $request->page . ' - Service Form Submission';
                $ip = $request->ip();
                $body = "You have a new service inquiry:\n\n" .
                    "Name: {$request->name}\n" .
                    "Contact: {$fullPhone}\n" .
                    "Brand: {$request->brand}\n" .
                    "Service: {$request->service}\n" .
                    "Email: {$request->email}\n" .
                    "Model Number: {$request->model}\n" .
                    "Issue: {$request->Issues}\n" .
                    "User IP: {$ip}\n";
            
                $updated = AllContact::where('email', $request->email)
                ->where('mail_sent', 0)
                ->update(['mail_sent' => 1]);
            
            if ($updated) {
                // mail_sent was 0 and is now updated to 1, so send mail
                Mail::raw($body, function ($message) {
                    $message->to('support@printerithelp.com')
                            ->from('support@printerithelp.com', 'Printer IT Help')
                            ->subject('Service Form Submission');
                });
            }
            
            }
            
        } catch (\Exception $e) {
            \Log::error('Email sending failed: ' . $e->getMessage());
        }

        session()->forget(['otp', 'otp_email', 'email_verified', 'contact_id']);

        return response()->json(['success' => true, 'message' => 'Form submitted successfully!']);
    }


    public function submitContactForm(Request $request)
    {

        $form_type = $request->form_type;
        $form_explode = explode('_', $form_type);

        //submission of home forms
        if ($form_type == "home_form") {

            $validatedData = $request->validate([
                'firstname' => 'required',
                'email' => 'required',
                'contact' => 'required',
                'address' => 'required',
                'city' => 'required',
                'country' => 'required',
                'service' => 'required',
                'subservice' => 'required',
            ], [
                'email.unique' => 'Email already exists',
            ]);
            // Save the contact form data
            Contact::create([
                'first_name' => $request->firstname,
                'email' => $request->email,
                'address' => $request->address,
                'contact' => $request->contact,
                'city' => $request->city,
                'service' => $request->service,
                'sub_service' => $request->subservice,
                'model_number' => $request->model,
                'form_type' => $request->form_type,
            ]);

            try {
                $mail = new PHPMailer(true);
                $mail->isSMTP();
                $mail->Host = 'server326.web-hosting.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'support@printerithelp.com';
                $mail->Password = 'Support_@78688';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                $mail->Port = 465;

                $mail->setFrom('support@printerithelp.com');
                // $mail->addAddress('support@printerithelp.com');
                $mail->addAddress('anudeol054@gmail.com');

                $mail->Subject = 'New Contact Form Submission';
                $mail->Body = 'You have a new contact form submission from: ' . "\n\n" .
                    'Name: ' . $request->firstname . "\n" .
                    'Email: ' . $request->email . "\n" .
                    'Address: ' . $request->address . "\n" .
                    'Contact: ' . $request->contact . "\n" .
                    'City: ' . $request->city . "\n" .
                    'Service: ' . $request->service . "\n" .
                    'Sub-Service: ' . $request->subservice . "\n" .
                    'Model Number: ' . $request->model . "\n" .
                    'Form Type: ' . $request->form_type;

                $mail->send();
            } catch (Exception $e) {
                return back()->with('error', 'There was an error sending your email. Please try again.');
            }

        }
        //submission of contact form
        elseif ($form_type == "contact_form") {

            $validatedData = $request->validate([
                'firstname' => 'required',
                'lastname' => 'required',
                'email' => 'required',
                'address' => 'required',
                'contact' => 'required',
                'city' => 'required',
            ], [
                'email.unique' => 'Email already exists',
            ]);
            // Save the contact form data
            Contact::create([
                'first_name' => $request->firstname,
                'last_name' => $request->lastname,
                'email' => $request->email,
                'address' => $request->address,
                'contact' => $request->contact,
                'city' => $request->city,
                'form_type' => $request->form_type,
            ]);

            try {
                $mail = new PHPMailer(true);
                $mail->isSMTP();
                $mail->Host = 'server326.web-hosting.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'support@printerithelp.com';
                $mail->Password = 'Support_@78688';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                $mail->Port = 465;

                $mail->setFrom('support@printerithelp.com');
                // $mail->addAddress('support@printerithelp.com');
                $mail->addAddress('anudeol054@gmail.com');

                $mail->Subject = 'New Contact Form Submission';
                $mail->Body = 'You have a new contact form submission from: ' . "\n\n" .
                    'Name: ' . $request->firstname . " " . $request->lastname . "\n" .
                    'Email: ' . $request->email . "\n" .
                    'Address: ' . $request->address . "\n" .
                    'Contact: ' . $request->contact . "\n" .
                    'City: ' . $request->city . "\n" .
                    'Form Type: ' . $request->form_type;

                $mail->send();
            } catch (Exception $e) {
                return back()->with('error', 'There was an error sending your email. Please try again.');
            }

        } elseif ($form_explode[1] == "service") {
            $validatedData = $request->validate([
                'firstname' => 'required',
                'email' => 'required',
                'contact' => 'required',
                'address' => 'required',
                'city' => 'required',
                'service' => 'required',
                'subservice' => 'required',
            ], [
                'email.unique' => 'Email already exists',
            ]);

            // Save the contact form data
            Contact::create([
                'first_name' => $request->firstname,
                'email' => $request->email,
                'address' => $request->address,
                'contact' => $request->contact,
                'city' => $request->city,
                'service' => $request->service,
                'sub_service' => $request->subservice,
                'model_number' => $request->model,
                'form_type' => $request->form_type,
            ]);

            try {
                $mail = new PHPMailer(true);
                $mail->isSMTP();
                $mail->Host = 'server326.web-hosting.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'support@printerithelp.com';
                $mail->Password = 'Support_@78688';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                $mail->Port = 465;

                $mail->setFrom('support@printerithelp.com');
                // $mail->addAddress('support@printerithelp.com');
                $mail->addAddress('anudeol054@gmail.com');

                $mail->Subject = 'New Contact Form Submission';
                $mail->Body = 'You have a new contact form submission from: ' . "\n\n" .
                    'Name: ' . $request->firstname . "\n" .
                    'Email: ' . $request->email . "\n" .
                    'Address: ' . $request->address . "\n" .
                    'Contact: ' . $request->contact . "\n" .
                    'City: ' . $request->city . "\n" .
                    'Service: ' . $request->service . "\n" .
                    'Sub-Service: ' . $request->subservice . "\n" .
                    'Model Number: ' . $request->model . "\n" .
                    'Form Type: ' . $request->form_type;

                $mail->send();
            } catch (Exception $e) {
                return back()->with('error', 'There was an error sending your email. Please try again.');
            }

        } else {
            return back()->with('error', 'There was an error in processing the form and sending your email. Please try again.');
        }

        return back()->with('success', 'Thank you for your enquiry!');
    }

    public function customer_inquery()
    {
        $contactInquery = AllContact::where('brand', '!=', 'N/A')->orderby('created_at', 'Desc')->get();
        return view('admin.contact.index', compact('contactInquery'));
    }

    public function customer_inquery_delete($id)
    {
        $contact = AllContact::findOrFail($id);
        $contact->delete();

        return redirect()->back()->with('success', 'Customer inquery deleted successfully.');
    }
    public function customerInqueryBulkDelete(Request $request)
    {
        if ($request->ajax()) {
            if ($request->has('ids') && is_array($request->ids)) {
                $deletedCount = AllContact::whereIn('id', $request->ids)->delete();
                return response()->json([
                    'success' => true,
                    'message' => "{$deletedCount} record(s) deleted successfully."
                ]);
            }
            return response()->json([
                'success' => false,
                'message' => 'No records selected.'
            ], 400);
        }
        if ($request->has('ids') && is_array($request->ids)) {
            AllContact::whereIn('id', $request->ids)->delete();
            return back()->with('success', 'Selected records deleted successfully.');
        }
        return back()->with('error', 'No records selected.');
    }
    public function blogBulkDelete(Request $request)
    {
        if ($request->ajax()) {
            if ($request->has('ids') && is_array($request->ids)) {
                $deletedCount = Blog::whereIn('id', $request->ids)->delete();
                return response()->json([
                    'success' => true,
                    'message' => "{$deletedCount} record(s) deleted successfully."
                ]);
            }
            return response()->json([
                'success' => false,
                'message' => 'No records selected.'
            ], 400);
        }
        if ($request->has('ids') && is_array($request->ids)) {
            Blog::whereIn('id', $request->ids)->delete();
            return back()->with('success', 'Selected records deleted successfully.');
        }
        return back()->with('error', 'No records selected.');
    }
    public function vlogBulkDelete(Request $request)
    {
        if ($request->ajax()) {
            if ($request->has('ids') && is_array($request->ids)) {
                $deletedCount = Vlog::whereIn('id', $request->ids)->delete();
                return response()->json([
                    'success' => true,
                    'message' => "{$deletedCount} record(s) deleted successfully."
                ]);
            }
            return response()->json([
                'success' => false,
                'message' => 'No records selected.'
            ], 400);
        }
        if ($request->has('ids') && is_array($request->ids)) {
            Vlog::whereIn('id', $request->ids)->delete();
            return back()->with('success', 'Selected records deleted successfully.');
        }
        return back()->with('error', 'No records selected.');
    }
    public function packageBulkDelete(Request $request)
    {
        if ($request->ajax()) {
            if ($request->has('ids') && is_array($request->ids)) {
                $deletedCount = Package::whereIn('id', $request->ids)->delete();
                return response()->json([
                    'success' => true,
                    'message' => "{$deletedCount} record(s) deleted successfully."
                ]);
            }
            return response()->json([
                'success' => false,
                'message' => 'No records selected.'
            ], 400);
        }
        if ($request->has('ids') && is_array($request->ids)) {
            Package::whereIn('id', $request->ids)->delete();
            return back()->with('success', 'Selected records deleted successfully.');
        }
        return back()->with('error', 'No records selected.');
    }
    public function reviewBulkDelete(Request $request)
    {
        if ($request->ajax()) {
            if ($request->has('ids') && is_array($request->ids)) {
                $deletedCount = Review::whereIn('id', $request->ids)->delete();
                return response()->json([
                    'success' => true,
                    'message' => "{$deletedCount} record(s) deleted successfully."
                ]);
            }
            return response()->json([
                'success' => false,
                'message' => 'No records selected.'
            ], 400);
        }
        if ($request->has('ids') && is_array($request->ids)) {
            Review::whereIn('id', $request->ids)->delete();
            return back()->with('success', 'Selected records deleted successfully.');
        }
        return back()->with('error', 'No records selected.');
    }
    public function serviceBulkDelete(Request $request)
    {
        if ($request->ajax()) {
            if ($request->has('ids') && is_array($request->ids)) {
                $deletedCount = Service::whereIn('id', $request->ids)->delete();
                return response()->json([
                    'success' => true,
                    'message' => "{$deletedCount} record(s) deleted successfully."
                ]);
            }
            return response()->json([
                'success' => false,
                'message' => 'No records selected.'
            ], 400);
        }
        if ($request->has('ids') && is_array($request->ids)) {
            Service::whereIn('id', $request->ids)->delete();
            return back()->with('success', 'Selected records deleted successfully.');
        }
        return back()->with('error', 'No records selected.');
    }
    public function brand_seriesBulkDelete(Request $request)
    {
        if ($request->ajax()) {
            if ($request->has('ids') && is_array($request->ids)) {
                $deletedCount = BrandSeries::whereIn('id', $request->ids)->delete();
                return response()->json([
                    'success' => true,
                    'message' => "{$deletedCount} record(s) deleted successfully."
                ]);
            }
            return response()->json([
                'success' => false,
                'message' => 'No records selected.'
            ], 400);
        }
        if ($request->has('ids') && is_array($request->ids)) {
            BrandSeries::whereIn('id', $request->ids)->delete();
            return back()->with('success', 'Selected records deleted successfully.');
        }
        return back()->with('error', 'No records selected.');
    }
    public function faqBulkDelete(Request $request)
    {
        if ($request->ajax()) {
            if ($request->has('ids') && is_array($request->ids)) {
                $deletedCount = Faq::whereIn('id', $request->ids)->delete();
                return response()->json([
                    'success' => true,
                    'message' => "{$deletedCount} record(s) deleted successfully."
                ]);
            }
            return response()->json([
                'success' => false,
                'message' => 'No records selected.'
            ], 400);
        }
        if ($request->has('ids') && is_array($request->ids)) {
            Faq::whereIn('id', $request->ids)->delete();
            return back()->with('success', 'Selected records deleted successfully.');
        }
        return back()->with('error', 'No records selected.');
    }
   public function series_inquery_submit(Request $request)
    {
        //dd($request->all()); 
        $validator = Validator::make($request->all(), [

            'email' => 'required|email|unique:users,email',
            'phone' => 'required|unique:users,phone',

        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $fullPhone = $request->code . $request->phone;
        // Step 3: Validate via Numverify
        $accessKey = 'e97128ac0867c4f22657fd8607c6dd20';
        $verifyUrl = "https://apilayer.net/api/validate?access_key=$accessKey&number=" . urlencode($fullPhone);


        $response  = Http::get($verifyUrl);

        if (!$response->successful()) {
            return response()->json(['error' => 'Phone validation service error.'], 500);
        }

        $phoneData = $response->json();

        if (! $phoneData['valid'] || $phoneData['line_type'] !== 'mobile') {
            return response()->json(['error' => 'Please enter a valid mobile phone number.'], 422);
        }


        $contact = new User();
        $contact->name =  'N/A';
        $contact->role =  'user';
        $contact->password =  '12345678';
        $contact->email = $request->email ?? 'N/A';
        $contact->phone = ($request->code ?? '') . ($request->phone ?? '');
        $contact->save();

        try {
             $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = 'server326.web-hosting.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'support@printerithelp.com';
        $mail->Password = 'Support_@78688';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = 465;

            $mail->setFrom('support@printerithelp.com');
            $mail->addAddress('support@printerithelp.com');

            $mail->Subject = 'New Contact Form Submission';

            $mailBody = 'You have a new contact form submission:' . "\n\n" .
                'Contact: ' . $contact->phone . "\n";

            if (!empty($request->brand)) {
                $mailBody .= 'Brand: ' . $request->brand . "\n";
            }

            $mailBody .=
                'Email: ' . $contact->email . "\n" .
                'Series: ' . $request->series;

            $mail->Body = $mailBody;
            $mail->send();

        } catch (\Exception $e) {
            return response()->json(['error' => 'Email failed to send'], 500);
        }

        return response()->json(['success' => true]);
    }


    public function sendOtpService(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation failed',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $email = $request->email;
        $otp   = rand(100000, 999999);


         $existing = User::where('email', $email)->first();
            if ($existing) {
                return response()->json([
                    'status'  => false,
                    'message' => 'You have already entered this email.',
                ], 422);
            }

        // OTP send karna
        Mail::raw("Your OTP is: $otp", function ($message) use ($email) {
            $message->to($email)
                    ->subject('Your OTP - Printer IT Help');
        });

        // OTP session mein store karna
        session([
            'otp' => $otp,
            'otp_email' => $email,
            'otp_expires_at' => now()->addMinutes(10), // optional: 10 min expiry
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'OTP sent successfully!',
        ]);
    }

    public function verifyService(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp'   => 'required',
        ]);

        $sessionOtp      = session('otp');
        $sessionEmail    = session('otp_email');
        $otpExpiresAt    = session('otp_expires_at');

        if (!$sessionOtp || !$sessionEmail) {
            return response()->json(['success' => false, 'message' => 'OTP not found. Please request again.'], 400);
        }

        if ($sessionEmail !== $request->email) {
            return response()->json(['success' => false, 'message' => 'Email does not match the OTP sent.'], 400);
        }

        if ($otpExpiresAt && now()->greaterThan($otpExpiresAt)) {
            return response()->json(['success' => false, 'message' => 'OTP has expired. Please request again.'], 400);
        }

        if ($sessionOtp != $request->otp) {
            return response()->json(['success' => false, 'message' => 'Invalid OTP.'], 400);
        }

        // OTP sahi hai
        session([
            'email_verified' => true,
        ]);

        // Optional: OTP ko session se hata dein
        session()->forget(['otp', 'otp_email', 'otp_expires_at']);

        return response()->json(['success' => true, 'message' => 'OTP verified successfully.']);
    }


}
