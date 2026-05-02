<!DOCTYPE html>
<html>
<head>
    <title>Prognoza</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            font-family: Arial, serif; background: #f4f6f8; padding: 20px; }

        .container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .card {
            width: 250px;
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .city {
            font-weight: bold;
            margin-bottom: 10px;
        }

        ul { list-style: none; padding: 0; }

        li { margin-bottom: 5px; }

        .cold { color: lightblue; }
        .cool { color: blue; }
        .warm { color: green; }
        .hot { color: red; }
    </style>
</head>

<body>

<form method="GET" action="/forecast" style="margin-bottom: 20px;">

    <input type="text" name="search" value="{{$search ?? ''}}" placeholder="Pretraži grad">
    <button>Pretraži</button>
</form>

<h2>Dodaj prognozu</h2>

<form method="POST" action="/forecast">
    @csrf

    <select name="city_id">
        @foreach($cities as $city)
            <option value="{{ $city->id }}">{{ $city->name }}</option>
        @endforeach
    </select>

    <input type="number" name="temperature" placeholder="Temperatura">

    <select name="weather_type">
        <option value="sunny">sunny</option>
        <option value="rain">rain</option>
        <option value="snow">snow</option>
        <option value="cloudy">cloudy</option> <!-- 👈 DODATO -->
    </select>

    <input type="number" name="probability" placeholder="Šansa (%)">
    <input type="date" name="date">

    <button>Snimi</button>
</form>

<hr>

<div class="container">

    @foreach($cities as $city)

        <div class="card">

            <div class="city">{{ $city->name }}</div>

            <ul>
                @foreach($city->forecasts as $forecast)

                    @php
                        $temp = $forecast->temperature;

                        if ($temp < 0) $class = 'cold';
                        elseif ($temp <= 15) $class = 'cool';
                        elseif ($temp <= 25) $class = 'warm';
                        else $class = 'hot';

                        if ($forecast->weather_type == 'sunny') $icon = 'fa-sun';
                        elseif ($forecast->weather_type == 'rain') $icon = 'fa-cloud-rain';
                        elseif ($forecast->weather_type == 'snow') $icon = 'fa-snowflake';
                        else $icon = 'fa-cloud';
                    @endphp

                    <li>
                        {{ $forecast->date }} -
                        <span class="{{ $class }}">{{ $temp }}°C</span>
                        <i class="fa-solid {{ $icon }}"></i>
                    </li>

                @endforeach
            </ul>

        </div>

    @endforeach

</div>

</body>
</html>
