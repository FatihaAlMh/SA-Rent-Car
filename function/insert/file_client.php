<?php
 
           $idfol= $_POST["id"];
       
           
          
             
    if (isset($_POST["insert"])) 
    {
        if (!file_exists('file_client/'.$idfol.'')) 
        {
            mkdir('file_client/'.$idfol.'', 0777, true);
        }
        
        
        //-----------
        
        
     
if (isset($_FILES['files']) && !empty($_FILES['files'])) 
{
    $no_files = count($_FILES["files"]['name']);
    for ($i = 0; $i < $no_files; $i++) 
    {
        if ($_FILES["files"]["error"][$i] > 0) 
        {
            echo "Error: " . $_FILES["files"]["error"][$i] . "<br>";
        } 
        
        else 
        {
            if(move_uploaded_file($_FILES["files"]["tmp_name"][$i], 'file_client/'.$idfol.'/' . $_FILES["files"]["name"][$i]))
            {
                 ?>
                            <script>window.location.href ="details_client.php?idclient=<?php echo $idfol; ?>";</script> 
                            
                            <?php
            }
            else
            {
                 include('function/alerts/danger_insert.php');
            }
                
            
        }
    }
} 

         
}
            

                    




  
?>

<script>
function removealert() {
  document.getElementById("alertbox").style.display = "none";
}
</script>