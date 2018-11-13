<?php

namespace App\Http\Controllers;

use App\Language;
use App\Mail\Contact;
use App\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class HomeController extends Controller
{
    public function index()
    {
        if(Auth::check()) {
            return redirect(route('quiz.index'));
        }

        $home = new \stdClass;
        $home->image = setting('hem.image');
        $home->text = setting('hem.content');
        $home->title = setting('hem.title');
        $home->desc = setting('hem.desc');
        $home->primaryButton = setting('hem.primaryButton');
        $home->secondButton = setting('hem.secondButton');

        return view('home.index')->withHome($home);
    }

    public function privacyPolicy()
    {
        return view('home.privacy-policy');
    }

    public function buy()
    {
        $languageId = request()->get('language');
        $plans = Plan::where('language_id', $languageId)->get();
        $languages = Language::where('active', 1)->get();
        return view('home.buy')->withPlans($plans)->withLanguages($languages);
    }

    public function contact()
    {
        return view('home.contact');
    }

    public function contactPost(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'subject' => 'required',
            'message' => 'required',
        ]);

        $data = $request->all();

        Mail::to(setting('site.email'))->send(new Contact($data));

        return redirect(route('contact'))->with('success', 'Skickat');
    }
}
