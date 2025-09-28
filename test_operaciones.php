<?php
// Headers CORS
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Content-Type: application/json; charset=UTF-8");

include "db.php";

echo "<h1>Prueba de Operaciones de Pacientes</h1>";

// Verificar si hay pacientes en la base de datos
echo "<h2>1. Lista de Pacientes Actual:</h2>";
$result = $conexion->query("SELECT * FROM pacientes ORDER BY id");
$pacientes = $result->fetch_all(MYSQLI_ASSOC);

if (empty($pacientes)) {
    echo "<p>❌ No hay pacientes en la base de datos. Agrega algunos primero.</p>";
} else {
    echo "<table border='1' style='border-collapse: collapse; margin-bottom: 20px;'>";
    echo "<tr><th>ID</th><th>Nombre</th><th>Documento</th><th>Teléfono</th><th>Correo</th></tr>";
    foreach ($pacientes as $paciente) {
        echo "<tr>";
        echo "<td>{$paciente['id']}</td>";
        echo "<td>{$paciente['nombre']}</td>";
        echo "<td>{$paciente['documento']}</td>";
        echo "<td>{$paciente['telefono']}</td>";
        echo "<td>{$paciente['correo']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Si hay pacientes, hacer pruebas
    $primerPaciente = $pacientes[0];
    $idPrueba = $primerPaciente['id'];
    
    echo "<h2>2. Prueba de Actualización (PUT):</h2>";
    echo "<p>Actualizando paciente ID: {$idPrueba}</p>";
    
    // Simular petición PUT
    $datosUpdate = [
        'id' => $idPrueba,
        'nombre' => $primerPaciente['nombre'] . ' (Actualizado)',
        'documento' => $primerPaciente['documento'],
        'telefono' => $primerPaciente['telefono'],
        'correo' => $primerPaciente['correo'] . ' (test)'
    ];
    
    // Simular PUT request
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "http://10.1.174.171/odontologia/Clinica-PHP-RNative/pacientes.php");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($datosUpdate));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Content-Length: ' . strlen(json_encode($datosUpdate))
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    echo "<p><strong>Respuesta PUT:</strong></p>";
    echo "<pre>HTTP Code: {$httpCode}</pre>";
    echo "<pre>{$response}</pre>";
    
    echo "<h2>3. Verificar actualización:</h2>";
    $result = $conexion->query("SELECT * FROM pacientes WHERE id = {$idPrueba}");
    $pacienteActualizado = $result->fetch_assoc();
    if ($pacienteActualizado) {
        echo "<p>✅ Paciente después de actualizar:</p>";
        echo "<pre>" . print_r($pacienteActualizado, true) . "</pre>";
    }
    
    // Crear un paciente de prueba para eliminar
    echo "<h2>4. Crear paciente de prueba para eliminar:</h2>";
    $stmt = $conexion->prepare("INSERT INTO pacientes (nombre, documento, telefono, correo) VALUES (?, ?, ?, ?)");
    $nombre = "Paciente Prueba DELETE";
    $documento = "999999999";
    $telefono = "999-999-999";
    $correo = "delete@test.com";
    $stmt->bind_param("ssss", $nombre, $documento, $telefono, $correo);
    
    if ($stmt->execute()) {
        $idEliminar = $conexion->insert_id;
        echo "<p>✅ Paciente creado para prueba con ID: {$idEliminar}</p>";
        
        echo "<h2>5. Prueba de Eliminación (DELETE):</h2>";
        
        // Simular DELETE request
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "http://10.1.174.171/odontologia/Clinica-PHP-RNative/pacientes.php?id={$idEliminar}");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        echo "<p><strong>Respuesta DELETE:</strong></p>";
        echo "<pre>HTTP Code: {$httpCode}</pre>";
        echo "<pre>{$response}</pre>";
        
        // Verificar eliminación
        echo "<h2>6. Verificar eliminación:</h2>";
        $result = $conexion->query("SELECT * FROM pacientes WHERE id = {$idEliminar}");
        if ($result->num_rows == 0) {
            echo "<p>✅ El paciente fue eliminado correctamente</p>";
        } else {
            echo "<p>❌ El paciente aún existe en la base de datos</p>";
        }
    } else {
        echo "<p>❌ Error al crear paciente de prueba: " . $conexion->error . "</p>";
    }
}

echo "<h2>7. Lista Final de Pacientes:</h2>";
$result = $conexion->query("SELECT * FROM pacientes ORDER BY id");
$pacientesFinal = $result->fetch_all(MYSQLI_ASSOC);

if (empty($pacientesFinal)) {
    echo "<p>No hay pacientes en la base de datos.</p>";
} else {
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>ID</th><th>Nombre</th><th>Documento</th><th>Teléfono</th><th>Correo</th></tr>";
    foreach ($pacientesFinal as $paciente) {
        echo "<tr>";
        echo "<td>{$paciente['id']}</td>";
        echo "<td>{$paciente['nombre']}</td>";
        echo "<td>{$paciente['documento']}</td>";
        echo "<td>{$paciente['telefono']}</td>";
        echo "<td>{$paciente['correo']}</td>";
        echo "</tr>";
    }
    echo "</table>";
}

$conexion->close();
?>