<?php


if(isset($_POST['update'])) 

{
  
            $id=$_GET["idcatg"];
            $categorie=$_POST["categorie"];
           
            
            
            $sql = "UPDATE `categorie` SET `categorie` = :categorie WHERE `id` = :id";

            $statement = $conn->prepare($sql);
            $statement->bindValue(":categorie", $categorie);
            $statement->bindValue(":id", $id);
 
            if ($count = $statement->execute())
                        {
                          
                            include('function/alerts/success_ajouter.php');
                            $conn = null;        // Disconnect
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