<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('name')->get();
        return view('services.index', compact('services'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
            'price' => ['required', 'numeric', 'min:0'],
            'duration_minutes' => ['required', 'integer', 'min:5'],
        ]);

        Service::create($data);

        return redirect()->route('services.index')->with('success', 'Service added!');
    }

    public function destroy(string $id)
    {
        Service::findOrFail($id)->delete();

        return redirect()->route('services.index')->with('success', 'Service removed.');
    }
}
