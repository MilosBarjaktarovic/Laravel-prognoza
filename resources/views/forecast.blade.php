@extends('layouts.app')

@section('content')

    <div class="container mt-5">

        <div class="row justify-content-center">

            <div class="col-md-6">

                <div class="card shadow-lg border-0 rounded-4 text-center p-4">

                    <h1 class="mb-3">
                        {{ $weather['location']['name'] }}
                    </h1>

                    <h2 class="display-4 fw-bold">
                        {{ $weather['current']['temp_c'] }}°C
                    </h2>

                    <p class="fs-4 text-muted">

                        {{ $weather['current']['condition']['text'] }}

                    </p>

                    <img
                        src="https:{{ $weather['current']['condition']['icon'] }}"
                        alt="Weather icon"
                        style="width:100px;height:100px;margin:auto;"
                    >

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
