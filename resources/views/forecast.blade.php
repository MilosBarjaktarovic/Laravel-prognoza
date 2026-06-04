@extends('layouts.app')

@section('content')

    @php
        $forecast = $city->forecasts->last();
    @endphp

    <div class="container mt-5">

        <div class="row justify-content-center">

            <div class="col-md-6">

                <div class="card shadow-lg border-0 rounded-4 text-center p-4">

                    <h1 class="mb-3">
                        {{ $city->name }}
                    </h1>

                    <h2 class="display-4 fw-bold">
                        {{ $forecast->temperature ?? 'N/A' }}°C
                    </h2>

                    <p class="fs-4 text-muted">
                        {{ $forecast->weather_type ?? 'No data' }}
                    </p>

                    {{-- IKONICA --}}
                    @if($forecast)

                        @if(str_contains($forecast->weather_type, 'sun'))

                            ☀️

                        @elseif(str_contains($forecast->weather_type, 'cloud'))

                            ☁️

                        @elseif(str_contains($forecast->weather_type, 'rain'))

                            🌧️

                        @else

                            🌍

                        @endif

                    @endif

                    <div class="mt-4">

                        <a href="/"
                           class="btn btn-primary rounded-pill px-4">

                            ⬅ Nazad

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection
