@extends('layouts.app')

@section('content')

    <div class="container">

        <h1>Weather Search</h1>

        <form action="/forecast" method="GET">

            <input type="text"
                   name="city"
                   class="form-control mb-3"
                   placeholder="Unesi grad">

            <button class="btn btn-primary">
                Search
            </button>

        </form>

    </div>

@endsection
