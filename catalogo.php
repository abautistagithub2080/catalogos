<?php 
include("Tls/Tls.php");
$EMP = $_GET["emp"]; $nTotal = 0; $IDUsr = 0;
if(empty($EMP)) $EMP="demo";
$SQL="SELECT IDUsr FROM CatUsuario WHERE EsRegistro=1 AND NombreCorto='". strtolower($EMP) ."'";
$rsData=FNRS($SQL); $nTotal=mysql_num_rows($rsData); $row = mysql_fetch_assoc($rsData);	
if($nTotal>0) $IDUsr = $row["IDUsr"]; 
unset($row); $row=null; mysql_free_result($rsData); unset($rsData); $rsData=null;
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head runat="server">
    <title>CatalogOS | El Sitio en la Web para mostrar, demostrar y publicar sus catálogos.</title>
    <link rel="shortcut icon" href="img/casco1.ico"/>	
     <meta http-equiv="content-type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css"/>
    <link rel="stylesheet" type="text/css" href="Tls/Tls.css"/>
    <script src="jquery/jquery-3.4.1.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>	
</head>
<body>
    <form id="form1">
        <nav class="navbar navbar-inverse">
            <div class="container-fluid">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
					</button>
                <a class="navbar-brand" href="/catalogos" target="_self">CatalogOS</a>
			</div>
                <div class="collapse navbar-collapse" id="myNavbar">
                    <ul class="nav navbar-nav">
                        <li><a href="contacto.html">Contacto</a></li>
                        <li><a href="catalogo.php">Catálogo</a></li>						
                        <li><a href="acceso.html">Acceso al Sistema</a></li>
                    </ul>
                </div>
            </div>
        </nav>      
        <div class="container">
            <h1>Catálogo</h1>
			<?php
			$J=0;
			$SQL="SELECT * FROM tblFiles WHERE Status = 1 AND IDUsr='" . $IDUsr  . "' ORDER BY IDFile ASC;";	
			$rsData=FNRS($SQL); 
			while ($rs = mysql_fetch_assoc($rsData))
			{ 
				$J++;
				if($J==3){
			?>
			<div class="row">
			<?php
					$J=0;
				}
			?>
			<div class="col-md-4">
				<div class="thumbnail">
					<a href="FILES_MN/<?php echo($rs['NameFile']); ?>" target="_blank">
						<img src="FILES_MN/<?php echo($rs['NameFile']); ?>" style="width:350px; height:350px">
						<div class="caption">
							<p><?php echo($rs['ComImagen']); ?></p>
						</div>
					</a>
				</div>
			</div>
			<?php
				if($J==3){
			?>
			</div>
			<?php
					$J=0;
				}
			}
			unset($rs); $rs=null; mysql_free_result($rsData); unset($rsData); $rsData=null;
			?>  
        </div>
    </form>
</body>
</html>
