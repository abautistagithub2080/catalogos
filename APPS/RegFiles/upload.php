<?php
include("../../Tls/Tls.php");
$target_dir = "../../FILES_MN/";
$IDUsr= $_COOKIE["IDUsr"]; $EsRegistro = $_COOKIE["EsRegistro"]; $IDUsers= $_COOKIE["IDUsers"]; 
$WFileNombre = basename($_FILES["fileToUpload"]["name"]);
$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
$uploadOk = 1; $nUploadEstatus=0; 
$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
$IDFile=$_POST["HDIDFile"]; 
if($IDFile=="")	$IDFile=0;
if($WFileNombre=="" && $IDFile==0){
?>
	<script language="javascript" type="text/javascript">
	    alert("Es necesario un subir una imagen");
		location = "RegFiles.php";
	</script>
<?php
    return;
}
if($WFileNombre!=""){
    $WRuta = FNDevRuta($IDFile);
    if (file_exists($WRuta)) unlink($WRuta);   
    if (file_exists($target_file)) unlink($target_file);      
}
if ($_FILES["fileToUpload"]["size"] > 5000000) {
    $uploadOk = 0; $nUploadEstatus=3;
}

if($WFileNombre!="" && $IDFile!=0){
	if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "pdf" && $imageFileType != "gif" ) {  
		$uploadOk = 0; $nUploadEstatus=4;  
	}
}
if ($uploadOk == 0) { // Check if $uploadOk is set to 0 by an error
    echo "Sorry, your file was not uploaded.";
   //if everything is ok, try to upload file
} 
else {
    $WNameFile = strtolower(pathinfo($target_file,PATHINFO_FILENAME));
	$WFileN = $WNameFile . rand() .".". $imageFileType;
    $Wtarget_file = $target_dir . $WFileN;
    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $Wtarget_file)) {
        $nUploadEstatus=1; 
    }
    else {
        echo "Sorry, there was an error uploading your file.";
    }
}
$nUser = $EsRegistro == 1 ? $IDUsr: $IDUsers;
if($IDFile==0){
    $SQL="INSERT INTO tblFiles(NombreFile, Status , Ruta, ComImagen, NameFile,IDUsr) VALUES('" . $WFileNombre . "'," . $nUploadEstatus . ", '". $Wtarget_file ."','". $_POST["ComFile"] ."', '". $WFileN ."' , " . $nUser . ");";
}
else{
    if($WFileNombre!=""){
        $SQL="UPDATE tblFiles SET ComImagen='" . $_POST["ComFile"] . "', Ruta='". $Wtarget_file ."', Status=" . $nUploadEstatus . ", NombreFile='" . $WFileNombre . "', NameFile='". $WFileN ."' WHERE IDFile=" . $IDFile . ";";			
	}
	else{
        $SQL="UPDATE tblFiles SET ComImagen='" . $_POST["ComFile"] . "' WHERE IDFile=" . $IDFile . ";";				
	}    
}
SPCMD($SQL,0);	
?>
<script language="javascript" type="text/javascript">
	location = "../ViewFiles/ViewFiles.php";
</script>