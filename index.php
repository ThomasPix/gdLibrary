<?php
require 'includes/config.php';

$map = "files";
$tn_map = "thumbnails";

try {
    $query = "SELECT * FROM `gd_files`";

    $stmt = $pdo->prepare($query);
    $stmt->execute();

    $result = $stmt->fetchAll();

    $aantalRijen = count($result);

} catch (PDOException $e) {
    $error = $e->getMessage();
}

include 'views/index_view.php';