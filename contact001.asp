<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<HTML><HEAD><TITLE>Zebruar.com - interaktive Medien, Architektur , architecture, St&auml;dtebau, townplaning, 3d , Animationen , animation, Webdesign, Flash , Fotografie, Cad, Projektleitung, Werkplanung, Entwurf, Rainer Hansmeyer, Oststr.52 40667 Meerbusch, Germany, D&uuml;sseldorf, NRW,  </TITLE>
<META http-equiv=Content-Language content=en-us>
<META http-equiv=Content-Type content="text/html; charset=windows-1252"><LINK
href="zebruar0.htm"
type=text/css rel=stylesheet>
<STYLE type=text/css>#a108 {
        COLOR: black; TEXT-DECORATION: underline
}
#a201 {
        COLOR: black; TEXT-DECORATION: underline
}
</STYLE>

<META content="MSHTML 6.00.2800.1106" name=GENERATOR>
<SCRIPT language=JavaScript>
<!--
function MM_reloadPage(init) {
  if (init==true) with (navigator) {if ((appName=="Netscape")&&(parseInt(appVersion)==4)) {
    document.MM_pgW=innerWidth; document.MM_pgH=innerHeight; onresize=MM_reloadPage; }}
  else if (innerWidth!=document.MM_pgW || innerHeight!=document.MM_pgH) location.reload();
}
MM_reloadPage(true);


function MM_timelineGoto(tmLnName, fNew, numGotos) { //v2.0
  //
  var i,j,tmLn,props,keyFrm,sprite,numKeyFr,firstKeyFr,lastKeyFr,propNum,theObj;
  if (document.MM_Time == null) MM_initTimelines(); //if *very* 1st time
  tmLn = document.MM_Time[tmLnName];
  if (numGotos != null)
    if (tmLn.gotoCount == null) tmLn.gotoCount = 1;
    else if (tmLn.gotoCount++ >= numGotos) {tmLn.gotoCount=0; return}
  jmpFwd = (fNew > tmLn.curFrame);
  for (i = 0; i < tmLn.length; i++) {
    sprite = (jmpFwd)? tmLn[i] : tmLn[(tmLn.length-1)-i]; //count bkwds if jumping back
    if (sprite.charAt(0) == "s") {
      numKeyFr = sprite.keyFrames.length;
      firstKeyFr = sprite.keyFrames[0];
      lastKeyFr = sprite.keyFrames[numKeyFr - 1];
      if ((jmpFwd && fNew<firstKeyFr) || (!jmpFwd && lastKeyFr<fNew)) continue; //skip if untouchd
      for (keyFrm=1; keyFrm<numKeyFr && fNew>=sprite.keyFrames[keyFrm]; keyFrm++);
      for (j=0; j<sprite.values.length; j++) {
        props = sprite.values[j];
        if (numKeyFr == props.length) propNum = keyFrm-1 //keyframes only
        else propNum = Math.min(Math.max(0,fNew-firstKeyFr),props.length-1); //or keep in legal range
        if (sprite.obj != null) {
          if (props.prop2 == null) sprite.obj[props.prop] = props[propNum];
          else        sprite.obj[props.prop2][props.prop] = props[propNum];
      } }
    } else if (sprite.charAt(0)=='b' && fNew == sprite.frame) eval(sprite.value);
  }
  tmLn.curFrame = fNew;
  if (tmLn.ID == 0) eval('MM_timelinePlay(tmLnName)');
}

function MM_timelinePlay(tmLnName, myID) { //v1.2
  //
  var i,j,tmLn,props,keyFrm,sprite,numKeyFr,firstKeyFr,propNum,theObj,firstTime=false;
  if (document.MM_Time == null) MM_initTimelines(); //if *very* 1st time
  tmLn = document.MM_Time[tmLnName];
  if (myID == null) { myID = ++tmLn.ID; firstTime=true;}//if new call, incr ID
  if (myID == tmLn.ID) { //if Im newest
    setTimeout('MM_timelinePlay("'+tmLnName+'",'+myID+')',tmLn.delay);
    fNew = ++tmLn.curFrame;
    for (i=0; i<tmLn.length; i++) {
      sprite = tmLn[i];
      if (sprite.charAt(0) == 's') {
        if (sprite.obj) {
          numKeyFr = sprite.keyFrames.length; firstKeyFr = sprite.keyFrames[0];
          if (fNew >= firstKeyFr && fNew <= sprite.keyFrames[numKeyFr-1]) {//in range
            keyFrm=1;
            for (j=0; j<sprite.values.length; j++) {
              props = sprite.values[j];
              if (numKeyFr != props.length) {
                if (props.prop2 == null) sprite.obj[props.prop] = props[fNew-firstKeyFr];
                else        sprite.obj[props.prop2][props.prop] = props[fNew-firstKeyFr];
              } else {
                while (keyFrm<numKeyFr && fNew>=sprite.keyFrames[keyFrm]) keyFrm++;
                if (firstTime || fNew==sprite.keyFrames[keyFrm-1]) {
                  if (props.prop2 == null) sprite.obj[props.prop] = props[keyFrm-1];
                  else        sprite.obj[props.prop2][props.prop] = props[keyFrm-1];
        } } } } }
      } else if (sprite.charAt(0)=='b' && fNew == sprite.frame) eval(sprite.value);
      if (fNew > tmLn.lastFrame) tmLn.ID = 0;
  } }
}

function MM_initTimelines() { //v4.0
    //MM_initTimelines() Copyright 1997 Macromedia, Inc. All rights reserved.
    var ns = navigator.appName == "Netscape";
    var ns4 = (ns && parseInt(navigator.appVersion) == 4);
    var ns5 = (ns && parseInt(navigator.appVersion) > 4);
    document.MM_Time = new Array(1);
    document.MM_Time[0] = new Array(2);
    document.MM_Time["Timeline1"] = document.MM_Time[0];
    document.MM_Time[0].MM_Name = "Timeline1";
    document.MM_Time[0].fps = 15;
    document.MM_Time[0][0] = new String("sprite");
    document.MM_Time[0][0].slot = 2;
    if (ns4)
        document.MM_Time[0][0].obj = document["a6"];
    else if (ns5)
        document.MM_Time[0][0].obj = document.getElementById("a6");
    else
        document.MM_Time[0][0].obj = document.all ? document.all["a6"] : null;
    document.MM_Time[0][0].keyFrames = new Array(1, 6, 16, 20);
    document.MM_Time[0][0].values = new Array(2);
    if (ns5)
        document.MM_Time[0][0].values[0] = new Array("830px", "828px", "827px", "825px", "823px", "821px", "823px", "825px", "827px", "829px", "831px", "833px", "835px", "837px", "839px", "841px", "838px", "835px", "833px", "830px");
    else
        document.MM_Time[0][0].values[0] = new Array(830,828,827,825,823,821,823,825,827,829,831,833,835,837,839,841,838,835,833,830);
    document.MM_Time[0][0].values[0].prop = "left";
    if (ns5)
        document.MM_Time[0][0].values[1] = new Array("20px", "20px", "20px", "20px", "21px", "21px", "21px", "21px", "21px", "21px", "21px", "21px", "21px", "21px", "21px", "21px", "21px", "20px", "20px", "20px");
    else
        document.MM_Time[0][0].values[1] = new Array(20,20,20,20,21,21,21,21,21,21,21,21,21,21,21,21,21,20,20,20);
    document.MM_Time[0][0].values[1].prop = "top";
    if (!ns4) {
        document.MM_Time[0][0].values[0].prop2 = "style";
        document.MM_Time[0][0].values[1].prop2 = "style";
    }
    document.MM_Time[0][1] = new String("behavior");
    document.MM_Time[0][1].frame = 55;
    document.MM_Time[0][1].value = "MM_timelineGoto('Timeline1','1')";
    document.MM_Time[0].lastFrame = 55;
    for (i=0; i<document.MM_Time.length; i++) {
        document.MM_Time[i].ID = null;
        document.MM_Time[i].curFrame = 0;
        document.MM_Time[i].delay = 1000/document.MM_Time[i].fps;
    }
}
//-->
</SCRIPT>
</HEAD>
<BODY onload="MM_timelinePlay('Timeline1')">
<CENTER>
<DIV align=left></DIV>
  <DIV align=left>
    <p class="mlink">&nbsp;</p>
    <TABLE cellSpacing=0 cellPadding=5 width=513 align=left
border=0 height="706">
      <TBODY>
      <TR>
        <TD class=td-mainmenu vAlign=top width=8 height=658>
          <P class=mnmnu style="MARGIN-TOP: 12px; MARGIN-BOTTOM: 12px"><FONT
      size=1></FONT></P>
        </TD>
        <TD vAlign=top width=453 height=658>
          <div align="left"><font face="Geneva, Arial, Helvetica, san-serif" size="+3"><b><font face="Verdana, Arial, Helvetica, sans-serif" color="#000000"><font size="+1" class="td-mainmenu">ZEBRUAR.com</font></font></b></font>
            <font size="-5"><b><font face="Verdana, Arial, Helvetica, sans-serif" color="#000000"><span class="noborder">interaktive
            Medien</span></font></b></font><span class="noborder"><b><font face="Verdana, Arial, Helvetica, sans-serif" color="#000000">
            </font></b></span> </div>
          <P style="MARGIN-TOP: 12px; MARGIN-BOTTOM: 12px">&nbsp;</P>
          <form name="Zebruar" method="post" action="mailrelay.php">
            <p>
              <input type="text" name="jfm_field1">
              <span class="e-mail"><font face="Arial"> <b class="artist">your
              name:</b></font></span></p>
            <p>
              <input type="text" name="jfm_field2">
              <font face="Arial"><b class="e-mail">your e-mail:</b></font></p>
            <p>
              <input type="text" name="jfm_field3">
              <span class="e-mail"><font face="Arial"><b class="e-mail">subject:</b></font></span></p>
            <p class="e-mail"><span class="artist">
              <textarea name="field3" cols="27" rows="4" wrap="VIRTUAL" class="blue"></textarea>
              Your Message:</span><span class="artist"> </span></p>
            <p class="e-mail">
              <input type="submit" name="submit_button" value="Send Message" >
            </p>
          </form>
          <P style="MARGIN-TOP: 12px; MARGIN-BOTTOM: 12px">&nbsp;</P>
          <P style="MARGIN-TOP: 12px; MARGIN-BOTTOM: 12px">&nbsp;</P>
          <P style="MARGIN-TOP: 12px; MARGIN-BOTTOM: 12px">&nbsp;</P>
          <P style="MARGIN-TOP: 12px; MARGIN-BOTTOM: 12px">&nbsp;</P>
          <P style="MARGIN-TOP: 12px; MARGIN-BOTTOM: 12px">&nbsp;</P>
          <P style="MARGIN-TOP: 12px; MARGIN-BOTTOM: 12px">&nbsp;</P>
          <P style="MARGIN-TOP: 12px; MARGIN-BOTTOM: 12px">&nbsp;</P>
          <P style="MARGIN-TOP: 12px; MARGIN-BOTTOM: 12px">&nbsp;</P>
          <P style="MARGIN-TOP: 12px; MARGIN-BOTTOM: 12px">&nbsp;</P>
          <P style="MARGIN-TOP: 12px; MARGIN-BOTTOM: 12px">&nbsp;</P>
          <pre style="MARGIN-TOP: 12px; MARGIN-BOTTOM: 12px"><font face="Arial, Helvetica, sans-serif" size="1"><b></b></font></pre>
          <P style="MARGIN-TOP: 12px; MARGIN-BOTTOM: 12px">&nbsp;</P>
          <P style="MARGIN-TOP: 12px; MARGIN-BOTTOM: 12px">&nbsp;</P>
        </TD>
        <TD class=td-body vAlign=top width=22 height=658>
          <P>&nbsp;</P>
      <P>&nbsp;</P>
      <P>&nbsp;</P>
          <P><font face="Geneva, Arial, Helvetica, san-serif" size="+3"><b></b></font></P>
      <P>&nbsp;</P>
      <P>&nbsp;</P>
      <P>&nbsp;</P>
          <P>&nbsp; </P>
      <P>&nbsp;</P>
      <P>&nbsp;</P>
          <P> </P>
          <pre class=td-mainmenu style="MARGIN-TOP: 12px; MARGIN-BOTTOM: 12px"><span class="fit"><a href="#" class="fit">enter</a></span>
</pre>
          <p style="MARGIN-TOP: 12px; MARGIN-BOTTOM: 12px">&nbsp;</p>
          <p
  style="MARGIN-TOP: 12px; MARGIN-BOTTOM: 12px">&nbsp;</p>
        </TD></TR></TBODY></TABLE>
    <TABLE height=500 width="112%" border=0>
      <TBODY>
      <TR>
        <TD vAlign=top width=1200 height=486>
          <BLOCKQUOTE>
            <div id=l004
style="BORDER-RIGHT: #000000 1px; BORDER-TOP: #000000 1px; Z-INDEX: 19; LEFT: 864px; BORDER-LEFT: #000000 1px; WIDTH: 11px; BORDER-BOTTOM: #000000 1px; POSITION: absolute; TOP: 21px; HEIGHT: 700px; BACKGROUND-COLOR: #000000; layer-background-color: #000000"></div>
            <DIV id=a8
        style="BORDER-RIGHT: #000000 1px; BORDER-TOP: #000000 1px; Z-INDEX: 19; LEFT: 890px; BORDER-LEFT: #000000 1px; WIDTH: 10px; BORDER-BOTTOM: #000000 1px; POSITION: absolute; TOP: 20px; HEIGHT: 700px; BACKGROUND-COLOR: #000000; layer-background-color: #000000"></DIV>
        <DIV id=a1/default.htm
        style="BORDER-RIGHT: #000000 1px; BORDER-TOP: #000000 1px; Z-INDEX: 19; LEFT: 680px; BORDER-LEFT: #000000 1px; WIDTH: 12px; BORDER-BOTTOM: #000000 1px; POSITION: absolute; TOP: 20px; HEIGHT: 700px; BACKGROUND-COLOR: #000000; layer-background-color: #000000"></DIV>
        <DIV id=a1/default.htm0
        style="BORDER-RIGHT: #000000 1px; BORDER-TOP: #000000 1px; Z-INDEX: 19; LEFT: 952px; BORDER-LEFT: #000000 1px; WIDTH: 12px; BORDER-BOTTOM: #000000 1px; POSITION: absolute; TOP: 20px; HEIGHT: 700px; BACKGROUND-COLOR: #000000; layer-background-color: #000000"></DIV>
        <DIV id=a3
        style="BORDER-RIGHT: #000000 1px; BORDER-TOP: #000000 1px; Z-INDEX: 19; LEFT: 740px; BORDER-LEFT: #000000 1px; WIDTH: 12px; BORDER-BOTTOM: #000000 1px; POSITION: absolute; TOP: 20px; HEIGHT: 700px; BACKGROUND-COLOR: #000000; layer-background-color: #000000"></DIV>
        <DIV id=a5
        style="BORDER-RIGHT: #000000 1px; BORDER-TOP: #000000 1px; Z-INDEX: 19; LEFT: 800px; BORDER-LEFT: #000000 1px; WIDTH: 12px; BORDER-BOTTOM: #000000 1px; POSITION: absolute; TOP: 20px; HEIGHT: 700px; BACKGROUND-COLOR: #000000; layer-background-color: #000000"></DIV>
        <DIV id=a4
        style="BORDER-RIGHT: #000000 1px; BORDER-TOP: #000000 1px; Z-INDEX: 19; LEFT: 772px; BORDER-LEFT: #000000 1px; WIDTH: 12px; BORDER-BOTTOM: #000000 1px; POSITION: absolute; TOP: 20px; HEIGHT: 700px; BACKGROUND-COLOR: #000000; layer-background-color: #000000"></DIV>
        <DIV id=a9
        style="BORDER-RIGHT: #000000 1px; BORDER-TOP: #000000 1px; Z-INDEX: 19; LEFT: 920px; BORDER-LEFT: #000000 1px; WIDTH: 12px; BORDER-BOTTOM: #000000 1px; POSITION: absolute; TOP: 20px; HEIGHT: 700px; BACKGROUND-COLOR: #000000; layer-background-color: #000000"></DIV>
        <DIV id=a2
        style="BORDER-RIGHT: #000000 1px; BORDER-TOP: #000000 1px; Z-INDEX: 19; LEFT: 710px; BORDER-LEFT: #000000 1px; WIDTH: 12px; BORDER-BOTTOM: #000000 1px; POSITION: absolute; TOP: 20px; HEIGHT: 700px; BACKGROUND-COLOR: #000000; layer-background-color: #000000"></DIV>
        <DIV id=a1/default.htm1
        style="BORDER-RIGHT: #000000 1px; BORDER-TOP: #000000 1px; Z-INDEX: 19; LEFT: 980px; BORDER-LEFT: #000000 1px; WIDTH: 12px; BORDER-BOTTOM: #000000 1px; POSITION: absolute; TOP: 20px; HEIGHT: 700px; BACKGROUND-COLOR: #000000; layer-background-color: #000000"></DIV>
        <DIV id=a1/default.htm5
        style="BORDER-RIGHT: #000000 1px; BORDER-TOP: #000000 1px; Z-INDEX: 19; LEFT: 1100px; BORDER-LEFT: #000000 1px; WIDTH: 12px; BORDER-BOTTOM: #000000 1px; POSITION: absolute; TOP: 20px; HEIGHT: 700px; BACKGROUND-COLOR: #000000; layer-background-color: #000000"></DIV>
        <DIV id=a1/default.htm2
        style="BORDER-RIGHT: #000000 1px; BORDER-TOP: #000000 1px; Z-INDEX: 19; LEFT: 1010px; BORDER-LEFT: #000000 1px; WIDTH: 12px; BORDER-BOTTOM: #000000 1px; POSITION: absolute; TOP: 20px; HEIGHT: 700px; BACKGROUND-COLOR: #000000; layer-background-color: #000000"></DIV>
        <DIV id=a6
        style="BORDER-RIGHT: #000000 1px; BORDER-TOP: #000000 1px; Z-INDEX: 19; LEFT: 830px; BORDER-LEFT: #000000 1px; WIDTH: 12px; BORDER-BOTTOM: #000000 1px; POSITION: absolute; TOP: 20px; HEIGHT: 700px; BACKGROUND-COLOR: #000000; layer-background-color: #000000"></DIV>
        <DIV id=a1/default.htm4
        style="BORDER-RIGHT: #000000 1px; BORDER-TOP: #000000 1px; Z-INDEX: 19; LEFT: 1070px; BORDER-LEFT: #000000 1px; WIDTH: 12px; BORDER-BOTTOM: #000000 1px; POSITION: absolute; TOP: 20px; HEIGHT: 700px; BACKGROUND-COLOR: #000000; layer-background-color: #000000"></DIV>
        <DIV id=a1/default.htm3
        style="BORDER-RIGHT: #000000 1px; BORDER-TOP: #000000 1px; Z-INDEX: 19; LEFT: 1040px; BORDER-LEFT: #000000 1px; WIDTH: 12px; BORDER-BOTTOM: #000000 1px; POSITION: absolute; TOP: 20px; HEIGHT: 700px; BACKGROUND-COLOR: #000000; layer-background-color: #000000"></DIV>
        <P class=mlink align=right>&nbsp;</P>
        <P class=td-mainmenu align=right>&nbsp;</P>
        <P align=right>&nbsp;</P>
        <P class=table-footer align=right>&nbsp;</P>
            <P align=right>&nbsp;</P>
        <BLOCKQUOTE>
          <BLOCKQUOTE>
            <BLOCKQUOTE>
              <P>&nbsp;</P>
              <P>&nbsp;</P>
              <P>&nbsp;</P>
              <P>&nbsp;</P>
              <P>&nbsp;</P>
                  <P>&nbsp;</P>
                </BLOCKQUOTE></BLOCKQUOTE></BLOCKQUOTE></BLOCKQUOTE>
      <P>&nbsp;</P></TD></TR></TBODY></TABLE>
<P>&nbsp;</P>
<P>&nbsp;</P>
<P>&nbsp;</P>
<P>&nbsp;</P></DIV></CENTER></BODY></HTML>

<!-- This document saved from http://zebruar.com/ -->