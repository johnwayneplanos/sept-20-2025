<?php
$myfile = fopen("newfile.txt", "a") or die("Unable to open file!");
$txt = "batman\n";
fwrite($myfile, $txt);
$txt = "Spiderman\n";
fwrite($myfile, $txt);
fclose($myfile);
?>