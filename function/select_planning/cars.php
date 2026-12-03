<?php
                            $sql ="select DISTINCT v.id AS id_car,v.matricule,v.modele, v.marque AS Type_car from vehicule v,contrat t WHERE v.tenant_id=".(int)($_SESSION["tenant_id"]??1)." AND v.id=t.id_vehicule";
                            $data=mysqli_query($bdd,$sql);
                            while($row=mysqli_fetch_array($data))
                                   {
                                        $id_car= $row["id_car"];
                                        $matricule= $row["matricule"];
                                        $modele= $row["modele"];
                                        $Type_car= $row["Type_car"];
                                        
                                        
                                     
                                  
                                      
                                  echo '{"value":"'.$id_car.'","label":"'.$Type_car.' '.$modele.' ~~ '.$matricule.'","type":"'.$Type_car.'"},';
                                        
                                   }
                           
          
         
         ?>