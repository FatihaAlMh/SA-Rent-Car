<?php


if(isset($_POST['delete'])) 

{
    

    
  
            $num_contrat=$_GET["num_contrat"];
            
            
            $sql = "DELETE FROM `contrat` WHERE `num_contrat` = :num_contrat";

            $statement = $conn->prepare($sql);
            $statement->bindValue(":num_contrat", $num_contrat);
 
            if ($count = $statement->execute())
                        {
                          
                          $sql2 = "UPDATE `devis` SET `num_contrat`=:num_contrat_vide WHERE `num_contrat` = :num_contrat";
                          $statement2 = $conn->prepare($sql2);
                          $statement2->bindValue(":num_contrat_vide", NULL);
                          $statement2->bindValue(":num_contrat", $num_contrat);
                            
                                   if ($count2 = $statement2->execute())
                               {
                          
                                    ?>
                            <script>window.location.href ="list_contrats.php";</script> 
                            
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