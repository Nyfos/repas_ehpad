
<div class="space-y-4">

    <div class="flex items-center justify-between">
        {{-- <h2 class="text-xl font-semibold">
            Liste du personnel
        </h2> --}}

        <div class="flex items-center gap-3">
            <label for="filterService" class="font-medium">
                Filtrer par service :
            </label>

            <select
                id="filterService"
                wire:model.live="filterService"
                class="rounded-lg border border-neutral-300 bg-white p-2 dark:border-neutral-700 dark:bg-neutral-900"
            >
                <option value="">Tous les services</option>

                @foreach ($services as $service)
                    <option value="{{ $service->idService }}">
                        {{ $service->nom }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    @if (session()->has('success'))
        <div class="rounded-lg bg-green-100 p-3 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    <flux:modal name="staff-edition-form" wire:model="showForm" focusable class="max-w-lg">
        <form wire:submit="save"
            {{-- class="space-y-4 rounded-xl border border-neutral-200 p-6 dark:border-neutral-700" --}}
            class="space-y-4 rounded-xl p-6"
        >

            <h2 class="text-xl font-semibold">
                {{ $staffExists
                    ? 'Modifier un personnel'
                    : 'Créer un personnel' }}
            </h2>

            <div>
                <label for="email">Email du compte</label>
                <input id="email" type="email" wire:model="email"
                    disabled
                    class="w-full rounded border p-2 disabled:opacity-50">
            </div>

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
                <label for="idGenre" class="mb-1 block">Genre</label>
                <select
                    id="idGenre"
                    wire:model="idGenre"
                    class="w-full rounded border border-neutral-300 bg-white p-2 dark:border-neutral-700 dark:bg-neutral-900"
                >
                    <option value="">Sélectionner un genre</option>
                    @foreach ($genres as $genre)
                        <option value="{{ $genre->idGenre }}">
                            {{ $genre->libelle }}
                        </option>
                    @endforeach
                </select>
                @error('idGenre')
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
                <label for="noSecuriteSociale">N° Sécurité sociale</label>
                <input id="noSecuriteSociale" type="text"
                    wire:model="noSecuriteSociale"
                    class="w-full rounded border border-neutral-300 bg-white p-2 dark:border-neutral-700 dark:bg-neutral-900">
                @error('noSecuriteSociale') <p class="text-red-600">{{ $message }}</p> @enderror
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
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Nom</th>
                    <th class="px-4 py-3">Prénom</th>
                    <th class="px-4 py-3">Date de naissance</th>
                    <th class="px-4 py-3">N° Sécurité Sociale</th>
                    <th class="px-4 py-3">Service</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">

                @forelse ($users as $user)
                    @php
                    $personnel = $user->personnel
                    @endphp
                    <tr wire:key="personnel-{{ $user->id }}">
                        {{-- <td class="px-4 py-3">
                            {{ $user->id }}
                        </td> --}}

                        <td class="px-4 py-3 {{ $personnel ? "" : "text-amber-500" }}">
                            {{ $user->email }}
                        </td>

                        <td class="px-4 py-3">
                            @if ($personnel)
                            {{ $personnel->nom }}
                            @endif
                        </td>

                        <td class="px-4 py-3">
                            @if ($personnel)
                            {{ $personnel->prenom }}
                            @endif
                        </td>

                        <td class="px-4 py-3">
                            @if ($personnel)
                            {{ date('d/m/Y', strtotime($personnel->dateNaissance)); }}
                            @endif
                        </td>

                        <td class="px-4 py-3">
                            @if ($personnel)
                            {{ $personnel->noSecuriteSociale }}
                            @endif
                        </td>

                        <td class="px-4 py-3">
                            @if ($personnel && $personnel->idService)
                            {{ $services->firstWhere('idService', $personnel->idService)?->nom ?? '' }}
                            @endif
                        </td>

                        @if ($personnel)
                        <td class="px-4 py-3">
                            <flux:modal.trigger name="staff-edition-form">
                                <button
                                    type="button"
                                    wire:click="edit({{ $user->id }})"
                                    class="text-cyan-600 hover:underline"
                                >
                                    Modifier
                                </button>
                            </flux:modal.trigger>
                        </td>
                        @else
                        <td class="px-4 py-3">
                            <flux:modal.trigger name="staff-edition-form">
                                <button
                                    type="button"
                                    wire:click="edit({{ $user->id }})"
                                    class="text-cyan-600 hover:underline"
                                >
                                    Créer un personnel
                                </button>
                            </flux:modal.trigger>
                        </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center">
                            Aucun membre du personnel trouvé.
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>

    <div>
        {{ $users->links() }}
    </div>

</div>
