<?php
        
       
$sql = "(SELECT YEAR(r.date_reparation) as link_Y FROM reparation r)
UNION 
(SELECT YEAR(a.date_debut) as link_Y FROM assurance a )
UNION
(SELECT YEAR(v.date_visite) as link_Y FROM `visite technique` v )
UNION
(SELECT YEAR(t.dateinsert) as link_Y FROM contrat t )

ORDER BY link_Y DESC LIMIT 1";
                            $data=mysqli_query($bdd,$sql);
                            $row=mysqli_fetch_array($data);
                                  
                                       
                                        $link_Y=$row["link_Y"];
                                       
				    
                                        
                                        	
				        
                                        
                                 
                           
          
         
         ?>