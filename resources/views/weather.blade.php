
@extends('layouts.app')

@section('title', 'Главная')

@section('content')

    <div class="weather-page text-center mt-5">

        <h1 class="page-title mb-4">Проверка погоды</h1>


        <form id="cityForm" class="weather-form">
            <input type="text" id="cityInput" placeholder="Введите город" required>
            <button type="submit">Показать погоду</button>
        </form>

        <div id="weatherCard" style="display:none;">
            <h2 id="weatherCity"></h2>
            <p>Температура: <span id="weatherTemp"></span></p>
            <p>Ощущается как: <span id="weatherFeels"></span></p>
            <p>Погода: <span id="weatherDesc"></span></p>
            <p>Ветер: <span id="weatherWind"></span></p>
        </div>




    </div>

    <!-- jQuery для AJAX -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $('#cityForm').on('submit', function(e) {
            e.preventDefault();

            let city = $('#cityInput').val().trim();
            if(city === '') { alert('Введите город'); return; }

            $.ajax({
                url: '/api/weather',
                type: 'GET',
                data: { city: city },
                success: function(data) {
                    if(!data.main || !data.weather || !data.wind || !data.name){
                        alert('Неверный формат данных от API');
                        return;
                    }

                    $('#weatherCity').text(data.name);
                    $('#weatherTemp').text(Math.round(data.main.temp) + '°C');
                    $('#weatherFeels').text(Math.round(data.main.feels_like) + '°C');
                    $('#weatherDesc').text(
                        data.weather[0].description.charAt(0).toUpperCase() +
                        data.weather[0].description.slice(1)
                    );
                    $('#weatherWind').text(data.wind.speed + ' м/с');

                    // Иконка погоды
                    let iconCode = data.weather[0].icon;
                    let iconUrl = `http://openweathermap.org/img/wn/${iconCode}@2x.png`;
                    $('#weatherIcon').html(`<img src="${iconUrl}" alt="icon">`);

                    $('#weatherCard').fadeIn();
                },
                error: function() {
                    alert('Ошибка при получении данных о погоде');
                }
            });
        });
    </script>

@endsection
