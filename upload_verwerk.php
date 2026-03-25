<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require 'includes/config.php';

$resultaat = "";

/*** TEST ***/
//print_r($_POST);
//echo "<br>";
//print_r($_FILES);

/*** UPLOAD ***/

// Check of er data is ontvangen
if (isset($_POST['titel'])) {
    $titel = htmlspecialchars($_POST['titel']);
} else {
    $error = "Er is geen titel opgegeven.";
}
if (isset($_FILES['afbeelding'])) {
    $afb = $_FILES["afbeelding"];
} else {
    $error = "Er is geen afbeelding opgegeven.";
}
if (isset($_POST['auteur'])) {
    $auteur = htmlspecialchars($_POST['auteur']);
} else {
    $error = "Er is geen auteur opgegeven.";
}

$naam = $afb["name"];
$tn_map = "thumbnails";
$temp_naam = $afb["tmp_name"];
$map = "files";

if(move_uploaded_file($temp_naam, $map . "/" . $naam)){
    $resultaat = "Bestand met titel {$naam} is ge-upload!";

    try {
        $query = "INSERT INTO `gd_files` (Titel, Bestand, Auteur) VALUES (:titel, :bestand, :auteur)";

        $stmt = $pdo->prepare($query);
        $stmt->execute([
            "titel" => $titel,
            "bestand" => $naam,
            "auteur" => $auteur
        ]);

        $result = $stmt->rowCount();
    } catch (PDOException $e) {
        $error = $e->getMessage();
    }

    if ($afb["type"] == "image/jpeg") {
        $info = getimagesize($map."/".$naam);

        $origineel = imagecreatefromjpeg($map."/".$naam);

        $thumb = imagecreatetruecolor(100, 100);

        if(imagecopyresampled($thumb, $origineel, 0, 0, 0, 0, 100, 100, $info[0], $info[1]))
        {
            $resultaat .= "origineel in thumb geplaatst <br/>";
        }

        if(imagejpeg($thumb, $tn_map ."/tn_".$naam, 100)){
            $resultaat .= "Thumbnail gemaakt:".$tn_map."/tn_".$naam;
        }

        imagedestroy($thumb);
        imagedestroy($origineel);
    } else if ($afb["type"] == "image/png") {
        $info = getimagesize($map."/".$naam);

        $origineel = imagecreatefrompng($map."/".$naam);

        $thumb = imagecreatetruecolor(100, 100);

        if(imagecopyresampled($thumb, $origineel, 0, 0, 0, 0, 100, 100, $info[0], $info[1]))
        {
            $resultaat .= "origineel in thumb geplaatst <br/>";
        }

        if(imagepng($thumb, $tn_map ."/tn_".$naam, 100)){
            $resultaat .= "Thumbnail gemaakt:".$tn_map."/tn_".$naam;
        }

        imagedestroy($thumb);
        imagedestroy($origineel);
    } else if ($afb["type"] == "image/gif") {
        $info = getimagesize($map."/".$naam);

        $origineel = imagecreatefromgif($map."/".$naam);

        $thumb = imagecreatetruecolor(100, 100);

        if(imagecopyresampled($thumb, $origineel, 0, 0, 0, 0, 100, 100, $info[0], $info[1]))
        {
            $resultaat .= "origineel in thumb geplaatst <br/>";
        }

        if(imagegif($thumb, $tn_map ."/tn_".$naam)){
            $resultaat .= "Thumbnail gemaakt:".$tn_map."/tn_".$naam;
        }

        imagedestroy($thumb);
        imagedestroy($origineel);
    }

} else {
    $resultaat = "Bestand met titel {$naam} is niet ge-upload!";
}

include 'views/upload_verwerk_view.php';