<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\PerfilController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\WebController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\InicioController;

/*
|--------------------------------------------------------------------------
| Rutas guest
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function(){
    Route::get('/', [WebController::class, 'index'])->name('web.index');

    Route::get('login', function(){ return view('autenticacion.login'); })->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/registro', [RegisterController::class, 'showRegistroForm'])->name('registro');
    Route::post('/registro', [RegisterController::class, 'registrar'])->name('registro.store');

    Route::get('password/reset', [ResetPasswordController::class, 'showRequestForm'])->name('password.request');
    Route::post('password/email', [ResetPasswordController::class, 'sendResetLinkEmail'])->name('password.send-link');
    Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('password/reset', [ResetPasswordController::class, 'resetPassword'])->name('password.update');
});

/*
|--------------------------------------------------------------------------
| Rutas clientes (auth + role:clienteRole)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:cliente'])->group(function(){

    Route::post('/posts', [PostController::class, 'store']);

    Route::get('/inicio', [InicioController::class, 'index'])->name('inicio');

    // Vistas de workspace
    Route::get('/workspace-cliente', function () {
        return view('home.home.workspace-cliente');
    })->name('workspace.cliente');

    Route::get('/workspace-freelancer', function () {
        return view('home.home.workspace-freelancer');
    })->name('workspace.freelancer');

    Route::get('/eventos-y-retos', function () {
        return view('home.home.eventosyretos');
    })->name('eventos.y.retos');

    Route::get('/ajustes', [PerfilController::class, 'settings'])->name('ajustes');

    // Actualizar ajustes (preferencias del usuario)
    Route::post('/perfil/settings', [PerfilController::class, 'updateSettings'])->name('perfil.settings.update');

    Route::get('/el-perfil', function () {
        return view('home.home.perfil');
    })->name('el.perfil');

    // API Workspace Cliente
    Route::prefix('api/workspace-cliente')->group(function () {
        Route::get('/jobs', [App\Http\Controllers\WorkspaceClienteController::class, 'index']);
        Route::post('/jobs', [App\Http\Controllers\WorkspaceClienteController::class, 'store']);
        Route::put('/jobs/{id}', [App\Http\Controllers\WorkspaceClienteController::class, 'update']);
        Route::delete('/jobs/{id}', [App\Http\Controllers\WorkspaceClienteController::class, 'destroy']);
        Route::get('/jobs/{id}/proposals', [App\Http\Controllers\WorkspaceClienteController::class, 'getProposals']);
        Route::post('/proposals/{id}/accept', [App\Http\Controllers\WorkspaceClienteController::class, 'acceptProposal']);
        Route::post('/proposals/{id}/reject', [App\Http\Controllers\WorkspaceClienteController::class, 'rejectProposal']);
        Route::get('/freelancers/search', [App\Http\Controllers\WorkspaceClienteController::class, 'searchFreelancers']);
        Route::post('/jobs/{id}/complete', [App\Http\Controllers\WorkspaceClienteController::class, 'completeJob']);
        Route::post('/jobs/{id}/rate', [App\Http\Controllers\WorkspaceClienteController::class, 'rateFreelancer']);
        Route::post('/jobs/{id}/approve-completion', [App\Http\Controllers\WorkspaceClienteController::class, 'approveCompletion']);
        Route::post('/jobs/{id}/request-corrections', [App\Http\Controllers\WorkspaceClienteController::class, 'requestCorrections']);
        Route::get('/jobs/history', [App\Http\Controllers\WorkspaceClienteController::class, 'getHistory']);
    });

    // API Workspace Freelancer
    Route::prefix('api/workspace-freelancer')->group(function () {
        Route::get('/jobs/explore', [App\Http\Controllers\WorkspaceFreelancerController::class, 'exploreJobs']);
        Route::post('/jobs/{id}/apply', [App\Http\Controllers\WorkspaceFreelancerController::class, 'applyToJob']);
        Route::get('/proposals', [App\Http\Controllers\WorkspaceFreelancerController::class, 'myProposals']);
        Route::get('/jobs/assigned', [App\Http\Controllers\WorkspaceFreelancerController::class, 'myJobs']);
        Route::get('/jobs/history', [App\Http\Controllers\WorkspaceFreelancerController::class, 'history']);
        Route::delete('/proposals/{id}', [App\Http\Controllers\WorkspaceFreelancerController::class, 'withdrawProposal']);
        Route::post('/jobs/{id}/rate', [App\Http\Controllers\WorkspaceFreelancerController::class, 'rateClient']);
        Route::put('/jobs/{id}/status', [App\Http\Controllers\WorkspaceFreelancerController::class, 'updateJobStatus']);
    });

    // API Notificaciones Workspace
    Route::prefix('api/workspace')->group(function () {
        Route::get('/notifications', [App\Http\Controllers\WorkspaceNotificationController::class, 'index']);
        Route::post('/notifications/{id}/read', [App\Http\Controllers\WorkspaceNotificationController::class, 'markAsRead']);
        Route::post('/notifications/read-all', [App\Http\Controllers\WorkspaceNotificationController::class, 'markAllAsRead']);
    });

});

/*
|--------------------------------------------------------------------------
| Rutas admin (auth + role:adminRole)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function(){
    Route::get('dashboard', function(){ return view('dashboard'); })->name('dashboard');

    Route::resource('usuarios', UserController::class);
    Route::patch('usuarios/{usuario}/toggle', [UserController::class, 'toggleStatus'])->name('usuarios.toggle');

    Route::resource('roles', RoleController::class);
    Route::resource('productos', ProductoController::class);

    Route::post('/pedido/realizar', [PedidoController::class, 'realizar'])->name('pedido.realizar');
    Route::get('/perfil/pedidos', [PedidoController::class, 'index'])->name('perfil.pedidos');
    Route::patch('/pedidos/{id}/estado', [PedidoController::class, 'cambiarEstado'])->name('pedidos.cambiar.estado');


    Route::get('/carrito', [CarritoController::class, 'mostrar'])->name('carrito.mostrar');
    Route::post('/carrito/agregar', [CarritoController::class, 'agregar'])->name('carrito.agregar');
    Route::get('/carrito/sumar', [CarritoController::class, 'sumar'])->name('carrito.sumar');
    Route::get('/carrito/restar', [CarritoController::class, 'restar'])->name('carrito.restar');
    Route::get('/carrito/eliminar/{id}', [CarritoController::class, 'eliminar'])->name('carrito.eliminar');
    Route::get('/carrito/vaciar', [CarritoController::class, 'vaciar'])->name('carrito.vaciar');

    Route::get('/producto/{id}', [WebController::class, 'show'])->name('web.show');
});

/*
|--------------------------------------------------------------------------
| Logout (solo auth)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function(){
    Route::post('logout', function(){
        Auth::logout();
        return redirect('/login');
    })->name('logout');

    Route::get('/perfil', [PerfilController::class, 'edit'])->name('perfil.edit');
    Route::put('/perfil', [PerfilController::class, 'update'])->name('perfil.update');

    // Cambio de contraseña
    Route::post('/perfil/password', [PerfilController::class, 'changePassword'])->name('perfil.password.change');

    // Cerrar sesiones en otros dispositivos (requiere confirmar con contraseña)
    Route::post('/perfil/logout-all', [PerfilController::class, 'logoutAll'])->name('perfil.logout_all');

    // Eliminar cuenta
    Route::delete('/perfil', [PerfilController::class, 'deleteAccount'])->name('perfil.delete');

    Route::get('/403', function(){ return view('errors.403_view'); })->name('403');

});


/*
|--------------------------------------------------------------------------
| Ruta universal /home (redirige según rol)
|--------------------------------------------------------------------------
*/
Route::get('/home', function () {
    $user = Auth::user();

    if (!$user) {
        return redirect()->route('login');
    }

    // Spatie: si es admin
    if ($user->hasRole('admin')) {
        return redirect()->route('dashboard');   // ruta del admin
    }

    // Todo lo que no sea admin (cliente, freelancer, etc.)
    return redirect()->route('inicio');          // ruta de inicio común
})->name('home')->middleware('auth');
