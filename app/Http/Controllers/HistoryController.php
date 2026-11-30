<?php
namespace App\Http\Controllers;

use App\Models\HargaTBS;
use App\Models\Panen;
use App\Models\Kebun;
use App\Models\Petani;
use Illuminate\Support\Facades\Schema;

class HistoryController extends Controller
{
    private function getTrashed($class, $with = []) {
        $m = new $class;
        if (!Schema::hasColumn($m->getTable(), "deleted_at")) return collect();
        return $class::onlyTrashed()->with($with)->latest("deleted_at")->get();
    }

    public function index() {
        return view("history.index", [
            "deletedHargaTbs" => $this->getTrashed(HargaTBS::class),
            "deletedPanen"    => $this->getTrashed(Panen::class, ["kebun.petani"]),
            "deletedKebun"    => $this->getTrashed(Kebun::class, ["petani"]),
            "deletedPetani"   => $this->getTrashed(Petani::class),
        ]);
    }

    public function restore($tipe, $id) {
        $model = $this->resolveModel($tipe);
        $model::onlyTrashed()->findOrFail($id)->restore();
        return back()->with("success", "Data berhasil dipulihkan ke daftar utama.");
    }

    public function forceDelete($tipe, $id) {
        $model = $this->resolveModel($tipe);
        $model::onlyTrashed()->findOrFail($id)->forceDelete();
        return back()->with("success", "Data dihapus secara permanen.");
    }

    private function resolveModel($tipe) {
        return match ($tipe) {
            "harga-tbs" => HargaTBS::class,
            "panen"     => Panen::class,
            "kebun"     => Kebun::class,
            "petani"    => Petani::class,
            default     => abort(404),
        };
    }
}