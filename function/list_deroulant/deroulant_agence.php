<?php
        
       
                            $sql = "SELECT * FROM agence WHERE tenant_id=".(int)($_SESSION["tenant_id"]??1)."";
                            $data=mysqli_query($bdd,$sql);
                            while($row=mysqli_fetch_array($data))
                                   {
                                       
                                        $id=$row["id"];
                                        $ville=$row["ville"];
                                        
                                        	?>
                                            		
                               
			<option value="<?php echo $id; ?>" ><?php echo'Agence ~~ ' .$ville; ?></option>                 
                                            <?php
				        
                                        
                                   }
                           
          
         
         ?>