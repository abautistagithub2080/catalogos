<?php
define('DB_HOST','localhost:3306'); define('DB_USER','root');
define('DB_PASS','12345'); define('DB_NAME','catalogos');	
function SPOpnDB()
{
    try
    { 
        $DB = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME,DB_USER, DB_PASS, array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8'"));
        return $DB;
    }
    catch (PDOException $e)
    {
        exit("Error: " . $e->getMessage());
    }
}

function SPCMD($WSQL, $EsRS)
{     
    try
    {
        $DB = SPOpnDB(); $sql = $DB-> prepare($WSQL);   
        $sql->execute();
        if($EsRS==1) return $sql;              
        $DB = null;
    } 
    catch(PDOException $e) {
        echo "<br/>Connection failed: " . $e->getMessage() . "<br/>";
    }    
}	
function FNRS($WSQL,&$Total)
{    
    $query = SPCMD($WSQL,1); 
    $results = $query->fetchAll(PDO::FETCH_OBJ);
    $Total = $query->rowCount();
    return $results;
}
function FNCdHx($WHnd)
{
    $nKey=31; $Wrd="";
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
    $Wrd = ""; $nKey=31; $J=0; $nlen=strlen($WHnd);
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
	$rsData=FNRS($SQL, $nTotal); 
	if($nTotal>0){
        foreach($RSA as $rs) $Ruta = $rs->Ruta; 
    } 
	unset($rsData); $rsData=null;
    return $Ruta;
}
?>