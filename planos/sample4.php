<?php
$myfile = fopen("WebDictionary.txt", "r") or die("Unable to open file!");
echo fread($myfile,filesize("WebDictionary.txt"));
fclose($myfile);
?>