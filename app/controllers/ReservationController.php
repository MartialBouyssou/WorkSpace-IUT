<?php

namespace App\Controllers;

use App\Models\EspaceModel;
use App\Models\ReservationModel;
use DateTime;
use PDOException;

class ReservationController extends Controller
{
    private const PRIX_ECRAN = 5;
    private const PRIX_CAFE = 3;
    private const TVA = 1.20;
    private EspaceModel $espaces;
    private ReservationModel $reservations;

    public function __construct()
    {
        $this->espaces = new EspaceModel();
        $this->reservations = new ReservationModel();
    }

    private function calculerPrix(float $tarif, int $duree, array $options): float
    {
        $total = $tarif * $duree;
        if (in_array('ecran', $options, true)) {
            $total += self::PRIX_ECRAN;
        }
        if (in_array('cafe', $options, true)) {
            $total += self::PRIX_CAFE * $duree;
        }
        return round($total * self::TVA, 2);
    }

    public function nouvelle(): void
    {
        $this->exigerConnexion();
        $this->render('reservation/index', [
            'espaces' => $this->espaces->findAll(),
            'errors' => [],
            'old' => ['espace_id' => (int) ($_GET['espace_id'] ?? 0), 'date' => '', 'duree' => 1, 'options' => []],
        ]);
    }

    public function enregistrer(): void
    {
        $this->exigerConnexion();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?c=Reservation&a=nouvelle');
        }
        $espaceId = (int) ($_POST['espace_id'] ?? 0);
        $date = $_POST['date_reservation'] ?? '';
        $duree = (int) ($_POST['duree'] ?? 0);
        $options = array_values(array_intersect((array) ($_POST['options'] ?? []), ['ecran', 'cafe']));
        $errors = [];
        $espace = $this->espaces->find($espaceId);
        if (!$espace) {
            $errors[] = 'Espace inconnu.';
        }
        $d = DateTime::createFromFormat('Y-m-d', $date);
        if (!$d || $d->format('Y-m-d') !== $date) {
            $errors[] = 'Date invalide.';
        } elseif ($date <= date('Y-m-d')) {
            $errors[] = 'La date doit être dans le futur.';
        }
        if ($duree < 1 || $duree > 8) {
            $errors[] = 'La durée doit être comprise entre 1 et 8 heures.';
        }
        if (!$errors && !$this->reservations->estDisponible($espaceId, $date)) {
            $errors[] = 'Cet espace est déjà réservé à cette date.';
        }
        if (!$errors) {
            try {
                $prix = $this->calculerPrix((float) $espace['tarif_horaire'], $duree, $options);
                $this->reservations->create(
                    $espaceId,
                    (int) $_SESSION['user_id'],
                    $date,
                    $duree,
                    implode(',', $options),
                    $prix
                );
                $montant = number_format($prix, 2, ',', ' ');
                $_SESSION['message'] = ['success' => "Réservation confirmée ($montant € TTC)."];
                $this->redirect('index.php?c=Reservation&a=mes');
            } catch (PDOException $e) {
                $errors[] = 'Cet espace vient d\'être réservé par quelqu\'un d\'autre.';
            }
        }
        $this->render('reservation/index', [
            'espaces' => $this->espaces->findAll(),
            'errors' => $errors,
            'old' => ['espace_id' => $espaceId, 'date' => $date, 'duree' => $duree, 'options' => $options],
        ]);
    }

    public function mes(): void
    {
        $this->exigerConnexion();
        $this->render('reservation/mes', [
            'reservations' => $this->reservations->findByUser((int) $_SESSION['user_id']),
        ]);
    }

    public function check(): void
    {
        $espaceId = (int) ($_GET['espace_id'] ?? 0);
        $date = $_GET['date'] ?? '';
        $d = DateTime::createFromFormat('Y-m-d', $date);
        if (!$espaceId || !$d || $d->format('Y-m-d') !== $date) {
            $this->json(['erreur' => 'Paramètres invalides'], 400);
        }
        $this->json(['disponible' => $this->reservations->estDisponible($espaceId, $date)]);
    }

    public function annuler(): void
    {
        if (!$this->estConnecte()) {
            $this->json(['success' => false, 'erreur' => 'Non connecté'], 401);
        }
        $data = $this->lireJson();
        $id = (int) ($data['id'] ?? 0);
        if ($this->reservations->deleteOwned($id, (int) $_SESSION['user_id'])) {
            $this->json(['success' => true]);
        }
        $this->json(['success' => false, 'erreur' => 'Réservation introuvable ou non autorisée'], 403);
    }
}
