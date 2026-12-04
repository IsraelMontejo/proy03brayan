@extends('layouts.app')

@section('title', 'Nuevo proveedor')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Nuevo proveedor</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('suppliers.store') }}">
                        @csrf
                        @include('suppliers._form')
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection