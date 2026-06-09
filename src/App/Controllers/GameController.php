<?php
namespace App\Controllers;

// Importeer het Game model zodat we deze kunnen gebruiken
use App\Models\Game;

/**
 * Game Controller
 * * De dirigent van onze applicatie. Deze klasse kijkt naar wat de gebruiker 
 * wil doen (GET/POST verzoeken), vraagt data aan het Model, en stuurt 
 * de resultaten door naar de View.
 */
class GameController {
    private $gameModel;

    public function __construct($db) {
        // De Game klasse wordt nu correct gevonden dankzij de 'use' statement bovenaan
        $this->gameModel = new Game($db);
    }

    public function handleRequest() {
        $bericht = '';
        $editMode = false;
        $editGame = ['id' => '', 'titel' => '', 'genre' => '', 'release_jaar' => ''];

        // 1. Verwerk POST acties (Data wijzigen)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $actie = $_POST['actie'] ?? '';

            if ($actie === 'create') {
                $this->gameModel->create($_POST['titel'], $_POST['genre'], (int)$_POST['release_jaar']);
                $bericht = "Game succesvol toegevoegd!";
            } 
            elseif ($actie === 'update') {
                $this->gameModel->update((int)$_POST['id'], $_POST['titel'], $_POST['genre'], (int)$_POST['release_jaar']);
                $bericht = "Game succesvol bijgewerkt!";
            } 
            elseif ($actie === 'delete') {
                $this->gameModel->delete((int)$_POST['id']);
                $bericht = "Game verwijderd uit de collectie.";
            }
        }

        // 2. Verwerk GET acties (Data ophalen voor formulieren)
        if (isset($_GET['edit'])) {
            $gameData = $this->gameModel->getById((int)$_GET['edit']);
            if ($gameData) {
                $editMode = true;
                $editGame = $gameData;
            } else {
                $bericht = "Opgevraagde game niet gevonden.";
            }
        }

        // 3. Haal alle data op voor de lijst
        $games = $this->gameModel->getAll();

        // 4. Laad de View in en geef de variabelen door
        // We gaan hier er vanuit dat de weergave buiten de src/ map leeft, in views/
        require_once __DIR__ . '/../../../views/index.view.php';
    }
}