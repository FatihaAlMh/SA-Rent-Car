<?php
        
       
                            $sql = "SELECT * FROM vehicule WHERE tenant_id=".(int)($_SESSION["tenant_id"]??1)." ";
                            $data=mysqli_query($bdd,$sql);
                            while($row=mysqli_fetch_array($data))
                                   {
                                       
                                        $id=$row["id"];
                                        $marque=$row["marque"];
				                        $modele=$row["modele"];
				                        $matricule=$row["matricule"];
				                        $prixjour=$row["prix_jour"];
				                        $etat_car=$row["etat_car"];
				   
									   if($etat_car=="reparation")
									   {
								        $etat_car2='Reparation';
									   }
    								   else if($etat_car=="vendu")
									   {
									       $etat_car2='Vendu';
									   }
									   else if($etat_car=="Reforme")
									   {
									       $etat_car2='Reforme';
									   }
								 
									   else
									    {
									    $etat_car2='Parc';
									    }
									  
									  ?>
                                            		
                               <option value="<?php echo $id; ?>" data-prix="<?php echo $prixjour; ?>"> 
                               <?php echo $marque.'-'.$modele.' ~~ ' .$matricule; ?> | <?php echo $etat_car2; ?>
                              
                               </option>
			    
                           
			                 <?php
				        
                                        
                                   }
                           
          
         
         ?>