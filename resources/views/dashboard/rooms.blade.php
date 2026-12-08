<x-layouts::app :title="__('Chambres')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">

        <div class="rounded-xl border border-neutral-200 p-6 dark:border-neutral-700">
            <h1 class="text-2xl font-bold">
                Gestion des chambres
            </h1>

            <p class="mt-2 text-sm text-neutral-500">
                Consultez l'ensemble des chambres enregistrées.
            </p>
        </div>

        <livewire:room-table />

    </div>
</x-layouts::app>
