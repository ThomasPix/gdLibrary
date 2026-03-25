<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Overzicht</title>
    <link href="css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
<header>
    <h1>Meme HOF</h1>
    <button class="btn btn-primary toevoeg" onclick="window.location = 'upload.html'">Toevoegen</button>
</header>
<?php if ($aantalRijen > 0) { ?>
    <div class="m-5 centered">
        <?php foreach ($result as $row) { ?>
            <div class="card" style="width: 18rem;">
                <img src="<?=$tn_map.'/'.'tn_'.$row['Bestand']?>" class="card-img-top" height="150px"/>
                <div class="card-body">
                    <h5 class="card-title"><?=$row["Titel"]?></h5>
                    <p>
                        <cite><?=$row["Auteur"]?></cite>
                    </p>
                    <p><button class="btn btn-primary" onclick="window.location = 'detail.php?Id=<?= $row["Id"] ?>'">detail</button></p>
                </div>
            </div>
        <?php } ?>
    </div>
<?php } else { ?>
    <p>Geen resultaten gevonden</p>
<?php } ?>
</body>
</html>