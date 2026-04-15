<x-app-layout>
    <div class="max-w-2xl mx-auto p-4 sm:p-6 lg:p-8">
        <form method="POST" action="{{ route('chirps.update', $chirp) }}">
            @csrf
            @method('patch')
            
            <textarea
                name="message"
                class="block w-full bg-slate-900 border-slate-700 text-slate-100 placeholder-slate-400 focus:border-orange-400 focus:ring focus:ring-orange-300 focus:ring-opacity-40 rounded-md shadow-sm"
            >{{ old('message', $chirp->message) }}</textarea>
            
            <x-input-error :messages="$errors->get('message')" class="mt-2" />
            
            <div class="mt-4 space-x-2">
                <x-primary-button>{{ __('Salvar') }}</x-primary-button>
                <a href="{{ route('chirps.index') }}" class="text-slate-300 hover:text-white">{{ __('Cancelar') }}</a>
            </div>
        </form>
    </div>
</x-app-layout>