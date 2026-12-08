<?php

namespace App\Livewire;

use App\Models\Service;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;
use Livewire\WithPagination;

class ServiceTable extends Component
{
    use WithPagination;

    public bool $showForm = false;

    public ?int $serviceId = null;

    public string $nom = '';

    public function edit(int $serviceId): void
    {
        $service = Service::findOrFail($serviceId);

        $this->serviceId = $service->idService;

        // Si un personnel existe, on préremplit le formulaire.
        $this->nom = $service?->nom ?? '';

        $this->resetValidation();

        $this->showForm = true;
    }

    public function save(): void
    {
        $validated = $this->validate([
            'nom' => ['required', 'string', 'max:50'],
        ], [
            'nom.required' => 'Le nom du service est obligatoire.',
            'nom.string' => 'Le nom du service doit être une chaîne de caractères.',
            'nom.max' => 'Le nom du service ne peut pas dépasser 50 caractères.',
        ]);

        if ($this->serviceId !== null) {
            Gate::authorize("services.update");
            // Modification d'un service existant
            $service = Service::findOrFail($this->serviceId);
            $service->update($validated);
        } else {
            Gate::authorize("services.create");
            // Création d'un nouveau service
            Service::create($validated);
        }

        $this->closeForm();

        session()->flash('success', 'Service enregistré avec succès.');
    }

    public function closeForm(): void
    {
        $this->reset([
            'showForm',
            'serviceId',
            'nom',
        ]);

        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.service-table', [
            'services' => Service::query()
                ->orderBy('nom', 'asc')
                ->paginate(10),
        ]);
    }
}

