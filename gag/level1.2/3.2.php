<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Задание 3.2</title>
</head>
<body>
    <h2>№3</h2>
    <h3>Дано число. Выведите в консоль сумму первой и последней цифры этого числа.</h3>
   <?php
$sum = 1234;
echo $sum;
$str = (string) $sum;
$first = (int) $str[0];
$last = (int) $str[strlen($str) - 1];
?>
<br>
<?php
echo $last . " + " . $first . " = " . ($last + $first);
?>
    <pre>
$sum = 1234;
echo $sum;
$str = (string) $sum;
$first = (int) $str[0];
$last = (int) $str[strlen($str) - 1];
echo $last . " + " . $first . " = " . ($last + $first);
    </pre>
</body>
</html>