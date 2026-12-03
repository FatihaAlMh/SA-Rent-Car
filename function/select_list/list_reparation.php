<?php
setlocale(LC_ALL, 'fr_FR.utf8');

                             $sql ="SELECT r.id,r.type_reparation,r.frais_reparation,r.date_reparation,r.id_vehicule,
                             v.marque AS marque,UPPER(v.matricule) AS matricule,v.modele AS modele,v.Carburant as carb
                             FROM reparation r,vehicule v 
                             WHERE r.tenant_id=".(int)($_SESSION["tenant_id"]??1)." AND r.id_vehicule=v.id";
         
                            $data=mysqli_query($bdd,$sql);
                            while($row=mysqli_fetch_array($data))
                                   {
                                       
                                        $id=$row["id"];
				                         $type_reparation=$row["type_reparation"];
                                        $frais_reparation=$row["frais_reparation"];
                                        $date_reparation=strftime('%d %B %Y', strtotime($row["date_reparation"]));
                                       
                                        $id_vehicule=$row["id_vehicule"];
                                        $marque=$row["marque"];
                                        $matricule=$row["matricule"];
                                        $modele=$row["modele"];
                                         $carb=$row["carb"];
                                       
                                        	?>
				         <tr>
				         <td style="font-weight: bold;"><?php echo $marque.'-'.$modele.' ~~ ' .$matricule.' ['.$carb.']'; ?></td>
				         <td><?php echo $type_reparation; ?></td>
				         <td><?php echo $frais_reparation.' ' .$devis; ?></td>
				         <td><?php echo $date_reparation; ?></td>
				        
				         <td>
                                                       <form method="POST" enctype="multipart/form-data" name="myForm" action="?idreparation=<?php echo $id;?>"> 
				         	<div class="btn-group btn-group-sm">
				         		<button onclick="window.location.href='edit_reparation.php?idreparation=<?php echo $id;?>';" type="button" class="btn btn-info" data-toggle="tooltip" data-placement="top" title="Modifier">
				         			<i class="icon-edit1"></i>
				         		</button>
				         		<button name="delete" type="submit" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Supprimer" onclick="return window.confirm('Etes-vous sûr de vouloir supprimer ?');">
					<i class="icon-cancel"></i>
				</button>
				         	</div>
                                                      </form>
				         </td>
				         </tr>
                                            <?php
				        
                                        
                                   }
                           
          
         
         ?>