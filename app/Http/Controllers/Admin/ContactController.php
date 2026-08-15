<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function createOrEdit(): View
    {
        return view('admin.contact.form', [
            'title' => 'Contact',
            'contact' => Contact::oldest()->first() ?? new Contact,
        ]);
    }

    public function storeOrUpdate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'phones' => ['required', 'array', 'min:1', 'max:5'],
            'phones.*' => ['required', 'string', 'max:30'],
            'emails' => ['nullable', 'array', 'max:5'],
            'emails.*' => ['nullable', 'email', 'max:255'],
            'address' => ['required', 'string', 'max:500'],
            'location' => [
                'nullable',
                'url:http,https',
                'max:2000',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $host = strtolower((string) parse_url((string) $value, PHP_URL_HOST));
                    if ($value && ! in_array($host, ['google.com', 'www.google.com', 'maps.google.com'], true)) {
                        $fail('The map URL must be a Google Maps embed URL.');
                    }
                },
            ],
            'facebook' => ['nullable', 'url:http,https', 'max:255'],
            'instagram' => ['nullable', 'url:http,https', 'max:255'],
            'linkedin' => ['nullable', 'url:http,https', 'max:255'],
            'twitter' => ['nullable', 'url:http,https', 'max:255'],
            'youtube' => ['nullable', 'url:http,https', 'max:255'],
        ]);

        $validated['phones'] = array_values(array_filter($validated['phones']));
        $validated['emails'] = array_values(array_filter($validated['emails'] ?? []));

        $contact = Contact::oldest()->first() ?? new Contact;
        $contact->fill($validated)->save();

        return redirect()->route('admin.contact.edit')->with('success', 'Contact section updated successfully.');
    }
}
