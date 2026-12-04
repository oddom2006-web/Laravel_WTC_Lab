<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\RoomType;
use App\Models\Service;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index()
    {
        return view('pages.index');
    }

    public function services()
    {
        $services = Service::get();
        return view('pages.services', compact('services'));
    }

    public function rooms()
    {
        $roomTypes = RoomType::withCount('rooms')->latest()->get();
        return view('pages.rooms', compact('roomTypes'));
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function sendContactMessage(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::create($validated);

        return back()->with('contact_success', 'Thank you! Your message has been sent successfully.');
    }
}
