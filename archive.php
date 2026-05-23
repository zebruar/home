<html>
<head>
<title>Demo: sign-in page for Jax Newsletter</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body bgcolor="#FFFFFF" leftmargin="0" topmargin="0" marginwidth="0" marginheight="0">
<table border="0" width="100%" height="100%" cellspacing="0">
  <tr valign="top"> 
    <td colspan="2" bgcolor="#FFCC66">This is just an ordinary web page for demonstration 
      how to include Jax Newsletter into your internet project! Assuming it's 
      the start page of your internet project! This orange field could be the 
      area containing logos, banners...</td>
  </tr>
  <tr valign="top"> 
    <td colspan="2" bgcolor="#EEEEEE">This gray field could be a horizontal menu 
      bar or something similar!</td>
  </tr>
  <tr> 
    <td valign="top" height="100%">
      <p>&nbsp;</p>
      <p>
        <?php 
          /* $base_url["jax_nl"] = "http://www.mydomain.tld/newsletter/"; */ 
          include( "modules/archive.inc.php" ); 
        ?>
      </p>
      </td>
    <td valign="top" width="30%" bgcolor="#0099CC"> 
      <p>In most case here you find menus, summaries, indexes or something like 
        this!</p>
      <p>&nbsp;</p>
      <p>Here could be the best place to include the sign in form:</p>
      <b></b> </td>
  </tr>
</table>
</body>
</html>
