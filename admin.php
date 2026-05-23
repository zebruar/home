<?php
/**********************************

Easy News Updater

Copyright (C) 2001  Andreas Geißner

This program is free software; you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation; either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU General Public License for more details.

You should have received a copy of the GNU General Public License
along with this program; if not, write to the Free Software
Foundation, Inc., 59 Temple Place, Suite 330, Boston, MA  02111-1307  USA

*********************************/

//In dieser Datei muss nichts verändert werden
//Wer aber will darf das natürlich machen


//Funktion zum Überprüfen des Passwortes und zum Auslesen der Benuterrechte
function checkuserdata()
{
        global $newspassword, $newsuser, $useradmin, $newsemail, $newssendpass,$newsnletter,$newsedit;
        $inhalt=file('users.php');
        for($i='1'; $inhalt[$i]; $i++)
        {
                $details=explode('|||', $inhalt[$i]);
                if($details[0]==$newsuser)
                {
                        $newspassword=$details[1];
                        $useradmin=$details[2];
                        $newsemail=$details[3];
                        $newsnletter=trim($details[5]);
                        $newsedit=$details[4];
                        $found="1";
                        break;
                }
        }
        if($newspassword!=$newssendpass)
        {
                setcookie('newsuser');
                setcookie('newssendpass');
                die('Passwort falsch!');
        }
        if(!$found) die('Benutzer nicht vorhanden!');
}


//Funtion zur Ausgabe des Formulars für neue News
function newnewsform()
{
        global $newsuser;
        return '<form action="admin.php" method="POST">
        <input type="hidden" name="action" value="newnewswrite">
        <table width="400">
        <tr><td width="150">Benutzer:</td><td>'.$newsuser.'</td></tr>
        <tr><td>Betreff:</td><td><input type="text" name="subject"></td></tr>
        <tr><td>News:</td><td><textarea name="text" cols="30" rows="7"></textarea></td></tr>
        <tr><td colspan="2" align="center"><input type="submit" name="submit" value="Abschicken"><input type="reset" name="reset" value="Form loeschen"></td></tr></table></form>';
}

//Diese Funktion schreibt neue News in die Datenbank
function newnewswrite($subject, $text)
{
        global $newsuser, $newsemail;
		if($subject==''||$text=='')return 'Entweder bei News oder beim Betreff nichts eingetragen!';
        $old=implode('', file('data.dat'));
        $datei=fopen('data.dat', 'w+');
        $newsid=time();
        $date = getdate(time());
        if(strpos($subject, '|||') || strpos($text, '|||')) return 'Die Zeichenkette "|||" darf weder in Betreff noch in Text vorhanden sein!';
    $datum = $date[mday] . "." . $date[mon] . "." . $date[year];
        fputs($datei, $newsuser.'|||'.$newsemail.'|||'.$datum.'|||'.$newsid.'|||'.$subject.'|||'.str_replace("\n", "<br>\n", $text).'|||||');
        fputs($datei, $old);
        fclose($datei);
        return 'News erfolgreich gepostet!';
}

//Ausflistung der News zum Editieren und loeschen, es werden nur die News angezeigt,
//die der Benutzer auch editieren darf
function newseditindex()
{
        global $newsedit, $newsuser;
        $inhalt=explode('|||||', implode('', file('data.dat')));
        $html='<table width="400"><tr><td width="260">Betreff der News</td><td width="100">News</td><td>Feedback</td></tr>';
        for($i='0'; $inhalt[$i]; $i++)
        {
                $details=explode('|||', $inhalt[$i]);
                if($newsedit=='y' || $details[0]==$newsuser)$html.='<tr><td>'.$details[4].'</td>
                <td><a href="admin.php?action=editnews&newsid='.$details[3].'">Edit</a> / <a href="admin.php?action=deletenews&newsid='.$details[3].'&step=1">Loeschen</a></td>
                <td><a href="admin.php?action=editfeedback&newsid='.$details[3].'">Edit</a></td></tr>';
        }
        return $html . '</table>';
}


//Formular zum Editieren von News
function newseditform($newsid)
{
        global $newsedit,$newsuser;
        $inhalt=explode('|||||', implode('', file('data.dat')));
        for($i='0'; $inhalt[$i]; $i++)
        {
                $details=explode('|||', $inhalt[$i]);
                if($details[3]==$newsid)
                {
                        if($details[0]!=$newsuser && $newsedit=='n') return 'Unzureichende Rechte!';
                        return '<form action="admin.php" method="post">
                        <input type="hidden" name="action" value="newseditwrite">
                        <input type="hidden" name="newsid" value="'.$details[3].'">
                        <input type="hidden" name="id" value="'.$i.'">
                        <input type="hidden" name="poster" value="'.$details[0].'">
                        <input type="hidden" name="email" value="'.$details[1].'">
                        <input type="hidden" name="datum" value="'.$details[2].'">
                        <table align="center" width="400">
                        <tr><td width="150">Poster:</td><td>'.$details[0].'</td></tr>
                        <td>Email:</td><td>'.$details[1].'</td></tr>
                        <tr><td>Datum:</td><td>'.$details[2].'</td></tr>
                        <tr><td>Betreff:</td><td><input type="text" name="subject" value="'.$details[4].'"></td></tr>
                        <tr><td>Text:</td><td><textarea name="text" cols="30" rows="7">'.str_replace('<br>','',$details[5]).'</textarea></td></tr>
                        <tr><td colspan="2" align="center"><input type="submit" name="submit" value="Editieren"></td></tr></table></form>';
                        break;
                }
        }
}


//Hier werden die News nach dem Editieren in die Datenbank geschrieben
function newseditwrite($id,$poster,$email,$datum,$newsid,$subject,$text)
{
        $inhalt = explode('|||||', implode('', file('data.dat')));
        //$details=explode('|||', $inhalt[$newsid]);
        $inhalt[$id]=$poster.'|||'.$email.'|||'.$datum.'|||'.$newsid.'|||'.$subject.'|||'.str_replace("\n", "<br>\n",$text);
        $writetext=implode('|||||', $inhalt);
        $datei=fopen('data.dat', 'w');
        fputs($datei, $writetext);
        fclose($datei);
        return 'News erfolgreich editiert';
}


//Formular zum Editieren der Feedbackseiten
function feedbackeditform($newsid)
{
        @$inhalt=explode('|||||', implode('', file("feedback/$newsid.dat")));
        if(!$inhalt[0]) return 'Feedbackdaten konnten nicht eingelesen werden. Evtl. Fehler im Dateisystem oder keine Kommentare vorhanden.';
        $html='<form action="admin.php" method="POST"><input type="hidden" name="newsid" value="'.$newsid.'">
        <input type="hidden" name="action" value="feedbackeditwrite">';
        for($i='0'; $inhalt[$i]; $i++)
        {
                $details=explode('|||', $inhalt[$i]);
                $html.='<br><br>Poster: <input type="text" name="poster['.$i.']" value="'.$details[0].'"><br>
                E-Mail: <input type="text" name="email['.$i.']" value="'.$details[1].'"><br>
                Text: <textarea name="text['.$i.']" cols="30" rows="7">'.$details[2].'</textarea><br>
                Eintrag loeschen: ja <input type="radio" name="delete['.$i.']" value="y"> | nein <input type="radio" name="delete['.$i.']" value="n" CHECKED><br>';
        }
        return $html.'<br><input type="submit" name="submit" value="Editieren">';
}

//Editiertes Feedback in die Datenbank schreiben
function feedbackeditwrite($newsid, $poster, $email, $text, $delete)
{
        $writetext='';
        for($i='0'; $delete[$i]; $i++)
        {
                if($delete[$i]=='n') $writetext.=$poster[$i].'|||'.$email[$i].'|||'.str_replace("\n", "<br>\n",$text[$i]).'|||||';
        }
        $datei=fopen("feedback/$newsid.dat", "w");
        fputs($datei, $writetext);
        fclose($datei);
        return 'Feedback erfolgreich editiert!';
}

//Funktion zum Loeschen von News
function deletenews($newsid,$step)
{
        if($step=='1') return 'Mit einem Klick auf &quot;<a href="admin.php?action=deletenews&newsid='.$newsid.'&step=2">Weiter</a>&quot; wird der Newspost und das dazugehoerige Feedback entgueltig geloescht.<br><br><a href="admin.php?action=deletenews&newsid='.$newsid.'&step=2">Weiter</a>';
        elseif($step=='2')
        {
                $inhalt=explode('|||||', implode('', file('data.dat')));
                $writetext='';
                for($i='0'; $inhalt[$i]; $i++)
                {
                        $details=explode('|||', $inhalt[$i]);
                        if($details[3]==$newsid) continue;
                        else $writetext.= $details[0].'|||'.$details[1].'|||'.$details[2].'|||'.$details[3].'|||'.$details[4].'|||'.$details[5].'|||||';
                }
                $datei=fopen('data.dat', 'w');
                fputs($datei, $writetext);
                fclose($datei);
                @unlink("feedback/$newsid.dat");
                return 'Newseintrag erfolgreich geloescht!';
        }
}

//Indexseite des Benutzermanagements
function useradmin_index()
{
        global $useradmin;
        if($useradmin=='n') return 'Unzureichende Rechte!';
        return '<table width="300">
        <tr><td width="150">Aktion</td><td>Benutzer</td></tr>
        <tr><td>Neuer Benutzer</td><td><form action="admin.php" method="POST"><input type="text" name="user" value="Benutzer"><input type="hidden" name="action" value="newuser"><input type="submit" name="go" value="go"></form></td></tr>
        <tr><td>Benutzer editieren:</td><td><form action="admin.php" method="POST"><input type="text" name="user" value="Benutzer"><input type="hidden" name="action" value="edituser"><input type="submit" name="go" value="go"></form></td></tr>
        <tr><td>Benutzer loeschen</td><td><form action="admin.php" method="POST"><input type="text" name="user" value="Benutzer"><input type="hidden" name="action" value="deleteuser"><input type="submit" name="go" value="go"></form></td></tr></table>';
}

//Funktion zum Erstellen eines neuen Benutzers
//In der Funktion sind sowohl das Formular als auch der Script zur Übernahme
//in die Datenbank enthalten
function adminnewuser($step)
{
        global $useradmin;
        if($useradmin=='n') return 'Unzureichende Rechte!';
        if($step=='2')
        {
                global $newuser,$newpassword,$newstatus,$newemail,$newedit,$newnletter;
                $datei=fopen('users.php', 'a');
                if($newemail=='') $newemail='0';
                fputs($datei, "\n$newuser|||$newpassword|||$newstatus|||$newemail|||$newedit|||$newnletter");
                fclose($datei);
                return 'Benutzer erfolgreich erstellt!';
        }
        else
        {
                global $user;
                return 'Bitte fuellen Sie folgendes Formular aus:<br>
                <form action="admin.php" method="POST">
                <input type="hidden" name="action" value="newuserwrite">
                <table width="300">
                <tr><td width="100">Benutzername</td><td><input type="text" name="newuser" value="'.$user.'"></td></tr>
                <tr><td>E-Mail:</td><td><input type="text" name="newemail"></td></tr>
                <tr><td>Passwort</td><td><input type="password" name="newpassword"></td></tr>
                <tr><td>Rechte zur Benutzeradministration</td><td><select name="newstatus">
                        <option value="y">Ja</option>
                        <option value="n" SELECTED>Nein</option>
                </select></td></tr>
                <tr><td>Rechte zum Editieren von News, die andere Benutzer geschrieben haben</td><td><select name="newedit">
                        <option value="y">Ja</option>
                        <option value="n" SELECTED>Nein</option>
                </select></td></tr>
                <tr><td>Rechte zum Schreiben von Newslettern</td><td><select name="newnletter">
                        <option value="y">Ja</option>
                        <option value="n" SELECTED>Nein</option>
                </select></td></tr>
                <tr><td colspan="2" align="center"><input type="submit" name="submit" value="Benutzer anlegen"></td></tr></table>';
        }
}

//Funktion zum Editieren von Benutzern
function adminedituser($step)
{
        global $useradmin;
        if($useradmin=='n') return 'Unzureichende Rechte!';
        if($step=='2')
        {
                global $edituser,$editpassword,$editstatus,$editemail,$editedit,$editnletter;
                $inhalt=file('users.php');
                $writetext='<?php';
                for($i='1'; $inhalt[$i]; $i++)
                {
                        $inhalt[$i]=trim($inhalt[$i]);
                        $details=explode('|||', $inhalt[$i]);
                        if($editemail=='') $editemail='0';
                        if($details[0]==$edituser) $writetext.="\n".$edituser.'|||'.$editpassword.'|||'.$editstatus.'|||'.$editemail.'|||'.$editedit.'|||'.$editnletter;
                        else $writetext.="\n$inhalt[$i]";
                }
                $datei=fopen('users.php', 'w');
                fputs($datei, $writetext);
                fclose($datei);
                return 'Benutzer erfolgreich editiert!';
        }
        else
        {
                global $user;
                $inhalt=file('users.php');
                for($i='1'; $inhalt[$i]; $i++)
                {
                        $inhalt[$i]=trim($inhalt[$i]);
                        $details=explode('|||', $inhalt[$i]);
                        if($details[0]==$user)
                        {
                                if($details[3]=='0') $details[3]='';
                                $html='<form action="admin.php" method="POST">
                                <input type="hidden" name="action" value="edituserwrite">
                                        <input type="hidden" name="edituser" value="'.$user.'">
                                <table width="300">
                                <tr><td width="100">Benutzername</td><td>'.$user.'</td></tr>
                                <tr><td>E-Mail:</td><td><input type="text" name="editemail" value="'.$details[3].'"></td></tr>
                                <tr><td>Passwort</td><td><input type="password" name="editpassword" value="'.$details[1].'"></td></tr>
                                <tr><td>Rechte zur Benutzeradministration</td><td><select name="editstatus">
                                        <option value="y">Ja</option>
                                        <option value="n" ';
                                if($details[2]=='n') $html.='SELECTED';
                                $html.='>Nein</option>
                                </select></td></tr>
                                <tr><td>Rechte zum Editieren von News, die andere Benutzer gepostet haben</td><td><select name="editedit">
                                        <option value="y">Ja</option>
                                        <option value="n" ';
                                if($details[4]=='n') $html.='SELECTED';
                                $html.='>Nein</option>
                                </select></td></tr>
                                <tr><td>Rechte zum Schreiben von Newslettern</td><td><select name="editnletter">
                                        <option value="y">Ja</option>
                                        <option value="n" ';
                                if($details[5]=='n') $html.='SELECTED';
                                $html.='>Nein</option>
                                </select></td></tr>
                                <tr><td colspan="2" align="center"><input type="submit" name="submit" value="Benutzer editieren"></td></tr></table>';
                                return $html;
                        }
                }
        }
}

//Funktion zum Loeschen von Benutzern
function admindeleteuser($user)
{
        global $useradmin;
        if($useradmin=='n') return 'Unzureichende Rechte!';
        $inhalt=file('users.php');
        $writetext='<?php';
        for($i='1'; $inhalt[$i]; $i++)
        {
                $inhalt[$i]=trim($inhalt[$i]);
                $details=explode('|||',$inhalt[$i]);
                if($details[0]!=$user)$writetext.="\n$inhalt[$i]";
        }
        $datei=fopen('users.php', "w");
        fputs($datei, $writetext);
        fclose($datei);
        return 'Benutzer erfolgreich geloescht!';
}

//Auflistung der News in der Datenbank, damit daraus der Newsletter generiert werden kann
function newsletter_getnews()
{
        global $newsnletter;
        if($newsnletter=='n') return 'Unzureichende Rechte!';
        $inhalt=explode('|||||', implode('', file('data.dat')));
        $html='<form action="admin.php" method="POST"><input type="hidden" name="action" value="nlgen"><table width="400"><tr><td width="260">Betreff der News</td><td width="100">Zu Newsletter hinzufuegen</tr>';
        for($i='0'; $inhalt[$i]; $i++)
        {
                $details=explode('|||', $inhalt[$i]);
                $html.='<tr><td>'.$details[4].'</td>
                <td><input type="checkbox" name="insert[]" value="'.$i.'"></td></tr>';
        }
        return $html . '<tr><td colspan="2" align="center"><input type="submit" name="submit" value="Newsletter generieren"></td></tr></table>';
}

//Aus den ausgewählten News den Newsletter generieren, Ausgabe als Formular zum Weiterbearbeiten
function newsletter_generate($insert)
{
        global $newsnletter,$newsemail;
        if($newsnletter=='n') return 'Unzureichende Rechte!';
        $inhalt=explode('|||||', implode('', file('data.dat')));
        for($i='0'; $insert[$i]!=''; $i++)
        {
                $details=explode('|||', $inhalt[$insert[$i]]);
                $subject[$i]=$details[4];
                $text[$i]=$details[5];
        }
        $nltext='

#####################################################
I:Allgemeines
#####################################################
Herzlich Willkommen bei der neuesten Ausgabe unseres Newsletter!
Sie erhalten diesen weil Sie sich dafür angemeldet haben.
Informationen zum Austragen finden Sie am Ende dieser Mail.

Und nun viel Spaß beim Lesen dieser Ausgabe!
#####################################################



#####################################################
II:Unsere Themen:
#####################################################';
        for($i='0'; $subject[$i]; $i++)
        {
                $j=$i+1;
                $nltext.="\n$j)$subject[$i]";
        }
        $nltext.='
#####################################################



#####################################################
III:Unsere Nachrichten:
#####################################################
        ';
        for($i='0'; $text[$i]; $i++)
        {
                if($i!='0') $nltext.='
=====================================================
                ';
                $j=$i+1;
                $nltext.="\n$j)$subject[$i]\n--------------\n".str_replace('<br>', '',$text[$i])."\n";
        }
        $nltext.='

#####################################################
IV:Austragen
#####################################################
Um sich aus dem Newsletter auszutragen benutzen Sie bitte
das entsprechende Formular aus unter www.[domain].[tld]
#####################################################
        ';
        $html='<form action="admin.php" method="POST">
        <input type="hidden" name="action" value="nlsend">
        Betreff: <input type="text" name="subject" value="Newsletter von www.[domain].[tld]"><br>
        Absender:';
        $html.='<input type="text" name="sender" value="'.$newsemail.'">';
        $html.='Text:<br>
        <textarea name="newsletter" cols="55" rows="18">'.$nltext.'</textarea><br><br>
        Bitte vergewissern Sie sich dass der Betreff und zumindest der Fuss des Newsletters angepasst ist<br><input type="submit" name="senden" value="Absenden"></form>';
        return $html;
}


//Funtion zum Absenden des Newsletters
function newsletter_send($subject, $sender, $newsletter)
{
        $recipient=file('newsletterdata.php');
        for($i='1'; $recipient[$i]; $i++)
        {
                $inhalt[$i]=trim($inhalt[$i]);
                mail($recipient[$i],$subject,stripslashes($newsletter),"From: $sender");
        }
        return "E-Mails erfolgreich versandt!";
}
//Ende der Funktionen

//Bei neuem LogIn Formulatdaten verwenden und nicht die der "geloeschten cookies"
if($action=='login')
{
        $newsuser=$HTTP_POST_VARS[newsuser];
        $newssendpass=$HTTP_POST_VARS[newssendpass];
}

//Überprüfung ob der Benutzer bereits eingeloggt ist
if(!$newsuser && !$newssendpass) die('Bitte loggen Sie sich ein:<br>
<form action="admin.php" method="POST"><input type="hidden" name="action" value="login">
Benutzer:<input type="text" name="newsuser"><br>
Passwort:<input type="password" name="newssendpass"><br>
<input type="submit" name="submit" value="Weiter">
</form>');

//Überprüfung der Benutzerdaten
checkuserdata();

//Cookies setzen/löschen falls benötigt
if($action=='login')
{
        setcookie('newsuser', $newsuser);
        setcookie('newssendpass', $newssendpass);
}
elseif($action=='logout')
{
        setcookie('newsuser');
        setcookie('newssendpass');
}
elseif($action=='edituserwrite'&&$edituser==$newsuser) setcookie('newssendpass', $editpassword);
?>
<html>
<head>
<title>Admin Area</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body bgcolor="#FFFFFF" text="#000000">
<div align="center">
  <table width="700" border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td width="700" colspan="2" bgcolor="#CCCCCC">
        <div align="center">
          <h1>Admin Area</h1>
        </div>
      </td>
    </tr>
    <tr>
      <td width="173" bgcolor="#888888" valign="top">
        <div align="center">
          <p>&nbsp;</p>
          <p>&nbsp;</p>
          <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><a href="admin.php?action=writenews">Neue
            News</a><br>
            <a href="admin.php?action=editindex">News (+Feedback) editieren/loeschen</a></font></p>
          <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><a href="admin.php?action=users">Benutzerverwaltung</a></font></p>
                  <p><font face="Verdana, Arial, Helvetica, sans-sarif" size="2"><a href="admin.php?action=nletter">Newsletter</a></p>
          <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><a href="admin.php?action=logout">LogOut</a></font></p>
          <p>&nbsp;</p>
          <p>&nbsp;</p>
        </div>
      </td>
      <td width="527" bgcolor="#AAAAAA">
        <div align="center">
          <?php
                  //Variable $action überfrüfen und je nach Inhalt die entsprechende Funktion ausführen
                  switch($action)
{
        case 'login':
                echo 'Sie wurden erfolgreich eingeloggt!';
                break;
        case 'writenews':
                echo newnewsform();
                break;
        case 'newnewswrite':
                echo newnewswrite($subject, $text);
                break;
        case 'editindex':
                echo newseditindex();
                break;
        case 'editnews':
                echo newseditform($newsid);
                break;
        case 'newseditwrite':
                echo newseditwrite($id,$poster,$email,$datum,$newsid,$subject,$text);
                break;
        case 'editfeedback':
                echo feedbackeditform($newsid);
                break;
        case 'feedbackeditwrite':
                echo feedbackeditwrite($newsid, $poster, $email, $text, $delete);
                break;
        case 'deletenews':
                echo deletenews($newsid, $step);
                break;
        case 'users':
                echo useradmin_index();
                break;
        case 'newuser':
                echo adminnewuser('1');
                break;
        case 'newuserwrite':
                echo adminnewuser('2');
                break;
        case 'edituser':
                echo adminedituser('1');
                break;
        case 'edituserwrite':
                echo adminedituser('2');
                break;
        case 'deleteuser':
                echo admindeleteuser($user);
                break;
        case 'logout':
                echo 'Saemtliche Cookies des Scripts wurden entfernt!';
                break;
        case 'nletter':
                echo newsletter_getnews();
                break;
        case 'nlgen':
                echo newsletter_generate($insert);
                break;
        case 'nlsend':
                echo newsletter_send($subject, $sender, $newsletter);
                break;
        default:
                echo 'Es ist ein Fehler aufgetreten! Fehler Variable action "'.$action.'" nicht bekannt.';
}
                  ?>
        </div>
      </td>
    </tr>
    <tr>
      <td width="700" colspan="2" bgcolor="#CCCCCC">
        <div align="center">
          <p><font face="Verdana, Arial, Helvetica, sans-serif" size="2">Script
            by <a href="http://www.php4-coder.de">php4-coder.de</a></font></p>
        </div>
      </td>
    </tr>
  </table>
</div>
</body>
</html>