<?php

namespace App\Http\Controllers;

use App\Models\Citizen;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CitizenController extends Controller
{
    public function index(): View
    {
        $citizens = Citizen::latest()->get();
        return view('admin.citizens.index', compact('citizens'));
    }

    public function create(): View
    {
        return view('admin.citizens.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|max:150',
            'house_number' => 'required|max:20',
            'phone' => 'nullable|max:20',
            'no_kk' => 'required|max:30',
            'status' => 'required|in:aktif,tidak_aktif',
        ]);

        $citizen = Citizen::create($validated);

        activity_log(
            $request->user(),
            'create',
            'Citizen',
            $citizen->id,
            "Membuat data warga {$citizen->name}",
            null,
            $validated,
            $request
        );

        return redirect()->route('admin.citizens.index')->with('success', 'Citizen created successfully.');
    }

    public function edit(Citizen $citizen): View
    {
        return view('admin.citizens.edit', compact('citizen'));
    }

    public function update(Request $request, Citizen $citizen): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|max:150',
            'house_number' => 'required|max:20',
            'phone' => 'nullable|max:20',
            'no_kk' => 'required|max:30',
            'status' => 'required|in:aktif,tidak_aktif',
        ]);

        $oldValues = $citizen->only(['name', 'house_number', 'phone', 'no_kk', 'status']);
        $citizen->update($validated);

        activity_log(
            $request->user(),
            'update',
            'Citizen',
            $citizen->id,
            "Mengupdate data warga {$citizen->name}",
            $oldValues,
            $citizen->only(['name', 'house_number', 'phone', 'no_kk', 'status']),
            $request
        );

        return redirect()->route('admin.citizens.index')->with('success', 'Citizen updated successfully.');
    }

    public function destroy(Request $request, Citizen $citizen): RedirectResponse
    {
        $oldValues = $citizen->only(['name', 'house_number', 'phone', 'no_kk', 'status']);
        $name = $citizen->name;
        $citizen->delete();

        activity_log(
            $request->user(),
            'delete',
            'Citizen',
            $citizen->id,
            "Menghapus data warga {$name}",
            $oldValues,
            null,
            $request
        );

        return redirect()->route('admin.citizens.index')->with('success', 'Citizen deleted successfully.');
    }
}
