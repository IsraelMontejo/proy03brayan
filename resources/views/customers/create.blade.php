@extends('layouts.app')

@section('title', 'Nuevo cliente')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Nuevo cliente</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('customers.store') }}">
                        @csrf
                        @include('customers._form')
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection