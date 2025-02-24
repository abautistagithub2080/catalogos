<?php
function SPOpnDB()
{
    $DB=mysql_connect("localhost","theflirt_usrCat","Th4l142020+"); mysql_select_db("theflirt_catalogos", $DB);
}
function SPCMD($WSQL)
{   
    SPOpnDB();
	if (!mysql_query($WSQL))
	{
	  die('Error: ' . mysql_error());
	}	
}	
function FNRS($WSQL)
{
    SPOpnDB(); $result = mysql_query($WSQL);
	return $result;
}
function FNMailCmpx($WMail, $WSubj, $WFrm, $WBody)
{
    $WPOP = "mail.araza.mx"; $WDOM="araza.mx"; $WUsr="info@araza.mx"; $WPass="infoweb1980+"; $bPaso=FALSE; $WFromNm="info@araza.mx"; $WFromMl="info@araza.mx"; $WRply = "webmaster@araza.mx";    
    $params['host'] = $WPOP; $params['port'] = 25; $params['helo'] = $WDOM; $params['auth'] = TRUE; $params['user']=$WUsr; $params['pass']=$WPass;	
    $WHdrs = "MIME-Version: 1.0\r\n"; $WHdrs.= "From: =?utf-8?b?".base64_encode($WFromNm)."?= <".$WFromMl.">\r\n"; $WHdrs.= "Content-Type: text/html;charset=utf-8\r\n";
    $WHdrs.= "Reply-To: $WRply\r\n"; $WHdrs.= "X-Mailer: PHP/" . phpversion(); 	$send_params['recipients'] = array($WMail); 	
    $send_params['headers']	= array($WHdrs,"To: ". $WMail , "Subject: " . $WSubj); $send_params['from'] = $WFrm; $send_params['body']= $WBody;	
	$bPaso= ((is_object($smtp = @smtp::connect($params)) AND $smtp->send($send_params)) ? TRUE : FALSE); 	
	if(!$bPaso) print_r($smtp->errors);
    $smtp->quit(); unset($smtp);
	return $bPaso;
}
function FNCdHx($WHnd)
{
    $nKey=31;
    for($J=0;$J<=strlen($WHnd)-1;$J++)
    {   
        $WCar=substr($WHnd,$J,1); $nAsc = FNAsc($WCar)*$nKey;	$nHex= dechex($nAsc);
        $Wrd=$Wrd . (strlen($nHex)==4 ? $nHex : str_pad("0" . $nHex,4, STR_PAD_LEFT));
    }
    return $Wrd;
}
function FNAsc($WAsc)
{
    $aAsc=unpack("C*", $WAsc); $nAsc = $aAsc[1];
    return $nAsc; 
}
function FNDcHx($WHnd)
{
	$nKey=31; $J=0; $nlen=strlen($WHnd);
	while($J<$nlen)
	{
        $WCar=substr($WHnd,$J,4); $XCar=$WCar; $nHNum=intval($XCar,16); $nChr = $nHNum / $nKey;
        $Wrd = $Wrd . chr($nChr);
        $J=$J+4;
    }
    return $Wrd;
}

function FNTimes()
{
    $time = time(); $TimeStr=date("Y-m-d H:i:s", $time); $TimeZoneNameFrom="UTC"; $TimeZoneNameTo="America/Mexico_City";
    $WFec=date_create($TimeStr, new DateTimeZone($TimeZoneNameFrom))->setTimezone(new DateTimeZone($TimeZoneNameTo))->format("H:i:s");
    return $WFec;
}

function FNTime()
{
    $time = time(); $TimeStr=date("Y-m-d H:i:s", $time); $TimeZoneNameFrom="UTC"; $TimeZoneNameTo="Mexico/General";
    $WFec=date_create($TimeStr, new DateTimeZone($TimeZoneNameFrom))->setTimezone(new DateTimeZone($TimeZoneNameTo))->format("d/m/Y H:i:s");
    return $WFec;
}
function FNDVMes($nMes)
{
    $oMes = array("AA", "Enero", "Febrero", "Marzo", "Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre"); $nEle = count($oMes); $WMes="";
    for($K=0; $K<$nEle; $K++)
    {
        if($K == $nMes) //
        {
            $WMes = $oMes[$K]; break;
        }
    }
    return $WMes;
}
function FNDevRuta($IDFile)
{
	$SQL="SELECT Ruta FROM tblFiles WHERE IDFile=" . $IDFile; $Ruta="";
	$rsData=FNRS($SQL); $nTotal=mysql_num_rows($rsData); $row = mysql_fetch_assoc($rsData);	
	if($nTotal>0) $Ruta=$row["Ruta"];
	unset($row); $row=null;	mysql_free_result($rsData); unset($rsData); $rsData=null;
    return $Ruta;
}
?>