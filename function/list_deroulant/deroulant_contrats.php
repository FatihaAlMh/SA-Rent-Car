<?php
        
       
                            $sql = "SELECT t.id, t.num_contrat,c.nom,c.prenom  FROM contrat t,client c
                                    WHERE t.tenant_id=".(int)($_SESSION["tenant_id"]??1)." AND t.id_client=c.id ORDER BY t.num_contrat DESC";
                            $data=mysqli_query($bdd,$sql);
                            while($row=mysqli_fetch_array($data))
                                   {
                                       
                                        $id=$row["id"];
                                        $num_contrat=$row["num_contrat"];
                                        $nom=$row["nom"];
                                        $prenom=$row["prenom"];
				                        
				    
                                        
                                        	?>
                                            		
                               <option value="<?php echo $num_contrat; ?>"> <?php echo $num_contrat.'~~ ('.$nom.' '.$prenom.')'; ?></option>
			    
                           
			                 <?php
				        
                                        
                                   }
                           
          
         
         ?>