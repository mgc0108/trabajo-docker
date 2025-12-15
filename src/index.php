<?php
echo "<h1>¡Hola! Entorno Docker funcionando correctamente.</h1>";

//intento conexión a la base de datos usando las variables de entorno
//el host es el nombre del servicio en docker-compose (db)
$conn = new mysqli('db', $_ENV['MYSQL_USER'], $_ENV['MYSQL_PASSWORD'], $_ENV['MYSQL_DATABASE']);

if ($conn->connect_error) {
    echo "<p style='color:red'>Error de conexión a MySQL: " . $conn->connect_error . "</p>";
} else {
    echo "<p style='color:green'>Conexión exitosa a MySQL (Base de datos: " . $_ENV['MYSQL_DATABASE'] . ")</p>";
}
?>