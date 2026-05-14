@extends('layouts.app')

@section('content')

    <div class="container">

        <h1 class="mb-4">❤️ Moji gradovi</h1>

        <div class="row">

            @foreach($cities as $city)

                @php
                    $forecast = $city->forecasts->last();
                @endphp

                <div class="col-md-4">

                    <div class="card shadow-sm mb-4 p-3">

                        <h3>{{ $city->name }}</h3>

                        <h5 class="mt-3">

                            @if($forecast)

                                @if($forecast->weather_type == 'sunny')

                                    ☀️ Sunny

                                @elseif($forecast->weather_type == 'cloudy')

                                    ☁️ Cloudy

                                @elseif($forecast->weather_type == 'rainy')

                                    🌧️ Rainy

                                @endif

                            @endif

                        </h5>

                        <h2>

                            {{ $forecast->temperature ?? 'N/A' }}°C

                        </h2>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

@endsection
