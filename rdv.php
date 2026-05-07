<?php
include("config.php");

if(isset($_POST['add'])){
    $date = $_POST['date'];
    $id_med = $_POST['medecin'];
    $id_pat = $_POST['patient'];
    
    $today = date("Y-m-d");

    if($date < $today){
        echo "<script>alert('La date doit être future ou égale à aujourd\'hui.');</script>";
    } else { 
        mysqli_query($conn,"INSERT INTO rendezvous(date_rdv,id_medecin,id_patient)
        VALUES('$date','$id_med','$id_pat')");
        echo "<script>alert('Rendez-vous ajouté avec succès!');</script>";
    }
} 
?>

<link rel="stylesheet" href="style.css">
<div class="navbar">
    <div class="menu">
        <a href="index.php">Accueil</a>
        <a href="medecin.php">Médecin</a>
        <a href="patient.php">Patient</a>
    </div>
</div>

<h2>Ajouter Rendez-vous</h2>

<form method="POST">
    Date: <input type="date" name="date" min="<?php echo date('Y-m-d'); ?>" required><br>

    Médecin:
    <select name="medecin">
        <?php
        $m = mysqli_query($conn,"SELECT * FROM medecin");
        while($row=mysqli_fetch_assoc($m)){
            echo "<option value='".$row['id']."'>".$row['nom']."</option>";
        }
        ?>
    </select><br>

    Patient:
    <select name="patient">
        <?php
        $p = mysqli_query($conn,"SELECT * FROM patient");
        while($row=mysqli_fetch_assoc($p)){
            echo "<option value='".$row['id']."'>".$row['nom']."</option>";
        }
        ?>
    </select><br>

    <button name="add">Ajouter</button>
</form>

<hr>
<h2>Liste RDV</h2>

<?php
$res = mysqli_query($conn,"SELECT * FROM rendezvous ORDER BY date_rdv DESC");
while($row = mysqli_fetch_assoc($res)){
    echo "<div class='list'>";
    echo "<p><strong>Date:</strong> ".$row['date_rdv']."</p>";
    echo "</div>";
}
?>