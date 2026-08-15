<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\StoresImages;
use App\Http\Controllers\Controller;
use App\Models\Admin\Team;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\File;
use Illuminate\View\View;

class TeamController extends Controller
{
    use StoresImages;

    public function index(): View
    {
        return view('admin.teams.index', [
            'title' => 'Team',
            'teams' => Team::oldest()->get(),
        ]);
    }

    public function createOrEdit(?Team $team = null): View
    {
        $team ??= new Team;

        return view('admin.teams.form', [
            'title' => $team->exists ? 'Edit Team Member' : 'Add Team Member',
            'team' => $team,
        ]);
    }

    public function storeOrUpdate(Request $request, ?Team $team = null): RedirectResponse
    {
        $team ??= new Team;
        $isNew = ! $team->exists;
        $validated = $this->validated($request, $isNew);
        $validated['slug'] = $this->uniqueSlug($validated['name'], $isNew ? null : $team);
        $oldImage = $team->image;

        if ($request->hasFile('image')) {
            $validated['image'] = $this->storeImage($request->file('image'), 'teams');
        } else {
            unset($validated['image']);
        }

        $team->fill($validated)->save();

        if ($request->hasFile('image')) {
            $this->deleteImage($oldImage, 'teams');
        }

        return redirect()->route('admin.team.index')->with(
            'success',
            $isNew ? 'Team member created successfully.' : 'Team member updated successfully.',
        );
    }

    public function destroy(Team $team): RedirectResponse
    {
        $image = $team->image;
        $team->delete();
        $this->deleteImage($image, 'teams');

        return redirect()->route('admin.team.index')->with('success', 'Team member deleted successfully.');
    }

    private function validated(Request $request, bool $imageRequired = false): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'designation' => ['required', 'string', 'max:100'],
            'facebook' => ['nullable', 'url:http,https', 'max:255'],
            'twitter' => ['nullable', 'url:http,https', 'max:255'],
            'linkedin' => ['nullable', 'url:http,https', 'max:255'],
            'instagram' => ['nullable', 'url:http,https', 'max:255'],
            'youtube' => ['nullable', 'url:http,https', 'max:255'],
            'image' => [
                $imageRequired ? 'required' : 'nullable',
                File::image()->types(['jpg', 'jpeg', 'png', 'webp', 'avif'])->max(10 * 1024),
            ],
        ]);
    }

    private function uniqueSlug(string $name, ?Team $current = null): string
    {
        $base = Str::slug($name) ?: 'team-member';
        $slug = $base;
        $suffix = 2;

        while (Team::where('slug', $slug)->when($current, fn ($query) => $query->where('id', '!=', $current->getKey()))->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
