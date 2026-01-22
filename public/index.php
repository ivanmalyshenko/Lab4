<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Голосование</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h3>Ваш любимый язык программирования</h3>

        <form action="vote.php" method="post">
            <div class="radio-group">
                <label>
                    <input type="radio" name="language" value="cpp">
                    C++
                </label>

                <label>
                    <input type="radio" name="language" value="php">
                    PHP
                </label>

                <label>
                    <input type="radio" name="language" value="java">
                    Java
                </label>
            </div>

            <div class="button-row">
                <button type="submit" class="btn">Vote!</button>
            </div>
        </form>
    </div>
</body>
</html>
