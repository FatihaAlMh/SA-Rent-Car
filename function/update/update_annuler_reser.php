<?php


if(isset($_POST['annuler_reser'])) 

{
  
           $id=$_GET["idrser"];
            $num_contrat="close";
            
            
            $sql = "UPDATE `reservation` SET `num_contrat` = :num_contrat WHERE `id` = :id";

            $statement = $conn->prepare($sql);
            $statement->bindValue(":num_contrat", $num_contrat);
            $statement->bindValue(":id", $id);
 
            if ($count = $statement->execute())
                        {
                          
                           ?>
                            <script>window.location.href ="list_reservation.php";</script> 
                            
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