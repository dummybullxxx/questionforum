<?php
try{

    include 'includes/DatabaseConnection.php';
    $sql = 'DELETE FROM question WHERE id = :id';
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', $_POST['id']);
    $stmt->execute();
    header('location:questions.php');
}catch(PDOException $e){
$title = 'Error occurred';
$output = 'Unable to delete questions' . $e->getMessage();
}
include '/templates/layout.html.php';
    
?>