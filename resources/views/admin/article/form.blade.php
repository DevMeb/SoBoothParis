@extends('app')

@section('title', $article->exists ? 'Editer un article' : 'Créer un article')

@section('content')

<div class="mx-auto max-w-7xl sm:px-6 lg:px-8 mt-[64px] pt-4">

    @if($errors->any())
        <error-alert 
            :errors='@json($errors->all())' class="mb-4"
        ></error-alert>
    @endif

    <h2 class="text-base font-semibold leading-7 text-gray-900">@yield('title')</h2>
    
    <form action="{{ route($article->exists ? 'admin.article.update' : 'admin.article.store' , $article) }}" method="post">
        @csrf
        @method($article->exists ? 'put' : 'post')

        <form-article
            :title='@json($article->title)'
            :content='@json($article->content)'
        ></form-article>

    </form>
</div>
@endsection
