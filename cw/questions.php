<?php
    try{
        //$pdo = new PDO("mysql:host=localhost;dbname=question","root","");
        include "includes/DatabaseConnection.php";
        $sql = "SELECT question.id, questiontext, `name`, email, categoryname from question
        INNER JOIN author on authorid = author.id
        INNER JOIN category on categoryid = category.id";

        $questions = $pdo->query($sql);

        $title = "Question List";
        ob_start();
        include "templates/questions.html.php";
        $output = ob_get_clean();

    }
    catch (PDOException $e)
    {
        $title = "Unable to connect to the database";
        $output = "Database error";
    }
    include "templates/layout.html.php";
?>