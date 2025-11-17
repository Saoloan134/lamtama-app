<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Coffin;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index()
    {
        $packages = Package::query()->orderBy('price')->get();
        $coffins  = Coffin::query()->orderBy('price')->get();
        return view('catalog.index', compact('packages', 'coffins'));
    }

    public function show(Package $package)
    {
        return view('catalog.show', compact('package'));
    }

    public function showCoffin(Coffin $coffin)
    {
        return view('catalog.coffin.show', compact('coffin'));
    }
}
 