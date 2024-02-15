@extends('app')

@section('title', 'Administration')

@section('content')
    <div class="mt-[64px] pt-4">

        @php
            $tableHeaders = ['Titre', 'Contenu'];
        @endphp


        <table-admin
            title="Les articles"
            description="La liste de touts vos articles avec leur titre, contenu et images."
            add="Ajouter article"
            :th='@json($tableHeaders)'
            edit="Modifier"
            :articles='@json($articles)'
            create-route="{{ route('admin.article.create') }}"
        ></table-admin>

        {{ $articles->links() }}
    </div>
@endsection
