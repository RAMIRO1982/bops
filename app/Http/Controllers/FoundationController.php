<?php

namespace App\Http\Controllers;

use App\Models\Foundation;
use Illuminate\Http\Request;

class FoundationController extends Controller
{
    public function index()
    {
        return Foundation::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'description' => ['nullable'],
            'order' => ['required', 'integer'],
        ]);

        return Foundation::create($data);
    }

    public function show(Foundation $foundation)
    {
        return $foundation;
    }

    public function update(Request $request, Foundation $foundation)
    {
        $data = $request->validate([
            'description' => ['nullable'],
            'order' => ['required', 'integer'],
        ]);

        $foundation->update($data);

        return $foundation;
    }

    public function destroy(Foundation $foundation)
    {
        $foundation->delete();

        return response()->json();
    }
}
