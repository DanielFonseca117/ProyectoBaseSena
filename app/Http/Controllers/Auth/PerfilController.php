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

    /**
     * Mostrar la vista de ajustes con las preferencias actuales del usuario
     */
    public function settings()
    {
        $registro = Auth::user();
        return view('home.home.ajustes', ['user' => $registro]);
    }

    /**
     * Actualizar preferencias del usuario (AJAX)
     */
    public function updateSettings(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'email_notifications' => 'sometimes|boolean',
            'push_notifications' => 'sometimes|boolean',
            'marketing_notifications' => 'sometimes|boolean',
            'profile_visible' => 'sometimes|boolean',
            'show_activity' => 'sometimes|boolean',
            'allow_messages' => 'sometimes|boolean',
            'language' => 'sometimes|string|in:es,en,fr,de,it,pt',
        ]);

        // Asegurar que los campos boolean estén presentes si vienen como strings/ints
        $fields = [
            'email_notifications',
            'push_notifications',
            'marketing_notifications',
            'profile_visible',
            'show_activity',
            'allow_messages',
            'language'
        ];

        foreach ($fields as $field) {
            if ($request->has($field)) {
                $user->{$field} = $validated[$field] ?? ($request->input($field));
            }
        }

        $user->save();

        // If language changed, store in session and set app locale immediately
        if ($request->has('language')) {
            $locale = $user->language;
            try {
                session(['locale' => $locale]);
                app()->setLocale($locale);
            } catch (\Throwable $e) {
                // ignore session issues
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Preferencias guardadas',
            'settings' => collect($user)->only($fields),
        ]);
    }

    /**
     * Cambiar contraseña del usuario autenticado
     */
    public function changePassword(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
            'logout_all' => 'sometimes|boolean'
        ]);

        if (!\Illuminate\Support\Facades\Hash::check($data['current_password'], $user->password)) {
            return response()->json(['success' => false, 'message' => 'Contraseña actual incorrecta'], 403);
        }

        // Actualizar contraseña
        $user->password = \Illuminate\Support\Facades\Hash::make($data['password']);
        $user->setRememberToken(\Illuminate\Support\Str::random(60));
        $user->save();

        // Opcional: cerrar sesión en otros dispositivos
        if (!empty($data['logout_all'])) {
            try {
                Auth::logoutOtherDevices($data['password']);
            } catch (\Throwable $e) {
                // Si algo falla, no bloquear al usuario
            }
        }

        // Forzar cierre de sesión en el dispositivo actual y devolver flag para redireccionar al login
        try {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        } catch (\Throwable $e) {
            // No bloquear si falla el logout, pero informamos al cliente que haga redirect
        }

        // Send confirmation email about password change
        try {
            // Ensure the app locale is set to the user's preference for the email
            $previousLocale = app()->getLocale();
            app()->setLocale($user->language ?? config('app.locale'));

            \Illuminate\Support\Facades\Mail::to($user->email)->queue(new \App\Mail\PasswordChanged($user));

            // restore previous locale
            app()->setLocale($previousLocale);
        } catch (\Exception $e) {
            // Log the error but continue — do not block the response
            \Illuminate\Support\Facades\Log::error('Failed to queue PasswordChanged email for user '.$user->id.': '.$e->getMessage());
        }

        return response()->json(['success' => true, 'message' => 'Contraseña actualizada correctamente', 'logout_now' => true]);
    }

    /**
     * Cerrar sesiones en otros dispositivos (requiere contraseña actual para confirmar)
     */
    public function logoutAll(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'current_password' => 'required|string',
        ]);

        if (!Hash::check($data['current_password'], $user->password)) {
            return response()->json(['success' => false, 'message' => 'Contraseña incorrecta'], 403);
        }

        try {
            Auth::logoutOtherDevices($data['current_password']);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'No se pudieron cerrar las sesiones en otros dispositivos'], 500);
        }

        return response()->json(['success' => true, 'message' => 'Sesiones en otros dispositivos cerradas']);
    }

    /**
     * Eliminar la cuenta del usuario autenticado
     */
    public function deleteAccount(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'confirm' => 'required|string'
        ]);

        if ($data['confirm'] !== 'ELIMINAR') {
            return response()->json(['success' => false, 'message' => 'Confirmación inválida'], 422);
        }

        try {
            // Borrar usuario (considerar soft deletes o lógica adicional según necesidad)
            \Illuminate\Support\Facades\Log::error('DeleteAccount - before delete exists='. (\App\Models\User::where('id', $user->id)->exists() ? '1' : '0').' dbconn: '.\DB::getDefaultConnection().' db: '.\DB::connection()->getDatabaseName());

            $user->delete();

            \Illuminate\Support\Facades\Log::error('DeleteAccount - after delete exists='. (\App\Models\User::where('id', $user->id)->exists() ? '1' : '0').' dbconn: '.\DB::getDefaultConnection().' db: '.\DB::connection()->getDatabaseName());

            // Ensure the row is removed from the database in any case (some environments may behave differently)
            try {
                \DB::table('users')->where('id', $user->id)->delete();
                \Illuminate\Support\Facades\Log::error('DeleteAccount - ensured DB delete for user '. $user->id);
            } catch (\Throwable $ee) {
                \Illuminate\Support\Facades\Log::error('DeleteAccount - failed forced DB delete for user '. $user->id.': '.$ee->getMessage());
            }

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return response()->json(['success' => true, 'message' => 'Cuenta eliminada', 'logout_now' => true]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'No se pudo eliminar la cuenta'], 500);
        }
    }
}
