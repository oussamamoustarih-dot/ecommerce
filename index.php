<?php 
include_once "connexion.php"; 
$sql = "SELECT * FROM articles"; 
$resultat = mysqli_query($conn,$sql); 
?> 

<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>OUSSAMA STORE</title>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">OUSSAMA STORE</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Articles</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Categories</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <a href="ajouter.php" class="btn btn-primary">Ajouter un Article</a>
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Code Client</th>
                    <th scope="col">Code Article</th>
                    <th scope="col">Image Article</th>
                    <th scope="col">Nom Article</th>
                    <th scope="col">Catégorie</th>
                    <th scope="col">Description</th>
                    <th scope="col">Prix</th>
                    <th scope="col">En Stock</th>
                    <th scope="col">Quantité</th>
                    <th colspan="3" scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php
                // Début de la boucle pour afficher les données
                while($row = mysqli_fetch_assoc($resultat)){ ?>
                <tr>
                    <th scope="row"><?php echo $row["id"]?></th>
                    <td><?php echo $row["codea"]?></td>
                    <td><img src="<?php echo "images/".$row['image'];?>"width="150px" alt="Disque Dur 4TB HIKVISION"></td>
                    <td><?php echo $row["nom"]?></td>
                    <td><?php echo $row["categorie"]?></td>
                    <td><?php echo $row["description"]?></td>
                    <td><?php echo $row["prix"]?></td>
                    <td><?php echo $row["enstock"]?></td>
                    <td><?php echo $row["quantite"]?></td>
                    <td><a href="" class="btn btn-info">Afficher</a></td>
                    <td><a href="modifier.php?id=<?php echo $row["id"] ?>" class="btn btn-danger">Modifier</a></td>
                    <td><a href="supprimer.php?id=<?php echo $row["id"] ?>" class="btn btn-danger">Supprimer</a></td>
                </tr>
                <?php
                //fin de la boucle
                }
                ?>
            </tbody>
        </table>
    </div>
    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    -->
</body>

</html>
         