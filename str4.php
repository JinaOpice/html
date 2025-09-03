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
        <label for="id">ID klienta</label>
        <input type="text" id="id" name="id">
        
        <input type="submit" name="s1" value="Odeslat">
        
    </form>
    
    <?php
        
        
       if(isset($_POST["s1"])){
        
        $id = $_POST["id"];
        
        $spoj = mysqli_connect("localhost", "root","", "maturita") or die("K databazi se nepodarilo pripojit");
        mysqli_set_charset($spoj,"utf8");
        
        $proc = "select * from klienti where ID = $id";
        $vys = mysqli_query($spoj, $proc);
        
        while ($radek = mysqli_fetch_row($vys)) {
            echo "<form action=\"\" method=\"post\">";
            
            echo "<label for=\"id\">ID</label>";
            echo "<input type=\"number\" id=\"id\" name=\"id\" value=\"$radek[0]\" readonly>";
            
            echo "<label for=\"jm\">Jméno</label>";
            echo "<input type=\"text\" id=\"jm\" name=\"jm\" value=\"$radek[1]\">";
            
            echo "<label for=\"pr\">Příjmení</label>";
            echo "<input type=\"text\" id=\"pr\" name=\"pr\" value=\"$radek[2]\">";
            
            echo "<label for=\"vek\">Věk</label>";
            echo "<input type=\"number\" id=\"vek\" name=\"vek\" value=\"$radek[3]\">";
            
            echo "<label for=\"dat\">Datum narození</label>";
            echo "<input type=\"date\" id=\"dat\" name=\"dat\" value=\"$radek[4]\">";
            
            echo "<input type=\"submit\" name=\"s2\" value=\"Odeslat\">";
            
            echo "</form>";
        }
        
        mysqli_close($spoj);
        
        }
      
      
      if(isset($_POST["s2"])){
        
        $j = $_POST["jm"];
        $p = $_POST["pr"];
        $v = $_POST["vek"];
        $d = $_POST["dat"];
        $id = $_POST["id"];
        
        $spoj = mysqli_connect("localhost", "root","", "maturita") or die("K databazi se nepodarilo pripojit");
        mysqli_set_charset($spoj,"utf8");
        
        $proc = "update klienti set jmeno='$j', prijmeni='$p', vek='$v', datumnar='$d' where ID = '$id' ";
        $vysl = mysqli_query($spoj, $proc);
        
        if ($vysl) {
            echo "Údaje byly aktualizovány.";
        } else {
            echo "Nastala chyba: " . mysqli_error($spoj);
        }
        
        mysqli_close($spoj);
        
        }
      
      
      
      
    ?>
    
  </body>
</html>
