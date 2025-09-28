<?php
// Test de conexión a la base de datos
header("Content-Type: text/plain; charset=UTF-8");

$servidor = "localhost";
$usuario = "root";
$contrasena = "";
$base_datos = "clinica_db";

try {
    echo "Intentando conectar a la base de datos...\n";
    
    // Primero verificar conexión sin base de datos
    $conexion = new mysqli($servidor, $usuario, $contrasena);
    if ($conexion->connect_error) {
        throw new Exception("Error de conexión MySQL: " . $conexion->connect_error);
    }
    
    echo "✓ Conexión a MySQL exitosa\n";
    
    // Verificar si la base de datos existe
    $result = $conexion->query("SHOW DATABASES LIKE 'clinicadb'");
    if ($result->num_rows == 0) {
        echo "⚠ La base de datos 'clinica_db' no existe. Creándola...\n";
        
        // Crear la base de datos
        $conexion->query("CREATE DATABASE clinicadb");
        echo "✓ Base de datos 'clinica_db' creada\n";
    } else {
        echo "✓ La base de datos 'clinicadb' existe\n";
    }
    
    // Conectar a la base de datos específica
    $conexion->select_db($base_datos);
    $conexion->set_charset("utf8");
    
    // Verificar si las tablas existen
    $tables = $conexion->query("SHOW TABLES");
    echo "Tablas encontradas:\n";
    while ($row = $tables->fetch_array()) {
        echo "  - " . $row[0] . "\n";
    }
    
    // Si no hay tablas, crear la estructura básica
    if ($tables->num_rows == 0) {
        echo "⚠ No se encontraron tablas. Creando estructura...\n";
        
        // Crear tabla pacientes
        $sql_pacientes = "CREATE TABLE pacientes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nombre VARCHAR(255) NOT NULL,
            documento VARCHAR(50) NOT NULL UNIQUE,
            telefono VARCHAR(20) NOT NULL,
            correo VARCHAR(255) NULL,
            fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        
        if ($conexion->query($sql_pacientes)) {
            echo "✓ Tabla 'pacientes' creada\n";
        } else {
            echo "✗ Error creando tabla 'pacientes': " . $conexion->error . "\n";
        }
        
        // Crear tabla citas
        $sql_citas = "CREATE TABLE citas (
            id INT AUTO_INCREMENT PRIMARY KEY,
            paciente_id INT NOT NULL,
            fecha DATE NOT NULL,
            hora TIME NOT NULL,
            odontologo VARCHAR(255) NOT NULL,
            estado ENUM('pendiente', 'completada', 'cancelada') DEFAULT 'pendiente',
            fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (paciente_id) REFERENCES pacientes(id) ON DELETE CASCADE
        )";
        
        if ($conexion->query($sql_citas)) {
            echo "✓ Tabla 'citas' creada\n";
        } else {
            echo "✗ Error creando tabla 'citas': " . $conexion->error . "\n";
        }
    }
    
    echo "\n✓ Todo configurado correctamente!";
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage();
}
?>