@extends('layouts.app')

@section('title', 'Editar cliente')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Editar cliente</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('customers.update', $item) }}">
                        @csrf
                        @method('PUT')
                        @include('customers._form')
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection