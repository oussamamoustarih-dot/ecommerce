<?php
if (isset($_POST['Enregistrer'])){
    // var_dump($_POST);
    // die();
    // 1 recuperation et securiser les données saisies
    $codea = htmlspecialchars($_POST['codea']);
    // traitement image
    $nomfichier = $_FILES["image"]["name"];
    $sizefichier = $_FILES["image"]["size"];
    $typefichier = $_FILES["image"]["type"];
    $nomtempfichier = $_FILES["image"]["tmp_name"];
    $chemin = "/images";
    move_uploaded_file($_FILES["image"]["tmp_name"], "images/$nomfichier");
    // les autres champs
    $nom = htmlspecialchars($_POST['nom']);
    $categorie = htmlspecialchars($_POST['categorie']);
    $description = htmlspecialchars($_POST['description']);
    $prix = htmlspecialchars($_POST['prix']);
    $enstock = htmlspecialchars($_POST['enstock']);
    $quantite = htmlspecialchars($_POST['quantite']);

    include_once "connexion.php";

    //creation de la requette

    $req = "INSERT INTO articles (codea,image,nom,categorie,description,prix,enstock,quantite) VALUES ('$codea','$nomfichier','$nom','$categorie','$description','$prix','$enstock','$quantite')";

    $resultat = mysqli_query($conn,$req);
    if($resultat){
        header("location:index.php");
    }
}
?>    
<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Ajouter Article</title>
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
        <h3>Ajouter un Article</h3>
        <form action="" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="codea" class="form-label">Code Article</label>
                <input type="text" class="form-control" id="codea" name="codea">
            </div>
            <div class="mb-3">
                <label for="image" class="form-label">Image</label>
                <input type="file" class="form-control" id="image" name="image">
            </div>
            <div class="mb-3">
                <label for="noma" class="form-label">Nom Article</label>
                <input type="text" class="form-control" id="nom" name="nom">
            </div>
            <div class="mb-3">
                <select class="form-select" name="categorie">
                    <option>Selectionner une Categorie</option>
                    <option value="Accessoires">Stockage</option>
                    <option value="Informatique">Accessoires</option>
                    <option value="Accessoires">Ordinateur portable</option>
                </select>
            </div>
            <div class="mb-3">
                <div class="form-floating">
                    <textarea class="form-control" id="description" name="description"></textarea>
                    <label for="description">Description</label>
                </div>
            </div>
            <div class="mb-3">
                <label for="prix" class="form-label">Prix de l'article</label>
                <input type="number" class="form-control" id="prix" name="prix">
            </div>

    <div class="mb-3">
           <label class="form-label">En stock ?</label>

           <div class="form-check">
        <input class="form-check-input" type="radio" name="enstock" id="stock_non" value="1">
        <label class="form-check-label" for="stock_non">Oui</label>
        </div>

           <div class="form-check">
            <input class="form-check-input" type="radio" name="enstock" id="stock_oui" value="0" checked>
           <label class="form-check-label" for="stock_oui">Non</label>
          </div>
        
    </div>

            <div class="mb-3">
                <label for="quantite" class="form-label">Quantité</label>
                <input type="number" class="form-control" id="quantite" name="quantite">
            </div>
            <button type="submit" class="btn btn-primary" name="Enregistrer">Enregistrer</button>
        </form>
    </div>
    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>

