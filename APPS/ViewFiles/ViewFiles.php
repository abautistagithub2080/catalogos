<?php
include("../../Tls/Tls.php");
if(!empty($_REQUEST['IDDelFile']))
{
	$SQL="SELECT * FROM tblFiles WHERE IDFile=" . $_REQUEST['IDDelFile'];
    $rsData=FNRS($SQL); $nTotal=mysql_num_rows($rsData); $row = mysql_fetch_assoc($rsData);	
    if($nTotal>0)
    {
        $WRuta=$row["Ruta"];	     
        if (file_exists($WRuta)) unlink($WRuta);   		
	    $SQL="DELETE FROM tblFiles WHERE IDFile=" . $_REQUEST['IDDelFile']; SPCMD($SQL);
	}
	unset($row); $row=null; 
	mysql_free_result($rsData); unset($rsData); $rsData=null;       
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <title></title>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <link rel="stylesheet" href="../../bootstrap/css/bootstrap.min.css"/>
    <script src="../../jquery/jquery-3.4.1.min.js"></script>  
    <script src="../../bootstrap/js/bootstrap.min.js"></script>
    <link href="../../Tls/Tls.css" rel="stylesheet" />
    <link href="../../Tls/TableResp.css" rel="stylesheet" />
    <script src="../../Tls/Tls.js"></script>
    <script type="text/javascript">
        function fnDel(nIDel)
	    {
            if (confirm("¿Desea eliminar este regstro?"))
            {
                FNSnd('ViewFiles.php?IDDelFile='+nIDel);			
            }
            else
            {
                return;
            }
	    }
        function fnMod(nID)
        {
            SPShowPag("../RegFiles/RegFiles.php?IDFile=" + nID);
        }

        function fnEsActualiza() {
            gEBI("HFEsActualiza").value="1";            
        }
    </script>
</head>
<body>
<form id="frm" method="post">
    <div class="container">               
        <div class="form-group">
            <label for="sel1">Administrador de Archivos</label>
        </div>	
		<table class="width200">
			<thead>
			<tr>
				<th>Nombre de Archivo</th>
				<th>Estatus</th>				
				<th>Breve Descripción</th>
				<th>Editar</th>
				<th>Eliminar</th>							
			</tr>
			</thead>
			<tbody>	
            <?php
            $SQL="SELECT * FROM tblFiles A INNER JOIN CatErrorFiles B ON A.Status=B.IDErrorFile WHERE A.IDUsr=" . $_COOKIE["IDUsr"] . " ORDER BY A.IDFile;";	
			$rsData=FNRS($SQL); 
			while ($rs = mysql_fetch_assoc($rsData))
			{           
            ?>				
			<tr>
			    <td><?php echo($rs['NombreFile']); ?></td>
                <td><?php echo($rs['ErrorFile']); ?></td>
				<td><?php echo($rs['ComImagen']); ?></td> 
                <td class="Fuente"><img src="../../img/edt.gif" width="34" height="29" class="HandI" title="Modificar" onClick="fnMod('<?php echo $rs['IDFile'] ?>');"/></td>
				<td class="Fuente"><img src="../../img/Del.gif" width="34" height="29" class="HandI" title="Eliminar" onClick="fnDel('<?php echo $rs['IDFile'] ?>');"/></td>			
			</tr>				
            <?php
			}
			unset($rs); $rs=null; mysql_free_result($rsData); unset($rsData); $rsData=null;
			?>	
			</tbody>
		</table>
	</div>
</form>
</body>
</html>