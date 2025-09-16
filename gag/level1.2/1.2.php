<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Задание 1.2</title>
</head>
<body>
    <h2>№1</h2>
    <h3>Дано число. Выведите в консоль первую цифру этого числа.</h3>
    <?php
    $sum = 1234;
    echo "$sum";
    $str = (string) $sum;
    ?>
    <br>
    <?php
    echo $str[0];
    ?>
    <pre>
    $sum = 1234;
    echo "$sum";
    $str = (string) $sum;
    echo $str[0];
    </pre>
</body>
</html>