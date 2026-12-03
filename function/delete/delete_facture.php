<?php


if(isset($_POST['delete'])) 

{
    

    
  
            $num_facture=$_GET["num_facture"];
            
            
            $sql = "DELETE FROM `facture` WHERE `num_facture` = :num_facture";

            $statement = $conn->prepare($sql);
            $statement->bindValue(":num_facture", $num_facture);
 
            if ($count = $statement->execute())
                        {
                          
                          $sql2 = "UPDATE `contrat` SET `num_facture`=:num_facture_vide WHERE `num_facture` = :num_facture";
                          $statement2 = $conn->prepare($sql2);
                          $statement2->bindValue(":num_facture_vide", NULL);
                          $statement2->bindValue(":num_facture", $num_facture);
                            
                                   if ($count2 = $statement2->execute())
                               {
                          
                                 ?>
                            <script>window.location.href ="list_factures.php";</script> 
                            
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