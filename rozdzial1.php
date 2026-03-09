

<html>
<head>
  <title>Zmienne i stale</title>
</head>
<body>

<?php

echo" ZMIENNE I STALE";
define("telefon","666258147");
$telefon = "666258147";

echo $telefon;
echo "<br>";
echo" OPERATORY";
echo "<br>";
$a = 5;
$b = "5";
var_dump($a == $b); // bool(true)
var_dump($a === $b); // bool(false)
echo "<br>";
$uzytkownik = "admin";
$tryb = "pilny";
if ($uzytkownik == "admin" || $tryb == "pilny") 
{ 
  echo "Dostęp jest!";
}
else
{ 
  echo "Brak dostępu!";
}
echo "<br>";
//$a = "2ab23c";
//$b = 12;
//$c = $a * $b;
//var_dump($c);
?>

</body>
</html>