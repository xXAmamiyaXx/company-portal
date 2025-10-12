<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Module;

class ModuleController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // ✅ Admins see all modules
        if ($user->role === 'admin') {
            $modules = Module::with('submodules')->get();
            return response()->json($modules);
        }

        // ✅ Regular users only see their granted submodules
        $allowedSubmoduleIds = $user->submodules()->pluck('submodules.id')->toArray();

        $modules = Module::with(['submodules' => function ($query) use ($allowedSubmoduleIds) {
            $query->whereIn('id', $allowedSubmoduleIds);
        }])
        ->whereHas('submodules', function ($query) use ($allowedSubmoduleIds) {
            $query->whereIn('id', $allowedSubmoduleIds);
        })
        ->get();

        return response()->json($modules);
    }
}
