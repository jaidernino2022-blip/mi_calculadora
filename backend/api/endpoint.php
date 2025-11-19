<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *"); // Permite peticiones desde cualquier origen (ajusta si es necesario por seguridad)
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

include "../dbconexion/db_conexion.php";

$response = array('status' => 'error', 'message' => 'Petición inválida.');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Leer el cuerpo de la petición en formato JSON
    $data = json_decode(file_get_contents("php://input"));

    if (isset($data->numero1) && isset($data->numero2) && isset($data->operacion)) {

        $n1 = $data->numero1;
        $n2 = $data->numero2;
        $op = $data->operacion;
        $res = 0;

        // Validar que los números sean numéricos
        if (!is_numeric($n1) || !is_numeric($n2)) {
            $response['message'] = 'Los valores deben ser numéricos.';
            echo json_encode($response);
            exit;
        }

        switch ($op) {
            case '+':
                $res = $n1 + $n2;
                break;
            case '-':
                $res = $n1 - $n2;
                break;
            case '*':
                $res = $n1 * $n2;
                break;
            case '/':
                if ($n2 != 0) {
                    $res = $n1 / $n2;
                } else {
                    $response['message'] = 'Error: División por cero.';
                    echo json_encode($response);
                    exit;
                }
                break;
            default:
                $response['message'] = 'Operación no válida.';
                echo json_encode($response);
                exit;
        }

        // Usar sentencias preparadas para prevenir inyección SQL
        $sql = "INSERT INTO operaciones (numero1, numero2, operacion, resultado) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ddsd", $n1, $n2, $op, $res);

        if (mysqli_stmt_execute($stmt)) {
            $response['status'] = 'success';
            $response['message'] = 'Operación guardada correctamente.';
            $response['resultado'] = $res;
        } else {
            $response['message'] = "Error al guardar la operación: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    }
}

echo json_encode($response);
?>