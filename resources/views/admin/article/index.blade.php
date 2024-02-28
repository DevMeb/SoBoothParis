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
            edit-route="{{ route('admin.article.edit', ['article' => '__id__']) }}"
            destroy-route="{{ route('admin.article.destroy', ['article' => '__id__']) }}"
        >

            <template v-slot:destroy="{ articleId, confirmDelete }">
                <form :action="`{{ route('admin.article.destroy', ['article' => '__id__']) }}`.replace('__id__', articleId)" method="POST" >
                    @csrf
                    @method('delete')
                    <button @click="confirmDelete($event)" type="button" class="text-red-600 hover:text-red-900">Supprimer</button>
                </form>
            </template>

            @if (session('success'))
            <template v-slot:alert>
                <success-alert>
                    <template v-slot:message>{{ session('success') }}</template>
                </success-alert>
            </template>
            @endif
        </table-admin>

        {{ $articles->links() }}
    </div>
@endsection
