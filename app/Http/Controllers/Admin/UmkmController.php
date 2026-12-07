<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UmkmController extends Controller
{
    public function index(): View
    {
        return view('admin.umkm.index', ['umkms' => Umkm::latest()->paginate(15)]);
    }

    public function create(): View
    {
        return view('admin.umkm.create', ['umkm' => new Umkm]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        if ($request->hasFile('foto')) {
            $data['foto_path'] = $request->file('foto')->store('umkm', config('filesystems.umkm_photo_disk', 'public'));
        }

        Umkm::create($data);

        return to_route('admin.umkm.index')->with('status', 'Data UMKM berhasil ditambahkan.');
    }

    public function edit(Umkm $umkm): View
    {
        return view('admin.umkm.edit', compact('umkm'));
    }

    public function update(Request $request, Umkm $umkm): RedirectResponse
    {
        $data = $this->validatedData($request);
        $previousPhoto = $umkm->foto_path;
        $photoWasReplaced = $request->hasFile('foto');
        if ($photoWasReplaced) {
            $newPhoto = $request->file('foto')->store('umkm', config('filesystems.umkm_photo_disk', 'public'));
            $data['foto_path'] = $newPhoto;
        }

        $umkm->update($data);

        if ($photoWasReplaced && $previousPhoto) {
            Storage::disk(config('filesystems.umkm_photo_disk', 'public'))->delete($previousPhoto);
        }

        return to_route('admin.umkm.index')->with('status', 'Data UMKM berhasil diperbarui.');
    }

    public function destroy(Umkm $umkm): RedirectResponse
    {
        $foto = $umkm->foto_path;
        $umkm->delete();
        if ($foto) {
            Storage::disk(config('filesystems.umkm_photo_disk', 'public'))->delete($foto);
        }

        return to_route('admin.umkm.index')->with('status', 'Data UMKM berhasil dihapus permanen.');
    }

    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'nama_tempat' => ['required', 'string', 'max:255'],
            'jenis_umkm' => ['required', 'string', 'max:100', Rule::in(config('umkm.categories'))],
            'alamat' => ['required', 'string', 'max:5000'],
            'latitude' => ['nullable', 'string', 'max:64'],
            'longitude' => ['nullable', 'string', 'max:64'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        unset($data['foto']);

        foreach (['latitude', 'longitude'] as $coordinateField) {
            if (array_key_exists($coordinateField, $data)) {
                $data[$coordinateField] = trim($data[$coordinateField]) ?: null;
            }
        }

        return $data;
    }
}
