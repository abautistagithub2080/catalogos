<?php 
include("../../Tls/Tls.php");
$bDatoMod=false;
$EsRegistro = $_COOKIE["EsRegistro"]; $EsRegistroC = $_COOKIE["EsRegistro"];
if($EsRegistro == 0){
    $SQL="SELECT * FROM CatUsuario WHERE IDUsr=" . $_COOKIE["IDUsr"]; 	
    $rsData=FNRS($SQL); $nTotal=mysql_num_rows($rsData); $row = mysql_fetch_assoc($rsData);	
    if($nTotal>0)
    {  
        $WNom=$row["Nombre"]; $WPat=$row["Paterno"]; $WMat=$row["Materno"];
        $WUsr=FNDcHx($row["Usuario"]); $WPass=FNDcHx($row["Password"]);	
        $EsRegistro = $row["EsRegistro"]; $NomCorto = $row["NombreCorto"]; 
    }
    mysql_free_result($rsData); unset($rsData); $rsData=null;
}


if($_POST)
{
    $nIDUsr=$_POST["cbxUsr"]; 
    if($nIDUsr=="-1")
    {  
    }
	else
	{
        if($nIDUsr=="") $nIDUsr= $_COOKIE["IDUsr"];
        $SQL="SELECT * FROM CatUsuario WHERE IDUsr=" . $nIDUsr; 	
        $rsData=FNRS($SQL); $nTotal=mysql_num_rows($rsData); $row = mysql_fetch_assoc($rsData);	
        if($nTotal>0)
		{  
            $WNom=$row["Nombre"]; $WPat=$row["Paterno"]; $WMat=$row["Materno"];
            $WUsr=FNDcHx($row["Usuario"]); $WPass=FNDcHx($row["Password"]);	
			$EsRegistro = $row["EsRegistro"]; $NomCorto = $row["NombreCorto"];			   
        }
		mysql_free_result($rsData); unset($rsData); $rsData=null;
    } 
	if($_POST["ESSVE"]=="1")
	{
        $WNom=$_POST["txtNom"]; $WPat=$_POST["txtPat"]; $WMat=$_POST["txtMat"]; $WUsr=FNCdHx($_POST["txtUsr"]); $WPass=FNCdHx($_POST["txtPass"]);
		$NomCorto = $_POST["txtNomCorto"]; $IDUsers=$_COOKIE["IDUsr"]; $bDatoMod=true;
	    if($nIDUsr=="-1") 
		{
            $SQL="INSERT INTO CatUsuario(Nombre,Paterno, Materno, Usuario, Password, EsRegistro, IDUsers) VALUES('" . $WNom . "','" . $WPat . "', '" . $WMat . "', '" . $WUsr . "', '" . $WPass . "', 0, ". $IDUsers .");";
            SPCMD($SQL);
		    $nIDUsr=-1;		
			$WNom=""; 
			$WPat="";
			$WMat="";
			$WUsr="";
			$WPass="";	
		}
		else
		{
            $SQL="UPDATE CatUsuario SET NombreCorto='" . $NomCorto . "',Nombre='" . $WNom . "',Paterno='" . $WPat . "', Materno='" . $WMat . "', Usuario='" . $WUsr . "', Password='" . $WPass . "' WHERE IDUsr=" . $nIDUsr . ";";
            SPCMD($SQL);		
			if($EsRegistroC==1){
		        $nIDUsr=-1;			
			    $WNom=""; 
			    $WPat="";
			    $WMat="";
			    $WUsr="";
			    $WPass="";	  
			    $NomCorto="";  
			}
		}
	} 
	if($_POST["ESDEL"]=="1")
	{
        $SQL="DELETE FROM CatUsuario WHERE IDUsr=" . $nIDUsr; SPCMD($SQL);
		$nIDUsr=-1; $WNom=""; $WPat=""; $WMat=""; $WUsr=""; $WPass="";	    
	} 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title></title>
    <meta http-equiv="content-type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../../bootstrap/css/bootstrap.min.css">
    <script src="../../jquery/jquery-3.1.1.min.js"></script>
    <script src="../../bootstrap/js/bootstrap.min.js"></script>
    <script language="javascript" src="../../Tls/Tls.js"></script>
	<script language="javascript" type="text/javascript">
        function SPSendCBX(){
			gEBI("HD1").value=gEBI("cbxUsr").value;
			gEBI("Frm1").submit();
		}
		function FNSave()
		{
            gEBI("ESSVE").value="1";
            return true;
		}
		function FNDel()
		{
            gEBI("ESDEL").value="1";
            return true;
		}
	</script>
</head>
<body>
    <form id="Frm1" name="Frm1" method="post" action="">
		<div class="container">
            <h2></h2>
            <div class="form-group">
                <label for="sel1">Selecciona un usuario:</label>
                <?php 
                $WEsRegistro = $EsRegistroC==0 ? 'disabled' : '';
				?>
                <select id="cbxUsr" name="cbxUsr" class="form-control" onChange="SPSendCBX();" <?php echo($WEsRegistro) ?>>			     
				    <option value="-1">--Selecciona una opción--</option>
                    <?php
                    $SQL="SELECT IDUsr, CONCAT(Nombre, ' ', Paterno, ' ', Materno) AS NOM FROM CatUsuario WHERE IDUsr=" . $_COOKIE["IDUsr"] . " OR IDUsers=" . $_COOKIE["IDUsr"] .";";  
					$rsData=FNRS($SQL); 
					while ($rs = mysql_fetch_assoc($rsData))
					{
					?>     
                        <option value="<?php echo($rs["IDUsr"]);?>"><?php echo($rs["NOM"]);?></option>
					<?php   
                    }
                    mysql_free_result($rsData);	$rs=null;								
					?>					
                </select>
                <?php 
                $nIDUsr = $EsRegistroC==0 ? $_COOKIE["IDUsr"] : $nIDUsr;
				?>				
				<script language="javascript" type="text/javascript">
                    FNCombo("cbxUsr","<?php echo($nIDUsr); ?>");				
				</script>
			</div>
            <?php if($EsRegistro == 1){ ?>			
            <div class="form-group">
                <label for="email">Nombre Corto:</label>
                <input type="text" class="form-control" id="txtNomCorto" name="txtNomCorto" placeholder="Nombre Corto" value="<?php echo($NomCorto)?>">
            </div>						
			<?php }?>
			<div class="form-group">
				<label for="email">Nombre:</label>
				<input type="text" class="form-control" id="txtNom" name="txtNom" placeholder="Nombre" value="<?php echo($WNom);?>">
			</div>
			<div class="form-group">
				<label for="email">Paterno:</label>
				<input type="text" class="form-control" id="txtPat" name="txtPat" placeholder="Paterno" value="<?php echo($WPat);?>">
			</div>
			<div class="form-group">
				<label for="email">Materno:</label>
                <input type="text" class="form-control" id="txtMat" name="txtMat" placeholder="Materno" value="<?php echo($WMat);?>"> 
            </div>
			<div class="form-group">
				<label for="email">Usuario:</label>
                <?php
                if($EsRegistroC == 0 && $bDatoMod)
                {
                    $WUsr = FNDcHx($WUsr); $WPass = FNDcHx($WPass);			
                }
				?>							
				<input type="text" class="form-control" id="txtUsr" name="txtUsr" placeholder="Usuario" value="<?php echo($WUsr);?>">
			</div>
            <div class="form-group">
				<label for="email">Contraseña:</label>
                <input type="text" class="form-control" id="txtPass" name="txtPass" placeholder="Contraseña" value="<?php echo($WPass);?>">
			</div>
			<button type="submit" id="btnSve" name="btnSve" class="btn btn-default" onClick="return FNSave();">Guardar</button>&nbsp;&nbsp;&nbsp;&nbsp;
			<?php
            if($EsRegistroC == 1)
			{			
            ?>
			<button type="submit" id="btnDel" name="btnDel" class="btn btn-default" onClick="return FNDel();">Borrar</button>	   
			<?php
			}
			?>
		</div> 
		<input type="hidden" id="HD1" name="HD1" value="0">    
        <input type="hidden" id="ESSVE" name="ESSVE" value="0">  
        <input type="hidden" id="ESDEL" name="ESDEL" value="0">
    </form>
</body>
</html>
