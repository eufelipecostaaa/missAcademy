<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        // Retorna a view com o perfil do usuário
        return view('profile.edit', ['user' => Auth::user()]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        // Validação do campo da foto de perfil
        $request->validate([
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048', // Restrição de tipo e tamanho
        ]);

        // Se uma foto for enviada, faz o upload
        if ($request->hasFile('profile_photo')) {
            // Exclui a foto anterior, se existir
            if ($user->profile_photo && file_exists(storage_path('app/public/' . $user->profile_photo))) {
                unlink(storage_path('app/public/' . $user->profile_photo));
            }

            // Salva a nova foto e atualiza o caminho no banco de dados
            $path = $request->file('profile_photo')->store('profile_photos', 'public');
            $user->profile_photo = $path;
        }

        // Atualiza as outras informações do perfil
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->biography = $request->input('biography');
        $user->save();

        return redirect()->route('dashboard')->with('success', 'Perfil atualizado com sucesso!');
    }
}
