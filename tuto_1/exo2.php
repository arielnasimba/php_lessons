<!DOCTYPE html>
<html>
    <head>
        <title>Welcome</title>
        <meta charset="UTF-8">
    </head>
    <body>
        <h1>Welcome exercice 2</h1>


        <p>Comment déterminer la taille d'une chaîne de caractères ?</p>
        <p> test length <?php echo strlen("test") ?> </p>
        <p>Comment déterminer si une chaine de caractères contient un @ ?</p>
        <p> test@m <?php echo str_contains("test@gm", '@') ?> </p>
        <p>Comment déterminer si une chaîne de caractères commence par un @ ?</p>
        <p> @testm <?php echo str_starts_with('@gmail', '@') ?>   </p>
        <p>Comment enlever le premier caractère d'une chaîne ?</p>
        <p>test <?php
        echo substr('test', 1), PHP_EOL;    ?> </p>
        <p>Comment transformer une chaîne de caractères en un tableau de mots (si les mots sont séparés par des espaces).</p>
        <p> hello how are you ?
            <?php print_r (explode(" ",'hello how are you ?')); ?>  
        </p>
        <p>Comment enlever les espaces qu'il y aurait au début et à la fin d'une chaîne de caractères ?</p>
        <?php  echo trim(" tet;,k ll mm"), PHP_EOL; ?>
        <p>Comment, dans une chaîne, remplacer toutes les apparitions d'un mot par un autre ?</p>
        <p> hello hello hello</p>
        <?php echo str_ireplace("hello hello hello", "hello", "lo")  ?>
    </body>
</html>