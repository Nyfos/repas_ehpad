
<div class="space-y-4">

    <div class="flex items-center justify-between">
        <h2 class="text-xl font-semibold">
            {{-- Liste des services --}}
        </h2>

        <flux:modal.trigger name="service-edition-form">
            <flux:button>
                {{ __('Ajouter un service') }}
            </flux:button>
        </flux:modal.trigger>
    </div>

    @if (session()->has('success'))
        <div class="rounded-lg bg-green-100 p-3 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    <flux:modal name="service-edition-form" wire:model="showForm" focusable class="max-w-lg">
        <form wire:submit="save"
            {{-- class="space-y-4 rounded-xl border border-neutral-200 p-6 dark:border-neutral-700" --}}
            class="space-y-4 rounded-xl p-6"
        >

            <h2 class="text-xl font-semibold">
                {{ $serviceId !== null
                    ? 'Renommer le service : ' . $nom
                    : 'Créer un service' }}
            </h2>

            <div>
                <label for="nom">Nom</label>
                <input id="nom" type="text" wire:model="nom"
                    class="w-full rounded border border-neutral-300 bg-white p-2 dark:border-neutral-700 dark:bg-neutral-900">
                @error('nom') <p class="text-red-600">{{ $message }}</p> @enderror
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
                    <th class="px-4 py-3">Nom</th>
                    <th class="px-4 py-3">Membres</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>

            <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">

                @forelse ($services as $service)
                    <tr wire:key="service-{{ $service->idService }}">
                        {{-- <td class="px-4 py-3">
                            {{ $service->idService }}
                        </td> --}}

                        <td class="px-4 py-3">
                            {{ $service->nom }}
                        </td>

                        <td class="px-4 py-3">
                            <a href="{{ route('staff') }}?service={{ $service->idService }}"
                                class="text-cyan-600 hover:underline">
                                @if (count($service->personnel) > 1)
                                {{ count($service->personnel) }} membres
                                @else
                                {{ count($service->personnel) }} membre
                                @endif
                            </a>
                        </td>

                        <td class="px-4 py-3 text-end">
                            <flux:modal.trigger name="service-edition-form">
                                <button
                                    type="button"
                                    wire:click="edit({{ $service->idService }})"
                                    class="text-cyan-600 hover:underline"
                                >
                                    Renommer le service
                                </button>
                            </flux:modal.trigger>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-6 text-center">
                            Aucun service enregistré.
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>

    <div>
        {{ $services->links() }}
    </div>

</div>
