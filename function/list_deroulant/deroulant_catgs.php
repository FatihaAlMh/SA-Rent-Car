<?php
        
       
                            $sql = "SELECT * FROM categorie WHERE tenant_id=".(int)($_SESSION["tenant_id"]??1)."";
                            $data=mysqli_query($bdd,$sql);
                            while($row=mysqli_fetch_array($data))
                                   {
                                       
                                        $id=$row["id"];
                                        $categorie=$row["categorie"];
                                        
                                        	?>
                                            		
                               
			<option value="<?php echo $id; ?>" ><?php echo $categorie; ?></option>                 
                                            <?php
				        
                                        
                                   }
                           
          
         
         ?>