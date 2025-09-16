<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Задание 6</title>
</head>
<body>
    <h2>№6</h2>
    <h3>Дано слово. Получите его последнюю букву. Если слово заканчивается на мягкий знак, то получите предпоследнюю букву. </h3>
       <?php 
    $sum = "Голубь";
    echo $sum;
    $last = mb_substr($sum, mb_strlen($sum) - 1, 1);
    $last2 = mb_substr($sum, mb_strlen($sum) - 2, 1)
    ?>
    <br>
    <?php
if($last == 'ь'){
    echo $last2;
}else{
    echo $last;
}
?>
    <pre>
    $sum = "Голубь";
    echo $sum;
    $last = mb_substr($sum, mb_strlen($sum) - 1, 1);
    $last2 = mb_substr($sum, mb_strlen($sum) - 2, 1)
if($last == 'ь'){
    echo $last2;
}else{
    echo $last;
}
    </pre>
</body>
</html>