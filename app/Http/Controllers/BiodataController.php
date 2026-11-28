<?php

namespace App\Http\Controllers;

use App\Models\Biodata;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Contracts\View\View;
use RuntimeException;

class BiodataController extends Controller
{
    public function index(): View
    {
        return view('welcome', [
            'biodatas' => Biodata::query()->latest()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'nim' => ['required', 'string', 'max:30', 'unique:biodata,nim'],
            'description' => ['required', 'string', 'max:1000'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:2048'],
        ]);

        if (isset($validated['photo'])) {
            $validated['photo_path'] = $validated['photo']->store('biodata', 'public');

            if ($validated['photo_path'] === false) {
                throw new RuntimeException('Foto biodata gagal disimpan.');
            }

            unset($validated['photo']);
        }

        Biodata::query()->create($validated);

        return redirect()->route('home')->with('status', 'Biodata berhasil ditambahkan.');
    }

    public function update(Request $request, Biodata $biodata): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'nim' => ['required', 'string', 'max:30', Rule::unique('biodata', 'nim')->ignore($biodata)],
            'description' => ['required', 'string', 'max:1000'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:2048'],
        ]);

        $oldPhotoPath = $biodata->photo_path;

        if (isset($validated['photo'])) {
            $validated['photo_path'] = $validated['photo']->store('biodata', 'public');

            if ($validated['photo_path'] === false) {
                throw new RuntimeException('Foto biodata gagal disimpan.');
            }

            unset($validated['photo']);
        } else {
            $oldPhotoPath = null;
        }

        $biodata->update($validated);

        $this->deletePhoto($oldPhotoPath);

        return redirect()->route('home')->with('status', 'Biodata berhasil diperbarui.');
    }

    public function destroy(Biodata $biodata): RedirectResponse
    {
        $photoPath = $biodata->photo_path;
        $biodata->delete();

        $this->deletePhoto($photoPath);

        return redirect()->route('home')->with('status', 'Biodata berhasil dihapus.');
    }

    private function deletePhoto(?string $path): void
    {
        $disk = Storage::disk('public');

        if ($path !== null && $disk->exists($path) && ! $disk->delete($path)) {
            throw new RuntimeException('Foto biodata gagal dihapus.');
        }
    }
}
