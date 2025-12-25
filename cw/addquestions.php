<?php
    if(isset($_POST['questiontext'])){
        try{
            include "includes/DatabaseConnection.php";

            $sql = 'INSERT INTO question SET
            questiontext = :questiontext,
            questiondate = CURDATE(),
            authorid = :authorid,
            categoryid = 3';

            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':questiontext', $_POST['questiontext']);
            $stmt->bindValue(':authorid', $_POST['authors']);
            $stmt->execute();

            header('location:questions.php');
            //$output = "a new question has been inserted successfully";

        }
        catch(PDOException $e){
            $title = "an error when inserting a new question";
            $output = ' Database Error' . $e->getMessage();
        }   
    }else{
        $title = 'Add a new question';
        $sql_a = 'SELECT * FROM author';
        $authors = $pdo->query($sql_a);
        $sql_c = 'SELECT * FROM category';
        $categories = $pdo->query($sql_c);
        ob_start();
        ob_start();
        include 'templates/addquestions.html.php';
        $output = ob_get_clean();
    }

    include "templates/layout.html.php"
?>