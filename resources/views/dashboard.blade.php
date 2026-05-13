@extends("base")

@section('title', 'Dashboard')
@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold uppercase">Page dashboard</h1>
    <div class="flex items-center justify-between my-4">
        <a href="{{route('create')}}" class="py-2 px-4 bg-green-400 hover:bg-green-700 rounded-md">
            Créer un article
        </a>
        <form action="{{route('logout')}}" method="post">
            @csrf
            <button class="py-2 text-white rounded-md hover:bg-red-700 bg-red-400 px-4">Déconnexion</button>
        </form>
    </div>

    @if(session('success'))
        <div class="bg-green-500 text-white p-4 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-500 text-white p-4 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    {{-- Vérifier s'il y a des articles --}}
    @if($article->isEmpty())
        <p class="text-gray-500 text-center py-8">Vous n'avez pas encore d'articles. <a href="{{route('create')}}" class="text-blue-500">Créez votre premier article</a></p>
    @else
        <ul class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($article as $item)
                <li class="border rounded-lg p-4 shadow-md">
                    @if($item->image)
                        <img src="{{asset($item->image)}}" alt="{{$item->title}}" class="w-full object-cover h-48 mb-4 rounded">
                    @endif
                    <h2 class="text-lg font-bold">{{$item->title}}</h2>
                    <p class="text-sm text-gray-600 mt-2">{{ Str::limit($item->description, 100) }}</p>
                    <div class="flex items-center gap-2 mt-4">
                        <a href="#" class="text-white bg-yellow-500 hover:bg-yellow-700 px-4 py-1 rounded-md">
                            Modifier
                        </a>
                        <form action="" method="post" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-white bg-red-500 hover:bg-red-700 px-4 py-1 rounded-md">
                                Supprimer
                            </button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
</div>
@endsection
