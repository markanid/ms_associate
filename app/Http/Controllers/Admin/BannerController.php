<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\StoresImages;
use App\Http\Controllers\Controller;
use App\Models\Admin\Slider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\File;
use Illuminate\View\View;

class BannerController extends Controller
{
    use StoresImages;

    public function index(): View
    {
        return view('admin.banners.index', [
            'title' => 'Banners',
            'banners' => Slider::oldest('created_at')->get(),
        ]);
    }

    public function createOrEdit(?Slider $banner = null): View
    {
        $banner ??= new Slider;

        return view('admin.banners.form', [
            'title' => $banner->exists ? 'Edit Banner' : 'Create Banner',
            'banner' => $banner,
        ]);
    }

    public function show(Slider $banner): View
    {
        return view('admin.banners.show', [
            'title' => 'View Banner',
            'banner' => $banner,
        ]);
    }

    public function storeOrUpdate(Request $request, ?Slider $banner = null): RedirectResponse
    {
        $banner ??= new Slider;
        $isNew = ! $banner->exists;
        $validated = $this->validated($request, $isNew);
        $oldImage = $banner->slider;

        if ($request->hasFile('image')) {
            $validated['slider'] = $this->storeImage($request->file('image'), 'banners');
        }

        $validated['slider_label'] = $validated['header'];
        unset($validated['image']);
        $banner->fill($validated)->save();

        if (isset($validated['slider'])) {
            $this->deleteImage($oldImage, 'banners');
        }

        return redirect()->route('admin.banners.index')->with(
            'success',
            $isNew ? 'Banner created successfully.' : 'Banner updated successfully.',
        );
    }

    public function destroy(Slider $banner): RedirectResponse
    {
        $image = $banner->slider;
        $banner->delete();
        $this->deleteImage($image, 'banners');

        return redirect()->route('admin.banners.index')->with('success', 'Banner deleted successfully.');
    }

    private function validated(Request $request, bool $imageRequired = false): array
    {
        return $request->validate([
            'header' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'image' => [
                $imageRequired ? 'required' : 'nullable',
                File::image()->types(['jpg', 'jpeg', 'png', 'webp', 'avif'])->max(10 * 1024),
            ],
        ]);
    }
}
