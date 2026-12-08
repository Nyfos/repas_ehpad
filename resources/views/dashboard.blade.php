<x-layouts::app :title="__('Tableau de bord')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="rounded-xl border border-neutral-200 p-6 dark:border-neutral-700">
            <h1 class="text-2xl font-bold">
                Tableau de bord
            </h1>

            <p class="mt-2 text-sm text-neutral-500">
                Quelques chiffres clés de l'établissement.
            </p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div class="rounded-xl border border-neutral-200 p-6 dark:border-neutral-700">
                <p class="text-sm text-neutral-500 dark:text-neutral-400">
                    Résidents enregistrés
                </p>
                <p class="mt-2 text-3xl font-semibold">
                    {{ $residentCount }}
                </p>
            </div>

            <div class="rounded-xl border border-neutral-200 p-6 dark:border-neutral-700">
                <p class="text-sm text-neutral-500 dark:text-neutral-400">
                    Chambres disponibles
                </p>
                <p class="mt-2 text-3xl font-semibold">
                    {{ $availableRoomCount }}
                </p>
            </div>
        </div>
    </div>
</x-layouts::app>
