@extends('layouts.app')

@section('content')

    <div class="mb-4 d-flex justify-content-between align-items-center">

        <h1 class="text-primary">Lista gradova</h1>

        <a href="{{ route('cities.create') }}" class="btn btn-success">
            Dodaj novi grad
        </a>

    </div>

    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif

    @if(session('error'))

        <div class="alert alert-danger">
            {{ session('error') }}
        </div>

    @endif

    <table class="table table-striped table-bordered shadow-sm">

        <thead class="table-primary">

        <tr>
            <th>❤️</th>
            <th>Grad</th>
            <th>Vreme</th>
            <th>Temperatura</th>
            <th>Akcije</th>
        </tr>

        </thead>

        <tbody>

        @foreach($cities as $city)

            @php
                $forecast = $city->forecasts->last();
            @endphp

            <tr>

                <td>

                    @auth

                        <form action="{{ route('cities.follow', $city->id) }}"
                              method="POST">

                            @csrf

                            <button type="submit"
                                    style="border:none;background:none;font-size:24px;">

                                @if(auth()->user()->cities->contains($city->id))

                                    <i class="fas fa-heart text-danger"></i>

                                @else

                                    <i class="far fa-heart"></i>

                                @endif

                            </button>

                        </form>

                    @else

                        <a href="{{ route('login') }}"
                           onclick="alert('Morate biti ulogovani!')">

                            <i class="far fa-heart"
                               style="font-size:24px;color:black;"></i>

                        </a>

                    @endauth

                </td>

                <td>{{ $city->name }}</td>

                <td>

                    @if($forecast)

                        @if($forecast->weather_type == 'sunny')

                            ☀️ Sunny

                        @elseif($forecast->weather_type == 'cloudy')

                            ☁️ Cloudy

                        @elseif($forecast->weather_type == 'rainy')

                            🌧️ Rainy

                        @else

                            🌍 Unknown

                        @endif

                    @endif

                </td>

                <td>

                    {{ $forecast->temperature ?? 'N/A' }}°C

                </td>

                <td>

                    <a href="{{ route('cities.edit', $city->id) }}"
                       class="btn btn-sm btn-info">

                        Edit

                    </a>

                    <form action="{{ route('cities.destroy', $city->id) }}"
                          method="POST"
                          style="display:inline-block;">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="btn btn-sm btn-danger">

                            Delete

                        </button>

                    </form>

                </td>

            </tr>

        @endforeach

        </tbody>

    </table>

@endsection
