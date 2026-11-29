<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    /**
     * Display the official Contact Us page.
     */
    public function index(Request $request): View
    {
        $contactInfo = [
            'address' => \App\Models\SiteSetting::get('office_address', 'Jl. Perjuangan By Pass Sunyaragi, Cirebon, West Java 45132, Indonesia'),
            'email' => \App\Models\SiteSetting::get('primary_email', 'international@uinssc.ac.id'),
            'secondary_email' => \App\Models\SiteSetting::get('secondary_email', 'iop@syekhnurjati.ac.id'),
            'phone' => \App\Models\SiteSetting::get('phone_number', '+62 231 481264'),
            'whatsapp' => \App\Models\SiteSetting::get('whatsapp_number', '+62 812 3456 7890'),
            'office_hours' => 'Monday - Friday, 08:00 - 16:00 WIB',
            'map_embed_url' => \App\Models\SiteSetting::get('google_maps_url', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3962.285816922964!2d108.53696747585501!3d-6.747184266000088!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f1df12c0119e7%3A0xdca353e6f9dca12b!2sUIN%20Siber%20Syekh%20Nurjati%20Cirebon!5e0!3m2!1sen!2sid!4v1700000000000!5m2!1sen!2sid'),
        ];

        return view('contact.index', [
            'contactInfo' => $contactInfo,
        ]);
    }

    /**
     * Handle incoming contact form submission.
     */
    public function send(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'country_institution' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        ContactMessage::create($validated);

        return redirect()
            ->route('contact.index')
            ->with('success', 'Your message has been sent successfully!')
            ->withFragment('contact-form');
    }
}
