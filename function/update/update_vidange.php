<?php


if(isset($_POST['update'])) 

{
  
             
             $id=$_POST["id"];
             $km_compteur=$_POST["km_compteur"];
             $vidange=$_POST["vidange"];
             $vidange_an=$_POST["vidange_an"];
             
   
            $sql = "UPDATE `vehicule` SET `vidange` = :vidange+:vidange_an,`km_compteur` = :km_compteur WHERE `id` = :id";

            $statement = $conn->prepare($sql);
            $statement->bindValue(":vidange", $vidange);
            $statement->bindValue(":vidange_an", $km_compteur);
            $statement->bindValue(":km_compteur", $km_compteur);
            $statement->bindValue(":id", $id);
 
            if ($count = $statement->execute())
                        {
                           ?>
                            <script>window.location.href ="list_Vidange.php";</script> 
                            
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