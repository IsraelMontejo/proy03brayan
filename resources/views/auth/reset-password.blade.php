@extends('layouts.app')

@section('title', 'Nueva contraseña')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Nueva contraseña</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">
                        @include('partials.field', ['name' => 'email', 'label' => 'Correo', 'type' => 'email', 'value' => $email])
                        @include('partials.field', ['name' => 'password', 'label' => 'Nueva contraseña', 'type' => 'password'])
                        @include('partials.field', ['name' => 'password_confirmation', 'label' => 'Confirmar contraseña', 'type' => 'password'])
                        <button class="btn btn-primary w-100">Guardar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection