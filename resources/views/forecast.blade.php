<h2>Gradovi</h2>

@foreach($cities as $city)

    <h3>
        <a href="/forecast/{{ $city->id }}">
            {{ $city->name }}
        </a>
    </h3>

    <ul>
        @foreach($city->forecasts as $forecast)

            @php
                $temp = $forecast->temperature;

                if ($temp < 0) $class = 'cold';
                elseif ($temp <= 15) $class = 'cool';
                elseif ($temp <= 25) $class = 'warm';
                else $class = 'hot';
            @endphp

            <li>
                {{ $forecast->date }} -
                <span class="{{ $class }}">{{ $temp }}°C</span>
            </li>

        @endforeach
    </ul>

@endforeach
