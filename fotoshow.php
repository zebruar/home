<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Unbenanntes Dokument</title>
</head>
<?php
# Diashow mit PHP und JavaScript

# Verzeichnis der Bilder
$verzeichnis = "foto/";

# Geschwindigkeit in Millisekunden
# 3000 = 3 Sekunden
$peed = 2500;

echo "
<script type='text/javascript'>
Animation=new Array();
bild=new Array();
var i=0;
";

$ordner=opendir ($verzeichnis); 
$by = 0;
while ($file = readdir ($ordner)) {
 if($file != "." && $file != "..") {
  echo "bild[$by]='$verzeichnis$file';\n";
  $by++;
 }
}
 closedir($ordner);

echo "
for(r=0; r < $by; r++){
 Animation[r]=new Image(); Animation[r].src=bild[r];
}

function anzeigen(){
 if(i < $by){
  document.images.dummy.src=Animation[i].src;
  i++;
 }
 else{
  i=0;
 }
  setTimeout('anzeigen()',$peed);
}
</script>

<body onLoad='anzeigen();'>
<div align=center><img name='dummy'></div>
";
?>
<body>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
</body>
</html>
