<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>liste elements</title>
</head>
<body>
    <h1>ma liste elements</h1>
    <?php
    $elements=array("pomme","banane","cerise","datte");
    echo "<ul>";
    foreach ($elements as $element){
        echo "<li>$element</li>";
    }
    echo "</lu>";
    ?>
</body>
</html>