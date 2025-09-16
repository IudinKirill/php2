<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Задание 1.3</title>
</head>
<body>
    <h2>№1</h2>
    <h3>Дана строка. Если в этой строке более одного символа, выведите в консоль предпоследний символ этой строки.
</h3>
<?php
    $sum = "ab";
    echo $sum;
?>
<?php
if($sum > 1){
    echo $sum[strlen($sum) - 2];
}else{};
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