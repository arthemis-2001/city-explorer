<h1>List of cities:</h1>

<ol>
    <?php foreach ($entries as $entry): ?>
        <li>
            <?= escape($entry->city) ?> (<?= escape($entry->country) ?>)
        </li>
    <?php endforeach; ?>
</ol>
