<?php

namespace App\Livewire;

use App\Models\Genre;
use App\Models\Personnel;
use App\Models\Service;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class StaffTable extends Component
{
    use WithPagination;

    public bool $showForm = false;

    public ?int $userId = null;
    public bool $staffExists = false;

    public string $email = 'Chargement...';
    public string $nom = '';
    public string $prenom = '';
    public string $idGenre = '';
    public string $dateNaissance = '';
    public string $noSecuriteSociale = '';
    public string $idService = '';

    #[Url(as: 'service', history: true)]
    public ?string $filterService = '';

    public function edit(int $userId): void
    {
        $user = User::with('personnel')->findOrFail($userId);

        $this->userId = $user->id;
        $this->staffExists = $user->personnel !== null;
        $this->email = $user->email;

        // Si un personnel existe, on préremplit le formulaire.
        $personnel = $user->personnel;

        $this->nom = $personnel?->nom ?? '';
        $this->prenom = $personnel?->prenom ?? '';
        $this->idGenre = $personnel?->idGenre ?? '';
        $this->dateNaissance = $personnel?->dateNaissance ? date('Y-m-d', strtotime($personnel->dateNaissance)) : '';
        $this->noSecuriteSociale = $personnel?->noSecuriteSociale ?? '';
        $this->idService = $personnel?->idService ?? '';

        $this->resetValidation();

        $this->showForm = true;
    }

    public function save(): void
    {
        $validated = $this->validate([
            'nom' => ['required', 'string', 'max:50'],
            'prenom' => ['required', 'string', 'max:50'],
            'idGenre' => ['required', 'integer', 'exists:genre,idGenre'],
            'dateNaissance' => ['required', 'date'],
            'noSecuriteSociale' => ['required', 'string', 'min:21', 'max:21'],
            'idService' => ['required', 'integer', 'exists:service,idService'],
        ], [
            'nom.required' => 'Le nom du membre du personnel est obligatoire.',
            'nom.string' => 'Le nom doit être une chaîne de caractères.',
            'nom.max' => 'Le nom ne peut pas dépasser 50 caractères.',
            'prenom.required' => 'Le prénom du membre du personnel est obligatoire.',
            'prenom.string' => 'Le prénom doit être une chaîne de caractères.',
            'prenom.max' => 'Le prénom ne peut pas dépasser 50 caractères.',
            'idGenre.required' => 'Veuillez sélectionner un genre.',
            'idGenre.integer' => 'Le genre sélectionné est invalide.',
            'idGenre.exists' => 'Le genre sélectionné n\'existe pas.',
            'dateNaissance.required' => 'La date de naissance est obligatoire.',
            'dateNaissance.date' => 'La date de naissance doit être une date valide.',
            'noSecuriteSociale.required' => 'Le numéro de sécurité sociale est obligatoire.',
            'noSecuriteSociale.string' => 'Le numéro de sécurité sociale doit être une chaîne de caractères.',
            'noSecuriteSociale.min' => 'Le numéro de sécurité sociale doit contenir exactement 21 caractères.',
            'noSecuriteSociale.max' => 'Le numéro de sécurité sociale doit contenir exactement 21 caractères.',
            'idService.required' => 'Veuillez sélectionner un service.',
            'idService.integer' => 'Le service sélectionné est invalide.',
            'idService.exists' => 'Le service sélectionné n\'existe pas.',
        ]);

        $user = User::with('personnel')->findOrFail($this->userId);
        if ($user->personnel !== null) {
            Gate::authorize("staff.update");
            // Modification d'un utilisateur existant
            $user = Personnel::findOrFail($this->userId);
            $user->update($validated);
        } else {
            Gate::authorize("staff.create");
            // Création d'un nouveau service
            Personnel::create([
                'id' => $user->id,
                ...$validated,
            ]);
        }

        $this->closeForm();

        session()->flash('success', 'Personnel enregistré avec succès.');
    }

    public function closeForm(): void
    {
        $this->reset([
            'showForm',
            'userId',
            'email',
            'nom',
            'prenom',
            'idGenre',
            'dateNaissance',
            'noSecuriteSociale',
            'idService',
        ]);

        $this->resetValidation();
    }

    public function updatedFilterService(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $usersQuery = User::query()
            ->with('personnel')
            ->orderBy('id', 'desc');

        if ($this->filterService !== '') {
            $usersQuery->whereHas('personnel', function ($q) {
                $q->where('idService', $this->filterService);
            });
        }

        return view('livewire.staff-table', [
            'users' => $usersQuery
                ->paginate(10),
            'genres' => Genre::orderBy('idGenre')->get(),
            'services' => Service::orderBy('idService')->get(),
        ]);
    }
}
