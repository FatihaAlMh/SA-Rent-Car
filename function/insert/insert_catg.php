<?php


if(isset($_POST['insert'])) 

{
           
            $categorie=$_POST["categorie"];
           
            
            $sql = "INSERT INTO `categorie`(`categorie`) VALUES (:categorie)";
            $statement = $conn->prepare($sql);
            $statement->bindValue(":categorie", $categorie);
            
 
            if ($count = $statement->execute())
                        {
                          
                            include('function/alerts/success_ajouter.php');
                            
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