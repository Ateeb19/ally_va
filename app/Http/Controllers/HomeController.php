<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserHour;
use App\Models\UserMostPurchase;
use App\Models\Transaction;
use App\Mail\InqueryFormAdminMail;
use Illuminate\Support\Facades\Mail;
use App\Services\RecaptchaService;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth')->except(['InquirySave']);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        // Start the query chain
        $query = User::role('user')->orderBy('id', 'desc');

        // Check if the search term is present in the request
        if ($request->filled('email_search')) {
            $searchTerm = $request->input('email_search');

            // Filter the users where the email LIKE the search term (for partial matches)
            // Or use an exact match: ->where('email', $searchTerm)
            $query->where('email', 'LIKE', '%' . $searchTerm . '%');
        }

        // Paginate the results. The 'appends' method ensures the search term 
        // is kept in the pagination links.
        $perPage = $request->get('per_page', 10);
        $users = $query->paginate($perPage)->appends($request->query());
        // $users = $query->paginate(10)->appends($request->query());
        $userHour = UserHour::where('user_id', Auth()->user()->id)->first();
        // $transactions = Transaction::where('user_id', Auth()->user()->id)->latest()->get();
        // $perPage = $request->input('per_page', 10);
        $transactions = Transaction::where('user_id', Auth()->user()->id)
            // ->latest()
            ->orderBy('date', 'desc')
            ->paginate($perPage) // show 10 transactions per page
            ->appends($request->query());
        $UserMostPurchase = UserMostPurchase::where('user_id', Auth()->user()->id)->get();
        return view('home', compact('users', 'transactions', 'userHour', 'UserMostPurchase'));
    }

    public function viewUserDashboard(Request $request)
    {
        // Start the query chain
        $query = User::role('user')->orderBy('id', 'desc');

        // Check if the search term is present in the request
        if ($request->filled('email_search')) {
            $searchTerm = $request->input('email_search');

            // Filter the users where the email LIKE the search term (for partial matches)
            // Or use an exact match: ->where('email', $searchTerm)
            $query->where('email', 'LIKE', '%' . $searchTerm . '%');
        }

        // Paginate the results. The 'appends' method ensures the search term 
        // is kept in the pagination links.
        $users = $query->paginate(10)->appends($request->query());
        $userId = $request->user;
        $userHour = UserHour::where('user_id', $userId)->first();
        $UserMostPurchase = UserMostPurchase::where('user_id', $userId)->get();
        // $transactions = Transaction::where('user_id', $userId)->latest()->get();
        $perPage = $request->input('per_page', 10);
        $transactions = Transaction::where('user_id', $userId)
            // ->latest()
            ->orderBy('date', 'desc')
            ->paginate($perPage) // show 10 transactions per page
            ->appends($request->query());
        return view('home', compact('userId', 'users', 'transactions', 'userHour', 'UserMostPurchase'))->with('adminView', true);
    }

    // public function InquirySave(Request $request)
    // {
    //     // dd($request->all());
    //     $data = $request->validate([
    //         'full_name' => 'required|string|max:255',
    //         'email' => 'required|email',
    //         'company_name' => 'nullable|string|max:255',
    //         'phone' => 'nullable|string|max:20',
    //         'project_desc' => 'required|string',
    //     ]);

    //     $superAdmin = User::role('super_admin')->first();

    //     if ($superAdmin) {
    //         // Send admin notification email
    //         Mail::to($superAdmin->email)->send(new InqueryFormAdminMail($data));

    //         Mail::to('arupkseth@gmail.com')->send(new InqueryFormAdminMail($data));
    //     }

    //     return view('contact');
    // }

    public function InquirySave(Request $request)
    {
        // $verified = RecaptchaService::verify(
        //     $request->input('g-recaptcha-response'),
        //     'contact',
        //     $request->ip(),
        //     0.5
        // );

        // if (!$verified) {
        //     return back()
        //         ->withErrors(['captcha' => 'Bot detected. Please try again.'])
        //         ->withInput();
        // }



        // $data = $request->validate([
        //     'full_name' => 'required|string|max:255',
        //     'email' => 'required|email',
        //     'company_name' => 'nullable|string|max:255',
        //     'phone' => 'nullable|string|max:20',
        //     'project_desc' => 'required|string',
        // ]);
        $data = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email',
            'company_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'project_desc' => 'required|string',
            'g-recaptcha-response' => [
                'bail',
                'required',
                function ($attribute, $value, $fail) {
                    if (!RecaptchaService::verifyCheckbox($value, request()->ip())) {
                        $fail('Captcha verification failed. Please try again.');
                    }
                },
            ],
        ], [
            'g-recaptcha-response.required' => 'Please tick "I\'m not a robot".',
        ]);

        unset($data['g-recaptcha-response']);

        $superAdmin = User::role('super_admin')->first();

        if ($superAdmin) {
            Mail::to($superAdmin->email)->send(new InqueryFormAdminMail($data));
        }
        return redirect()->back()->with('message', 'Your message has been submitted successfully!');
    }


    // public function InquirySave(Request $request)
    // {
    //     $data = $request->validate([
    //         'full_name' => 'required|string|max:255',
    //         'email' => 'required|email',
    //         'company_name' => 'nullable|string|max:255',
    //         'phone' => 'nullable|string|max:20',
    //         'project_desc' => 'required|string',
    //     ]);

    //     $superAdmin = User::role('super_admin')->first();

    //     if ($superAdmin) {
    //         // Send admin notification email
    //         Mail::to($superAdmin->email)->send(new InqueryFormAdminMail($data));
    //         // Mail::to('arupkseth@gmail.com')->send(new InqueryFormAdminMail($data));
    //     }

    //     // Redirect back to the contact page with a success message
    //     return redirect()->back()->with('message', 'Your message has been submitted successfully!');
    // }

}
