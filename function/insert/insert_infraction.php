<?php
if(isset($_POST['insert'])) 

{
          
          $num_infraction=$_POST["num_infraction"];
          $dateInfractions=$_POST["dateInfractions"];
          $id_vehicule=$_GET["id_vehicule"];
          $id_client=$_GET["id"];
          $num_contrat=$_GET["num_contrat"];
          $folder ="file_infraction/"; 
          $image = $_FILES['files']['name']; 
          
            
          
if($_FILES['files']['name'] == "") 
{
       
          
           $sql = "INSERT INTO `infraction`(`num_infraction`, `dateInfractions`, `id_vehicule`, `id_client`, `num_contrat`,`img_infra`)
            VALUES (:num_infraction, :dateInfractions, :id_vehicule, :id_client, :num_contrat,:img_infra)";
            
            $statement = $conn->prepare($sql);
            $statement->bindValue(":num_infraction", $num_infraction);
            $statement->bindValue(":dateInfractions", $dateInfractions);
            $statement->bindValue(":id_client", $id_client);
            $statement->bindValue(":id_vehicule", $id_vehicule);
            $statement->bindValue(":num_contrat", $num_contrat);
            $statement->bindValue(":img_infra", "NULL");
         
            
            if ($count = $statement->execute())
                        {
                          
                            ?>
                            <script>window.location.href ="list_infraction.php";</script> 
                            
                            <?php
                            
                            
                        }
          
            else
                        {
                                    
                            include('function/alerts/danger_insert.php');
                        }
}

else
{
            
            $path = $folder.$image ; 
            
            $target_file=$folder.basename($_FILES["files"]["name"]);
            
            
            $imageFileType=pathinfo($target_file,PATHINFO_EXTENSION);
            
            
            $allowed=array('jpeg','png' ,'jpg'); $filename=$_FILES['files']['name']; 
            
            $ext=pathinfo($filename, PATHINFO_EXTENSION);
            
            if(!in_array($ext,$allowed) ) 
            
                    {
                        
                        include('function/alerts/warning_type_img.php');
            
                       
            
                    }
            
            else
                    { 
            
            if(move_uploaded_file( $_FILES['files'] ['tmp_name'], $path))
                    {
						$sql = "INSERT INTO `infraction`(`num_infraction`, `dateInfractions`, `id_vehicule`, `id_client`, `num_contrat`,`img_infra`)
						VALUES (:num_infraction, :dateInfractions, :id_vehicule, :id_client, :num_contrat,:image)";
						$statement = $conn->prepare($sql);
						$statement->bindValue(":num_infraction", $num_infraction);
						$statement->bindValue(":dateInfractions", $dateInfractions);
						$statement->bindValue(":id_client", $id_client);
						$statement->bindValue(":id_vehicule", $id_vehicule);
						$statement->bindValue(":num_contrat", $num_contrat);
						$statement->bindValue(":image", $image);
         
            
						if ($count = $statement->execute())
									{
										
										 ?>
                            <script>window.location.href ="list_infraction.php";</script> 
                            
                            <?php
										
									}
						
						else
									{
												
										include('function/alerts/danger_insert.php');
									}
								
									
								
									
									}
						else
									{
                      
                         
										include('function/alerts/danger_upload_img.php');
									}
            

                    }
    
    
    
}
                    
                        
                    
                        
              

}

  
?>

<script>
function removealert() {
  document.getElementById("alertbox").style.display = "none";
}
</script>