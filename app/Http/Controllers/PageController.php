<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\RoomType;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PageController extends Controller
{
    public function index()
    {
        $roomTypes = RoomType::latest()->take(3)->get();

        return view('pages.index', compact('roomTypes'));
    }

    public function booking(Request $request)
    {
        $validator = Validator::make($request->query(), [
            'check_in' => ['nullable', 'required_with:check_out', 'date_format:Y-m-d', 'after_or_equal:today'],
            'check_out' => ['nullable', 'required_with:check_in', 'date_format:Y-m-d', 'after:check_in'],
            'adults' => ['nullable', 'integer', 'between:1,3'],
            'children' => ['nullable', 'integer', 'between:0,3'],
        ]);

        $roomTypes = RoomType::latest()->get();

        if ($validator->passes() && $request->filled('check_in')) {
            $roomTypes = $roomTypes
                ->each(fn (RoomType $roomType) => $roomType->available_count = $roomType
                    ->availableRooms($request->query('check_in'), $request->query('check_out'))
                    ->count())
                ->where('available_count', '>', 0);
        }

        return view('pages.booking', compact('roomTypes'))->withErrors($validator);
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
