<?php

namespace App\Controllers;

use App\Models\EspaceModel;

class EspaceController extends Controller
{
    public function index(): void
    {
        $espaces = (new EspaceModel())->findAll();
        // Bornes des deux curseurs de filtre
        $maxCapacite = $espaces ? max(array_column($espaces, 'capacite')) : 1;
        $maxTarif = $espaces ? (int) ceil(max(array_column($espaces, 'tarif_horaire'))) : 1;
        $this->render('espace/index', [
            'espaces' => $espaces,
            'maxCapacite' => $maxCapacite,
            'maxTarif' => $maxTarif,
        ]);
    }
}
