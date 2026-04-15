<x-app-layout>
    <div class="max-w-2xl mx-auto p-4 sm:p-6 lg:p-8">
        <form method="POST" action="{{ route('chirps.store') }}">
            @csrf
            <textarea
                name="message"
                placeholder="{{ __('O que você está pensando?') }}"
                class="block w-full bg-slate-900 border-slate-700 text-slate-100 placeholder-slate-400 focus:border-orange-400 focus:ring focus:ring-orange-300 focus:ring-opacity-40 rounded-md shadow-sm"
            >{{ old('message') }}</textarea>
            <x-input-error :messages="$errors->get('message')" class="mt-2" />
            <x-primary-button class="mt-4">{{ __('Publicar') }}</x-primary-button>
        </form>

        <div class="mt-6 bg-slate-900 border border-slate-800 shadow-sm rounded-lg divide-y divide-slate-800">
            @foreach ($chirps as $chirp)
                <div class="p-6 flex space-x-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-slate-500 -scale-x-100" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                    <div class="flex-1">
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-slate-100">{{ $chirp->user->name }}</span>
                                <small class="ml-2 text-sm text-slate-400">{{ $chirp->created_at->format('d/m/Y H:i') }}</small>
                            </div>
                            @if ($chirp->user->is(auth()->user()))
    <x-dropdown>
        <x-slot name="trigger">
            <button>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-400" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z" />
                </svg>
            </button>
        </x-slot>

        <x-slot name="content">
            <x-dropdown-link :href="route('chirps.edit', $chirp)">
                {{ __('Editar') }}
            </x-dropdown-link>
            
            <form method="POST" action="{{ route('chirps.destroy', $chirp) }}">
                @csrf
                @method('delete')
                <x-dropdown-link :href="route('chirps.destroy', $chirp)" onclick="event.preventDefault(); this.closest('form').submit();">
                    {{ __('Excluir') }}
                </x-dropdown-link>
            </form>
        </x-slot>
    </x-dropdown>
@endif

                        </div>
                        <p class="mt-4 text-lg text-slate-200">{{ $chirp->message }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>