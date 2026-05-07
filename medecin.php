<?php

include("config.php");

if(isset($_POST['add'])){
$nom = $_POST['nom'];
$spec = $_POST['specialite'];
$tel = $_POST['telephone'];

mysqli_query($conn,"INSERT INTO medecin(nom,specialite,telephone)
VALUES('$nom','$spec','$tel')");

}
?>
<link rel="stylesheet" href="style.css">

<div class="navbar">
    <div class="menu">
        <a href="index.php">Accueil</a>
        <a href="patient.php">Patients</a>
        <a href="rdv.php">Rendez-vous</a>
    </div>
</div>
<h2>Ajouter Médecin</h2>


<form method="POST">
Nom: <input type="text" name="nom"><br>
Spécialité: <input type="text" name="specialite"><br>
Téléphone: <input type="text" name="telephone"><br>
<button name="add">Ajouter</button>
</form>

<h2>Liste Médecins</h2>

<?php

if(isset($_GET['del'])){
    $id = $_GET['del'];
    mysqli_query($conn, "DELETE FROM medecin WHERE id = $id");
    
    echo "<script>alert('Médecin supprimé !'); window.location.href='medecin.php';</script>";
}
?>


<?php
$res = mysqli_query($conn,"SELECT * FROM medecin");
while($row = mysqli_fetch_assoc($res)){
    echo "<div class='list' style='border-bottom: 1px solid #ddd; padding: 10px;'>";
    echo "<p><strong>Nom:</strong> ".$row['nom']."</p>";
    echo "<p><strong>Téléphone:</strong> ".$row['telephone']."</p>";
    echo "<p><strong>Spécialité:</strong> ".$row['specialite']."</p>";

    echo "<a href='medecin.php?del=".$row['id']."' 
        onclick=\"return confirm('Êtes-vous sûr de vouloir supprimer ce médecin ?');\" 
        style='color: #e74c3c; text-decoration: none; font-weight: bold;'>
        Supprimer
        </a>";
    
    echo "</div>";


}
?>