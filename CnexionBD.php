<?php
try {
    // Conexión a SQL Server con PDO
    $conexion = new PDO("sqlsrv:Server=TSUKIRO\\SQLEXPRESS;Database=PHCU", "TsukiroSama", "ChovaSama");
    
    // Configurar errores de PDO para lanzar excepciones
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Conectado correctamente a SQL Server";

} catch (PDOException $e) {
    // Captura de errores con mensaje claro
    echo "Error de conexión: " . $e->getMessage();
    exit; // Detener ejecución si hay error
}
?>




