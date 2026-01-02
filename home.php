<?php 
require("connexion.php");
session_start();
$editMode = false;
$editTask = "";
$editId = null;
if(isset($_POST["send"])){
    if(!empty($_POST["tache"])){
        $stmt = $connexion->prepare("INSERT into taches (tache) values(?)");
        $stmt->execute([$_POST["tache"]]);
    }

}

if(isset($_POST["delete"])){
    $id = $_POST["id"];
    $stmt = $connexion->prepare("DELETE FROM taches where id = ?");
    $stmt->execute([$id]);
    
}
if(isset($_POST["edit"])){
      $editMode = true;
    $editId = $_POST["id"];
    $_SESSION["id"] = $editId;
    $stmt = $connexion->prepare("SELECT tache from taches where id = ?");
    $stmt->execute([$editId]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    $editTask = $data["tache"] ;
}
if (isset($_POST["update"]) && !empty($_POST["tache"])) {
    $stmt = $connexion->prepare("UPDATE taches SET tache = ? WHERE id = ?");
    $stmt->execute([ $_POST["tache"], $_SESSION["id"]]);
}
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TODO list </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="todo">
        <div class="todolist">
             <form action="home.php" method="post">
                <h1>TODO LIST </h1>
        <label>Enter Votre Tache : </label><br>
        
            <input type="text" name="tache" id="input" value="<?= isset($_POST['tache']) ? htmlspecialchars($_POST['tache']) : '' ?>"><br><br>
             <?php if ($editMode): ?>
        <input type="hidden" name="id" value="<?= $editId ?>">
        <input type="submit" name="update" value="update" id="button">
    <?php else: ?>
<input type="submit" name="send" value="add" id="button">
 <?php endif; ?>
        
    <div id="result">
        <?php
        $stmt = $connexion->prepare("SELECT * FROM taches");
        $stmt->execute();
        $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($tasks as $row):
        ?>
            <div class="task">
                <span><?= htmlspecialchars($row["tache"]) ?></span>

                <form action="home.php" method="post" class="actions">
                    <input type="hidden" name="id" value="<?= $row["id"] ?>">
                    <input type="submit" name="edit" value="Edit">
                    <input type="submit" name="delete" value="Delete">
                </form>
            </div>
        <?php endforeach; ?>
    </div>

</div>
    </form>
        </div>
    </div>
   
</body>
</html>
