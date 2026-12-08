
<div class="space-y-4">

    <div class="flex items-center justify-between">
        <h2 class="text-xl font-semibold">
            {{-- Liste des contraintes --}}
        </h2>

        @can('dietary-constraints.create')
        <flux:modal.trigger name="dietary-constraint-edition-form">
            <flux:button>
                {{ __('Ajouter une contrainte') }}
            </flux:button>
        </flux:modal.trigger>
        @endcan
    </div>

    @if (session()->has('success'))
        <div class="rounded-lg bg-green-100 p-3 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    <flux:modal name="dietary-constraint-edition-form" wire:model="showForm" focusable class="max-w-lg">
        <form wire:submit="save"
            {{-- class="space-y-4 rounded-xl border border-neutral-200 p-6 dark:border-neutral-700" --}}
            class="space-y-4 rounded-xl p-6"
        >

            <h2 class="text-xl font-semibold">
                {{ $dietaryConstraintId !== null
                    ? 'Modifier la contrainte : ' . $libelle
                    : 'Créer une contrainte' }}
            </h2>

            <div>
                <label for="libelle">Libellé</label>
                <input id="libelle" type="text" wire:model="libelle"
                    class="w-full rounded border border-neutral-300 bg-white p-2 dark:border-neutral-700 dark:bg-neutral-900">
                @error('libelle') <p class="text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="couleur">Couleur</label>
                <input id="couleur" type="color" wire:model="couleur"
                    class="h-14 w-full rounded border border-neutral-300 bg-white p-2 dark:border-neutral-700 dark:bg-neutral-900">
                @error('couleur') <p class="text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <div class="flex flex-row">
                    <div>
                        <input id="afficherSeparement" type="checkbox" wire:model="afficherSeparement"
                            class="w-full rounded border border-neutral-300 bg-white p-2 dark:border-neutral-700 dark:bg-neutral-900">
                    </div>
                    <label class="ms-3" for="afficherSeparement">Afficher séparément ?</label>
                </div>
                @error('afficherSeparement') <p class="text-red-600">{{ $message }}</p> @enderror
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
                    <th class="px-4 py-3">Libellé</th>
                    <th class="px-4 py-3">Afficher séparément ?</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">

                @forelse ($contraintes as $contrainte)
                    <tr wire:key="contrainte-{{ $contrainte->idContrainte }}">
                        {{-- <td class="px-4 py-3">
                            {{ $contrainte->idContrainte }}
                        </td> --}}

                        <td class="px-4 py-3">
                            <span style="background-color: {{ $contrainte->couleur }}; color: {{ contrastColor($contrainte->couleur) }};"
                                class="me-3 p-0 rounded">
                                &nbsp;
                            </span>
                            {{ $contrainte->libelle }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $contrainte->afficherSeparement ? "Oui" : "Non" }}
                        </td>

                        <td class="px-4 py-3">
                            @can('dietary-constraints.update')
                            <flux:modal.trigger name="dietary-constraint-edition-form">
                                <button
                                    type="button"
                                    wire:click="edit({{ $contrainte->idContrainte }})"
                                    class="text-cyan-600 hover:underline"
                                >
                                    Modifier la contrainte
                                </button>
                            </flux:modal.trigger>
                            @endcan

                            @can('dietary-constraints.delete')
                                @if (count($contrainte->residents) < 1)
                                    <button
                                        type="button"
                                        wire:click="delete({{ $contrainte->idContrainte }})"
                                        class="ms-3 text-red-500 hover:underline"
                                    >
                                        Supprimer
                                    </button>
                                @else
                                    <i class="ms-3 text-red-500">
                                        Lié à {{ count($contrainte->residents) }} résident(s)
                                    </i>
                                @endif
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-6 text-center">
                            Aucune contrainte enregistrée.
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>

    <div>
        {{ $contraintes->links() }}
    </div>

</div>
