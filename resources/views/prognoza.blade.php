@extends('layouts.app')

@section('content')
    <div class="container my-5">
        <h1 class="text-center text-primary mb-4">Vremenska prognoza gradova</h1>

        <table class="table table-striped table-bordered shadow-sm">
            <thead class="table-info">
            <tr>
                <th>Grad</th>
                <th>Temperatura (°C)</th>
                <th>Datum</th>
            </tr>
            </thead>
            <tbody>
            @foreach($cities as $city)
                <tr>
                    <td>{{ $city->city }}</td>
                    <td>{{ $city->temperature }}°C</td>
                    <td>{{ \Carbon\Carbon::parse($city->date)->format('d.m.Y') }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
