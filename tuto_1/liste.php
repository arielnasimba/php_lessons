<!DOCTYPE html>
<html>
    <head>
        <title>Welcome</title>
        <meta charset="UTF-8">
    </head>
    <body>
        <h1>Welcome</h1>
        <p>liste ul        </p>

        <?php 
            echo "<ul>";
            for($cpt = 1; $cpt <= 10; $cpt++){
                echo "<li>".$cpt."</li>";
            }
            echo "</ul>";

        ?>
    </body>
</html>
