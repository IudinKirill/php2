<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Задание 4</title>
</head>
<body>
<h2>№4</h2>
    <h3>Дано число. Проверьте, четное оно или нет.</h3>
    <?php
    $sum = 5;
    echo "$sum";
    ?>
    <br>
    <?php
    $rez = $sum % 2 == 0 ? "Чётное" : "Не чётное";
    echo "$rez";
    ?>
    <pre>
    $sum = 5;
    echo "$sum";
    $rez = $sum % 2 == 0 ? "Чётное" : "Не чётное";
    echo "$rez";
    </pre>
</body>
</html>
