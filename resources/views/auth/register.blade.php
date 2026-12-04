@extends('layouts.app')

@section('title', 'Crear cuenta')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Crear cuenta</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        @include('partials.field', ['name' => 'name', 'label' => 'Nombre', 'type' => 'text'])
                        @include('partials.field', ['name' => 'email', 'label' => 'Correo', 'type' => 'email'])
                        @include('partials.field', ['name' => 'password', 'label' => 'Contraseña', 'type' => 'password'])
                        @include('partials.field', ['name' => 'password_confirmation', 'label' => 'Confirmar contraseña', 'type' => 'password'])
                        <button class="btn btn-primary w-100">Registrarme</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection