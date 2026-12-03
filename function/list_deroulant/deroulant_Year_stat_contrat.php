<?php
        
       
$sql = "SELECT DISTINCT YEAR(t.dateinsert) as list_date FROM contrat t WHERE t.tenant_id=".(int)($_SESSION["tenant_id"]??1)." ORDER BY list_date DESC";
                            $data=mysqli_query($bdd,$sql);
                            while($row=mysqli_fetch_array($data))
                                   {
                                       
                                        $list_date=$row["list_date"];
                                       
				    
                                        
                                        	?>
                                            		
                               <option value="<?php echo $list_date; ?>"> <?php echo $list_date; ?></option>
			    
                           
			                 <?php
				        
                                        
                                   }
                           
          
         
         ?>