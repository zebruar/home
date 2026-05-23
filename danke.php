<font face="Arial"></font><?
/*
############################################################################
#
#   (c) Feindt Computerservice, 2001
#
############################################################################
#
# Formmailer V.1.0
# COPYRIGHT NOTICE
# Copyright 2001 Feindt Computerservice
# All Rights Reserved.
# EMail: seba@pc-schule24.de
# URL  : http://www.scripte.pc-schule24.de
#
# Formmailer darf von jedermann kostenlos benutzt und geändert werden, solange
# dieser Copyright-Verweis und die restlichen Kommentare erhalten bleiben. Mit
# dem Einsatz dieses Skripts akzeptieren Sie, daß Feindt Computerservice von jeglicher
# Haftung und Gewährleistung hinsichtlich des Einsatzes befreit ist.
#
# Der Verkauf dieses Skripts, auch in modifizierter Form, ist ohne vorherige
# schriftliche Genehmigung ausdrücklich untersagt.
#
# Um dieses Skript über das Internet oder irgendein anderes Medium
# weiterzuverbreiten, benötigen Sie vorher unsere Erlaubnis. In jeden Fall
# müssen der Copyright-Verweis und die restlichen Kommentare erhalten bleiben.
###############################################################################

Dieses Script kann in bestehende PHP-Seiten problemlos eingebaut werden.
Einfach alles markieren und kopieren. Aber denkt an die obenstehenden Bedingungen.
*/

/*Hier werden alle Daten eingegeben*/
/*An wen soll die Anfrage gerichtet sein?*/
$webmaster = "mail@zebruar.com";

/*Welche E-Mail-Adresse soll als Absender eingegeben werden?*/
$absender = "mail@zebruar.com";


/*Wie soll die Mail aussehen, die an den webmaster gerichtet ist? Formularfelder werden wie folgt eingefügt "$NameDesFeldes"*/
/*Betreff*/        $betreffwebmaster = "Anfrage an Zebruar.com";
/*Textkörper*/  $koerperwebmaster = "$name ($mail) hat über die Webseite von Zebruar.com folgende Nachricht hinterlassen:
                $nachricht";

/*wie soll die Mail aussehen, die an den Absender gerichtet ist?*/
/*Betreff*/        $betreffabsender = "Dies ist die Kopie ihrer Anfrage, Z E B R U A R . com interaktive Medien";
/*Textkörper*/         $koerperabsender = "herzlichen Dank für ihre Nachricht an Z E B R U A R .com interaktive Medien \n Sie haben folgende Nachricht versandt:\n $nachricht\n";

/*Welche Fehlermeldung soll ausgegeben werden, wenn die E-Mail-Adresse falsch eingegeben wurde? Bitte mit HTML-Tags arbeiten,
es können auch Klassen für CSS zugewiesen werden*/
$mailfalsch = "<p class=ueber1>Fehler</p><p>Leider ist die E-Mail-Adresse falsch</p><p>Bitte kontrollieren Sie noch einmal die Eingabe und sende das Formular erneut ab.";

/*Welche Fehlermeldung soll ausgegeben werden, wenn nicht alle Pflicht-Felder ausgefüllt sind?*/
$felderleer = "<p class=ueber1>Fehler</p><p>Die Nachricht konnte nicht versandt werden, da nicht alle Felder ausgefüllt wurden</p>";

/*Wie soll der Text aussehen, wenn die E-Mail versendet wurde?*/
$abgesandt = "<p class=ueber1>vielen Dank,</p><p>, wir haben die Nachricht versandt und werden uns baldmöglichst bei ihnen melden  Z E B R U A R . com interaktive Medien .</p>";

/*Sind alle Felder ausgefüllt? für jedes Feld das ausgefüllt sein muß, muß hier ein entsprechender Eintrag gemacht werden*/
if ($name == "" || $mail =="" || $nachricht =="")
/*##############################################################################
  #Bitte ab hier nichts mehr ändern. Alle Angaben sind im oberen Teil zu machen#
  ##############################################################################*/
        {
        /*nein*/
        echo "$felderleer";
        }
                else
                        {
                        /*ja*/
                        /*Ist die E-Mail-Adresse richtig eingegeben?*/
                        if (ereg("^[_a-zA-Z0-9-]+(\.[_a-zA-Z0-9-]+)*@([a-zA-Z0-9-]+\.)+([a-zA-Z]{2,3})$", $mail))
                                {
                                /*E-Mail-Adresse ist richtig*/
                                mail("$webmaster","$betreffwebmaster","$koerperwebmaster\n","FROM: $absender\n");

                                /*Soll der Absender eine Kopie erhalten?*/
                                if ($kopie == "ja")
                                        {
                                        mail("$mail","$betreffabsender","$koerperabsender","FROM: $absender\n");
                                        echo "$abgesandt";
                                        }
                                else
                                        {
                                        echo "$abgesandt";
                                        }
                                }
                                else
                                {
                                        /*nein*/
                                        echo "$mailfalsch";
                                }
                }
?>