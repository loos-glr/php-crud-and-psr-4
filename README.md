# GLR Game Collectie (PSR-4)

Kleine PHP MVC CRUD-applicatie voor het beheren van een gamecollectie.
Het project gebruikt Composer PSR-4 autoloading en een SQLite-database.

## Vereisten

- PHP 8.1 of hoger
- Composer
- (Optioneel) sqlite3 CLI, alleen nodig voor handmatige database-initialisatie

## Installatie en opstarten

1. Open een terminal in de projectmap.
2. Installeer dependencies:

   ```bash
   composer install
   ```

3. Herbouw autoload-bestanden (veilig om altijd uit te voeren):

   ```bash
   composer dump-autoload
   ```

4. Start de ingebouwde PHP-server:

   ```bash
   php -S localhost:8000 -t public
   ```

5. Open de applicatie:

   http://localhost:8000

## SQLite instantiëren

De app verwacht de SQLite-database op: src/games.sqlite

Methode A (aanbevolen, automatisch):
- Start de app en open de homepage een keer.
- De database en tabel worden automatisch aangemaakt door de Database-klasse.

Methode B (handmatig):

```bash
mkdir -p src
sqlite3 src/games.sqlite "CREATE TABLE IF NOT EXISTS games (id INTEGER PRIMARY KEY AUTOINCREMENT, titel TEXT NOT NULL, genre TEXT NOT NULL, release_jaar INTEGER NOT NULL);"
```

## Structuur (kort)

- public/index.php: front controller (entry point)
- src/App/Controllers: controllers
- src/App/Models: modellen
- src/App/Config: databaseconfiguratie
- views/: view templates
