<?php

namespace App\Http\Controllers;

use App\Mail\ContactFormMail;
use App\Models\Admin\About;
use App\Models\Admin\Contact;
use App\Models\Admin\Service;
use App\Models\Admin\Slider;
use App\Models\Admin\Team;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class UserPageController extends Controller
{
    public function home(): View
    {
        return view('users.home', [
            'banners' => Slider::oldest()->get(),
            'featuredServices' => Service::where('featured', true)->oldest()->take(6)->get(),
            'about' => About::oldest()->first(),
        ]);
    }

    public function about(): View
    {
        return view('users.about', [
            'about' => About::oldest()->first(),
            'teams' => Team::oldest()->get(),
        ]);
    }

    public function contact(): View
    {
        return view('users.contact', ['contact' => Contact::oldest()->first()]);
    }

    public function service(): View
    {
        return view('users.services', ['services' => Service::oldest()->get()]);
    }

    public function servicedetails(string $slug): View
    {
        $service = Service::where('slug', $slug)->firstOrFail();
        $previous = Service::where('id', '<', $service->id)->latest('id')->first()
            ?? Service::latest('id')->first();
        $next = Service::where('id', '>', $service->id)->oldest('id')->first()
            ?? Service::oldest('id')->first();

        return view('users.service-details', compact('service', 'previous', 'next'));
    }

    public function sendEmail(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
            'checkbox' => ['accepted'],
        ]);

        try {
            $contact = Contact::oldest()->first();
            $recipient = $contact?->emails[0] ?? config('mail.from.address');
            Mail::to($recipient)->send(new ContactFormMail($validated));

            return response()->json(['success' => 'Your message has been sent successfully.']);
        } catch (\Throwable $exception) {
            Log::error('Contact mail failed', ['exception' => $exception]);

            return response()->json(['error' => 'Your message could not be sent. Please try again later.'], 500);
        }
    }
}
