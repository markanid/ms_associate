<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\StoresImages;
use App\Http\Controllers\Controller;
use App\Models\Admin\About;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\File;
use Illuminate\View\View;

class AboutController extends Controller
{
    use StoresImages;

    public function createOrEdit(): View
    {
        return view('admin.about.form', [
            'title' => 'About',
            'about' => About::oldest()->first() ?? new About,
        ]);
    }

    public function storeOrUpdate(Request $request): RedirectResponse
    {
        $about = About::oldest()->first() ?? new About;
        $validated = $request->validate([
            'welcome' => ['required', 'string', 'max:1000'],
            'glimbse' => ['required', 'string', 'max:2000'],
            'our_journey' => ['required', 'string', 'max:5000'],
            'vision' => ['required', 'string', 'max:2000'],
            'mission' => ['required', 'string', 'max:2000'],
            'health_safety' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', File::image()->types(['jpg', 'jpeg', 'png', 'webp', 'avif'])->max(10 * 1024)],
        ]);

        $oldImage = $about->image;
        if ($request->hasFile('image')) {
            $validated['image'] = $this->storeImage($request->file('image'), 'abouts');
        } else {
            unset($validated['image']);
        }

        $about->fill($validated)->save();

        if ($request->hasFile('image')) {
            $this->deleteImage($oldImage, 'abouts');
        }

        return redirect()->route('admin.about.edit')->with('success', 'About section updated successfully.');
    }
}
