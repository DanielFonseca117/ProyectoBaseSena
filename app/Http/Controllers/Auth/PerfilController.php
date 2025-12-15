<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Http\Requests\UserRequest;

class PerfilController extends Controller
{
    public function edit(){
        $registro=Auth::user();
        return view('autenticacion.perfil', compact('registro'));
    }
    public function update(UserRequest $request){
        $registro = Auth::user();
        $registro->name = $request->name;
        $registro->email = $request->email;
        
        if ($request->filled('password')) {
            $registro->password = Hash::make($request->password);
        }

        // Manejar subida de avatar
        if ($request->hasFile('avatar')) {
            $avatarFolder = config('chatify.user_avatar.folder', 'users-avatar');
            $image = $request->file('avatar');
            
            // Eliminar avatar anterior si existe
            if ($registro->avatar && $registro->avatar !== config('chatify.user_avatar.default')) {
                $oldAvatar = storage_path('app/public/' . $avatarFolder . '/' . $registro->avatar);
                if (file_exists($oldAvatar)) {
                    @unlink($oldAvatar);
                }
            }

            // Guardar nuevo avatar
            $avatarName = time() . '-' . $registro->id . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/' . $avatarFolder, $avatarName);
            $registro->avatar = $avatarName;
        }

        $registro->save();

        return redirect()->route('perfil.edit')->with('mensaje', 'Datos actualizados correctamente.');
    }
}
