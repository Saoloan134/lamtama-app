<?php

namespace App\Http\Controllers\Customer;

use App\Models\Package;
use Illuminate\Http\Request;

class PackageController
{
    public function index()
    {
        $packages = Package::active()->orderBy('price')->get();
        return view('customer.packages.index', compact('packages'));
    }

    public function show(Package $package)
    {
        if (!$package->is_active) {
            abort(404);
        }

        $package->load(['addons' => function ($query) {
            $query->where('is_active', true);
        }]);

        return view('customer.packages.show', compact('package'));
    }
}
