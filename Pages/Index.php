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
            <h1>Home: Esposizioni</h1>
            <nav>
                <fieldset>
                    <button><a href="Index.php">Home</a></button>
                    <button><a href="Esposizione.php">Visualizza</a></button>
                    <button><a href="Nuova_Esposizione.php">Nuova Esposizione</a></button>
                </fieldset>
            </nav>
        </header>
        <main>
            <?php
                if(isset($_COOKIE["last"])){
                    echo "<div class='last'>";
                    
                    $conn = new mysqli("localhost", "root", "", "db_museo_php" );
                    $query = "SELECT titolo, tipo, tariffa, dataInizio, dataFine FROM visita WHERE id_visita = ". $_COOKIE['last'];
                    $rslt = $conn->query($query);
                    echo "<h2> Ultima ricerca </h2>";
                    if($rslt->num_rows > 0 && $rslt !== FALSE){
                        while($row = $rslt->fetch_assoc()){
                            echo $row["titolo"]. "<br>".
                                $row["tipo"]. "<br>".
                                $row["tariffa"]. "<br>".
                                $row["dataInizio"]. "<br>".
                                $row["dataFine"]. "<br>";
                        }
                        echo "</div><hr>";
                    }

                    $conn->close();
                }
            ?>
            <h2>Form</h2>
            <form method="POST" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">
                <label for="cod">Codice dell'esposizione</label>
                <input type="number" name="cod"><br>
                <input type="submit">
                <input type="reset">
            </form>

            <hr>

            <?php
                if($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST["cod"])){
                    setcookie("last", $_POST['cod'], time() + (60*10));

                    echo "<div class='last'>";
                    echo "<h2>Risultato della ricerca</h2>";
                    $conn = new mysqli("localhost", "root", "", "db_museo_php" );
                    $query = "SELECT titolo, tipo, tariffa, dataInizio, dataFine FROM visita WHERE id_visita = ".  $_POST['cod'];
                    $rslt = $conn->query($query);
                    
                    if($rslt->num_rows > 0 && $rslt !== FALSE){
                        while($row = $rslt->fetch_assoc()){
                            echo $row["titolo"]. "<br>".
                                $row["tipo"]. "<br>".
                                $row["tariffa"]. "<br>".
                                $row["dataInizio"]. "<br>".
                                $row["dataFine"]. "<br>";
                        }
                        echo "</div><hr>";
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