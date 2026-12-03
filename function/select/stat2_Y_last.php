<?php
        
       
$sql = "SELECT YEAR(t.dateinsert) as last_Y FROM contrat t 

ORDER BY last_Y DESC LIMIT 1";
                            $data=mysqli_query($bdd,$sql);
                            $row=mysqli_fetch_array($data);
                                  
                                       
                                        $last_Y=$row["last_Y"];
                                       
				    
                                        
                                        	
				        
                                        
                                 
                           
          
         
         ?>