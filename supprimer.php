<?php
    include_once "connexion.php";
    $id = $_GET["id"];

    // 1. On récupère d'abord les infos pour avoir le nom de l'image
    $req_select = "SELECT image FROM articles WHERE id=$id LIMIT 1";
    $res_select = mysqli_query($conn, $req_select);
    $row = mysqli_fetch_assoc($res_select);
    
    if($row) {
        $imagepath = "images/{$row['image']}";
        // Supprimer le fichier du dossier si il existe
        if(file_exists($imagepath)){
            unlink($imagepath);
        }
    }

    // 2. On supprime l'enregistrement en base de données
    $req_delete = "DELETE FROM articles WHERE id = $id";
    $resultat = mysqli_query($conn, $req_delete);

    if ($resultat){
        header("location:index.php");
    }
?>