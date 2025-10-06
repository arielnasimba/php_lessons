


<!DOCTYPE html>
<html>
    <head>
        <title>Welcome</title>
        <meta charset="UTF-8">
    </head>
    <body>
        <h1>Welcome</h1>
        <?php  
        $utilisateur = array(
            "Nom" => "Dupont",
"Prénom" => "Jacques",
"Rue" => "Rue du Web",
"Numéro" => 60,
"Code Postal" => "4242",
"Ville" => "WebCity",
"Téléphone" => "0488/42 42 42"
        );
        
        ?>
        <table>
            
            <tr>
            <?php 
                            echo "<tr>
    <th>cle</th>
    <th>valeur</th> </tr>";
            foreach($utilisateur as $cle => $valeur){

                echo "<tr>".
                "<th>".$cle."</th>".
                "<th>".$valeur."</th>".
                "</tr>"
                ;
            }
            ?>
</tr>
        </table>
    </body>
</html>
