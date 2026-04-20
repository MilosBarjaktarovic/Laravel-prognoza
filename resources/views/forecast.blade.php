<!DOCTYPE html>
<html>
<head>
    <title>Prognoza</title>
</head>
<body>

<h2>Dodaj prognozu</h2>

<form method="POST" action="/forecast">
    @csrf

    <!-- GRAD -->
    <select name="city_id">
        @foreach($cities as $city)
            <option value="{{ $city->id }}">{{ $city->name }}</option>
        @endforeach
    </select>

    <!-- TEMPERATURA -->
    <input type="number" name="temperature" placeholder="Unesite temperaturu">

    <!-- WEATHER TYPE -->
    <select name="weather_type">
        <option value="sunny">sunny</option>
        <option value="rain">rain</option>
        <option value="snow">snow</option>
    </select>

    <!-- PROBABILITY -->
    <input type="number" name="probability" placeholder="Unesite sansu za padavine">

    <!-- DATE -->
    <input type="date" name="date">

    <button type="submit">Snimi</button>
</form>

<hr>

<h2>Prognoza</h2>

@foreach($cities as $city)

    <h3>{{ $city->name }}</h3>

    <ul>
        @foreach($city->forecasts as $forecast)
            <li>
                {{ $forecast->date }} - {{ $forecast->temperature }}°C
            </li>
        @endforeach
    </ul>

@endforeach

</body>
</html>
