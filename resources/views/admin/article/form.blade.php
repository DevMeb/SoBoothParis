@extends('app')

@section('title', $article->exists ? 'Editer un article' : 'Créer un article')

@section('content')

<div class="mx-auto max-w-7xl sm:px-6 lg:px-8 mt-[64px] pt-4">
    <h2 class="text-base font-semibold leading-7 text-gray-900">@yield('title')</h2>
    
    <form action="{{ route($article->exists ? 'admin.article.update' : 'admin.article.store' , $article) }}" method="post">
        @csrf
        @method($article->exists ? 'put' : 'post')
        
        @if($errors->any())
            <error-alert 
                :errors='@json($errors->all())'
            ></error-alert>
        @endif

        
        <form-article>
            <h1>TEST</h1>
        </form-article>

    </form>
</div>
@endsection
