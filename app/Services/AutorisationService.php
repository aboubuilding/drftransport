<?php

namespace App\Services;

use App\Models\Autorisation;
use App\Models\DetailAutorisation;
use App\Models\Transport;
use App\Models\DetailTransport;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Exception;

/**
 * L'extension de BaseService règle l'erreur : 
 * "Argument #1 ($service) must be of type App\Services\BaseService"
 */
class AutorisationService extends BaseService
{
    /**
     * Le constructeur doit appeler le parent avec le modèle Autorisation.
     */
    public function __construct(Autorisation $model)
    {
        parent::__construct($model);
    }

    /**
     * Version adaptée pour votre contrôleur (getAutorisationsList)
     * Filtre les autorisations selon les critères de recherche.
     */
    public function getAutorisationsList(?int $directionId = null, ?int $exploitantId = null, $statut = null): Collection
    {
        $query = Autorisation::with(['exploitant', 'direction', 'coupe', 'importation', 'details', 'transports.details'])
            ->where('etat', 1);

        if ($directionId) $query->where('direction_id', $directionId);
        if ($exploitantId) $query->where('exploitant_id', $exploitantId);

        return $query->get()->map(function ($auth) {
            $quantite_autorisee = $auth->details->sum('quantite');
            $quantite_transportee = $auth->transports->flatMap->details->sum('quantite');

            return (object) [
                'id' => $auth->id,
                'num_reference' => $auth->num_reference,
                'date_autorisation' => $auth->date_autorisation,
                'exploitant_nom' => $auth->exploitant->nom_entreprise ?? 'N/A',
                'type' => $auth->type_autorisation == 1 ? 'Coupe' : 'Importation',
                'direction_nom' => $auth->direction->nom_prefecture ?? 'N/A',
                'quantite_autorisee' => $quantite_autorisee,
                'quantite_transportee' => $quantite_transportee,
                'solde' => $quantite_autorisee - $quantite_transportee,
                'statut' => ($quantite_transportee < $quantite_autorisee) ? 'Ouvert' : 'Clôturé'
            ];
        });
    }

    /**
     * Sauvegarde complète d'une autorisation avec ses détails.
     */
    public function saveAutorisation(array $data): Autorisation
    {
        return DB::transaction(function () use ($data) {
            $id = $data['id'] ?? null;
            
            // 1. Enregistrement de l'entête
            $autorisation = Autorisation::updateOrCreate(
                ['id' => $id],
                [
                    'num_reference'     => $data['num_reference'],
                    'date_autorisation' => $data['date_autorisation'],
                    'type_autorisation' => $data['type_autorisation'],
                    'exploitant_id'     => $data['exploitant_id'],
                    'coupe_id'          => ($data['type_autorisation'] == 1) ? ($data['source_id'] ?? null) : null,
                    'importation_id'    => ($data['type_autorisation'] == 2) ? ($data['source_id'] ?? null) : null,
                    'direction_id'      => $data['direction_id'],
                    'etat'              => 1
                ]
            );

            // 2. Gestion des détails produits
            if ($id) {
                if ($autorisation->transports()->exists()) {
                    throw new Exception("Modification impossible : des transports sont déjà rattachés.");
                }
                $autorisation->details()->delete();
            }

            // 3. Insertion des nouveaux détails (on attend un tableau 'produits' dans $data)
            if (isset($data['produits']) && is_array($data['produits'])) {
                foreach ($data['produits'] as $item) {
                    DetailAutorisation::create([
                        'autorisation_id' => $autorisation->id,
                        'produit_id'      => $item['produit_id'],
                        'quantite'        => $item['quantite'],
                        'coupe_id'        => $autorisation->coupe_id,
                        'importation_id'  => $autorisation->importation_id,
                        'etat'            => 1
                    ]);
                }
            }

            return $autorisation;
        });
    }

    /**
     * Suppression sécurisée.
     */
    public function deleteAutorisation($id): bool
    {
        return DB::transaction(function () use ($id) {
            $auth = Autorisation::findOrFail($id);

            if ($auth->transports()->exists()) {
                throw new Exception("Suppression interdite : des transports existent déjà.");
            }

            $auth->details()->delete();
            return $auth->delete();
        });
    }

    /**
     * Logique spécifique transport.
     */
    public function ajouterTransport(int $autorisationId, array $transportData, array $detailsTransport)
    {
        return DB::transaction(function () use ($autorisationId, $transportData, $detailsTransport) {
            $auth = Autorisation::with('details', 'transports.details')->findOrFail($autorisationId);

            $totalAutorise = $auth->details->sum('quantite');
            $totalDejaTransporte = $auth->transports->flatMap->details->sum('quantite');
            $nouvelleQuantite = collect($detailsTransport)->sum('quantite');

            if (($totalDejaTransporte + $nouvelleQuantite) > $totalAutorise) {
                throw new Exception("Quota dépassé ($totalAutorise max).");
            }

            $transport = Transport::create([
                'date_transport'  => $transportData['date_transport'],
                'autorisation_id' => $auth->id,
                'etat'            => 1
            ]);

            foreach ($detailsTransport as $detail) {
                DetailTransport::create([
                    'transport_id'           => $transport->id,
                    'autorisation_id'        => $auth->id,
                    'produit_id'             => $detail['produit_id'],
                    'quantite'               => $detail['quantite'],
                    'detail_autorisation_id' => $detail['detail_autorisation_id'],
                    'etat'                   => 1
                ]);
            }

            return $transport;
        });
    }
}