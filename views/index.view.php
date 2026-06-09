<?php
/**
 * View: Index
 */
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GLR Game Collectie Beheer (PSR-4 Editie)</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 font-sans p-6 md:p-12">

    <div class="max-w-5xl mx-auto">
        <header class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h1 class="text-3xl font-bold text-indigo-700">GLR Game Collectie</h1>
                <p class="text-slate-500 font-medium tracking-wide">MVC & PSR-4 Architectuur - MBO 4 CSD</p>
            </div>
            <?php if (!empty($bericht)): ?>
                <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 px-4 py-3 rounded shadow-sm w-full md:w-auto">
                    <span class="block sm:inline font-medium"><?php echo htmlspecialchars($bericht); ?></span>
                </div>
            <?php endif; ?>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Linker Kolom: Formulier -->
            <div class="lg:col-span-1 bg-white p-6 rounded-xl shadow-sm border border-slate-200 h-fit">
                <h2 class="text-xl font-semibold mb-5 text-slate-700 border-b pb-3">
                    <?php echo $editMode ? 'Game Bewerken' : 'Nieuwe Game'; ?>
                </h2>
                
                <form method="POST" action="index.php">
                    <input type="hidden" name="actie" value="<?php echo $editMode ? 'update' : 'create'; ?>">
                    
                    <?php if ($editMode): ?>
                        <input type="hidden" name="id" value="<?php echo $editGame['id']; ?>">
                    <?php endif; ?>

                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-slate-600 mb-2">Titel</label>
                        <input type="text" name="titel" required 
                               value="<?php echo htmlspecialchars($editGame['titel']); ?>"
                               class="w-full border border-slate-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-shadow">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-slate-600 mb-2">Genre</label>
                        <select name="genre" required class="w-full border border-slate-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-white transition-shadow">
                            <option value="">Selecteer een genre...</option>
                            <option value="Action RPG" <?php echo $editGame['genre'] === 'Action RPG' ? 'selected' : ''; ?>>Action RPG</option>
                            <option value="Shooter" <?php echo $editGame['genre'] === 'Shooter' ? 'selected' : ''; ?>>Shooter</option>
                            <option value="Platformer" <?php echo $editGame['genre'] === 'Platformer' ? 'selected' : ''; ?>>Platformer</option>
                            <option value="Strategy" <?php echo $editGame['genre'] === 'Strategy' ? 'selected' : ''; ?>>Strategy</option>
                            <option value="Sandbox" <?php echo $editGame['genre'] === 'Sandbox' ? 'selected' : ''; ?>>Sandbox</option>
                        </select>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-slate-600 mb-2">Release Jaar</label>
                        <input type="number" name="release_jaar" required min="1970" max="2030"
                               value="<?php echo htmlspecialchars($editGame['release_jaar']); ?>"
                               class="w-full border border-slate-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-shadow">
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2.5 px-4 rounded-lg w-full transition-colors shadow-sm">
                            <?php echo $editMode ? 'Wijzigingen Opslaan' : 'Game Toevoegen'; ?>
                        </button>
                        <?php if ($editMode): ?>
                            <a href="index.php" class="bg-slate-200 hover:bg-slate-300 text-slate-700 font-medium py-2.5 px-4 rounded-lg transition-colors text-center shadow-sm w-full sm:w-auto whitespace-nowrap">
                                Annuleren
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Rechter Kolom: Tabel -->
            <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <h2 class="text-xl font-semibold mb-5 text-slate-700 border-b pb-3">Collectie Overzicht</h2>
                
                <div class="overflow-x-auto">
                    <?php if (count($games) > 0): ?>
                        <table class="w-full text-left border-collapse min-w-full">
                            <thead>
                                <tr class="bg-slate-50 text-slate-500 text-sm uppercase tracking-wider">
                                    <th class="p-4 border-b font-semibold rounded-tl-lg">ID</th>
                                    <th class="p-4 border-b font-semibold">Titel</th>
                                    <th class="p-4 border-b font-semibold">Genre</th>
                                    <th class="p-4 border-b font-semibold">Jaar</th>
                                    <th class="p-4 border-b font-semibold text-right rounded-tr-lg">Acties</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php foreach ($games as $game): ?>
                                    <tr class="hover:bg-slate-50 transition-colors group">
                                        <td class="p-4 text-slate-400 text-sm">#<?php echo $game['id']; ?></td>
                                        <td class="p-4 font-semibold text-slate-800"><?php echo htmlspecialchars($game['titel']); ?></td>
                                        <td class="p-4">
                                            <span class="bg-indigo-50 text-indigo-700 text-xs px-3 py-1.5 rounded-full font-medium border border-indigo-100">
                                                <?php echo htmlspecialchars($game['genre']); ?>
                                            </span>
                                        </td>
                                        <td class="p-4 text-slate-600"><?php echo htmlspecialchars($game['release_jaar']); ?></td>
                                        <td class="p-4 flex justify-end gap-3 opacity-100 lg:opacity-70 group-hover:opacity-100 transition-opacity">
                                            <a href="index.php?edit=<?php echo $game['id']; ?>" class="text-indigo-600 hover:text-indigo-800 font-medium text-sm bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 rounded transition-colors">
                                                Bewerk
                                            </a>
                                            <form method="POST" action="index.php" onsubmit="return confirm('Weet je zeker dat je \'<?php echo addslashes($game['titel']); ?>\' wilt verwijderen?');">
                                                <input type="hidden" name="actie" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $game['id']; ?>">
                                                <button type="submit" class="text-rose-600 hover:text-rose-800 font-medium text-sm bg-rose-50 hover:bg-rose-100 px-3 py-1.5 rounded transition-colors">
                                                    Verwijder
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="text-center py-12 px-4">
                            <h3 class="text-sm font-medium text-slate-900">Geen games gevonden</h3>
                            <p class="mt-1 text-sm text-slate-500">Begin met het opbouwen van je collectie door een nieuwe game toe te voegen.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>

</body>
</html>