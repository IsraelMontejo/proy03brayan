@extends('layouts.app')

@section('title', 'Nuevo gasto')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Nuevo gasto</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('expenses.store') }}">
                        @csrf
                        @include('expenses._form')
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection