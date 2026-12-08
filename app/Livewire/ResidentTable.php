<?php

namespace App\Livewire;

use App\Models\Chambre;
use App\Models\Civilite;
use App\Models\Contrainte;
use App\Models\Personnel;
use App\Models\Resident;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class ResidentTable extends Component
{
    use WithPagination;

    public bool $showEditionForm = false;
    public bool $showDeletionForm = false;

    public ?int $residentId = null;

    public string $idCivilite = '';
    public string $nom = '';
    public string $prenom = '';
    public string $dateNaissance = '';
    public ?string $dateDeces = '';
    public string $noSecuriteSociale = '';
    public ?string $idChambre = '';
    public array $contraintesSelectionnees = [];

    public function edit(int $residentId): void
    {
        $resident = Resident::findOrFail($residentId);

        $this->residentId = $resident->idResident;

        // Si le résident existe, on préremplit le formulaire.
        $this->idCivilite = $resident?->idCivilite ?? '';
        $this->nom = $resident?->nom ?? '';
        $this->prenom = $resident?->prenom ?? '';
        $this->dateNaissance = $resident?->dateNaissance ? date('Y-m-d', strtotime($resident->dateNaissance)) : '';
        $this->dateDeces = $resident?->dateDeces ? date('Y-m-d', strtotime($resident->dateDeces)) : '';
        $this->noSecuriteSociale = $resident?->noSecuriteSociale ?? '';
        $this->idChambre = $resident?->idChambre ?? '';
        $this->contraintesSelectionnees = $resident->contraintes()
            ->pluck('contrainte.idContrainte')
            ->map(fn ($id) => (int) $id)
            ->toArray();

        $this->resetValidation();

        $this->showEditionForm = true;
    }

    public function delete(int $residentId): void
    {
        $resident = Resident::findOrFail($residentId);

        $this->residentId = $resident->idResident;
        $this->idCivilite = $resident?->idCivilite ?? '';
        $this->nom = $resident?->nom ?? '';
        $this->prenom = $resident?->prenom ?? '';
        
        $this->showDeletionForm = true;
    }

    public function save(): void
    {
        if ($this->idChambre == '') {
            $this->idChambre = null;
        }
        
        if ($this->dateDeces == '') {
            $this->dateDeces = null;
        }

        $validated = $this->validate([
            'idCivilite' => ['required', 'integer', 'exists:civilite,idCivilite'],
            'nom' => ['required', 'string', 'max:50'],
            'prenom' => ['required', 'string', 'max:50'],
            'dateNaissance' => ['required', 'date'],
            'dateDeces' => ['nullable', 'date', 'after:dateNaissance'],
            'noSecuriteSociale' => ['string', 'min:21', 'max:21'],
            'idChambre' => ['nullable', 'integer', 'exists:chambre,idChambre', Rule::unique('resident', 'idChambre')->ignore($this->residentId, 'idResident')],
            'contraintesSelectionnees' => ['array'],
            'contraintesSelectionnees.*' => [
                'integer',
                'distinct',
                'exists:contrainte,idContrainte',
            ],
        ], [
            'idCivilite.required' => 'Veuillez sélectionner une civilité.',
            'idCivilite.integer' => 'La civilité sélectionnée est invalide.',
            'idCivilite.exists' => 'La civilité sélectionnée n\'existe pas.',
            'nom.required' => 'Le nom du résident est obligatoire.',
            'nom.string' => 'Le nom du résident doit être une chaîne de caractères.',
            'nom.max' => 'Le nom du résident ne peut pas dépasser 50 caractères.',
            'prenom.required' => 'Le prénom du résident est obligatoire.',
            'prenom.string' => 'Le prénom du résident doit être une chaîne de caractères.',
            'prenom.max' => 'Le prénom du résident ne peut pas dépasser 50 caractères.',
            'dateNaissance.required' => 'La date de naissance est obligatoire.',
            'dateNaissance.date' => 'La date de naissance doit être une date valide.',
            'dateDeces.date' => 'La date de décès doit être une date valide.',
            'dateDeces.after' => 'La date de décès doit être postérieure à la date de naissance.',
            'noSecuriteSociale.required' => 'Le numéro de sécurité sociale est obligatoire.',
            'noSecuriteSociale.string' => 'Le numéro de sécurité sociale doit être une chaîne de caractères.',
            'noSecuriteSociale.min' => 'Le numéro de sécurité sociale doit contenir exactement 21 caractères.',
            'noSecuriteSociale.max' => 'Le numéro de sécurité sociale doit contenir exactement 21 caractères.',
            'idChambre.integer' => 'La chambre sélectionnée est invalide.',
            'idChambre.exists' => 'La chambre sélectionnée n\'existe pas.',
            'idChambre.unique' => 'Cette chambre est déjà attribuée à un autre résident.',
            'contraintesSelectionnees.array' => 'La liste des contraintes sélectionnées est invalide.',
            'contraintesSelectionnees.*.integer' => 'Une contrainte sélectionnée est invalide.',
            'contraintesSelectionnees.*.distinct' => 'Une même contrainte ne peut pas être sélectionnée plusieurs fois.',
            'contraintesSelectionnees.*.exists' => 'Une contrainte sélectionnée n\'existe pas.',
        ]);

        $contraintes = $validated['contraintesSelectionnees'] ?? [];
        unset($validated['contraintesSelectionnees']);

        if ($this->residentId !== null) {
            Gate::authorize('residents.update');
            // Modification d'un résident existant
            $resident = Resident::findOrFail($this->residentId);
            $resident->update($validated);
        } else {
            Gate::authorize('residents.create');
            // Création d'un nouveau résident
            $resident = Resident::create($validated);
        }

        $resident->contraintes()->sync($contraintes);

        $this->closeForm();

        session()->flash('success', 'Résident enregistré avec succès.');
    }

    public function confirm_delete(): void
    {
        Gate::authorize("residents.delete");
        $resident = Resident::findOrFail($this->residentId);
        $resident->contraintes()->detach();
        $resident->delete();
        $this->closeForm();
        session()->flash('success', 'Résident supprimé avec succès.');
    }

    public function closeForm(): void
    {
        $this->reset([
            'showEditionForm',
            'showDeletionForm',
            'residentId',
            'idCivilite',
            'nom',
            'prenom',
            'dateNaissance',
            'dateDeces',
            'noSecuriteSociale',
            'idChambre',
            'contraintesSelectionnees'
        ]);

        $this->resetValidation();
    }

    public function updatedFilterService(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.resident-table', [
            'residents' => Resident::with('contraintes')
                ->orderBy('nom', 'asc')
                ->paginate(10),
            'civilites' => Civilite::orderBy('idCivilite')->get(),
            'chambres' => Chambre::orderBy('idChambre')->get(),
            'contraintes' => Contrainte::orderBy('libelle')->get(),
        ]);
    }
}
