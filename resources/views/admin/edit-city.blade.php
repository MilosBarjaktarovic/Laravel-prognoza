@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-center" style="min-height: 70vh;">
        <div class="card shadow p-4 w-100" style="max-width: 500px;">
            <h2 class="card-title text-center mb-4">Izmeni grad</h2>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('cities.update', $city->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="city" class="form-label">Grad</label>
                    <input type="text" name="city" class="form-control" id="city" value="{{ $city->city }}" required>
                </div>

                <div class="mb-3">
                    <label for="temperature" class="form-label">Temperatura (°C)</label>
                    <input type="number" name="temperature" class="form-control" id="temperature" value="{{ $city->temperature }}" required>
                </div>

                <button type="submit" class="btn btn-success w-100">Sačuvaj</button>
            </form>
        </div>
    </div>
@endsection
