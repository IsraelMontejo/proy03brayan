@extends('layouts.app')

@section('title', 'Mi perfil')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Mi perfil</div>
                <div class="card-body">
                    @if ($user->photo)
                        <img src="{{ asset('storage/'.$user->photo) }}" class="rounded-circle mb-3" width="96" height="96">
                    @endif
                    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        @include('partials.field', ['name' => 'name', 'label' => 'Nombre', 'type' => 'text', 'value' => $user->name])
                        @include('partials.field', ['name' => 'email', 'label' => 'Correo', 'type' => 'email', 'value' => $user->email])
                        <div class="mb-3">
                            <label class="form-label" for="photo">Foto</label>
                            <input id="photo" name="photo" type="file" accept="image/*" class="form-control @error('photo') is-invalid @enderror">
                            @error('photo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button class="btn btn-primary">Guardar cambios</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection