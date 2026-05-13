@extends("base")

@section('title', 'Register')
@section('content')

<div class="max-w-lg mx-auto  p-6 bg-white rounded-md shadow-md mt-6">
    @if (session('sucess'))
        <div class="bg-green-100 text-green-500 border-green-500 px-4 py-3 rounded relative">
            <p class="font-bold">Inscription reussi</p>
            <p class="text-sm">{{session('sucess')}}</p>
        </div>
    @endif

    <form action="{{route('registration.register')}}" class="mt-4"  method="POST">
        @csrf
        <div class="mb-4">
            <lable class="block text-sm font-meduim text-gray-700" for="name">Nom :</lable>
            <input type="text" id="name" name="name" class="m-1 p-3 block border-gray-300 w-full border rounded-md shadow-md">
        </div>
        @error('name')
            <p class="bg-red-100 text-red-500 p-3 font-blod">{{$message}}</p>
        @enderror

        <div class="mb-4">
            <lable class="block text-sm font-meduim text-gray-700" for="email">E-mail :</lable>
            <input type="email" id="email" name="email" class="m-1 p-3 block border-gray-300 w-full border rounded-md shadow-md">
        </div>
        @error('email')
            <p class="bg-red-100 text-red-500 p-3 font-blod">{{$message}}</p>
        @enderror

        <div class="mb-4">
            <lable class="block text-sm font-meduim text-gray-700" for="password">Password :</lable>
            <input type="password" id="password" name="password" class="m-1 p-3 block border-gray-300 w-full border rounded-md shadow-md">
        </div>
        @error('password')
            <p class="bg-red-100 text-red-500 p-3 font-blod">{{$message}}</p>
        @enderror
        <div class="mb-4">
            <lable class="block text-sm font-meduim text-gray-700" for="password_confirme">Confirme Password :</lable>
            <input  type="password" id="password_confirmation" name="password_confirmation" class="m-1 p-3 block border-gray-300 w-full border rounded-md shadow-md">
        </div>

        <button type="submit" class="w-full py-2 px-4 bg-gray-500 hover:bg-gray-900 text-white rounded-md"> S' Inscrire</button>

        <p class="my-2 text-sm">Vous avez deja un compte? <a href="{{route('login')}}" class="text-blue-800 hover:text-red-400">Se connecter</a></p>
    </form>
</div>

@endsection
