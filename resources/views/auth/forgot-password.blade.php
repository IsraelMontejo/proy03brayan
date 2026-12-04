@extends('layouts.app')

@section('title', 'Recuperar contraseña')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Recuperar contraseña</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf
                        @include('partials.field', ['name' => 'email', 'label' => 'Correo', 'type' => 'email'])
                        <button class="btn btn-primary w-100">Enviar enlace</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection