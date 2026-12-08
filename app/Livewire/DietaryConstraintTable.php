<?php

namespace App\Livewire;

use App\Models\Contrainte;
use App\Models\Service;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class DietaryConstraintTable extends Component
{
    use WithPagination;

    public bool $showForm = false;

    public ?int $dietaryConstraintId = null;

    public string $libelle = '';
    public string $couleur = '';
    public bool $afficherSeparement = false;

    public function edit(int $dietaryConstraintId): void
    {
        $contrainte = Contrainte::findOrFail($dietaryConstraintId);

        $this->dietaryConstraintId = $contrainte->idContrainte;

        // Si une contrainte existe, on préremplit le formulaire.
        $this->libelle = $contrainte?->libelle ?? '';
        $this->couleur = $contrainte?->couleur ?? '';
        $this->afficherSeparement = $contrainte?->afficherSeparement ?? false;

        $this->resetValidation();

        $this->showForm = true;
    }

    public function save(): void
    {
        $validated = $this->validate(
            [
                'libelle' => ['required', 'string', 'max:50'],
                'couleur' => ['required', 'string', 'max:7'],
                'afficherSeparement' => ['boolean'],
            ], [
                'libelle.required' => 'Le libellé de la contrainte est obligatoire.',
                'libelle.string' => 'Le libellé de la contrainte doit être une chaîne de caractères.',
                'libelle.max' => 'Le libellé de la contrainte ne peut pas dépasser 50 caractères.',
                'couleur.required' => 'La couleur est obligatoire.',
                'couleur.string' => 'La couleur doit être une chaîne de caractères.',
                'couleur.max' => 'La couleur ne peut pas dépasser 7 caractères.',
                'afficherSeparement.boolean' => 'Le choix de l\'affichage séparé est invalide.',
            ]
        );

        if ($this->dietaryConstraintId !== null) {
            Gate::authorize('dietary-constraints.update');

            // Modification d'une contrainte existante
            $contrainte = Contrainte::findOrFail($this->dietaryConstraintId);
            $contrainte->update($validated);
        } else {
            Gate::authorize('dietary-constraints.create');

            // Création d'une nouvelle contrainte
            Contrainte::create($validated);
        }

        $this->closeForm();

        session()->flash('success', 'Contrainte alimentaire enregistrée avec succès.');
    }

    public function delete(int $dietaryConstraintId): void
    {
        Gate::authorize("dietary-constraints.delete");
        Contrainte::findOrFail($dietaryConstraintId)->delete();
        session()->flash('success', 'Contrainte supprimée avec succès.');
    }

    public function closeForm(): void
    {
        $this->reset([
            'showForm',
            'dietaryConstraintId',
            'libelle',
            'couleur',
            'afficherSeparement',
        ]);

        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.dietary-constraint-table', [
            'contraintes' => Contrainte::query()
                ->orderBy('libelle', 'asc')
                ->paginate(10),
        ]);
    }
}
