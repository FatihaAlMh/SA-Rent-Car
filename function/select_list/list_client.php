<?php
        setlocale(LC_ALL, 'fr_FR.utf8');
        require_once __DIR__ . '/../commercial_helper.php';
        if (isset($conn) && $conn instanceof PDO) {
            gp_ensure_commercial_schema($conn);
        }
        $__curAgentId = (int)($_SESSION['id_Gbutkm'] ?? 0);
        $__curRole = (isset($conn) && $conn instanceof PDO) ? gp_current_agent_role($conn, $__curAgentId) : '';
        $__isComm = gp_is_commercial_role($__curRole);
        $__ownerFilter = $__isComm ? " AND c.owner_agent_id = " . $__curAgentId : "";

                            $sql = "SELECT c.`id`, UPPER(c.`nom`) as nom, c.`prenom`,UPPER(c.`cin`) as cin, c.`date_validite`, c.`permis`,
                            c.`date_delivree`, c.`passport`, c.`passport_validite`, c.`adresse`, c.`adresse_etranger`, c.`sexe`, c.`type`, 
                            c.`date_naissance`, c.`nationalite`, c.`pays`, c.`email`, c.`tel`,UPPER(c.`nom_ste_client`) as nom_ste_client, c.`ice_client`, 
                            c.`patente_client`, c.`cnss_client`, 
                            c.`if_client`, c.`rc_client`, c.`adresse_ste`, c.`ville_client`, c.`codepostal_client`,
                            c.`owner_agent_id`, c.`lead_source`,
                            CONCAT(COALESCE(a.prenom,''), ' ', COALESCE(a.nom,'')) AS owner_name
                            FROM `client` c
                            LEFT JOIN `agent` a ON a.id = c.owner_agent_id
                            WHERE c.tenant_id='".(int)($_SESSION['tenant_id']??1)."'".$__ownerFilter."
                            ORDER BY c.id DESC";
                            $data=mysqli_query($bdd,$sql);
                            while($row=mysqli_fetch_array($data))
                                   {
                                       
                                     $id=$row["id"];
                                     $nom=$row["nom"];
                                     $prenom=$row["prenom"];
                                     $sexe=$row["sexe"];
                                     $dns=$row["date_naissance"];
                                     $tel=$row["tel"];
                                     $email=$row["email"];
                                     $adresse=$row["adresse"];
                                     $adresseetr=$row["adresse_etranger"];
                                     $numpermis=$row["permis"];
                                     $permisdelev=$row["date_delivree"];
                                     $nationalite=$row["nationalite"];
                                     $cin=$row["cin"];
                                     $cinvld=$row["date_validite"];
                                     $pays=$row["pays"];
                                     $passport=$row["passport"];
                                     $passportvld=$row["passport_validite"];
                                     $type=$row["type"];
                                     
                                     
				   
                                        
                                        
                                        	?>
                                            		<tr>
												
                                                      <td style="font-weight: bold;"><var><?php echo $nom. ' ' .$prenom; ?>
                                                      <?php
                                                      if($type=='Professionnel')
                                                      {
                                                          echo '<sup class="text-danger style="font-weight: bold;">Pro</sup>';
                                                      }
                                                      else
                                                      {
                                                         echo '<sup class="text-success style="font-weight: bold;">Par</sup>';
                                                      }
                                                      ?>
                                                      </var>
                                                      </td>
						<td><?php echo $nationalite; ?></td>
						<td><?php echo $tel; ?></td>
						<td><?php echo $numpermis; ?></td>
                                                      <td><?php echo $cin; ?></td>
						<td><?php echo $passport; ?></td>
                                                      <td><?php echo $adresse; ?></td>
							
							<td>
                           <form method="POST" enctype="multipart/form-data" name="myForm" action="?idclient=<?php echo $id;?>">    
			<div class="btn-group btn-group-sm">
				<button onclick="window.location.href='details_client.php?idclient=<?php echo $id;?>'" type="button" class="btn btn-warning" data-toggle="tooltip" data-placement="top" title="D&eacute;tails">
					<i class="icon-eye"></i>
				</button>
				<button onclick="window.location.href='edit_client.php?idclient=<?php echo $id;?>'" type="button" class="btn btn-info" data-toggle="tooltip" data-placement="top"  title="Modifier">
					<i class="icon-edit1"></i>
				</button>
				<button name="delete" type="submit" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Supprimer" onclick="return window.confirm('Etes-vous sûr de vouloir supprimer ?');">
					<i class="icon-cancel"></i>
				</button>
				
				<button type="button" class="btn btn-success" title="Pi&egrave;ce d'identit&eacute;" data-toggle="modal" data-target="#basicModal" data-tooltip="tooltip" data-id="<?php echo $id;?>" >
				<i class="icon-upload-to-cloud"></i>
			   </button>
				
				
				
                               
			</div>
			</form>
                               
												</td>
											</tr>
                                            
                                            <?php
				        
                                        
                                   }
                           
          
         
         ?>