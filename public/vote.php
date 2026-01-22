<?php
$filename = 'results.txt';

$languages = ['cpp' => 'C++', 'php' => 'PHP', 'java' => 'Java'];

$results = [];
foreach ($languages as $key => $name) {
    $results[$key] = 0;
}

if (file_exists($filename)) {
    $lines = file($filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        list($key, $count) = explode('|', $line);
        if (isset($results[$key])) {
            $results[$key] = (int)$count;
        }
    }
}

$message = '';
$isError = false;

if (isset($_POST['language']) && isset($languages[$_POST['language']])) {
    $choice = $_POST['language'];

    $results[$choice]++;

    $fp = fopen($filename, 'w');
    foreach ($results as $key => $count) {
        fwrite($fp, $key . '|' . $count . PHP_EOL);
    }
    fclose($fp);

    $message = 'Дякую за ваш голос!';
} else {
    $message = 'Ви не вибрали варіант відповіді.';
    $isError = true;
}

$totalVotes = array_sum($results);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Результати голосування</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h3>Результати голосування</h3>

        <p class="message <?php echo $isError ? 'message-error' : 'message-ok'; ?>">
            <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
        </p>

        <?php if ($totalVotes == 0): ?>
            <p>Поки що ніхто не проголосував.</p>
        <?php else: ?>
            <table class="results-table">
                <tr>
                    <th>Варіант</th>
                    <th>Голосів</th>
                    <th>Відсоток</th>
                </tr>
                <?php foreach ($results as $key => $count):
                    $percent = $totalVotes > 0 ? round($count / $totalVotes * 100, 1) : 0;
                ?>
                    <tr>
                        <td><?php echo $languages[$key]; ?></td>
                        <td><?php echo $count; ?></td>
                        <td><?php echo $percent; ?>%</td>
                    </tr>
                <?php endforeach; ?>
            </table>

            <p class="total-votes">Всего голосів: <?php echo $totalVotes; ?></p>
        <?php endif; ?>

        <div class="back-link">
            <a href="index.php">← Повернутися до голосування</a>
        </div>
    </div>
</body>
</html>
