<?php 
include 'layouts/header.php'; 

// Controller laden und ausführen
require_once 'controllers/RechnerController.php';
$controller = new RechnerController();
$controller->handleRequest();

include 'layouts/footer.php'; 
?>