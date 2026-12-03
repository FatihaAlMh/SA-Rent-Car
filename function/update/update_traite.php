<?php


if(isset($_POST['updatetrait'])) 

{
  
             
             $id=$_POST["id_car"];
             $date_trait=$_POST["date_trait"]; 
             $prix_trait=$_POST["prix_trait"];
             
   
            $sql = "UPDATE `vehicule` SET `montant_avance_achat` =`montant_avance_achat`+ :prix_trait,`mois_rester`=`mois_rester`-1 WHERE `id` = :id";
            $statement = $conn->prepare($sql);
            $statement->bindValue(":prix_trait", $prix_trait);
            $statement->bindValue(":id", $id);
 
            if ($count = $statement->execute())
                        {
                        
                          
                           $sql2 = "INSERT INTO `traites`(`id_car`, `date_trait`, `prix_trait`) VALUES (:id_car,:date_trait,:prix_trait)";
                            $statement2 = $conn->prepare($sql2);
                            $statement2->bindValue(":id_car", $id);
                            $statement2->bindValue(":date_trait", $date_trait);
                            $statement2->bindValue(":prix_trait", $prix_trait);
                            if ($count2 = $statement2->execute())
                            {
                                  ?>
                            <script>window.location.href ="list_car.php";</script> 
                            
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

  
?>

<script>
function removealert() {
  document.getElementById("alertbox").style.display = "none";
}
</script>