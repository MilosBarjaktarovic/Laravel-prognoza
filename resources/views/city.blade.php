
<h2>{{ $city->name }}</h2>

@foreach($city->forecasts as $forecast)
    <p>{{ $forecast->date }} - {{ $forecast->temperature }}°C</p>
@endforeach

<a href="/forecast">Back</a>
