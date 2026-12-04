@extends('layouts.app')

@section('title', 'Editar empleado')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Editar empleado</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('employees.update', $item) }}">
                        @csrf
                        @method('PUT')
                        @include('employees._form')
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection