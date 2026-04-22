<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Formateur;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class FormateurController extends Controller
{
    public function index()
    {
        $formateurs = Formateur::withCount('seances')->get();
        return view('admin.formateurs.index', compact('formateurs'));
    }

    public function create()
    {
        return view('admin.formateurs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'matricule'  => 'required|unique:formateurs',
            'nom'        => 'required|string|max:100',
            'prenom'     => 'required|string|max:100',
            'email'      => 'required|email|unique:formateurs',
            'telephone'  => 'nullable|string|max:20',
            'specialite' => 'nullable|string|max:255',
        ]);

        $plainPassword = Str::password(16, symbols: false);

        $user = User::create([
            'name'     => $request->prenom . ' ' . $request->nom,
            'email'    => $request->email,
            'password' => Hash::make($plainPassword),
            'role'     => 'formateur',
        ]);

        Formateur::create([
            'user_id'    => $user->id,
            'matricule'  => $request->matricule,
            'nom'        => $request->nom,
            'prenom'     => $request->prenom,
            'email'      => $request->email,
            'telephone'  => $request->telephone,
            'specialite' => $request->specialite,
        ]);

        return redirect()
            ->route('admin.formateurs.index')
            ->with('success', 'Formateur créé avec succès. Communiquez le mot de passe au formateur — il ne sera affiché qu’une fois.')
            ->with('generated_password', $plainPassword)
            ->with('generated_password_email', $request->email);
    }

    public function edit(Formateur $formateur)
    {
        return view('admin.formateurs.edit', compact('formateur'));
    }

    public function update(Request $request, Formateur $formateur)
    {
        $request->validate([
            'matricule'  => 'required|unique:formateurs,matricule,' . $formateur->id,
            'nom'        => 'required|string|max:100',
            'prenom'     => 'required|string|max:100',
            'email'      => 'required|email|unique:formateurs,email,' . $formateur->id,
            'telephone'  => 'nullable|string|max:20',
            'specialite' => 'nullable|string|max:255',
        ]);

        $formateur->update($request->only(['matricule', 'nom', 'prenom', 'email', 'telephone', 'specialite']));

        if ($formateur->user) {
            $formateur->user->update([
                'name'  => $request->prenom . ' ' . $request->nom,
                'email' => $request->email,
            ]);
        }

        return redirect()->route('admin.formateurs.index')->with('success', 'Formateur mis à jour.');
    }

    public function destroy(Formateur $formateur)
    {
        $formateur->user?->delete();
        $formateur->delete();
        return redirect()->route('admin.formateurs.index')->with('success', 'Formateur supprimé.');
    }
}
