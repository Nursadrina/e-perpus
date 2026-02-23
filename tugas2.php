<?php 
for ($i = 1; $i <=10 ; $i++ ){
    echo"hasil perulangan ke-$i : <br>";
}

$a = 1;
  $b = 20;

  echo "Bilangan genap antara $a dan $b adalah: <br> ";

  for ($i = $a; $i <= $b; $i++) {
    if ($i % 2 == 0) {
      echo $i . " ";
    }
  }
echo "<br>";
  $jumblah = 0;
  for ($i = 1; $i <=10 ; $i++ ){
    $jumblah=$jumblah + $i ;
}
 echo"Hasil Jumblah dari 1 Sampai 10 :   $jumblah";

?>