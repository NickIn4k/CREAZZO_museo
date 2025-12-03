<!DOCTYPE html>
<html lang="it">
    <head>
        <title>Home: Esposizione</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../Style/s.css">
    </head>
    <body>
        <header>
            <h1>Esposizione ricercata</h1>
            <nav>
                <fieldset>
                    <button><a href="Index.php">Home</a></button>
                    <button><a href="Esposizione.php">Visualizza</a></button>
                    <button><a href="Nuova_Esposizione.php">Nuova Esposizione</a></button>
                </fieldset>
            </nav>
        </header>
        <main>
            <form method="POST" action="<?= htmlspecialchars($_SERVER["PHP_SELF"]) ?>">
                <label for="idB">ID Biglietto</label>
                <input type="number" name="idB"><br>
                <input type="submit">
                <input type="reset">
            </form>
            <hr>

            <form method="POST" action="<?= htmlspecialchars($_SERVER["PHP_SELF"]) ?>">
                <label for="idV">ID Visita</label>
                <input type="number" name="idV"><br>
                <input type="submit">
                <input type="reset">
            </form>
            <hr>

            <form method="POST" action="<?= htmlspecialchars($_SERVER["PHP_SELF"]) ?>">
                <label for="codAcq">Codice utente acquista</label>
                <input type="number" name="codAcq"><br>

                <label for="codInt">Codice utente intestato</label>
                <input type="number" name="codInt"><br>

                <input type="submit">
                <input type="reset">
            </form>
            <hr>
            
            <?php
                if($_SERVER['REQUEST_METHOD'] == "POST"){
                    $conn = new mysqli("localhost", "root", "", "db_museo_php");
                    $query;
                    if(isset($_POST['idB']) && !empty($_POST['idB'])){
                        $idB = $_POST['idB'];
                        $query = "SELECT COUNT(*) AS numero_biglietti FROM Biglietto WHERE cod_visita = '$idB'";

                        $rslt = $conn->query($query);

                        if($rslt !== FALSE){
                            $row = $rslt->fetch_assoc();
                            echo "Numero biglietti:". $row['numero_biglietti']; 
                        }       
                    }
                    
                    if(isset($_POST['idV']) && !empty($_POST['idV'])){
                        $idV = $_POST['idV'];
                        $query = "SELECT v.id_visita, v.titolo, SUM(v.tariffa * (1 - c.percentualeSconto / 100)) AS ricavato_totale FROM Biglietto b JOIN Visita v ON b.cod_visita = v.id_visita JOIN Categoria c ON b.cod_categoria = c.id_categoria WHERE v.id_visita = '$idV' GROUP BY v.id_visita, v.titolo;";
                        
                        $rslt = $conn->query($query);

                        if($rslt !== FALSE){
                            $row = $rslt->fetch_assoc();
                            echo "Ricavato:". $row['ricavato_totale']; 
                        }       
                    }

                    if(isset($_POST['codAcq']) && isset($_POST['codInt']) && !empty($_POST['codAcq']) && !empty($_POST['codInt'])){
                        $codAcq = $_POST['codAcq'];
                        $codInt = $_POST['codInt'];

                        $query1 = "SELECT b.* FROM Biglietto b WHERE b.cod_utenteAcq = '$codAcq';";
                        $query2 = "SELECT b.* FROM Biglietto b WHERE b.cod_utenteInt = '$codInt';";

                        $rslt1 = $conn->query($query1);
                        $rslt2 = $conn->query($query2);
                        
                        if($rslt1 !== FALSE || $rslt2 !== FALSE){
                            echo "<h2>Biglietto in base al codice d'acquisto</h2>";
                            while($row = $rslt1->fetch_assoc()){
                                echo $row['id_biglietto']. "<br>". 
                                $row['dataValidità']. "<br>". 
                                $row['cod_visita']. "<br>". 
                                $row['cod_categoria']. "<br>". 
                                $row['cod_utenteAcq']. "<br>". 
                                $row['cod_utenteInt']. "<br>";
                            }

                            echo "<h2>Biglietto in base al codice d'intestazione</h2>";
                            while($row = $rslt2->fetch_assoc()){
                                echo $row['id_biglietto']. "<br>". 
                                $row['dataValidità']. "<br>". 
                                $row['cod_visita']. "<br>". 
                                $row['cod_categoria']. "<br>". 
                                $row['cod_utenteAcq']. "<br>". 
                                $row['cod_utenteInt']. "<br>";
                            }
                        }
                    }

                    $conn->close();
                }
            ?>
        </main>
        <footer>
            <p>Proprietà di Nicola Creazzo <br>
            <a href="mailto:10934103@itisrossi.vi.it">Manda un'email!</a></p>
        </footer>
    </body>
</html>