<?php
$myfile = fopen("untitled.txt", "r")
or die("Unable to open file");
while(!feof($myfile)) {
echo(fgets($myfile) . "<br/>");
}
fclose($myfile);
?>