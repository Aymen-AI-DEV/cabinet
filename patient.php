<?php
include("config.php");

if(isset($_POST['add'])){
$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$tel = $_POST['telephone'];}
if (empty($nom) || empty($prenom) || empty($tel)) {
    echo "<script>alert('Veuillez remplir tous les champs.');</script>";
} else {
mysqli_query($conn,"INSERT INTO patient(nom,prenom,telephone)
VALUES('$nom','$prenom','$tel')");
}
?>
<link rel="stylesheet" href="style.css">
<div class="navbar">
    <div class="menu">
        <a href="index.php">Accueil</a>
        <a href="medecin.php">Medecin</a>
        <a href="rdv.php">Rendez-vous</a>
    </div>
</div>
<h2>Ajouter Patient</h2>
<form method="POST">
Nom: <input type="text" name="nom"><br>
Prénom: <input type="text" name="prenom"><br>
Téléphone: <input type="text" name="telephone"><br>
<button name="add">Ajouter</button>
</form>

<h2>Liste Patients</h2>

<?php

if(isset($_GET['del'])){
    $id = $_GET['del'];
    mysqli_query($conn, "DELETE FROM patient WHERE id = $id");
    
    echo "<script>alert('Patient supprimé !'); window.location.href='patient.php';</script>";
}
?>



<?php
$res = mysqli_query($conn,"SELECT * FROM patient");
while($row = mysqli_fetch_assoc($res)){
    echo "<div class='list' style='border-bottom: 1px solid #ddd; padding: 10px;'>";
    echo "<p><strong>Nom:</strong> ".$row['nom']."</p>";
    echo "<p><strong>Prénom:</strong> ".$row['prenom']."</p>";
    echo "<p><strong>Téléphone:</strong> ".$row['telephone']."</p>";

    echo "<a href='patient.php?del=".$row['id']."' 
        onclick=\"return confirm('Êtes-vous sûr de vouloir supprimer ce patient ?');\" 
        style='color: #e74c3c; text-decoration: none; font-weight: bold;'>
        Supprimer
        </a>";
    
    echo "</div>";
}
?>      
