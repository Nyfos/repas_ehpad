
<div class="space-y-4">

    <div class="flex items-center justify-between">
        <h2 class="text-xl font-semibold">
            {{-- Liste des résidents --}}
        </h2>

        @can("residents.create")
        <flux:modal.trigger name="resident-edition-form">
            <flux:button>
                {{ __('Ajouter un résident') }}
            </flux:button>
        </flux:modal.trigger>
        @endcan
    </div>

    @if (session()->has('success'))
        <div class="rounded-lg bg-green-100 p-3 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    <flux:modal name="resident-edition-form" wire:model="showEditionForm" focusable class="max-w-lg">
        <form wire:submit="save"
            {{-- class="space-y-4 rounded-xl border border-neutral-200 p-6 dark:border-neutral-700" --}}
            class="space-y-4 rounded-xl p-6"
        >

            <h2 class="text-xl font-semibold">
                {{ $residentId !== null
                    ? 'Modifier un résident'
                    : 'Créer un résident' }}
            </h2>

            <div>
                <label for="nom">Nom</label>
                <input id="nom" type="text" wire:model="nom"
                    class="w-full rounded border border-neutral-300 bg-white p-2 dark:border-neutral-700 dark:bg-neutral-900">
                @error('nom') <p class="text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="prenom">Prénom</label>
                <input id="prenom" type="text" wire:model="prenom"
                    class="w-full rounded border border-neutral-300 bg-white p-2 dark:border-neutral-700 dark:bg-neutral-900">
                @error('prenom') <p class="text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="idCivilite" class="mb-1 block">Civilité</label>
                <select
                    id="idCivilite"
                    wire:model="idCivilite"
                    class="w-full rounded border border-neutral-300 bg-white p-2 dark:border-neutral-700 dark:bg-neutral-900"
                >
                    <option value="">Sélectionner une civilité</option>
                    @foreach ($civilites as $civilite)
                        <option value="{{ $civilite->idCivilite }}">
                            {{ $civilite->libelle }}
                        </option>
                    @endforeach
                </select>
                @error('idCivilite')
                    <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="dateNaissance">Date de naissance</label>
                <input id="dateNaissance" type="date"
                    wire:model="dateNaissance"
                    class="w-full rounded border border-neutral-300 bg-white p-2 dark:border-neutral-700 dark:bg-neutral-900">
                @error('dateNaissance') <p class="text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="dateDeces">Date de décès</label>
                <input id="dateDeces" type="date"
                    wire:model="dateDeces"
                    class="w-full rounded border border-neutral-300 bg-white p-2 dark:border-neutral-700 dark:bg-neutral-900">
                @error('dateDeces') <p class="text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="noSecuriteSociale">N° Sécurité sociale</label>
                <input id="noSecuriteSociale" type="text"
                    wire:model="noSecuriteSociale"
                    class="w-full rounded border border-neutral-300 bg-white p-2 dark:border-neutral-700 dark:bg-neutral-900">
                @error('noSecuriteSociale') <p class="text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="idChambre" class="mb-1 block">Chambre</label>
                <select
                    id="idChambre"
                    wire:model="idChambre"
                    class="w-full rounded border border-neutral-300 bg-white p-2 dark:border-neutral-700 dark:bg-neutral-900"
                >
                    <option value="">Aucune chambre attribuée</option>
                    @foreach ($chambres as $chambre)
                        @php
                            $chambre = $chambres->firstWhere('idChambre', $chambre->idChambre);
                        @endphp
                        @if (!$chambre->resident || $chambre->resident->idResident == $residentId)
                        <option value="{{ $chambre->idChambre }}">
                            {{ $chambre ? 'n°' . $chambre->numero . ' (' . $chambre->libelle . ')' : '' }}
                        </option>
                        @endif
                    @endforeach
                </select>
                @error('idChambre')
                    <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="mb-2 block font-medium">
                    Contraintes du résident
                </label>

                <div class="grid grid-cols-1 gap-2 rounded-lg border border-neutral-300 p-3 dark:border-neutral-700">

                    @forelse ($contraintes as $contrainte)
                        <label
                            wire:key="contrainte-{{ $contrainte->idContrainte }}"
                            class="flex cursor-pointer items-center gap-3 rounded p-2 hover:bg-neutral-100 dark:hover:bg-neutral-800"
                        >
                            <input
                                type="checkbox"
                                wire:model="contraintesSelectionnees"
                                value="{{ $contrainte->idContrainte }}"
                                class="rounded border-neutral-300 text-blue-600 focus:ring-blue-500"
                            >

                            @if ($contrainte->couleur)
                                <span
                                    class="h-4 w-4 rounded-full border border-neutral-300"
                                    style="background-color: {{ $contrainte->couleur }}"
                                ></span>
                            @endif

                            <span>{{ $contrainte->libelle }}</span>
                        </label>

                    @empty
                        <p class="text-sm text-neutral-500">
                            Aucune contrainte disponible.
                        </p>
                    @endforelse

                </div>

                @error('contraintesSelectionnees.*')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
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

    <flux:modal name="resident-deletion-form" wire:model="showDeletionForm" focusable class="max-w-lg">
        <form wire:submit="confirm_delete"
            {{-- class="space-y-4 rounded-xl border border-neutral-200 p-6 dark:border-neutral-700" --}}
            class="space-y-4 rounded-xl p-6"
        >

            <h2 class="text-xl font-semibold">
                Supprimer un résident
            </h2>

            <p>
                Êtes-vous certain de vouloir supprimer <b>{{ $civilites->firstWhere('idCivilite', $idCivilite)->abbreviation ?? '' }} {{ $nom }} {{ $prenom }}</b> ?
            </p>

            <div class="flex gap-3">
                <button type="submit"
                        class="rounded bg-red-600 px-4 py-2 text-white">
                    Supprimer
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
                    <th class="px-4 py-3">Civilité</th>
                    <th class="px-4 py-3">Nom</th>
                    <th class="px-4 py-3">Prénom</th>
                    <th class="px-4 py-3">Date de naissance</th>
                    <th class="px-4 py-3">Date de décès</th>
                    <th class="px-4 py-3">N° Sécurité Sociale</th>
                    <th class="px-4 py-3">Chambre</th>
                    <th class="px-4 py-3">Contraintes</th>
                    <th class="px-4 py-3" colspan="2">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">

                @forelse ($residents as $resident)
                    <tr wire:key="resident-{{ $resident->idResident }}" {{ $resident->dateDeces ? 'class=text-gray-500' : '' }}>
                        {{-- <td class="px-4 py-3">
                            {{ $resident->idResident }}
                        </td> --}}

                        <td class="px-4 py-3">
                            {{ $civilites->firstWhere('idCivilite', $resident->idCivilite)->abbreviation ?? '' }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $resident->nom }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $resident->prenom }}
                        </td>

                        <td class="px-4 py-3">
                            {{ date('d/m/Y', strtotime($resident->dateNaissance)); }}
                        </td>

                        <td class="px-4 py-3">
                            @if ($resident->dateDeces)
                            {{ date('d/m/Y', strtotime($resident->dateDeces)); }}
                            @endif
                        </td>

                        <td class="px-4 py-3">
                            {{ $resident->noSecuriteSociale }}
                        </td>

                        <td class="px-4 py-3">
                            @if ($resident->idChambre)
                            @php
                                $chambre = $chambres->firstWhere('idChambre', $resident->idChambre);
                            @endphp
                            {{ $chambre ? 'n°' . $chambre->numero . ' (' . $chambre->libelle . ')' : '' }}
                            @endif
                        </td>

                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-1">
                                @foreach ($resident->contraintes as $contrainte)
                                    <span
                                        class="rounded-full px-2 py-1 text-xs"
                                        style="background-color: {{ $contrainte->couleur }}; color: {{ contrastColor($contrainte->couleur) }};"
                                    >
                                        {{ $contrainte->libelle }}
                                    </span>
                                @endforeach
                            </div>
                        </td>

                        @can('residents.update')
                        <td class="px-4 py-3">
                            <flux:modal.trigger name="resident-edition-form">
                                <button
                                    type="button"
                                    wire:click="edit({{ $resident->idResident }})"
                                    class="text-cyan-600 hover:underline"
                                >
                                    Modifier
                                </button>
                            </flux:modal.trigger>
                        </td>
                        @endcan
                        @can('residents.delete')
                            @if (count($resident->consommation) < 1)
                            <td class="px-4 py-3">
                                <flux:modal.trigger name="resident-deletion-form">
                                    <button
                                        type="button"
                                        wire:click="delete({{ $resident->idResident }})"
                                        class="text-red-500 hover:underline"
                                    >
                                        Supprimer
                                    </button>
                                </flux:modal.trigger>
                            </td>
                            @endif
                        @endcan
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="px-4 py-6 text-center">
                            Aucun résident enregistré.
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>

    <div>
        {{ $residents->links() }}
    </div>

</div>
