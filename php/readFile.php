<!DOCTYPE html>
<html>
<body>

<?php
//$file = fopen("contacts.csv","r");
$file = fopen('input.csv', 'r');
while(! feof($file))
  {
  print_r(fgetcsv($file));
  }
fclose($file);
?>

</body>
</html>