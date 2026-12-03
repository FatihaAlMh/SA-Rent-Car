<?php
setlocale(LC_ALL, 'fr_FR.utf8');

$sql ="SELECT r.id_trait, r.id_car, r.date_trait, r.prix_trait,v.id as id_car,
UPPER(v.matricule) AS matricule,v.marque AS marque,v.modele AS modele,v.Carburant AS Carburant
FROM vehicule v ,traites r WHERE r.tenant_id=".(int)($_SESSION["tenant_id"]??1)." AND r.id_car=v.id";
         
                            $data=mysqli_query($bdd,$sql);
                            while($row=mysqli_fetch_array($data))
                                   {
                    //------------- trait
				    $id_trait=$row["id_trait"];
				    $id_car=$row["id_car"];
				    $date_trait=$row["date_trait"];
				    $prix_trait=$row["prix_trait"];
				    $date_trait2=strftime('%d %B %Y', strtotime($row["date_trait"]));
				    
				    
				    //---------------car
				    
				    $matricule=$row["matricule"];
				    $marque=$row["marque"];
				    $modele=$row["modele"];
				    $Carburant=$row["Carburant"];
				    $id_car=$row["id_car"];
				    
				   
                                       
				    
                                       
                                        	?>
				         <tr>
				         <td style="font-weight: bold;"><?php echo $marque.' '.$modele.' ~~ ' .$matricule.' ('.$Carburant.')'; ?></td>
					     <td><?php echo  $date_trait2; ?></td>
				         <td><?php echo $prix_trait.' ' .$devis; ?></td>
				         <td>
                            <form method="POST" enctype="multipart/form-data" name="myForm" action="?num_contrat=<?php echo $id_trait;?>"> 
				         	
				         	<div class="btn-group btn-group-sm">
							
								 <button type="button" class="btn btn-info" title="Modifier" data-toggle="modal" data-target="#basicModal_4"  data-tooltip="tooltip"  data-idtrait="<?php echo $id_trait;?>" data-prixtrait="<?php echo $prix_trait;?>" data-datetrait="<?php echo $date_trait;?>" data-idcar="<?php echo $id_car;?>">
								<i class="icon-edit1"></i>
							 </button>
							</div>
                        </form>
				         </td>
				         </tr>
                                            <?php
				        
                                        
                                   }
                           
          
         
         ?>