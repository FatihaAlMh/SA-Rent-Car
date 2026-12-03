<?php


if(isset($_POST['update'])) 

{
  
             $id=$_GET["idreparation"];
             $type_reparation=$_POST["type_reparation"];
             $frais_reparation=$_POST["frais_reparation"];
             $id_vehicule=$_POST["id_vehicule"];
             $date_reparation=$_POST["date_reparation"]; 
             
             
          
            
            $sql = "UPDATE `reparation` SET `type_reparation` = :type_reparation,`frais_reparation` = :frais_reparation,
            `date_reparation` = :date_reparation,`id_vehicule` = :id_vehicule  WHERE `id` = :id";

            $statement = $conn->prepare($sql);
            $statement->bindValue(":type_reparation", $type_reparation);
            $statement->bindValue(":frais_reparation", $frais_reparation);
            $statement->bindValue(":id_vehicule", $id_vehicule);
            $statement->bindValue(":date_reparation", $date_reparation);
            $statement->bindValue(":id", $id);
 
            if ($count = $statement->execute())
                        {
                          
                            
                            ?>
                            <script>window.location.href ="list_Reparation.php";</script> 
                            
                            <?php
                 
                        }
          
            else
                        {
                                    
                            include('function/alerts/danger_insert.php');
                        }

               
}

  
?>

<script>
function removealert() {
  document.getElementById("alertbox").style.display = "none";
}
</script>