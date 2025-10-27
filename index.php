<?php
//qui renderizzo tag apertura tabella
//echo "<table>";

$path = "data/users.csv";
$handle = fopen($path, "r");

//lettura righe
$rows = [];
while(($row = fgetcsv(stream: $handle, escape: "\\")) !== false){
    //qui renderizzzare il tag di apertura della riga della tabella
    $rows[] = $row;
}
fclose($handle);

//stampa tabella
//chiusura tabella
//echo "</table>";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>csv</title>
</head>
<body>
    <table>
    <?php
        $i = 0;

        while($i < count($rows)){
            echo "<tr>";

            foreach($rows[$i] as $cell){
                //qui renderizzare tag apertura cella
                echo "<td>";
                //qui renderizzare contenuto cella
                echo htmlspecialchars($cell);
                //qui renderizzare tag di chiusura cella
                echo "</td>";
            }

            echo "</tr>";
            $i++;
        }
    ?>
    </table>
</body>
</html>