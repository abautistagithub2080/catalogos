<?php
include("../../Tls/Tls.php");
$Status=0;
$IDFile=$_GET['IDFile']; 
if($IDFile=="")	$IDFile=0;
if($IDFile==0)
{  
}
else
{ 
	$SQL="SELECT * FROM tblFiles WHERE IDFile=" . $IDFile; 
	$rsData=FNRS($SQL); $nTotal=mysql_num_rows($rsData); $row = mysql_fetch_assoc($rsData);	
	if($nTotal>0)
	{  
        $ComImagen=$row["ComImagen"]; 
		$Status=$row["Status"];
	}
	mysql_free_result($rsData); unset($rsData); $rsData=null;
} 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../../bootstrap/css/bootstrap.min.css">
    <script src="../../jquery/jquery-3.1.1.min.js"></script>
    <script src="../../bootstrap/js/bootstrap.min.js"></script>
    <script src="../../Tls/Tls.js"></script>		
	<script language="javascript" type="text/javascript">
        function FNValida(){		    
            if (!FNFrcWrt("ComFile", "Debe de escribir un comentario", "ComFile")) return false;    
			return true;       
        }
	</script>
</head>
<body>
    <form action="upload.php" method="post" enctype="multipart/form-data">
		<div class="container">
            <h2></h2>						
            <div class="form-group">
                <label for="sel1">Selecciona una imagen</label>
                <input type="file" name="fileToUpload" id="fileToUpload" class="form-control">                
            </div>
			<div class="form-group">
				<label for="User">Breve Descripción</label>
				<input type="text" class="form-control" id="ComFile" name="ComFile" value="<?php echo($ComImagen); ?>" placeholder="Breve descripción para el Archivo"/>
			</div>			
			<input type="submit" value="Subir Imagen" name="submit" class="btn btn-default" onClick="return FNValida();">			
		</div>
        <input type="hidden" value="<?php echo($IDFile) ?>" id="HDIDFile" name="HDIDFile">
        <input type="hidden" value="<?php echo($Status) ?>" id="HDStatus" name="HDStatus">				
    </form>
</body>
</html>
