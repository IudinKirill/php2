<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Задание 3</title>
</head>
<body>
    <h2>№2</h2>
    <h3>Дана строка. Выведите в консоль последний символ строки. </h3>
    <?php
    $sum = "word";
    echo "$sum";
    ?>
    <br>
    <?php
    echo $sum[strlen($sum)- 1];
    ?>
    <pre>
    $sum = "word";
    echo "$sum";
    echo strlen("$sum");
    </pre>
</body>
</html>
