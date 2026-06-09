<?php
/**
 * Front Controller (Entry Point) met PSR-4 Autoloading
 * * Dit is het enige bestand dat direct via de browser toegankelijk is (document root).
 */

// Foutopsporing aanzetten voor de ontwikkelomgeving (niet voor productie!)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 1. Laad de Composer autoloader in. 
// Dit bestand vervangt alle eerdere 'require_once' regels voor onze klassen.
// Let op: studenten moeten eerst 'composer dump-autoload' of 'composer install' hebben gedraaid!
require_once __DIR__ . '/../vendor/autoload.php';

// We importeren de klassen via hun specifieke Namespace (ingesteld in composer.json)
use App\Config\Database;
use App\Controllers\GameController;

// 2. Database connectie opzetten
// Door de 'use' statement hierboven, weet PHP precies in welk bestand de Database klasse staat.
$database = new Database();
$dbConnection = $database->getConnection();

// 3. Applicatie logica starten via de Controller
$controller = new GameController($dbConnection);
$controller->handleRequest();