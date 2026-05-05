@extends('layouts.app')

@section('content')
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <h1 class="text-primary">Lista gradova</h1>
        <a href="{{ route('cities.create') }}" class="btn btn-success">Dodaj novi grad</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success mb-3">{{ session('success') }}</div>
    @endif

    <table class="table table-striped table-bordered shadow-sm">
        <thead class="table-primary">
        <tr>
            <th>Grad</th>
            <th>Temperatura</th>
            <th>Akcije</th>
        </tr>
        </thead>
        <tbody>
        @foreach($cities as $city)
            <tr>
                <td>{{ $city->name }}</td>
                <td>
                    {{ optional($city->forecasts->last())->temperature ?? 'N/A' }}°C
                </td>
                <td>
                    <a href="{{ route('cities.edit', $city->id) }}" class="btn btn-sm btn-info">Edit</a>

                    <form action="{{ route('cities.destroy', $city->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Da li ste sigurni da želite da obrišete?')">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
