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
            'image' => ['nullable', File::image()->types(['jpg', 'jpeg', 'png', 'webp', 'avif'])->max(10 * 1024)],
            'image_2' => ['nullable', File::image()->types(['jpg', 'jpeg', 'png', 'webp', 'avif'])->max(10 * 1024)],
        ]);

        $oldImages = [
            'image' => $about->image,
            'image_2' => $about->image_2,
        ];
        foreach (array_keys($oldImages) as $imageField) {
            if ($request->hasFile($imageField)) {
                $validated[$imageField] = $this->storeImage($request->file($imageField), 'abouts');
            } else {
                unset($validated[$imageField]);
            }
        }

        $about->fill($validated)->save();

        foreach ($oldImages as $imageField => $oldImage) {
            if ($request->hasFile($imageField)) {
                $this->deleteImage($oldImage, 'abouts');
            }
        }

        return redirect()->route('admin.about.edit')->with('success', 'About section updated successfully.');
    }
}
