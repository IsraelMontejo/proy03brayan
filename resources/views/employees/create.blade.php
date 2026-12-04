@extends('layouts.app')

@section('title', 'Nuevo empleado')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Nuevo empleado</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('employees.store') }}">
                        @csrf
                        @include('employees._form')
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection