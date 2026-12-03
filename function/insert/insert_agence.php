<?php
include_once('function/Last_id/last_id_agence.php');
if(isset($_POST['insert'])) 

{
            require_once dirname(__DIR__) . '/saas.php';
            $__agQuota = gp_check_quota($conn, gp_tenant_id(), 'agencies');
            if (!$__agQuota['ok']) {
                echo '<div class="alert alert-danger m-3" role="alert"><i class="fa-solid fa-lock mr-2"></i>' . htmlspecialchars($__agQuota['message'], ENT_QUOTES, 'UTF-8') . '</div>';
                return;
            }
          
            $adresse=$_POST["adresse"];
            $ville=$_POST["ville"];
            $tel=$_POST["tel"];
            $fax=$_POST["fax"];
            $email=$_POST["email"];
            $redirect=$LastAutoIncrement_agence;
            
             
        
                   $sql = "INSERT INTO `agence`(`adresse`, `ville`, `tel`, `fax`, `email`) VALUES (:adresse,:ville,:tel,:fax,:email)";
            $statement = $conn->prepare($sql);
            $statement->bindValue(":adresse", $adresse);
            $statement->bindValue(":ville", $ville);
            $statement->bindValue(":tel", $tel);
            $statement->bindValue(":fax", $fax);
            $statement->bindValue(":email", $email);
        
            
 
            if ($count = $statement->execute())
                        {
                          
                            ?>
                            <script>window.location.href ="details_agence.php?idagence=<?php echo $redirect; ?>";</script> 
                            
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