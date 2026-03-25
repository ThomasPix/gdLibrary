<?php
require 'includes/config.php';

$Id = $_GET['Id'];
$map = "files";

$query = "SELECT * FROM gd_files WHERE Id = :ID";
$stmt = $pdo->prepare($query);
$stmt->bindParam(':ID', $Id);
$stmt->execute();

$resultaten = $stmt->fetchAll();
$resultaat = $resultaten[0];

include 'views/detail_view.php';