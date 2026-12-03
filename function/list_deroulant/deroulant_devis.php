<?php
        
       
                            $sql = "SELECT * FROM devis WHERE tenant_id=".(int)($_SESSION["tenant_id"]??1)." AND num_contrat IS NULL";
                            $data=mysqli_query($bdd,$sql);
                            while($row=mysqli_fetch_array($data))
                                   {
                                       
                                        $id=$row["id"];
                                       
				    $num_devis=$row["num_devis"];
				    
                                        
                                        	?>
                                            		
                               <option value="<?php echo $id; ?>"> <?php echo $num_devis; ?></option>
			    
                           
			                 <?php
				        
                                        
                                   }
                           
          
         
         ?>