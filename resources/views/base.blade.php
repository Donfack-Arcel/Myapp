<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="{{asset('asset/fontawersome/css/all.min.css')}}">
        <title>{{ config('app.name', 'Laravel') }} @yield('title')</title>
        <script src="{{ asset('tailwind.js') }}" ></script>

    </head>
    <body>
        <nav class="bg-gray-800 p-4 flex justify-between space-x-4">
            <div class="flex justify-between space-x-4">
                <ul class="flex item-center gap-2">
                    <li><a href="{{route('home')}}" class="text-gray-300 hover:text-white">Accueille</a></li>
                    <li><a href="#" class="text-gray-300 hover:text-white">Blog</a></li>
                </ul>
            </div>

            <a href="{{route('login')}}" ><i class="fa-regular fa-circle-user text-white text-xl"></i></a>
        </nav>

        <div>
            @yield('content')
        </div>
    </body>
</html>
