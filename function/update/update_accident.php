<?php


if(isset($_POST['update'])) 

{
  
          $num_contrat=$_GET["num_contrat"];
          $date_accident=$_GET["date_accident"];
          $lieu_accident=$_POST["lieu_accident"];
          $heure_accident=$_POST["heure_accident"];
          $etat_accident=$_POST["etat_accident"];
          $note_compl_accident=$_POST["note_compl_accident"];
          $idfolder=$_GET['num_contrat'].'_'.$_GET['idcar'];
          $idfol=$idfolder;
          $id_car=$_GET["idcar"];
          $id_accident=$_GET["id_accident"];
          
           
          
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
          // test empty file
          
          $file_img=$_FILES['files']['name'][0];
          $file_devis=$_FILES['devis_accident']['name'];
          $file_facture=$_FILES['facture_accident']['name'];
      
    // cas 1
    if(!empty($file_img) && !empty($file_devis) && !empty($file_facture) ) 
    {
        if (!file_exists('file_accident/image/'.$idfolder.'')) { mkdir('file_accident/image/'.$idfolder.'', 0777, true);}
        if (!file_exists('file_accident/devis/'.$idfolder.'')) { mkdir('file_accident/devis/'.$idfolder.'', 0777, true);}
        if (!file_exists('file_accident/facture/'.$idfolder.'')) { mkdir('file_accident/facture/'.$idfolder.'', 0777, true);}
        $message_cas="cas1";
    }
    
    // cas 2
    else if(!empty($file_img) && empty($file_devis) && empty($file_facture) ) 
    {
        $message_cas="cas2";
        if (!file_exists('file_accident/image/'.$idfolder.'')) { mkdir('file_accident/image/'.$idfolder.'', 0777, true);}
        
    }
    
    // cas 3
    else if(empty($file_img) && !empty($file_devis) && empty($file_facture) ) 
    {
        $message_cas="cas3";
         if (!file_exists('file_accident/devis/'.$idfolder.'')) { mkdir('file_accident/devis/'.$idfolder.'', 0777, true);}
      
    }
     
    // cas 4
    else if(empty($file_img) && empty($file_devis) && !empty($file_facture) ) 
    {
        $message_cas="cas4";
        if (!file_exists('file_accident/facture/'.$idfolder.'')) { mkdir('file_accident/facture/'.$idfolder.'', 0777, true);}
    }
    
    
    // cas 5
    else if(!empty($file_img) && !empty($file_devis) && empty($file_facture) ) 
    {
        $message_cas="cas5";
        if (!file_exists('file_accident/image/'.$idfolder.'')) { mkdir('file_accident/image/'.$idfolder.'', 0777, true);}
        if (!file_exists('file_accident/devis/'.$idfolder.'')) { mkdir('file_accident/devis/'.$idfolder.'', 0777, true);}
    }
    
    
    // cas 6
    else if(!empty($file_img) && empty($file_devis) && !empty($file_facture) ) 
    {
        $message_cas="cas6";
        if (!file_exists('file_accident/image/'.$idfolder.'')) { mkdir('file_accident/image/'.$idfolder.'', 0777, true);}
        if (!file_exists('file_accident/facture/'.$idfolder.'')) { mkdir('file_accident/facture/'.$idfolder.'', 0777, true);}
    }
    
    
    // cas 7
    else if(empty($file_img) && !empty($file_devis) && !empty($file_facture) ) 
    {
        $message_cas="cas7";
        if (!file_exists('file_accident/devis/'.$idfolder.'')) { mkdir('file_accident/devis/'.$idfolder.'', 0777, true);}
        if (!file_exists('file_accident/facture/'.$idfolder.'')) { mkdir('file_accident/facture/'.$idfolder.'', 0777, true);}
    }
    
    // cas 8
    else
    {
        $message_cas="cas8";

    }
    
    
    
    // insert to database and move file
    
    // cas 1
    if($message_cas=="cas1")
    {
        // upload image
            $no_files = count($_FILES["files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
            if( move_uploaded_file($_FILES["files"]["tmp_name"][$i], 'file_accident/image/'.$idfol.'/' . $_FILES["files"]["name"][$i]))
               {
                
                $messagesuccessuplod_image="ok";
               }
               
               else
               {
                   $messagesuccessuplod_image="no";
                  
               }
            }
    
        
        // upload devis
        
      
        if( move_uploaded_file($_FILES["devis_accident"]["tmp_name"], 'file_accident/devis/'.$idfol.'/' . $_FILES["devis_accident"]["name"]))
        
        {
        
         $messagesuccessuplod_devis="ok";
        
         }
        
         else {
        
         $messagesuccessuplod_devis="no";
        
         }
        
        //upload facture
 
        if( move_uploaded_file($_FILES["facture_accident"]["tmp_name"], 'file_accident/facture/'.$idfol.'/' . $_FILES["facture_accident"]["name"]))
        {
        
         $messagesuccessuplod_facture="ok";
        
         }
        
         else {
        
         $messagesuccessuplod_facture="no";
        
         }
         
         
         // sql update cas 1
         
         if($messagesuccessuplod_image=="ok" && $messagesuccessuplod_devis=="ok" && $messagesuccessuplod_facture=="ok")
         {
             $sql = "UPDATE `accidents` SET `lieu_accident`=:lieu_accident,`heure_accident`=:heure_accident,`etat_accident`=:etat_accident,
           `note_compl_accident`=:note_compl_accident WHERE `id` = :id_accident";
            
            $statement = $conn->prepare($sql);
            $statement->bindValue(":lieu_accident", $lieu_accident);
            $statement->bindValue(":heure_accident", $heure_accident);
            $statement->bindValue(":etat_accident", $etat_accident);
            $statement->bindValue(":note_compl_accident", $note_compl_accident);
            $statement->bindValue(":id_accident", $id_accident);
         
            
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
              include('function/alerts/danger_upload_img.php');
         }
         
        
        
        
    }
    
    // cas 2
    if($message_cas=="cas2")
    {
        // upload image
            $no_files = count($_FILES["files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
            if( move_uploaded_file($_FILES["files"]["tmp_name"][$i], 'file_accident/image/'.$idfol.'/' . $_FILES["files"]["name"][$i]))
               {
                
                $messagesuccessuplod_image="ok";
               }
               
               else
               {
                   $messagesuccessuplod_image="no";
                  
               }
            }
    
        // sql update cas 2
         
         if($messagesuccessuplod_image=="ok")
         {
             $sql = "UPDATE `accidents` SET `lieu_accident`=:lieu_accident,`heure_accident`=:heure_accident,`etat_accident`=:etat_accident,
           `note_compl_accident`=:note_compl_accident WHERE `id` = :id_accident";
            
            $statement = $conn->prepare($sql);
            $statement->bindValue(":lieu_accident", $lieu_accident);
            $statement->bindValue(":heure_accident", $heure_accident);
            $statement->bindValue(":etat_accident", $etat_accident);
            $statement->bindValue(":note_compl_accident", $note_compl_accident);
            $statement->bindValue(":id_accident", $id_accident);
         
            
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
              include('function/alerts/danger_upload_img.php');
         }
         }
    

    
    // cas 3
    if($message_cas=="cas3")
    {
        
    
        
        // upload devis
        
      
        if( move_uploaded_file($_FILES["devis_accident"]["tmp_name"], 'file_accident/devis/'.$idfol.'/' . $_FILES["devis_accident"]["name"]))
        
        {
        
         $messagesuccessuplod_devis="ok";
        
         }
        
         else {
        
         $messagesuccessuplod_devis="no";
        
         }
        
        // sql update cas 3
         
         if($messagesuccessuplod_devis=="ok")
         {
             $sql = "UPDATE `accidents` SET `lieu_accident`=:lieu_accident,`heure_accident`=:heure_accident,`etat_accident`=:etat_accident,
           `note_compl_accident`=:note_compl_accident WHERE `id` = :id_accident";
            
            $statement = $conn->prepare($sql);
            $statement->bindValue(":lieu_accident", $lieu_accident);
            $statement->bindValue(":heure_accident", $heure_accident);
            $statement->bindValue(":etat_accident", $etat_accident);
            $statement->bindValue(":note_compl_accident", $note_compl_accident);
            $statement->bindValue(":id_accident", $id_accident);
         
            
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
              include('function/alerts/danger_upload_img.php');
         }
    }
    
     
    // cas 4
    if($message_cas=="cas4")
    {
         
        
        //upload facture
 
        if( move_uploaded_file($_FILES["facture_accident"]["tmp_name"], 'file_accident/facture/'.$idfol.'/' . $_FILES["facture_accident"]["name"]))
        {
        
         $messagesuccessuplod_facture="ok";
        
         }
        
         else {
        
         $messagesuccessuplod_facture="no";
        
         }
         
         
         // sql update cas 4
         
         if($messagesuccessuplod_facture=="ok")
         {
             $sql = "UPDATE `accidents` SET `lieu_accident`=:lieu_accident,`heure_accident`=:heure_accident,`etat_accident`=:etat_accident,
           `note_compl_accident`=:note_compl_accident WHERE `id` = :id_accident";
            
            $statement = $conn->prepare($sql);
            $statement->bindValue(":lieu_accident", $lieu_accident);
            $statement->bindValue(":heure_accident", $heure_accident);
            $statement->bindValue(":etat_accident", $etat_accident);
            $statement->bindValue(":note_compl_accident", $note_compl_accident);
            $statement->bindValue(":id_accident", $id_accident);
         
            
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
              include('function/alerts/danger_upload_img.php');
         }
    }
    
    // cas 5
    
    if($message_cas=="cas5")
    {
        // upload image
            $no_files = count($_FILES["files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
            if( move_uploaded_file($_FILES["files"]["tmp_name"][$i], 'file_accident/image/'.$idfol.'/' . $_FILES["files"]["name"][$i]))
               {
                
                $messagesuccessuplod_image="ok";
               }
               
               else
               {
                   $messagesuccessuplod_image="no";
                  
               }
            }
    
        
        // upload devis
        
      
        if( move_uploaded_file($_FILES["devis_accident"]["tmp_name"], 'file_accident/devis/'.$idfol.'/' . $_FILES["devis_accident"]["name"]))
        
        {
        
         $messagesuccessuplod_devis="ok";
        
         }
        
         else {
        
         $messagesuccessuplod_devis="no";
        
         }
        
        // sql update cas 5
         
         if($messagesuccessuplod_image=="ok" && $messagesuccessuplod_devis=="ok")
         {
             $sql = "UPDATE `accidents` SET `lieu_accident`=:lieu_accident,`heure_accident`=:heure_accident,`etat_accident`=:etat_accident,
           `note_compl_accident`=:note_compl_accident WHERE `id` = :id_accident";
            
            $statement = $conn->prepare($sql);
            $statement->bindValue(":lieu_accident", $lieu_accident);
            $statement->bindValue(":heure_accident", $heure_accident);
            $statement->bindValue(":etat_accident", $etat_accident);
            $statement->bindValue(":note_compl_accident", $note_compl_accident);
            $statement->bindValue(":id_accident", $id_accident);
         
            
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
              include('function/alerts/danger_upload_img.php');
         }
    }
    
    
    // cas 6
    if($message_cas=="cas6")
    {
        // upload image
            $no_files = count($_FILES["files"]['name']);
            for ($i = 0; $i < $no_files; $i++) {
            if( move_uploaded_file($_FILES["files"]["tmp_name"][$i], 'file_accident/image/'.$idfol.'/' . $_FILES["files"]["name"][$i]))
               {
                
                $messagesuccessuplod_image="ok";
               }
               
               else
               {
                   $messagesuccessuplod_image="no";
                  
               }
            }
    
        
        
        
        //upload facture
 
        if( move_uploaded_file($_FILES["facture_accident"]["tmp_name"], 'file_accident/facture/'.$idfol.'/' . $_FILES["facture_accident"]["name"]))
        {
        
         $messagesuccessuplod_facture="ok";
        
         }
        
         else {
        
         $messagesuccessuplod_facture="no";
        
         }
         
         
         // sql update cas 6
         
         if($messagesuccessuplod_image=="ok" && $messagesuccessuplod_facture=="ok")
         {
             $sql = "UPDATE `accidents` SET `lieu_accident`=:lieu_accident,`heure_accident`=:heure_accident,`etat_accident`=:etat_accident,
           `note_compl_accident`=:note_compl_accident WHERE `id` = :id_accident";
            
            $statement = $conn->prepare($sql);
            $statement->bindValue(":lieu_accident", $lieu_accident);
            $statement->bindValue(":heure_accident", $heure_accident);
            $statement->bindValue(":etat_accident", $etat_accident);
            $statement->bindValue(":note_compl_accident", $note_compl_accident);
            $statement->bindValue(":id_accident", $id_accident);
         
            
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
              include('function/alerts/danger_upload_img.php');
         }
    }
    
    
    // cas 7
    
    if($message_cas=="cas7")
    {
        
    
        
        // upload devis
        
      
        if( move_uploaded_file($_FILES["devis_accident"]["tmp_name"], 'file_accident/devis/'.$idfol.'/' . $_FILES["devis_accident"]["name"]))
        
        {
        
         $messagesuccessuplod_devis="ok";
        
         }
        
         else {
        
         $messagesuccessuplod_devis="no";
        
         }
        
        //upload facture
 
        if( move_uploaded_file($_FILES["facture_accident"]["tmp_name"], 'file_accident/facture/'.$idfol.'/' . $_FILES["facture_accident"]["name"]))
        {
        
         $messagesuccessuplod_facture="ok";
        
         }
        
         else {
        
         $messagesuccessuplod_facture="no";
        
         }
         
         
         // sql update cas 7
         
         if($messagesuccessuplod_devis=="ok" && $messagesuccessuplod_facture=="ok")
         {
             $sql = "UPDATE `accidents` SET `lieu_accident`=:lieu_accident,`heure_accident`=:heure_accident,`etat_accident`=:etat_accident,
           `note_compl_accident`=:note_compl_accident WHERE `id` = :id_accident";
            
            $statement = $conn->prepare($sql);
            $statement->bindValue(":lieu_accident", $lieu_accident);
            $statement->bindValue(":heure_accident", $heure_accident);
            $statement->bindValue(":etat_accident", $etat_accident);
            $statement->bindValue(":note_compl_accident", $note_compl_accident);
            $statement->bindValue(":id_accident", $id_accident);
         
            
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
              include('function/alerts/danger_upload_img.php');
         }
    }
    
    // cas 8
    
    else
    {
      
           $sql = "UPDATE `accidents` SET `lieu_accident`=:lieu_accident,`heure_accident`=:heure_accident,`etat_accident`=:etat_accident,
           `note_compl_accident`=:note_compl_accident WHERE `id` = :id_accident";
            
            $statement = $conn->prepare($sql);
            $statement->bindValue(":lieu_accident", $lieu_accident);
            $statement->bindValue(":heure_accident", $heure_accident);
            $statement->bindValue(":etat_accident", $etat_accident);
            $statement->bindValue(":note_compl_accident", $note_compl_accident);
            $statement->bindValue(":id_accident", $id_accident);
         
            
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

  
?>





<script>
function removealert() {
  document.getElementById("alertbox").style.display = "none";
}
</script>



