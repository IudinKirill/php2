<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Задание 2.3</title>
</head>
<body>
    <h2>№2</h2>
    <h3>Даны два целых числа. Проверьте, что первое число без остатка делится на второе.
</h3>
<?php
$sum = 15;
$sum2 = 5;
echo $sum;
?>
<?php
echo $sum2;
if ($sum2 == 0) {
echo "Ошибка";
}elseif($sum % $sum2 == 0) {
echo "есть остаток";
}else{
    echo "нет";
}
?>
    <pre>
    $sum = "ab";
    echo $sum;
if($sum > 1){
    echo $sum[strlen($sum) - 2];
}else{};
    </pre>
</body>
</html>