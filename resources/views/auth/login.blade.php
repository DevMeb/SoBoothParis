@extends('app')

@section('title', 'Se connecter')

@section('content')
    <div class="mt-[64px] pt-4">

        <login>

          @if (session('success'))
            <template v-slot:alert>
                <success-alert>
                    <template v-slot:message>{{ session('success') }}</template>
                </success-alert>
            </template>
            @endif
            
            <template v-slot:errors>
                @if($errors->any())
                <error-alert 
                    :errors='@json($errors->all())' class="mb-4"
                ></error-alert>
                @endif
            </template>

            <template v-slot:login>
                <form class="space-y-6" action="{{ route('login') }}" method="POST">
                    @csrf
                    <div>
                      <label for="email" class="block text-sm font-medium leading-6 text-gray-900">Email</label>
                      <div class="mt-2">
                        <input id="email" name="email" type="text" autocomplete="email" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                      </div>
                    </div>
            
                    <div>
                      <div class="flex items-center justify-between">
                        <label for="password" class="block text-sm font-medium leading-6 text-gray-900">Mot de passe</label>
                      </div>
                      <div class="mt-2">
                        <input id="password" name="password" type="password" autocomplete="current-password" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                      </div>
                    </div>
            
                    <div>
                      <button type="submit" class="flex w-full justify-center rounded-md bg-color-button px-3 py-1.5 text-sm font-semibold leading-6 text-white shadow-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Se connecter</button>
                    </div>
                  </form>
            </template>
        </login>
    </div>
    
@endsection
