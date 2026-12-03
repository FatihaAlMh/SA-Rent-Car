<?php
                            $sql ="select DISTINCT v.marque AS Type_car from vehicule v,contrat t WHERE v.tenant_id=".(int)($_SESSION["tenant_id"]??1)." AND v.id=t.id_vehicule";
                            $data=mysqli_query($bdd,$sql);
                            while($row=mysqli_fetch_array($data))
                                   {
                                       
                                      
                                        $Type_car= $row["Type_car"];
                                        echo "{'value':'$Type_car','label':'$Type_car'},";
                                     
                                        
				        
                                        
                                   }
                           
          
         
         ?>