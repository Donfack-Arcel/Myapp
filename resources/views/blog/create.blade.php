@extends("base")

@section('title', 'Create')

@section('content')

<div class="max-w lg mx-auto mt-10">
    @if ($errors->any())
    <div class="bg red-500">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{$error}}</li>
            @endforeach
        </ul>
    </div>

    @endif
    <form action="{{route('article.store')}}" class="p-8" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-6">
            <label for="title" class="mb-2 text-gray-700 block text-sm font-medium" >Titre de l'article </label>
            <input type="text" id="title" name="title" value="{{old('title')}}" class="w-full px-3 py-2 border border-gray-300
            rounded-md shadow-md" >
            @error('title')
                <div class="text-red">{{$message}}</div>
            @enderror
        </div>
        <div class="mb-6">
            <label for="description" class="mb-2 text-gray-700 block text-sm font-medium" >Description de l'article </label>
            <textarea  id="description" name="description" value="{{old('description')}}" class="w-full px-3 py-2 border border-gray-300
            rounded-md shadow-md" ></textarea>
            @error('description')
                <div class="text-red">{{$message}}</div>
            @enderror
        </div>
        <div class="mb-6">
            <label for="category" class="mb-2 text-gray-700 block text-sm font-medium" >categorie de l'article </label>
            <input type="text" id="category" name="category" value="{{old('category')}}" class="w-full px-3 py-2 border border-gray-300
            rounded-md shadow-md" >
            @error('category')
                <div class="text-red">{{$message}}</div>
            @enderror
        </div>
        <div class="mb-6">
            <label for="image" class="mb-2 text-gray-700 block text-sm font-medium" >image </label>
            <input type="file" id="image" name="image"  class="w-full px-3 py-2 " >
            @error('image')
                <div class="text-red">{{$message}}</div>
            @enderror
        </div>
        <div class="mb-6">
            <button type="submit" class="w-full py-2 px-4 bg-gray-500 hover:bg-gray-800 text-white rounded-md">
                Creer un article
            </button>
        </div>
    </form>
</div>

@endsection
