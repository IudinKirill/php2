<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Задание 5</title>
</head>
<body>
    <h2>№5</h2>
    <h3>Даны два слова. Проверьте, что первые буквы этих слов совпадают.</h3>
    <?php
       $sum = "word";
    $sum2 = "winter";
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
       $sum = "word";
    $sum2 = "winter";
    echo "$sum";
    echo "$sum2";
    if($sum[0] == $sum2[0]){
        echo "Совпадают";
    }else{
        echo "Не совпадают";
    }
    </pre>
</body>
</html>