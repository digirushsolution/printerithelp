<?php
namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BrandSeries;
use App\Models\Code;
use App\Models\Contact;
use App\Models\Faq;
use App\Models\Feedback;
use App\Models\Issue;
use App\Models\Order;
use App\Models\Package;
use App\Models\Review;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Subscribed;
use App\Models\User;
use App\Models\Vlog;
use App\Models\Tag;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

class HomeController extends Controller
{
    public function error_page()
    {
        return view('frontend.error_page');
    }
    
    public function printerservice($brand, $slug)
    {
    
        $service = Service::where('slug', $slug)->first();
        $metatitle = $service['meta_title'] ?? '';
        $metaDescription = $service['meta_description'] ?? '';
        $metaKeywords = $service['meta_keyword'] ?? '';
        $schema       = $service['schema'] ?? '';
        
        if (!$service) {
            return redirect()->back()->with('error', 'Service not found.');
        }
 
        $codes = Code::orderByRaw("CASE WHEN country = 'USA' THEN 0 ELSE 1 END")
            ->orderBy('country')->get();
        $faq = Faq::where('service_id', $service->id)->get();
        $brandSeries = BrandSeries::where('brand_name', $service->brand)->get();
        $allservice = Service::where('status', 'active')->get();
 
        return view('frontend.printerservice', compact('codes', 'service', 'allservice', 'faq', 'brandSeries','metatitle','metaDescription','metaKeywords','schema'));
    }
    
    
    public function header()
    {
        $codes = Code::orderByRaw("CASE WHEN country = 'USA' THEN 0 ELSE 1 END")->orderBy('country')->get();
        return view('includes.header', compact('codes'));
    }
    public function search(Request $request)
    {
        $query = $request->get('q');
        $blogs = Blog::where('title', 'like', "%{$query}%")
            ->limit(5)
            ->get(['title', 'slug']);
        return response()->json($blogs);
    }

    public function aboutpage()
    {
        $codes = Code::orderByRaw("CASE WHEN country = 'USA' THEN 0 ELSE 1 END")->orderBy('country')->get();
        $settings = setting::all()->keyBy('type');
        $metatitle = $settings['title_about']->value ?? '';
        $metaDescription = $settings['description_about']->value ?? '';
        $metaKeywords = $settings['keyword_about']->value ?? '';
        return view('frontend.about', compact('metatitle', 'metaDescription', 'metaKeywords', 'codes'));
    }

    public function homepage()
    {
        $codes = Code::orderByRaw("CASE WHEN country = 'USA' THEN 0 ELSE 1 END")->orderBy('country')->get();
        $packages = Package::with('orders')->latest()->take(4)->get();
        $settings = setting::all()->keyBy('type');
        $metatitle = $settings['title_Home']->value ?? '';
        $metaDescription = $settings['description_home']->value ?? '';
        $metaKeywords = $settings['keyword_home']->value ?? '';
        $averageRating = Review::selectRaw('package_id, ROUND(AVG(rating), 1) as avg_rating, COUNT(*) as total_reviews')
            ->where('status', 'active')
            ->groupBy('package_id')
            ->get()
            ->keyBy('package_id');

        $orders = Order::with(['user', 'package'])->latest()->take(5)->get();
        $reviews = Review::with(['user', 'package'])->latest()->take(5)->get();
        $combined = [];

        foreach ($orders as $order) {
            $combined[] = [
                'type' => 'order',
                'data' => $order,
            ];
        }

        foreach ($reviews as $review) {
            $combined[] = [
                'type' => 'review',
                'data' => $review,
            ];
        }
        $combined = collect($combined)->shuffle()->take(5)->values();

        return view('frontend.home', compact('metatitle', 'metaDescription', 'metaKeywords', 'codes', 'packages', 'averageRating', 'orders', 'combined'));

    }

    public function getSolution(Request $request)
    {
        $issue = $request->issue;
        $record = Issue::where('issue', $issue)->first();

        if ($record) {
            return response()->json(['solution' => $record->solution]);
        } else {
            return response()->json(['solution' => 'No Solution Available']);
        }
    }

    public function virtual_chat()
    {
        $code = Code::orderByRaw("code = '+1' DESC, code ASC")->get();
        date_default_timezone_set('Asia/Kolkata');
        $bg = "#3C90B4";
        $time = date('H:i:s A');
        $v = "random";
        $sol = "IamSolution";
        return view('frontend.virtual-chat', compact('bg', 'time', 'v', 'sol', 'code'));
    }

    public function iframeindex()
    {
        return view('frontend.run.index');
    }

    public function iframeselectwifiusb()
    {
        return view('frontend.run.Select-Wi-Fi-or-USB-connection');
    }

    public function iframeform()
    {
        return view('frontend.run.form');
    }
    public function plan()
    {
        $codes = Code::orderByRaw("CASE WHEN country = 'USA' THEN 0 ELSE 1 END")->orderBy('country')->get();
        $packages = Package::with('orders')->where('status', '1')->get();
        $averageRating = Review::selectRaw('package_id, ROUND(AVG(rating), 1) as avg_rating, COUNT(*) as total_reviews')
            ->where('status', 'active')
            ->groupBy('package_id')
            ->get()
            ->keyBy('package_id');

        $orders = Order::with(['user', 'package'])->latest()->take(10)->get();
        $reviews = Review::with(['user', 'package'])->latest()->take(10)->get();
        $combined = [];

        foreach ($orders as $order) {
            $combined[] = [
                'type' => 'order',
                'data' => $order,
            ];
        }
        foreach ($reviews as $review) {
            $combined[] = [
                'type' => 'review',
                'data' => $review,
            ];
        }
        $combined = collect($combined)->shuffle()->take(5)->values();
        return view('frontend.plan', compact('combined', 'codes', 'packages', 'averageRating', 'orders'));
    }

    public function plan_details($id)
    {
        $package_data = Package::where('id', $id)->first();
        $packages = Package::with('orders')->where('status', '1')->where('id', '!=', $id)->get();
        $codes = Code::orderByRaw("CASE WHEN country = 'USA' THEN 0 ELSE 1 END")->orderBy('country')->get();
        $averageRating = Review::selectRaw('package_id, ROUND(AVG(rating), 1) as avg_rating, COUNT(*) as total_reviews')
            ->where('status', 'active')
            ->groupBy('package_id')
            ->get()
            ->keyBy('package_id');
        $rerviews = Review::with('user')->where('package_id', $id)->where('status', 'active')->orderby('rating', 'desc')->get();
        return view('frontend.plan-details', compact('codes', 'package_data', 'packages', 'averageRating', 'rerviews'));
    }

    public function submit_review(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'package_id' => 'required|exists:packages,id',
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string|max:1000',
        ]);

        Review::create([
            'package_id' => $request->package_id,
            'user_id' => $request->user_id,
            'comment' => $request->review,
            'rating' => $request->rating,
        ]);

        return response()->json(['message' => 'Review Submitted Successfully!']);
    }

    public function vlogs()
    {
        $codes = Code::orderByRaw("CASE WHEN country = 'USA' THEN 0 ELSE 1 END")->orderBy('country')->get();
        $vlogs = Vlog::with('category')->orderBy('created_at', 'desc')->get();
        return view('frontend.vlogs', compact('codes', 'vlogs'));
    }
    public function vlog_detail($slug)
    {
        $codes = Code::orderByRaw("CASE WHEN country = 'USA' THEN 0 ELSE 1 END")->orderBy('country')->get();
        $vlog = Vlog::with('category')->where('slug', $slug)->firstOrFail();
        $recent_posts = Vlog::orderBy('created_at', 'desc')->limit(5)->get();
        $tag = Tag::latest()->first();
        return view('frontend.vlog-details', compact('codes', 'vlog', 'recent_posts','tag'));
    }

    public function save_feedback(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'nullable',
            'feedback' => 'nullable',
        ]);
        $name = $request->name;
        $email = $request->email;
        $phone = $request->phone;
        $feedback = $request->feedback;

        $contact = new Feedback();
        $contact->name = $name;
        $contact->email = $email;
        $contact->phone = $phone;
        $contact->feedback = $feedback;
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

            $mail->Subject = 'New Feedback Form Submission';
            $mail->Body = 'You have a new feedback from: ' . "\n\n" .
                'Name: ' . $request->name . "\n" .
                'Contact: ' . $request->phone . "\n" .
                'Email: ' . $request->email . "\n" .
                'Feedback: ' . $request->feedback . "\n";
            $mail->send();
        } catch (Exception $e) {
            return back()->with('error', 'There was an error sending your email. Please try again.');
        }

        return back()->with('success', 'Enquiry Sent Successfully!');
    }

    public function servicepage()
    {
        return view('frontend.service');
    }

    public function admindashboard()
    {
        $totalContacts = Contact::count();
        return view('admin.dashboard', compact('totalContacts'));
    }

    public function homeindex()
    {
        $contacts = Contact::where('form_type', 'home_form')->orderBy('id', 'desc')->get();
        return view('admin.home.index', compact('contacts'));
    }

    public function service_data()
    {
        $contacts = Contact::whereIn('form_type', [
            'hp_service',
            'canon_service',
            'brother_service',
            'epson_service',
            'installation_service',
        ])
            ->orderBy('id', 'desc')->get();

        return view('admin.services_data.index', compact('contacts'));
    }

    public function settingpage()
    {
        $contacts = Contact::where('form_type', 'home_form')->get();
        return view('admin.settings.index');
    }

    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return redirect()->back()->with('success', 'Contact deleted successfully.');
    }

    public function file_upload(Request $request)
    {
        if ($request->hasFile('upload')) {

            $originalName = $request->file('upload')->getClientOriginalName();
            $fileName = pathinfo($originalName, PATHINFO_FILENAME);
            $extension = $request->file('upload')->getClientOriginalExtension();

            $fileName = $fileName . '_' . time() . '.' . $extension;

            $request->file('upload')->move(public_path('blog_image'), $fileName);
            $url = asset('blog_image/' . $fileName);

            return response()->json(['fileName' => $fileName, 'uploaded' => 1, 'url' => $url]);

        }

    }
    public function hpprinterpage()
    {
        $codes = Code::orderByRaw("CASE WHEN country = 'USA' THEN 0 ELSE 1 END")->orderBy('country')->get();
        $settings = setting::all()->keyBy('type');
        $metatitle = $settings['title_HP-Printer']->value ?? '';
        $metaDescription = $settings['description_HP-Printer']->value ?? '';
        $metaKeywords = $settings['keyword_HP-Printer']->value ?? '';
        $issue = Service::where('status', 'active')->where('brand', 'hp')->get();

        return view('frontend.hp-printer', compact('metatitle', 'metaDescription', 'metaKeywords', 'codes', 'issue'));
    }

    public function epsonprinterpage()
    {
        $codes = Code::orderByRaw("CASE WHEN country = 'USA' THEN 0 ELSE 1 END")->orderBy('country')->get();
        $settings = setting::all()->keyBy('type');
        $metatitle = $settings['title_Epson']->value ?? '';
        $metaDescription = $settings['description_Epson']->value ?? '';
        $metaKeywords = $settings['keyword_Epson']->value ?? '';
        $issue = Service::where('status', 'active')->where('brand', 'epson')->get();

        return view('frontend.epson-printer', compact('metatitle', 'metaDescription', 'metaKeywords', 'codes', 'issue'));
    }

    public function samsungprinterpage()
    {
        $codes = Code::orderByRaw("CASE WHEN country = 'USA' THEN 0 ELSE 1 END")->orderBy('country')->get();
        $settings = setting::all()->keyBy('type');
        $metatitle = $settings['title_Epson']->value ?? '';
        $metaDescription = $settings['description_Epson']->value ?? '';
        $metaKeywords = $settings['keyword_Epson']->value ?? '';
        $issue = Service::where('status', 'active')->where('brand', 'samsung')->get();

        return view('frontend.samsung', compact('metatitle', 'metaDescription', 'metaKeywords', 'codes', 'issue'));
    }

    public function lexmarkprinterpage()
    {
        $codes = Code::orderByRaw("CASE WHEN country = 'USA' THEN 0 ELSE 1 END")->orderBy('country')->get();
        $settings = setting::all()->keyBy('type');
        $metatitle = $settings['title_Epson']->value ?? '';
        $metaDescription = $settings['description_Epson']->value ?? '';
        $metaKeywords = $settings['keyword_Epson']->value ?? '';
        $issue = Service::where('status', 'active')->where('brand', 'lexmark')->get();

        return view('frontend.lexmark', compact('metatitle', 'metaDescription', 'metaKeywords', 'codes', 'issue'));
    }

    public function brotherprinterpage()
    {
        $codes = Code::orderByRaw("CASE WHEN country = 'USA' THEN 0 ELSE 1 END")->orderBy('country')->get();
        $settings = setting::all()->keyBy('type');
        $metatitle = $settings['title_Brother']->value ?? '';
        $metaDescription = $settings['description_Brother']->value ?? '';
        $metaKeywords = $settings['keyword_Brother']->value ?? '';
        $issue = Service::where('status', 'active')->where('brand', 'brother')->get();

        return view('frontend.brother-printer', compact('metatitle', 'metaDescription', 'metaKeywords', 'codes', 'issue'));
    }
    public function canonprinterpage()
    {
        $codes = Code::orderByRaw("CASE WHEN country = 'USA' THEN 0 ELSE 1 END")->orderBy('country')->get();
        $settings = setting::all()->keyBy('type');
        $metatitle = $settings['title_Canon']->value ?? '';
        $metaDescription = $settings['description_Canon']->value ?? '';
        $metaKeywords = $settings['keyword_Canon']->value ?? '';
        $issue = Service::where('status', 'active')->where('brand', 'canon')->get();

        return view('frontend.expert-canon-printer-support-services', compact('metatitle', 'metaDescription', 'metaKeywords', 'codes', 'issue'));
    }

    public function installationprinterpage()
    {
        $codes = Code::orderByRaw("CASE WHEN country = 'USA' THEN 0 ELSE 1 END")->orderBy('country')->get();
        $settings = setting::all()->keyBy('type');
        $metatitle = $settings['title_Installation']->value ?? '';
        $metaDescription = $settings['description_Installation']->value ?? '';
        $metaKeywords = $settings['keyword_Installation']->value ?? '';
        $issue = Service::where('status', 'active')->where('brand', 'installation_troubleshooting')->get();

        return view('frontend.printer-installation-troubleshooting-service', compact('metatitle', 'metaDescription', 'metaKeywords', 'codes', 'issue'));
    }
    public function privacypolicypage()
    {
        $codes = Code::orderByRaw("CASE WHEN country = 'USA' THEN 0 ELSE 1 END")->orderBy('country')->get();
        return view('frontend.privacy-policy', compact('codes'));
    }
    public function refundpolicypage()
    {
        $codes = Code::orderByRaw("CASE WHEN country = 'USA' THEN 0 ELSE 1 END")->orderBy('country')->get();
        return view('frontend.refund-policy', compact('codes'));
    }
    public function termspolicypage()
    {
        $codes = Code::orderByRaw("CASE WHEN country = 'USA' THEN 0 ELSE 1 END")->orderBy('country')->get();
        return view('frontend.terms-policy', compact('codes'));
    }
    public function userlogin(Request $request)
    {
        if (!$request->session()->has('url.intended')) {
            session(['url.intended' => url()->previous()]);
        }
        $codes = Code::orderByRaw("CASE WHEN country = 'USA' THEN 0 ELSE 1 END")->orderBy('country')->get();
        return view('frontend.auth.login', compact('codes'));
    }

    public function user_save(Request $request)
    {
        $request->validate([
            'name' => 'string|required',
            'email' => 'email|required|unique:users,email',
            'password' => 'required|min:6',
            'confirm_password' => 'required|same:password',
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->role = "user";
        $user->save();
        Auth::login($user);
        return redirect()->route('plan')->with('success', 'Registration successful!');
    }

    public function user_register()
    {
        $codes = Code::orderByRaw("CASE WHEN country = 'USA' THEN 0 ELSE 1 END")->orderBy('country')->get();
        return view('frontend.auth.register', compact('codes'));
    }

    public function userloginpost(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');
        $credentials['role'] = 'user';

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended()->with('success', 'Login Success');
        }
        return redirect()->back()->with('error', 'Invalid Credentials');
    }

    public function account()
    {
        if (Auth::check()) {
            $codes = Code::orderByRaw("CASE WHEN country = 'USA' THEN 0 ELSE 1 END")->orderBy('country')->get();
            $orders = Order::with('package')->where('user_id', Auth::user()->id)->get();
            return view('frontend.account', compact('codes', 'orders'));
        } else {
            return redirect()->route('user.login');
        }
    }

    public function account_update(Request $request)
    {

        $request->validate([
            'name' => 'required|string',
            'email' => 'required|unique:users,email,' . auth()->id(),
            'phone' => 'nullable|max:12',
        ]);

        $user = auth()->user();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->save();

        return redirect()->back()->with('success', 'Details Updated Successfully!');
    }

    public function checkout($id)
    {
        $package = Package::find($id);
        $codes = Code::orderByRaw("CASE WHEN country = 'USA' THEN 0 ELSE 1 END")->orderBy('country')->get();
        return view('frontend.checkout', compact('codes', 'package'));
    }

    public function save_order(Request $request)
    {
        $request->validate([

            'address' => 'required',
            'country' => 'required',
            'state' => 'required',
            'zip' => 'required',
            'package_id' => 'required|exists:packages,id',
        ]);

        $order = new Order();
        $order->user_id = Auth::id();
        $order->package_id = $request->package_id;
        $order->address = $request->address . ' ' . $request->city;
        $order->country = $request->country;
        $order->state = $request->state;
        $order->zip = $request->zip;
        $order->notes = $request->notes;
        $order->save();

        return redirect()->back()->with('success', 'Thank you for purchasing the membership.');

    }

    public function cart($id)
    {
        $package_data = Package::find($id);
        $codes = Code::orderByRaw("CASE WHEN country = 'USA' THEN 0 ELSE 1 END")->orderBy('country')->get();
        return view('frontend.cart', compact('codes', 'package_data'));
    }

    public function user_logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Logged Succesfully');
    }

    public function downloadInvoice($id)
    {
        $order = Order::with('package')->findOrFail($id);
        $pdf = Pdf::loadView('frontend.invoice', compact('order'));
        return $pdf->download('printer_it_order_invoice' . $order->id . '.pdf');
    }

    public function blog_service_vlog_search(Request $request)
    {
        $query = strtolower($request->get('query'));

        $services = Service::whereRaw('LOWER(service_name) LIKE ?', ["%{$query}%"])->get()->map(function ($item) {
            return [
                'title' => $item->service_name,
                'url' => url('service', $item->slug),
            ];
        });

        $blogs = Blog::whereRaw('LOWER(title) LIKE ?', ["%{$query}%"])->get()->map(function ($item) {
            return [
                'title' => $item->title,
                'url' => url('blog', $item->slug),
            ];
        });

        $vlogs = Vlog::whereRaw('LOWER(title) LIKE ?', ["%{$query}%"])->get()->map(function ($item) {
            return [
                'title' => $item->title,
                'url' => url('vlog', $item->slug),
            ];
        });

        return response()->json([
            'blogs' => $blogs,
            'services' => $services,
            'vlogs' => $vlogs,
        ]);
    }

    public function subscribed(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:subscribe,email',
        ]);

        // Save to database
        $data = new Subscribed();
        $data->email = $request->email;
        $data->save();

        try {
             $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = 'server326.web-hosting.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'support@printerithelp.com';
        $mail->Password = 'Support_@78688';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; 
        $mail->Port = 465;

            $mail->setFrom('support@printerithelp.com', 'Printer IT Help');
            $mail->addAddress('support@printerithelp.com'); // Admin email

            $mail->Subject = 'New Subscription';
            $mail->Body = 'A new user has subscribed with the email: ' . $request->email;

            $mail->send();
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Subscription saved, but email failed: ' . $mail->ErrorInfo,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Subscribe successful!',
        ]);
    }


}
