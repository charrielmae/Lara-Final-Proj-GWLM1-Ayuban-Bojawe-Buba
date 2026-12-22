<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('service_name')->get();
        return view('services.index', compact('services'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'service_name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'duration_minutes' => ['required', 'integer', 'min:5'],
            'service_status' => ['nullable', 'string', 'max:50'],
        ]);

        $data['service_status'] = $data['service_status'] ?? 'active';

        Service::create($data);

        return redirect()->route('services.index')->with('success', 'Service added!');
    }

    public function destroy(string $id)
    {
        Service::findOrFail($id)->delete();

        return redirect()->route('services.index')->with('success', 'Service removed.');
    }
}
