<?php
function curl($url){
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $output = curl_exec($ch);
    curl_close($ch);
    return $output;
}

$send = curl("http://localhost/praktikumrekayasaweb2/getWisata.php");

$data = json_decode($send, TRUE);

echo "<table border='1' cellspacing='0' cellpadding='8' style='border-collapse: collapse; text-align:center;'>";
echo "<tr style='background-color: #c0b021ff;'>
        <th>KOTA</th>
        <th>LANDMARK</th>
        <th>TARIF</th>
      </tr>";

foreach($data as $row){
    echo "<tr>";
    echo "<td>".$row['kota']."</td>";
    echo "<td>".$row['landmark']."</td>";
    echo "<td>".$row['tarif']."</td>";
    echo "</tr>";
}

echo "</table>";
?>

