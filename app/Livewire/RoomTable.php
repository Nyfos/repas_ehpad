<?php

namespace App\Livewire;

use App\Models\Chambre;
use App\Models\Service;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class RoomTable extends Component
{
    use WithPagination;

    public bool $showForm = false;

    public ?int $roomId = null;

    public string $numero = '';
    public string $numeroLit = '';
    public string $libelle = '';
    public string $idService = '';

    public function edit(int $roomId): void
    {
        $chambre = Chambre::findOrFail($roomId);

        $this->roomId = $chambre->idChambre;

        // Si une chambre existe, on préremplit le formulaire.
        $this->numero = $chambre?->numero ?? '';
        $this->numeroLit = $chambre?->numeroLit ?? '';
        $this->libelle = $chambre?->libelle ?? '';
        $this->idService = $chambre?->idService ?? '';

        $this->resetValidation();

        $this->showForm = true;
    }

    public function save(): void
    {
        $validated = $this->validate(
            [
                // 'numero' => ['required', 'integer', Rule::unique('chambre', 'numero')->ignore($this->roomId, 'idChambre')],
                'numero' => ['required', 'integer'],
                'numeroLit' => ['string', 'max:1', Rule::unique('chambre', 'numeroLit')->where('numero', $this->numero)->ignore($this->roomId, 'idChambre')],
                'libelle' => ['required', 'string', 'max:50'],
                'idService' => ['required', 'integer', 'exists:service,idService'],
            ],
            [
                'numero.required' => 'Le numéro de chambre est obligatoire.',
                'numero.integer' => 'Le numéro de chambre doit être un nombre entier.',
                'numeroLit.unique' => 'Ce numéro de lit existe déjà dans la chambre.',
                'numeroLit.string' => 'Le numéro du lit doit être une chaîne de caractères.',
                'numeroLit.max' => 'Le numéro du lit doit être composé d\'un seul caractères.',
                'libelle.required' => 'Le libellé de la chambre est obligatoire.',
                'libelle.string' => 'Le libellé de la chambre doit être une chaîne de caractères.',
                'libelle.max' => 'Le libellé de la chambre ne peut pas dépasser 50 caractères.',
                'idService.required' => 'Veuillez sélectionner un service.',
                'idService.integer' => 'Le service sélectionné est invalide.',
                'idService.exists' => 'Le service sélectionné n\'existe pas.',
            ]
        );

        if ($this->roomId !== null) {
            Gate::authorize('rooms.update');

            // Modification d'une chambre existante
            $chambre = Chambre::findOrFail($this->roomId);
            $chambre->update($validated);
        } else {
            Gate::authorize('rooms.create');

            // Création d'une nouvelle chambre
            Chambre::create($validated);
        }

        $this->closeForm();

        session()->flash('success', 'Chambre enregistrée avec succès.');
    }

    public function closeForm(): void
    {
        $this->reset([
            'showForm',
            'roomId',
            'numero',
            'numeroLit',
            'libelle',
            'idService',
        ]);

        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.room-table', [
            'chambres' => Chambre::query()
                ->orderBy('numero', 'asc')
                ->orderBy('numeroLit', 'asc')
                ->paginate(10),
            'services' => Service::orderBy('idService')->get(),
        ]);
    }
}
