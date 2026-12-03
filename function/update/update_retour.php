<?php

if(isset($_POST['update_retour'])) 

{
  
             
             $numcontrat=$_POST["numcontrat"];
             $reglement=$_POST["avance"];
             $datereception=$_POST["datereception"];
             
             
             
   
            $sql = "UPDATE `contrat` SET `prix_avance` = prix_avance+:reglement,`date_reception` = :date_reception WHERE `num_contrat` = :num_contrat";

            $statement = $conn->prepare($sql);
            $statement->bindValue(":reglement", $reglement);
            $statement->bindValue(":date_reception", $datereception);
            $statement->bindValue(":num_contrat", $numcontrat);
 
            if ($count = $statement->execute())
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

  
?>

<script>
function removealert() {
  document.getElementById("alertbox").style.display = "none";
}
</script>