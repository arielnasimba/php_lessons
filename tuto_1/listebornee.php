<!DOCTYPE html>
<html>
    <head>
        <title>Welcome</title>
        <meta charset="UTF-8">
    </head>
    <body>
        <h1>Welcome</h1>

            <?php 
                if(isset($_GET["inf"]) && isset($_GET["sup"]) && $_GET["inf"] < $_GET["sup"] ){
                    echo "<ul>";
                    $valuePerPage = 20;
                    $pages = ceil(( $_GET["sup"] - $_GET["inf"] ) / $valuePerPage);
                    $currentPage = 1;
                    $minValue =$_GET["inf"] ;
                    $arrayMinValues = [];
                    for($cpt_arr = 0; $cpt_arr < $pages; $cpt_arr++){ 
                        for($cont = $_GET["inf"]; $cont <= $_GET["sup"]; $cont += 20) {
                            $arrayMinValues[$cpt_arr] = $cont;
                            // echo "values of array".$arrayMinValues[$cpt_arr]."<br>";
                        }
                    }
                    echo "array's size". count($arrayMinValues);

                        $counter = 0;
                        for($cp = $_GET["inf"]; $cp <= $_GET["sup"] && $counter <= 20; $cp++){
                            $counter++;
                            // if($counter == 21) {

                            //     $counter = 1;

                            // }                      
                            echo "<li>".$cp."</li>";
                            // $counter = 0;
      
                        }
                    echo "</ul>";
                                        echo
                    "<pre>".
                        print_r($arrayMinValues)
                    ."</pre>";

                echo 
                    "<div>";
                    foreach ($arrayMinValues as $item) {
                        echo $item;
                    };
                                     
                   echo "</div>";
                } else {
                    echo 
                    "<form action='listebornee.php' method='GET'>
                        <p>Entrer borne inférieur : <input type='number' name='inf' /> </p>
                        <p>Entrer borne supérieur : <input type='number' name='sup' /> </p>
                        <p><input type='submit' value='send' /> </p>
                    </form>";     
                }
            ?>
    </body>
</html>
