<?php
        
       
                            $sql = "SELECT * FROM client WHERE tenant_id=".(int)($_SESSION["tenant_id"]??1)."";
                            $data=mysqli_query($bdd,$sql);
                            while($row=mysqli_fetch_array($data))
                                   {
                                       
                                        $id=$row["id"];
                                        $nom=$row["nom"];
				    $prenom=$row["prenom"];
				    
                                        
                                        	?>
                                            		
                               <option value="<?php echo $id; ?>"> <?php echo $nom.' '.$prenom; ?></option>
			    
                           
			                 <?php
				        
                                        
                                   }
                           
          
         
         ?>