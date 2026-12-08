<x-layouts::app :title="__('Personnels')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">

        <div class="rounded-xl border border-neutral-200 p-6 dark:border-neutral-700">
            <h1 class="text-2xl font-bold">
                Gestion du personnel
            </h1>

            <p class="mt-2 text-sm text-neutral-500">
                Consultez l'ensemble des membres du personnel enregistrés.
            </p>
        </div>

        <livewire:staff-table />

    </div>
</x-layouts::app>
