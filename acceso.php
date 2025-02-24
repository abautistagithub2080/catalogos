<?php 
include("Tls/Tls.php");
if($_POST)
{
	$past = time() - 3600;
	foreach ($_COOKIE as $key => $value ) setcookie( $key, $value, $past, '/' );
    $WUsr=FNCdHx($_POST['txtUsr']); $WPas=FNCdHx($_POST['txtPass']); 
    $rsData=FNRS("CALL spGetUsuario('$WUsr','$WPas')"); $nTotal=mysql_num_rows($rsData); $row = mysql_fetch_assoc($rsData);	
    if($nTotal>0)
    {  
        $IDUsr = $row["IDUsr"]; $EsRegistro = $row["EsRegistro"]; $IDUsers = $row["IDUsers"];
        $WNombre = $row["Nombre"]; $WPaterno = $row["Paterno"]; $WMaterno = $row["Materno"];		    
		$WUser = $WNombre . " " . $WPaterno . " " . $WMaterno;
        setcookie("IDUsr", $IDUsr, time() + (86400 * 30), "/"); setcookie("USER", $WUser, time() + (86400 * 30), "/");
        setcookie("EsRegistro", $EsRegistro, time() + (86400 * 30), "/"); setcookie("IDUsers", $IDUsers, time() + (86400 * 30), "/");	
    ?>
		<script language="javascript" type="text/javascript">
			top.location.href = "sistema.html";
		</script>
    <?php  
    }    
	else
	{
       echo("Lo siento, no tienes Acceso...");
    }
    mysql_free_result($rsData); unset($rsData); $rsData=null;
}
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
	<script language="javascript">
	   function SP(){
	       /*alert("Queobolas..");
		   return false;*/
	   }
	</script>
</head>
<body>
    <form id="form1" method="post">
        <nav class="navbar navbar-inverse">
            <div class="container-fluid">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
					</button>
                <a class="navbar-brand" href="/catalogos" target="_top">CatalogOS</a>
			</div>
                <div class="collapse navbar-collapse" id="myNavbar">
                    <ul class="nav navbar-nav">
                        <li><a href="contacto.html" target="_top">Contacto</a></li>
                        <li><a href="catalogo.php" target="_top">Catálogo</a></li>						
                        <li><a href="acceso.html" target="_top">Acceso al Sistema</a></li>
                    </ul>
                </div>
            </div>
        </nav>   
        <div class="container">
            <div class="form-group">
                <label for="email">Usuario:</label>
                <input type="text" class="form-control" id="txtUsr" name="txtUsr" placeholder="Usuario">
            </div>
            <div class="form-group">
                <label for="pwd">Password:</label>
                <input type="password" class="form-control" id="txtPass" name="txtPass" placeholder="Password">
            </div>
            <button type="submit" id="btn1" name="btn1" class="btn btn-default" onClick="return SP();">Accesar</button>
			<br>
			<a href="registro.php" target="_top">Registro</a>
        </div>
    </form>
</body>
</html>