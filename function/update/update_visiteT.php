<?php


if(isset($_POST['updateVT'])) 

{
  
             
             $id=$_POST["id_visite"];
             $date_visite=$_POST["date_visite"]; 
             $date_prochaine=$_POST["date_prochaine"]; 
             $prix_visite=$_POST["prix_visite"];
             
   
            $sql = "UPDATE `vehicule` SET `visit_tech` = :date_prochaine WHERE `id` = :id";
            $statement = $conn->prepare($sql);
            $statement->bindValue(":date_prochaine", $date_prochaine);
            $statement->bindValue(":id", $id);
 
            if ($count = $statement->execute())
                        {
                          
                           $sql2 = "INSERT INTO `visite technique`(`date_visite`, `prix_visite`, `date_prochaine`, `id_car`) VALUES (:date_visite,:prix_visite,:date_prochaine,:id)";
                            $statement2 = $conn->prepare($sql2);
                            $statement2->bindValue(":date_visite", $date_visite);
                            $statement2->bindValue(":prix_visite", $prix_visite);
                            $statement2->bindValue(":date_prochaine", $date_prochaine);
                            $statement2->bindValue(":id", $id);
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