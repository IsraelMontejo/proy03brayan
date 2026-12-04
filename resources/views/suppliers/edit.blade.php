@extends('layouts.app')

@section('title', 'Editar proveedor')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Editar proveedor</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('suppliers.update', $item) }}">
                        @csrf
                        @method('PUT')
                        @include('suppliers._form')
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection