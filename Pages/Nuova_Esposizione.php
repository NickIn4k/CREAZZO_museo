<!DOCTYPE html>
<html lang="it">
    <head>
        <title>Nuova esposizione</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../Style/s.css">
    </head>
    <body>
        <header>
            <h1>Inserisci i dati</h1>
            <nav>
                <fieldset>
                    <button><a href="Index.php">Home</a></button>
                    <button><a href="Esposizione.php">Visualizza</a></button>
                    <button><a href="Nuova_Esposizione.php">Nuova Esposizione</a></button>
                </fieldset>
            </nav>
        </header>
        <main>
            <div class="last">

            </div>
            <hr>
            <form method="POST" action=<?= htmlspecialchars($_SERVER["PHP_SELF"]) ?>>
                <label for="titolo">Titolo</label>
                <input type="text" name="titolo"><br>

                <label for="tipo">Tipo</label>
                <input type="text" name="tipo"><br>

                <label for="tariffa">Tariffa</label>
                <input type="number" name="tariffa"><br>

                <label for="dataInizio">Data inizio</label>
                <input type="date" name="dataInizio"><br>

                <label for="dataFine">Data fine</label>
                <input type="date" name="dataFine"><br>

                <input type="submit">
                <input type="reset">
            </form>
            
            <?php
                if($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST)){
                    $conn = new mysqli("localhost", "root", "", "db_museo_php");

                    $titolo = $_POST['titolo'];
                    $tipo = $_POST['tipo'];
                    $tariffa = $_POST['tariffa'];
                    $dataInizio = $_POST['dataInizio'];
                    $dataFine = $_POST['dataFine'];

                    $query = "INSERT INTO visita (titolo, tipo, tariffa, dataInizio, dataFine) VALUES ('$titolo', '$tipo', '$tariffa', '$dataInizio', '$dataFine');";

                    if($conn->query($query) === TRUE)
                        echo "Inserimento riuscito correttamente";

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