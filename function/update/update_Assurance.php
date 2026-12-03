<?php


if(isset($_POST['updateAssurance'])) 

{
  
             
             $id=$_POST["id_assu"];
             $date_debut=$_POST["date_debut"]; 
             $date_fin=$_POST["date_fin"]; 
             $prix_assurance=$_POST["prix_assurance"];
             
   
            $sql = "UPDATE `vehicule` SET `assurance` = :date_fin WHERE `id` = :id";
            $statement = $conn->prepare($sql);
            $statement->bindValue(":date_fin", $date_fin);
            $statement->bindValue(":id", $id);
 
            if ($count = $statement->execute())
                        {
                          
                           $sql2 = "INSERT INTO `assurance`(`date_debut`, `date_fin`, `prix_assurance`, `id_car`) VALUES (:date_debut,:date_fin,:prix_assurance,:id)";
                            $statement2 = $conn->prepare($sql2);
                            $statement2->bindValue(":date_debut", $date_debut);
                            $statement2->bindValue(":date_fin", $date_fin);
                            $statement2->bindValue(":prix_assurance", $prix_assurance);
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