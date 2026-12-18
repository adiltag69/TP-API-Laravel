<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Commande;
use Illuminate\Http\Request;

class CommandeController extends Controller
{
    function addCommande($idClient, $idProduit, $qte)
    {
        $commande = new Commande();
        $commande->id_client = $idClient;
        $commande->id_produit = $idProduit;
        $commande->quantite = $qte;
        $commande->date = now();
        $commande->save();

        return response()->json([
            'status' => "Commande créée",
            'data' => $commande,
        ]);
    }

    function addCommandeJSON(Request $request)
    {
        $commande = new Commande();
        $commande->id_client = $request->json('idClient');
        $commande->id_produit = $request->json('idProduit');
        $commande->quantite = $request->json('qte');
        $commande->date = now();
        $commande->save();

        return response()->json([
            'status' => "Commande créée",
            'data' => $commande,
        ]);
    }

    function listCommandes($idClient)
    {
        $client = Client::find($idClient);
        if ($client == null) {
            return response()->json(['error' => "Client $idClient inexistant"], 404);
        }

        return response()->json([
            'status' => "Commandes du client $idClient",
            'data' => $client->commandes()->get(),
        ]);
    }

    function listCommandesProduits(Request $request)
    {
        if (!$request->isJson()) {
            return response()->json(['error' => 'Requête JSON attendue'], 400);
        }
        $idClient = $request->json('idClient');
        $client = Client::find($idClient);
        if ($client == null) {
            return response()->json(['error' => "Client $idClient inexistant"], 404);
        }

        return response()->json([
            'status' => "Commandes du client $idClient avec les produits",
            'data' => $client->commandes()->with('produit')->get(),
        ]);
    }

    function deleteCommande(Request $request)
    {
        if (!$request->isJson()) {
            return response()->json(['error' => 'Requête JSON attendue'], 400);
        }
        $idCommande = $request->json('idCommande');
        if ($idCommande == null) {
            return response()->json(['error' => 'Identifiant de commande manquant'], 400);
        }
        if (Commande::destroy($idCommande) == 0) {
            return response()->json(['error' => "Commande $idCommande inexistante"], 404);
        }

        return response()->json(['status' => "Commande $idCommande supprimée"]);
    }
}
