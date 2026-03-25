<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Detailpagina</title>
    <link href="images/trains.jpg" rel="icon">
    <link href="css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
</head>
<body>
<div class="parent container d-flex justify-content-center align-items-center h-100">
    <div class="child display-6"> <div class="container mt-5">
            <strong>Titel:</strong> <?= $resultaat['Titel'] ?><br>
            <strong>Auteur:</strong> <?= $resultaat['Auteur'] ?><br><br>
            <img src="<?=$map.'/'.$resultaat['Bestand']?>" class="card-img-top" height="300px"/><br><br>
            <button class="btn btn-primary" onclick="window.location = 'index.php'">terug</button>
        </div></div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
</body>
</html>