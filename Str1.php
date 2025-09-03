<!DOCTYPE html>
<html lang="de">
  <head>
    <title>Title</title>
    <meta charset='utf-8'>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
  </head>
  <body>
    
    
    <h1>
     FS Casino
    </h1>
    
    <ul>
        <li><a href ="str1.php">Vytvoření tabulky klientů</a></li>
        <li><a href ="str2.php">Přidání zákazníka</a></li>
        <li><a href ="str3.php">Vymazání zákazníka</a></li>
        <li><a href ="str4.php">Editace zákazníka</a></li>
    </ul>
    
    
    <form action="" method="post">
        <label for="s1">Vytvořit tabulku</label>
        <input type="submit" name="s1" value="Vytvorit">
    </form>
    
    
    
    <?php
        
        if(isset($_POST["s1"])){
        
        
        $spoj = mysqli_connect("localhost", "root","", "maturita") or die("K databazi se nepodarilo pripojit");
        mysqli_set_charset($spoj,"utf8");
        
        $proc = "CREATE TABLE IF NOT EXISTS klienti (
            ID INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
            jmeno VARCHAR(30),
            prijmeni VARCHAR(30),
            vek INT,
            datumnar DATE
        )";

        $vysl = mysqli_query($spoj, $proc);
        
        if ($vysl) {
            echo "Tabulka byla úspěšně vytvořena.";
        } else {
            echo "Chyba při vytváření tabulky: " . mysqli_error($spoj);
        }
        
        mysqli_close($spoj);
        
        }
        
    ?>
    
  </body>
</html>
