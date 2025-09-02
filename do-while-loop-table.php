<table border='1'>
    <th>No</th>
    <th>Nama</th>
    
<?php
$aku = 1;

do{
  echo "
    <tr>
        <th>".$aku."</th>
        <th>prapsari".$aku."</th>
    </tr>
";
  $aku++;
} while ($aku<=11);
?>
</table>