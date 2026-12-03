<?php
if(isset($_POST['insert'])) 

{
    
 
    
    
   
    
          $num_contrat=$_GET["num_contrat"];
          $date_accident=$_GET["date_accident"];
          $lieu_accident=$_POST["lieu_accident"];
          $heure_accident=$_POST["heure_accident"];
          $etat_accident=$_POST["etat_accident"];
          $note_compl_accident=$_POST["note_compl_accident"];
          $idfolder=$_GET['num_contrat'].'_'.$_GET['idcar'];
          $id_car=$_GET["idcar"];
          
          if($etat_accident=="Expertise")
          {
            $etat_car="reparation";
          }
          else if($etat_accident=="Encours" )
          {
            $etat_car="reparation";
          }
          else if($etat_accident=="Park" )
          {
            $etat_car="Park";
          }
          else if($etat_accident=="Reforme" )
          {
            $etat_car="Reforme";
          }
          
            
        
if(empty($_FILES['files']['name'][0])  ) 
{
        
          
            $sql = "INSERT INTO `accidents`(`num_contrat`, `lieu_accident`, `date_accident`, `heure_accident`, `etat_accident`, `note_compl_accident`)
            VALUES (:num_contrat, :lieu_accident, :date_accident, :heure_accident, :etat_accident,:note_compl_accident)";
            
            $statement = $conn->prepare($sql);
            $statement->bindValue(":num_contrat", $num_contrat);
            $statement->bindValue(":lieu_accident", $lieu_accident);
            $statement->bindValue(":date_accident", $date_accident);
            $statement->bindValue(":heure_accident", $heure_accident);
            $statement->bindValue(":etat_accident", $etat_accident);
            $statement->bindValue(":note_compl_accident", $note_compl_accident);
         
            
            if ($count = $statement->execute())
                        {
                          
                            $sql = "UPDATE `vehicule` SET `etat_car` = :etat_car WHERE `id` = :id";
                            $statement = $conn->prepare($sql);
                            $statement->bindValue(":etat_car", $etat_car);
                            $statement->bindValue(":id", $id_car);
                
                            if ($count = $statement->execute())
                                        {
                                          
                                                      ?>
                            <script>window.location.href ="list_accidents.php";</script> 
                            
                            <?php
                                            
                                        }
                        
                            else
                                        {
                                                    
                                            include('function/alerts/danger_insert.php');
                                        }
                          
                        
                            
                        }
          
            else
                        {
                                    
                            include('function/alerts/danger_insert.php');
                        }
}

else
{
    if (!file_exists('file_accident/image/'.$idfolder.'')) {
    mkdir('file_accident/image/'.$idfolder.'', 0777, true);
    }
    $idfol=$idfolder;

if (isset($_FILES['files']) && !empty($_FILES['files'])) {
    $no_files = count($_FILES["files"]['name']);
    for ($i = 0; $i < $no_files; $i++) {
        if( move_uploaded_file($_FILES["files"]["tmp_name"][$i], 'file_accident/image/'.$idfol.'/' . $_FILES["files"]["name"][$i]))
               {
                
                $messagesuccessuplod="ok";
               }
               
               else
               {
                   $messagesuccessuplod="no";
                   include('function/alerts/danger_upload_img.php');
               }
            }
            
    // insert to database
    
    if($messagesuccessuplod=="ok")
    {
        // source insert sql
                            $sql = "INSERT INTO `accidents`(`num_contrat`, `lieu_accident`, `date_accident`, `heure_accident`, `etat_accident`, `note_compl_accident`)
                            VALUES (:num_contrat, :lieu_accident, :date_accident, :heure_accident, :etat_accident,:note_compl_accident)";
                            $statement = $conn->prepare($sql);
                            $statement->bindValue(":num_contrat", $num_contrat);
                            $statement->bindValue(":lieu_accident", $lieu_accident);
                            $statement->bindValue(":date_accident", $date_accident);
                            $statement->bindValue(":heure_accident", $heure_accident);
                            $statement->bindValue(":etat_accident", $etat_accident);
                            $statement->bindValue(":note_compl_accident", $note_compl_accident);
                            if ($count = $statement->execute())
                                        {
                                            $sql = "UPDATE `vehicule` SET `etat_car` = :etat_car WHERE `id` = :id";
                                            $statement = $conn->prepare($sql);
                                            $statement->bindValue(":etat_car", $etat_car);
                                            $statement->bindValue(":id", $id_car);
                
                                            if ($count = $statement->execute())
                                                        {
                                                          
                                                                      ?>
                            <script>window.location.href ="list_accidents.php";</script> 
                            
                            <?php
                                                            
                                                        }
                        
                                            else
                                                        {
                                                                    
                                                            include('function/alerts/danger_insert.php');
                                                        }
                                        }
                            else
                                        {
                                            include('function/alerts/danger_insert.php');
                                        }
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