@extends('layouts.app')

@section('title', 'Iniciar sesión')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Iniciar sesión</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        @include('partials.field', ['name' => 'email', 'label' => 'Correo', 'type' => 'email'])
                        @include('partials.field', ['name' => 'password', 'label' => 'Contraseña', 'type' => 'password'])
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label" for="remember">Recordarme</label>
                        </div>
                        <button class="btn btn-primary w-100">Entrar</button>
                    </form>
                    <div class="mt-3 small">
                        <a href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a> ·
                        <a href="{{ route('register') }}">Crear cuenta</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection