<?php

namespace App\Http\Controllers;

use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UmkmController extends Controller
{
    public function home(): View
    {
        return view('home', [
            'jenisList' => config('umkm.categories'),
            'featuredUmkms' => Umkm::query()->latest()->limit(6)->get(),
        ]);
    }

    public function index(Request $request): View
    {
        $query = Umkm::query();

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($builder) use ($search) {
                $builder->where('nama_tempat', 'like', "%{$search}%")
                    ->orWhere('alamat', 'like', "%{$search}%")
                    ->orWhere('jenis_umkm', 'like', "%{$search}%");
            });
        }

        if ($type = trim((string) $request->query('jenis', ''))) {
            $aliases = Umkm::legacyCategoryAliases($type);
            $query->where(function ($builder) use ($type, $aliases): void {
                $builder->where('jenis_umkm', $type);

                if ($aliases !== []) {
                    $builder->orWhereIn('jenis_umkm', $aliases);
                }

                if ($type === 'UMKM Lainnya') {
                    $builder->orWhereNull('jenis_umkm')->orWhere('jenis_umkm', '');
                }
            });
        }

        return view('umkm.index', [
            'umkms' => $query->latest()->paginate(12)->withQueryString(),
            'jenisList' => config('umkm.categories'),
            'search' => (string) $request->query('q', ''),
            'selectedType' => (string) $request->query('jenis', ''),
        ]);
    }

    public function show(Umkm $umkm): View
    {
        return view('umkm.show', compact('umkm'));
    }
}
