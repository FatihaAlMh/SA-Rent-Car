<?php


if(isset($_POST['delete'])) 

{
    

    
  
            $id=$_GET["idcatg"];
            
            
            $sql = "DELETE FROM `categorie` WHERE `id` = :id";

            $statement = $conn->prepare($sql);
            $statement->bindValue(":id", $id);
 
            if ($count = $statement->execute())
                        {
                          
                            
                                ?>
                            <script>window.location.href ="list_catgs.php";</script> 
                            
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