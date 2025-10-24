<?php
echo "<h2>Tes Deret Angka</h2>";


echo "<h3>a. 4 6 9 13 18 ? ?</h3>";

$a = [4, 6, 9, 13, 18];
for ($i = 5; $i < 7; $i++) {
    
    $selisih = $i + 1; 
    $a[$i] = $a[$i - 1] + $selisih;
}
echo "Hasil deret: ";
foreach ($a as $nilai) {
    echo $nilai . " ";
}


echo "<h3>b. 2 2 3 3 4 ? ?</h3>";

$b = [2, 2, 3, 3, 4];
for ($i = 5; $i < 7; $i++) {
    
    if ($i % 2 == 0) {
        $b[$i] = $b[$i - 1] + 1;
    } else {
        $b[$i] = $b[$i - 1];
    }
}
echo "Hasil deret: ";
foreach ($b as $nilai) {
    echo $nilai . " ";
}


echo "<h3>c. 1 9 2 10 3 ? ?</h3>";

$c = [1, 9, 2, 10, 3];
for ($i = 5; $i < 7; $i++) {
    
    if ($i % 2 == 0) {
        
        $c[$i] = $c[$i - 2] + 1;
    } else {
        
        $c[$i] = $c[$i - 2] + 1;
    }
}
echo "Hasil deret: ";
foreach ($c as $nilai) {
    echo $nilai . " ";
}
?>
