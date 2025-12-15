@extends('plantilla.app')
@section('contenido')
<div class="app-content">
    <!--begin::Container-->
    <div class="container-fluid">
        <!--begin::Row-->
        <div class="row"> 
            <div class="col-md-12">
                <div class="card mb-4">
                    <div class="card-header">
                        <h3 class="card-title">Perfil del usuario</h3>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        @if (session('mensaje'))
                            <div class="alert alert-success">
                                {{ session('mensaje') }}
                            </div>
                        @endif
                        <form action="{{ route('perfil.update')}}" method="POST" id="formRegistroUsuario" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            
                            {{-- Avatar Preview y Upload --}}
                            <div class="row mb-4">
                                <div class="col-md-12 text-center">
                                    @php
                                        $avatarFolder = config('chatify.user_avatar.folder', 'users-avatar');
                                        $currentAvatar = $registro->avatar 
                                            ? asset('storage/' . $avatarFolder . '/' . $registro->avatar)
                                            : 'https://ui-avatars.com/api/?name=' . urlencode($registro->name) . '&background=ededed&color=363636&size=200';
                                    @endphp
                                    <div class="mb-3">
                                        <img id="avatarPreview" src="{{ $currentAvatar }}" 
                                             alt="Avatar" 
                                             class="rounded-circle" 
                                             style="width: 150px; height: 150px; object-fit: cover; border: 3px solid #007bff;">
                                    </div>
                                    <div>
                                        <label for="avatar" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-camera"></i> Cambiar Avatar
                                        </label>
                                        <input type="file" 
                                               class="d-none @error('avatar') is-invalid @enderror" 
                                               id="avatar" 
                                               name="avatar" 
                                               accept="image/*"
                                               onchange="previewAvatar(event)">
                                        @error('avatar')
                                            <small class="text-danger d-block">{{$message}}</small>
                                        @enderror
                                        <small class="text-muted d-block mt-2">Formatos: JPG, PNG, GIF (máx. 2MB)</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">Nombre</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                     id="name" name="name" value="{{old('name', $registro->name ??'')}}" required>
                                     @error('name')
                                        <small class="text-danger">{{$message}}</small>
                                     @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="text" class="form-control @error('email') is-invalid @enderror"
                                     id="email" name="email" value="{{old('email',  $registro->email ??'')}}" required>
                                     @error('email')
                                        <small class="text-danger">{{$message}}</small>
                                     @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="text" class="form-control @error('password') is-invalid @enderror"
                                     id="password" name="password" value="{{old('password')}}">
                                     @error('password')
                                        <small class="text-danger">{{$message}}</small>
                                     @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="password_confirmation" class="form-label">Confirme el password</label>
                                    <input type="text" class="form-control @error('password_confirmation') is-invalid @enderror"
                                     id="password_confirmation" name="password_confirmation" value="{{old('password_confirmation')}}">
                                     @error('password_confirmation')
                                        <small class="text-danger">{{$message}}</small>
                                     @enderror
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="button" class="btn btn-secondary me-md-2"
                                    onclick="window.location.href='{{route('dashboard')}}'">Cancelar</button>
                                <button type="submit" class="btn btn-primary">Actualizar datos</button>
                            </div>
                        </form>
                    </div>
                    <!-- /.card-body -->
                    <div class="card-footer clearfix">

                    </div>
                </div>
                <!-- /.card -->
            </div>
            <!-- /.col -->
        </div>
        <!--end::Row-->
    </div>
    <!--end::Container-->
</div>

@push('scripts')
<script>
function previewAvatar(event) {
    const file = event.target.files[0];
    if (file) {
        // Validar tamaño (2MB)
        if (file.size > 2 * 1024 * 1024) {
            alert('El archivo es demasiado grande. Máximo 2MB.');
            event.target.value = '';
            return;
        }
        
        // Validar tipo
        if (!file.type.match('image.*')) {
            alert('Por favor selecciona una imagen válida.');
            event.target.value = '';
            return;
        }
        
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('avatarPreview').src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
}
</script>
@endpush

@endsection