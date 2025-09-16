<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Задание 1</title>
</head>
<body>
    <h2>№1</h2>
    <h3>Дано число. Проверьте, отрицательное оно или нет. Выведите об этом информацию в консоль.</h3>
    <?php
    $sum = -3;
    echo "$sum";
    ?>
    <br>
    <?php
    if($sum > 0){
        echo "Положительное";
    }else{
        echo "Отрицательное";
    }
    ?>
    <pre>
    $sum = -3;
    echo "$sum";
    if($sum > 0){
        echo "Положительное";
    }else{
        echo "Отрицательное";
    }
    </pre>
    <a href="../index.html"></a>
</body>
</html>