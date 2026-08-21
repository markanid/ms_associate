<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\StoresImages;
use App\Http\Controllers\Controller;
use App\Models\Admin\MetaData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\File;
use Illuminate\View\View;

class MetaDataController extends Controller
{
    use StoresImages;

    public function createOrEdit(): View
    {
        return view('admin.meta_data.form', [
            'title' => 'Meta Data',
            'metaData' => MetaData::oldest('created_at')->first() ?? new MetaData,
        ]);
    }

    public function storeOrUpdate(Request $request): RedirectResponse
    {
        $metaData = MetaData::oldest('created_at')->first() ?? new MetaData;
        $isNew = ! $metaData->exists;
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:2000'],
            'desciption' => ['required', 'string', 'max:2000'],
            'keyword' => ['required', 'string', 'max:2000'],
            'og_image' => [
                $isNew ? 'required' : 'nullable',
                File::image()->types(['jpg', 'jpeg', 'png', 'webp', 'avif'])->max(10 * 1024),
            ],
        ]);

        $oldImage = $metaData->og_image;

        if ($request->hasFile('og_image')) {
            $validated['og_image'] = $this->storeImage($request->file('og_image'), 'meta_datas');
        } else {
            unset($validated['og_image']);
        }

        $metaData->fill($validated)->save();

        if ($request->hasFile('og_image')) {
            $this->deleteImage($oldImage, 'meta_datas');
        }

        return redirect()->route('admin.meta_data.index')->with(
            'success',
            $isNew ? 'Meta data created successfully.' : 'Meta data updated successfully.',
        );
    }
}
