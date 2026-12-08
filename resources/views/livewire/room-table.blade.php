
<div class="space-y-4">

    <div class="flex items-center justify-between">
        <h2 class="text-xl font-semibold">
            {{-- Liste des chambres --}}
        </h2>

        @can('rooms.create')
        <flux:modal.trigger name="room-edition-form">
            <flux:button>
                {{ __('Ajouter une chambre') }}
            </flux:button>
        </flux:modal.trigger>
        @endcan
    </div>

    @if (session()->has('success'))
        <div class="rounded-lg bg-green-100 p-3 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    <flux:modal name="room-edition-form" wire:model="showForm" focusable class="max-w-lg">
        <form wire:submit="save"
            {{-- class="space-y-4 rounded-xl border border-neutral-200 p-6 dark:border-neutral-700" --}}
            class="space-y-4 rounded-xl p-6"
        >

            <h2 class="text-xl font-semibold">
                {{ $roomId !== null
                    ? 'Modifier la chambre : ' . $libelle
                    : 'Créer une chambre' }}
            </h2>

            <div>
                <label for="numero">Numéro</label>
                <input id="numero" type="number" wire:model="numero"
                    class="w-full rounded border border-neutral-300 bg-white p-2 dark:border-neutral-700 dark:bg-neutral-900">
                @error('numero') <p class="text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="numero">Lit</label>
                <input id="numeroLit" type="string" wire:model="numeroLit"
                    class="w-full rounded border border-neutral-300 bg-white p-2 dark:border-neutral-700 dark:bg-neutral-900">
                @error('numeroLit') <p class="text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="libelle">Nom</label>
                <input id="libelle" type="text" wire:model="libelle"
                    class="w-full rounded border border-neutral-300 bg-white p-2 dark:border-neutral-700 dark:bg-neutral-900">
                @error('libelle') <p class="text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="idService" class="mb-1 block">Service</label>
                <select
                    id="idService"
                    wire:model="idService"
                    class="w-full rounded border border-neutral-300 bg-white p-2 dark:border-neutral-700 dark:bg-neutral-900"
                >
                    <option value="">Sélectionner un service</option>
                    @foreach ($services as $service)
                        <option value="{{ $service->idService }}">
                            {{ $service->nom }}
                        </option>
                    @endforeach
                </select>
                @error('idService')
                    <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3">
                <button type="submit"
                        class="rounded bg-blue-600 px-4 py-2 text-white">
                    Enregistrer
                </button>

                <button type="button" wire:click="closeForm"
                        class="rounded bg-neutral-200 px-4 py-2 text-neutral-800">
                    Annuler
                </button>
            </div>
        </form>
    </flux:modal>

    <div class="overflow-x-auto rounded-xl border border-neutral-200 dark:border-neutral-700">
        <table class="w-full text-sm text-left">
            <thead class="bg-neutral-100 dark:bg-neutral-800">
                <tr>
                    {{-- <th class="px-4 py-3">ID</th> --}}
                    <th class="px-4 py-3">Numéro</th>
                    <th class="px-4 py-3">Lit</th>
                    <th class="px-4 py-3">Nom</th>
                    <th class="px-4 py-3">Service</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>

            <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">

                @forelse ($chambres as $chambre)
                    <tr wire:key="chambre-{{ $chambre->idChambre }}">
                        {{-- <td class="px-4 py-3">
                            {{ $chambre->idChambre }}
                        </td> --}}

                        <td class="px-4 py-3">
                            {{ $chambre->numero }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $chambre->numeroLit }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $chambre->libelle }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $services->firstWhere('idService', $chambre->idService)?->nom ?? '' }}
                        </td>

                        <td class="px-4 py-3 text-end">
                            @can('rooms.update')
                            <flux:modal.trigger name="room-edition-form">
                                <button
                                    type="button"
                                    wire:click="edit({{ $chambre->idChambre }})"
                                    class="text-cyan-600 hover:underline"
                                >
                                    Modifier la chambre
                                </button>
                            </flux:modal.trigger>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center">
                            Aucune chambre enregistrée.
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>

    <div>
        {{ $chambres->links() }}
    </div>

</div>
