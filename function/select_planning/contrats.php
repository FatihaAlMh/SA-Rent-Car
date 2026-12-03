<?php
                            $sql ="SELECT t.id as id_contrat,t.num_contrat, t.date_livraison, t.date_reception, t.id_vehicule FROM contrat t WHERE t.tenant_id=".(int)($_SESSION["tenant_id"]??1)."";
                            $data=mysqli_query($bdd,$sql);
                            while($row=mysqli_fetch_array($data))
                                   {
                                        $id_contrat= $row["id_contrat"];
                                        $num_contrat= $row["num_contrat"];
                                        $date_livraison= $row["date_livraison"];
                                        $date_reception= $row["date_reception"];
                                        $id_vehicule= $row["id_vehicule"];
                                      
                                 echo' {"car":"'.$id_vehicule.'","start_date":"'.$date_livraison.'","end_date":"'.$date_reception.'","text":"<a href=../details_contrats.php?num_contrat='.$num_contrat.' target=_blank>'.$num_contrat.'</a>","id":"'.$id_contrat.'",readonly:true},';
                                    
                                   }
                           
          
         
         ?>