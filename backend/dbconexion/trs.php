<?php
include "db_conexion.php";

if (isset($_POST['numero1']) && isset($_POST['numero2']) && isset($_POST['operacion'])) {

    $n1 = $_POST['numero1'];
    $n2 = $_POST['numero2'];
    $op = $_POST['operacion'];

    switch ($op) {
        case '+': $res = $n1 + $n2; break;
        case '-': $res = $n1 - $n2; break;
        case '*': $res = $n1 * $n2; break;
        case '/': $res = ($n2 != 0) ? $n1 / $n2 : 0; break;
    }

    $sql = "INSERT INTO operaciones (numero1, numero2, operacion, resultado)
            VALUES ('$n1', '$n2', '$op', '$res')";

    if (mysqli_query($conn, $sql)) {
        echo "Operacion guardada correctamente";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

