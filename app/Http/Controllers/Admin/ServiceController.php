<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\StoresImages;
use App\Http\Controllers\Controller;
use App\Models\Admin\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\File;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ServiceController extends Controller
{
    use StoresImages;

    public function index(): View
    {
        return view('admin.services.index', [
            'title' => 'Services',
            'services' => Service::oldest()->get(),
        ]);
    }

    public function createOrEdit(?Service $service = null): View
    {
        $service ??= new Service;

        return view('admin.services.form', [
            'title' => $service->exists ? 'Edit Service' : 'Add Service',
            'service' => $service,
        ]);
    }

    public function show(Service $service): View
    {
        return view('admin.services.show', [
            'title' => 'View Service',
            'service' => $service,
        ]);
    }

    public function storeOrUpdate(Request $request, ?Service $service = null): RedirectResponse
    {
        $service ??= new Service;
        $isNew = ! $service->exists;
        $validated = $this->validated($request, $isNew);
        $validated['featured'] = $request->boolean('featured');
        $validated['slug'] = $this->uniqueSlug($validated['name'], $isNew ? null : $service);
        $oldImage = $service->image;

        if ($request->hasFile('image')) {
            $validated['image'] = $this->storeImage($request->file('image'), 'services');
        } else {
            unset($validated['image']);
        }

        $service->fill($validated)->save();

        if ($request->hasFile('image')) {
            $this->deleteImage($oldImage, 'services');
        }

        return redirect()->route('admin.services.index')->with(
            'success',
            $isNew ? 'Service created successfully.' : 'Service updated successfully.',
        );
    }

    public function destroy(Service $service): RedirectResponse
    {
        $image = $service->image;
        $service->delete();
        $this->deleteImage($image, 'services');

        return redirect()->route('admin.services.index')->with('success', 'Service deleted successfully.');
    }

    private function validated(Request $request, bool $imageRequired = false): array
    {
        $this->ensurePostSizeWasAccepted($request);
        $this->ensureValidUploadedImage($request);

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:20000'],
            'featured' => ['nullable', 'boolean'],
            'keyword' => ['nullable', 'string', 'max:1000'],
            'image_alt_tag' => ['required', 'string', 'max:500'],
            'image' => [
                $imageRequired ? 'required' : 'nullable',
                File::image()->types(['jpg', 'jpeg', 'png', 'webp', 'avif'])->max(20 * 1024),
            ],
        ]);
    }

    private function ensurePostSizeWasAccepted(Request $request): void
    {
        if ($request->server('REQUEST_METHOD') === 'POST' && empty($request->all()) && (int) $request->server('CONTENT_LENGTH') > 0) {
            throw ValidationException::withMessages([
                'image' => 'The uploaded form is larger than the server post limit. Server limits: upload_max_filesize='
                    .ini_get('upload_max_filesize').', post_max_size='.ini_get('post_max_size').'.',
            ]);
        }
    }

    private function ensureValidUploadedImage(Request $request): void
    {
        $image = $request->file('image');

        if ($image instanceof UploadedFile && ! $image->isValid()) {
            throw ValidationException::withMessages([
                'image' => $image->getErrorMessage().' Server limits: upload_max_filesize='
                    .ini_get('upload_max_filesize').', post_max_size='.ini_get('post_max_size').'.',
            ]);
        }
    }

    private function uniqueSlug(string $name, ?Service $current = null): string
    {
        $base = Str::slug($name) ?: 'service';
        $slug = $base;
        $suffix = 2;

        while (Service::where('slug', $slug)->when($current, fn ($query) => $query->where('id', '!=', $current->getKey()))->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
