<?php

namespace App\Http\Controllers;

use App\Models\Industry;
use Illuminate\Http\Request;

class IndustryController extends Controller
{
    public function index()
    {
        return Industry::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required'],
        ]);

        return Industry::create($data);
    }

    public function show(Industry $industry)
    {
        return $industry;
    }

    public function update(Request $request, Industry $industry)
    {
        $data = $request->validate([
            'name' => ['required'],
        ]);

        $industry->update($data);

        return $industry;
    }

    public function destroy(Industry $industry)
    {
        $industry->delete();

        return response()->json();
    }
}
