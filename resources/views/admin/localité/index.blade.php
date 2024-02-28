@extends('app')

@section('title', 'Administration')

@section('content')

    <div class="mt-[64px] pt-4">

        <table-localité
            :localités='@json($localités)'
            create-route="{{ route('admin.localité.create') }}"
            edit-route="{{ route('admin.localité.edit', ['localité' => '__id__']) }}"
            destroy-route="{{ route('admin.localité.destroy', ['localité' => '__id__']) }}"
        >

            <template v-slot:destroy="{ localitéId, confirmDelete }">
                <form :action="`{{ route('admin.localité.destroy', ['localité' => '__id__']) }}`.replace('__id__', localitéId)" method="POST" >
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
        </table-localité>

        {{ $localités->links() }}
    </div>
@endsection
