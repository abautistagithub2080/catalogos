<?php
include("Tls/Tls.php");
if($_POST){
    $WNom=$_POST["txtNom"]; $WPat=$_POST["txtPat"]; $WMat=$_POST["txtMat"]; $Email=$_POST["txtEmail"] ;$WUsr=FNCdHx($_POST["txtUsr"]); $WPass=FNCdHx($_POST["txtPass"]);
    $SQL="INSERT INTO CatUsuario(Nombre,Paterno, Materno, Email, Usuario, Password, EsRegistro) VALUES('" . $WNom . "','" . $WPat . "', '" . $WMat . "', '" . $Email . "','" . $WUsr . "', '" . $WPass . "', 1);"; 
    SPCMD($SQL,0);
?>		
	<script language="javascript" type="text/javascript">
		top.location.href = "sistema.html";
	</script>	
<?php		
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <title>CatalogOS | El Sitio en la Web para mostrar, demostrar y publicar sus catálogos.</title>
    <link rel="shortcut icon" href="img/casco1.ico"/>	
    <meta http-equiv="content-type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css"/>
    <script src="jquery/jquery-3.4.1.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
</head>
<body>
    <form method="post" name="frmReg" id="frmReg">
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
            <h1>Registro</h1>			
            <div class="row show-grid">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="pwd">Nombre:</label>
                        <input type="text" class="form-control" id="txtNom" name="txtNom" placeholder="Nombre"/>
                    </div>
                    <div class="form-group">
                        <label for="pwd">Apellido Paterno:</label>
                        <input type="text" class="form-control" id="txtPat" name="txtPat" placeholder="Apellido Paterno"/>
                    </div>
                    <div class="form-group">
                        <label for="pwd">Apellido Materno:</label>
                        <input type="text" class="form-control" id="txtMat" name="txtMat" placeholder="Apellido Materno"/>
                    </div>
                    <div class="form-group">
                        <label for="pwd">Usuario:</label>
                        <input type="text" class="form-control" id="txtUsr" name="txtUsr" placeholder="Usuario"/>
                    </div>
                    <div class="form-group">
                        <label for="pwd">Contraseña:</label>
                        <input type="text" class="form-control" id="txtPass" name="txtPass" placeholder="Contraseña"/>
                    </div>

                    <div class="form-group">
                        <label for="pwd">Correo electrónico:</label>
                        <input type="text" class="form-control" id="txtEmail" name="txtEmail" placeholder="Correo electrónico"/>
                    </div>
                    <input type="submit" name="btnSave" value="Enviar" id="btnSave" class="btn btn-default"/>
                </div>
                <div class="col-sm-6">
					<img width="400px" height="340px" src="img/Contacto.jpg" class="img-responsive"/>
                </div>
            </div>			
        </div>
    </form>
</body>
</html>