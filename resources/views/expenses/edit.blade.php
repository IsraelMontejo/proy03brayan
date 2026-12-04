@extends('layouts.app')

@section('title', 'Editar gasto')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Editar gasto</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('expenses.update', $item) }}">
                        @csrf
                        @method('PUT')
                        @include('expenses._form')
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection