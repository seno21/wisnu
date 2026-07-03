<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TeamController extends Controller
{
    public function index(): View
    {
        $teams = Team::orderBy('sort_order')->latest()->get();
        return view('admin.teams.index', compact('teams'));
    }

    public function create(): View
    {
        return view('admin.teams.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|max:150',
            'position' => 'required|max:150',
            'sort_order' => 'nullable|integer|min:0',
            'photo' => 'nullable|image|max:5120',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('teams', 'public');
        }

        $team = Team::create($validated);

        activity_log(
            $request->user(),
            'create',
            'Team',
            $team->id,
            "Membuat anggota tim {$team->name} sebagai {$team->position}",
            null,
            $validated,
            $request
        );

        return redirect()->route('admin.teams.index')->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function edit(Team $team): View
    {
        return view('admin.teams.edit', compact('team'));
    }

    public function update(Request $request, Team $team): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|max:150',
            'position' => 'required|max:150',
            'sort_order' => 'nullable|integer|min:0',
            'photo' => 'nullable|image|max:5120',
        ]);

        $oldValues = $team->only(['name', 'position', 'sort_order']);

        if ($request->hasFile('photo')) {
            if ($team->photo) {
                Storage::disk('public')->delete($team->photo);
            }
            $validated['photo'] = $request->file('photo')->store('teams', 'public');
        }

        $team->update($validated);

        activity_log(
            $request->user(),
            'update',
            'Team',
            $team->id,
            "Mengupdate anggota tim {$team->name}",
            $oldValues,
            $team->only(['name', 'position', 'sort_order']),
            $request
        );

        return redirect()->route('admin.teams.index')->with('success', 'Anggota berhasil diperbarui.');
    }

    public function destroy(Request $request, Team $team): RedirectResponse
    {
        if ($team->photo) {
            Storage::disk('public')->delete($team->photo);
        }

        $oldValues = $team->only(['name', 'position', 'sort_order']);
        $name = $team->name;
        $team->delete();

        activity_log(
            $request->user(),
            'delete',
            'Team',
            $team->id,
            "Menghapus anggota tim {$name}",
            $oldValues,
            null,
            $request
        );

        return redirect()->route('admin.teams.index')->with('success', 'Anggota berhasil dihapus.');
    }
}
