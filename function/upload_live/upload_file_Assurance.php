<?php
//1
if($_FILES["file_Assurance"]["name"] != '')
{
$idfolder=$_GET['idfolder'];

$dir='../../file_vehicule/pdf_Assurance/'.$idfolder;    
if ( !is_dir( $dir ) ) {
    mkdir( $dir );       
}     
    
 $test = explode('.', $_FILES["file_Assurance"]["name"]);
 $ext = end($test);
 $name = rand(100, 999) . '.' . $ext;
 $location = $dir.'/' . $name;  
 if(move_uploaded_file($_FILES["file_Assurance"]["tmp_name"], $location))
 {
   echo '<div class="alert alert-success" role="alert">
										<i class="icon-check_circle"></i>
Fichier téléchargé avec succès <button type="button" class="close" data-dismiss="alert" aria-label="Close">
											<span aria-hidden="true">×</span>
										</button>
									</div>';
 }
 
 else
 {
  echo '<div class="alert alert-danger" role="alert">
										<i class="icon-check_circle"></i>
Error  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
											<span aria-hidden="true">×</span>
										</button>
									</div>';
 }

}



?>