<?php foreach ($questions as $question):?>
    <blockquote>
    <?= htmlspecialchars($question['questiontext']) ?>

    (by <a href="mailto:<?=htmlspecialchars($question['email']);?>">

    <?=htmlspecialchars($question['name']); ?></a>)    

    <a href="editquestions.php?id=<?$question['id']?>">Edit</a>

    <form action="deletequestions.php" method="post">
            <input type="hidden" name="questionid" value="<?=$question['id']?>">
            <input type="submit" value="Delete">

    </form>

    </blockquote>
<?php endforeach;?>