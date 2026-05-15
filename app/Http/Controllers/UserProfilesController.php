<?php

namespace App\Http\Controllers;

use App\Models\UserProfile;
use App\Models\Gender;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserProfilesController extends Controller
{
    public function index(Request $request)
    {
        $searchParams = ['s-name' => $request->input('s-name', '')];

        $query = UserProfile::query();

        if (!empty($searchParams['s-name'])) {
            $query->where('name', 'like', '%' . $searchParams['s-name'] . '%');
        }

        $userprofiles = $query->with('gender')->get();

        return view('userprofiles.index', compact('userprofiles', 'searchParams'));
    }

    public function view(int $id)
    {
        return view('userprofiles.view', [
            'userprofile' => UserProfile::with('gender')->findOrFail($id),
        ]);
    }

    public function create()
    {
        return view('userprofiles.create', [
            'genders' => Gender::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|min:2',
            'age'        => 'required|numeric|min:0',
            'category'   => 'required',
            'gender_id'  => 'required|exists:genders,gender_id',
        ]);

        $input = $request->only(['name', 'age', 'category', 'text']);
        $input['gender_fk'] = $request->input('gender_id');

        if ($request->hasFile('cover')) {
            $input['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $userprofile = UserProfile::create($input);

        return redirect()
            ->route('users.index')
            ->with('feedback.message', 'El usuario <b>' . e($userprofile->name) . '</b> se añadió con éxito');
    }

    public function delete(int $id)
    {
        return view('userprofiles.delete', [
            'userprofile' => UserProfile::findOrFail($id)
        ]);
    }

    public function destroy(int $id)
    {
        $userprofile = UserProfile::findOrFail($id);

        if ($userprofile->cover) {
            Storage::disk('public')->delete($userprofile->cover);
        }

        $userprofile->delete();

        return redirect()
            ->route('users.index')
            ->with('feedback.message', 'El usuario <b>' . e($userprofile->name) . '</b> se eliminó con éxito');
    }

    public function edit(int $id)
    {
        $userprofile = UserProfile::findOrFail($id);

        return view('userprofiles.edit', [
            'userprofile' => $userprofile,
            'genders' => Gender::orderBy('name')->get()
        ]);
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'name'       => 'required|min:2',
            'age'        => 'required|numeric|min:0',
            'category'   => 'required',
            'gender_id'  => 'required|exists:genders,gender_id',
        ]);

        $userprofile = UserProfile::findOrFail($id);
        $input = $request->only(['name', 'age', 'category', 'text']);
        $input['gender_fk'] = $request->input('gender_id');

        if ($request->hasFile('cover')) {
            if ($userprofile->cover) {
                Storage::disk('public')->delete($userprofile->cover);
            }
            $input['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $userprofile->update($input);

        return redirect()
            ->route('users.index')
            ->with('feedback.message', 'El usuario <b>' . e($userprofile->name) . '</b> se actualizó con éxito');
    }
}
