<?php
        
       
$sql = "(SELECT YEAR(r.date_reparation) as list_date FROM reparation r)
UNION 
(SELECT YEAR(a.date_debut) as list_date FROM assurance a )
UNION
(SELECT YEAR(v.date_visite) as list_date FROM `visite technique` v )
UNION
(SELECT YEAR(t.dateinsert) as list_date FROM contrat t )

ORDER BY list_date DESC";
                            $data=mysqli_query($bdd,$sql);
                            while($row=mysqli_fetch_array($data))
                                   {
                                       
                                        $list_date=$row["list_date"];
                                       
				    
                                        
                                        	?>
                                            		
                               <option value="<?php echo $list_date; ?>"> <?php echo $list_date; ?></option>
			    
                           
			                 <?php
				        
                                        
                                   }
                           
          
         
         ?>