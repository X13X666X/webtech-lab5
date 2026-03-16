<?php
// 1) 5 8 3 10 7 6
// 2) N = 3 2 5 1; 7 3 4; 6 9 8
// Іваненко 10 9 8; Петренко 7 6 5; Сидоренко 12 11 10

// Завдання 1
function avgIndexEven($arr) {

    $sum = 0;
    $count = 0;

    foreach ($arr as $i => $value) {

        if ($value % 2 == 0) {
            $sum += $i + 1;
            $count++;
        }

    }

    if ($count == 0) {
        return null;
    }

    return $sum / $count;
}

// Завдання 2
function fixMatrix($matrix, $n) {

    for ($i = 0; $i < $n; $i++) {

        $maxIndex = 0;

        for ($j = 1; $j < $n; $j++) {

            if ($matrix[$i][$j] > $matrix[$i][$maxIndex]) {
                $maxIndex = $j;
            }

        }

        $temp = $matrix[$i][$i];
        $matrix[$i][$i] = $matrix[$i][$maxIndex];
        $matrix[$i][$maxIndex] = $temp;

    }

    return $matrix;
}

// Завдання 3
function minAverageStudent($students) {

    $minAvg = PHP_FLOAT_MAX;
    $name = "";

    foreach ($students as $s) {

        $avg = ($s["physics"] + $s["math"] + $s["info"]) / 3;

        if ($avg < $minAvg) {
            $minAvg = $avg;
            $name = $s["name"];
        }

    }

    return [$name, $minAvg];
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Лабораторна робота</title>

<style>

body{
font-family:Arial;
margin:40px;
}

input{
margin:5px;
padding:5px;
}

button{
padding:6px 12px;
}

.result{
background:#f2f2f2;
padding:10px;
margin-top:15px;
}

</style>

</head>
<body>

<h2>Завдання 1</h2>

<form method="post">

Введіть елементи:<br>

<input type="text" name="vector">

<button type="submit" name="task1">Обчислити</button>

</form>

<?php

if (isset($_POST["task1"])) {

    $vector = array_map('intval', explode(" ", $_POST["vector"]));

    $result = avgIndexEven($vector);

    echo "<div class='result'>";

    if ($result === null) {

        echo "Парних елементів немає.";

    } else {

        echo "Середнє індексів парних елементів: $result";

    }

    echo "</div>";

}

?>

<hr>

<h2>Завдання 2</h2>

<form method="post">

N:<br>
<input type="number" name="n"><br>

Матриця:<br>

<input type="text" name="matrix" style="width:400px"><br>

<button type="submit" name="task2">Обчислити</button>

</form>

<?php

if (isset($_POST["task2"])) {

    $n = intval($_POST["n"]);

    $rows = explode(";", $_POST["matrix"]);

    $matrix = [];

    foreach ($rows as $r) {

        $matrix[] = array_map('intval', explode(" ", trim($r)));

    }

    $newMatrix = fixMatrix($matrix, $n);

    echo "<div class='result'>Нова матриця:<br>";

    foreach ($newMatrix as $row) {

        echo implode(" ", $row) . "<br>";

    }

    echo "</div>";

}

?>

<hr>

<h2>Завдання 3</h2>

<form method="post">

Введіть студентів:<br>

<input type="text" name="students" style="width:500px"><br>

<button type="submit" name="task3">Обчислити</button>

</form>

<?php

if (isset($_POST["task3"])) {

    $rows = explode(";", $_POST["students"]);

    $students = [];

    foreach ($rows as $r) {

        $parts = explode(" ", trim($r));

        if (count($parts) == 4) {

            $students[] = [

                "name" => $parts[0],
                "physics" => $parts[1],
                "math" => $parts[2],
                "info" => $parts[3]

            ];

        }

    }

    list($name, $avg) = minAverageStudent($students);

    echo "<div class='result'>";

    echo "Студент з найменшим середнім балом: <b>$name</b> (середній: $avg)";

    echo "</div>";

}

?>

</body>
</html>
