<?php

require_once './config/Database.php';
require_once './Controller/EstudanteController.php';

$db = new Database();
$conn = $db->getConnection();

$app = new EstudanteController($conn);
$app->index();


?>