<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Задание 4.2</title>
</head>
<body>
    <h2>№5</h2>
    <h3>Даны два числа. Проверьте, что первые цифры этих чисел совпадают.</h3>
<?php
       $sum = 30294;
    $sum2 = 358647;
    echo "$sum";
    ?>
    <br>
    <?php
    echo "$sum2";
    ?>
    <br>
    <?php
    if($sum[0] == $sum2[0]){
        echo "Совпадают";
    }else{
        echo "Не совпадают";
    }
    ?>
    <pre>
$sum = 3124513;
echo $sum;
$str = strlen($sum);
echo $str;
    </pre>
</body>
</html>