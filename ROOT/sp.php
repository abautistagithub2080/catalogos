<?php
include("../Tls/Tls.php");
$WUSER = $_COOKIE["USER"];
if(empty($WUSER)){
?>
	<script language="javascript" type="text/javascript">
		top.location.href = "../acceso.html";
	</script>
<?php
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8" />
	<title></title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="../Tls/Tls.js" type="text/javascript"></script>
    <script>
        window.onload = SPLdTblX;
    </script>
</head>
<body>
	<form id="FrmMAIN" name="FrmMAIN" method="post" action="">
        <table id="TblMn" width="100%" border="0" cellpadding="0" cellspacing="0">
			<tr>
                <td width="5%" valign="top" align="center" bgcolor="#870101">
					<a href="../APPS/ViewFiles/ViewFiles.php" target="iFRM"><img src="../img/Home-I.png" width="35px" height="35px"></a><br>
					<a href="../APPS/RegFiles/RegFiles.php" target="iFRM"><img src="../img/Build.png" width="35px" height="35px"></a><br>
					<a href="../APPS/Admon/Admon.php" target="iFRM"><img src="../img/Foco.png" width="35px" height="35px"></a><br>
					<a href="../APPS/Out.php"><img src="../img/Direc-I.png" width="35px" height="35px"></a>
				</td>
				<td width="95%" id="TD1" height="92%" valign="top">
                    <table width="100%">
                        <tr>
                            <td><b>Bienvenido: <? echo($_COOKIE["USER"]); ?></b></td>
                        </tr>
                    </table>				
				    <iframe id="iFRM" name="iFRM" src="../APPS/ViewFiles/ViewFiles.php" frameborder="0" scrolling="auto"></iframe>
				</td>			
			</tr>
        </table>
	</form> 
</body>
</html>