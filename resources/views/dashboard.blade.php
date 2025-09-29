<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="flex flex-col items-center gap-3 bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                    <h3 class="text-sm text-gray-500 dark:text-gray-400">Total Demandes</h3>
                    <p class="text-3xl font-bold text-gray-800 dark:text-white">{{ $demandes->count() }}</p>
                </div>

                <div class="flex flex-col items-center gap-3 bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                    <h3 class="text-sm text-gray-500 dark:text-gray-400">Maisons</h3>
                    <p class="text-3xl font-bold text-gray-800 dark:text-white">
                        {{ $demandes->where('type', 'Maison')->count() }}
                    </p>
                </div>
                <div class="flex flex-col items-center gap-3 bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                    <h3 class="text-sm text-gray-500 dark:text-gray-400">Appartements</h3>
                    <p class="text-3xl font-bold text-gray-800 dark:text-white">
                        {{ $demandes->where('type', 'Appartement')->count() }}
                    </p>
                </div>
            </div>
            
            @if (session('success'))
                <div 
                    x-data="{ show: true }" 
                    x-init="setTimeout(() => show = false, 4000)" 
                    x-show="show"
                    class="bg-green-100 text-center text-green-800 p-3 rounded mb-8 transition-opacity duration-500 ease-in-out"
                >
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div 
                    x-data="{ show: true }" 
                    x-init="setTimeout(() => show = false, 4000)" 
                    x-show="show"
                    class="bg-red-100 text-center text-red-800 p-3 rounded mb-8 transition-opacity duration-500 ease-in-out"
                >
                    {{ session('error') }}
                </div>
            @endif


           <!-- Table of Demandes -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-xl font-semibold mb-4">Liste des demandes reçues</h3>
                        
                        <a href="{{ route('eligibilite.clear') }}">
                            <x-secondary-button>Tout Effacer</x-secondary-button>
                        </a>

                        
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-100">
                                <tr>
                                    <th class="px-4 py-2 text-left">Nom</th>
                                    <th class="px-4 py-2 text-left">Prénom</th>
                                    <th class="px-4 py-2 text-left">Email</th>
                                    <th class="px-4 py-2 text-left">Téléphone</th>
                                    <th class="px-4 py-2 text-left">Type</th>
                                    <th class="px-4 py-2 text-left">Surface</th>
                                    <th class="px-4 py-2 text-left">Chauffage</th>
                                    <th class="px-4 py-2 text-left">Adresse</th>
                                    <th class="px-4 py-2 text-left">Date</th>
                                    <th>Envoyer l’email</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($demandes as $d)
                                    <tr class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="px-4 py-3">{{ $d->nom }}</td>
                                        <td class="px-4 py-3">{{ $d->prenom }}</td>
                                        <td class="px-4 py-3">{{ $d->email }}</td>
                                        <td class="px-4 py-3">{{ $d->telephone }}</td>
                                        <td class="px-4 py-3">{{ $d->type }}</td>
                                        <td class="px-4 py-3">{{ $d->surface }}</td>
                                        <td class="px-4 py-3">{{ $d->chauffage }}</td>
                                        <td class="px-4 py-3">{{ $d->adresse }}</td>
                                        <td class="px-4 py-3">{{ $d->created_at->format('d/m/Y') }}</td>
                                        <td class="px-4 py-3">
                                            @if ($d->email_sent)
                                                <span class="font-semibold text-slate-600">Envoyé</span>
                                            @else
                                            <form method="POST" action="{{ route('send.mail') }}">
                                                @csrf
                                                <input type="hidden" name="id" value="{{ $d->id }}">
                                                <input type="submit" value="Envoyer" 
                                                    class="bg-blue-500 text-white uppercase text-xs font-bold cursor-pointer w-full px-3 py-2 rounded hover:bg-blue-400">
                                            </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="px-4 py-4 text-center text-gray-500 dark:text-gray-400">Aucune demande reçue.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

           
        </div>
    </div>
</x-app-layout>
