<?php


if(isset($_POST['updatetrait'])) 

{
  
             
             $idcar=$_POST["idcar"];
             
             $id_trait=$_POST["id_trait"];
             $date_trait=$_POST["date_trait"]; 
             $prix_trait=$_POST["prix_trait"];
             $prix_trait_an=$_POST["prix_trait_an"];
             
   
            $sql = "UPDATE `vehicule` SET `montant_avance_achat` =(`montant_avance_achat`- :prix_trait_an)+:prix_trait WHERE `id` = :id";
            $statement = $conn->prepare($sql);
            $statement->bindValue(":prix_trait", $prix_trait);
            $statement->bindValue(":prix_trait_an", $prix_trait_an);
            $statement->bindValue(":id", $idcar);
 
            if ($count = $statement->execute())
                        {
                            $sql2 = "UPDATE `traites` SET `date_trait` =:date_trait,`prix_trait`=:prix_trait WHERE `id_trait` = :id_trait";
                            $statement2 = $conn->prepare($sql2);
                            $statement2->bindValue(":date_trait", $date_trait);
                            $statement2->bindValue(":prix_trait", $prix_trait);
                            $statement2->bindValue(":id_trait", $id_trait);
                            if ($count2 = $statement2->execute())
                            {
                                  ?>
                            <script>window.location.href ="list_traits.php";</script> 
                            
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