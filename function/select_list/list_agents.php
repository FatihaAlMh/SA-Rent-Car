<?php
setlocale(LC_ALL, 'fr_FR.utf8');
         $sql ="SELECT a.id, UPPER(a.nom) as nom, a.prenom, a.sexe, a.tel, a.email, a.pass, a.role, a.id_agence,an.ville AS agence_ville FROM agent a, agence an WHERE a.tenant_id=".(int)($_SESSION["tenant_id"]??1)." AND a.id_agence=an.id AND `role` NOT LIKE 'Manager d''entreprise'";
                            $data=mysqli_query($bdd,$sql);
                            while($row=mysqli_fetch_array($data))
                                   {
                                       
                                        $id=$row["id"];
				    $nom=$row["nom"];
                                        $prenom=$row["prenom"];
                                        $tel=$row["tel"];
                                        $sexe=$row["sexe"];
                                        $email=$row["email"];
                                        $pass=$row["pass"];
                                        $role=$row["role"];
                                        $agence=$row["id_agence"];
                                        $agence_ville=$row["agence_ville"];
                                        	?>
				         <tr>
				         <td style="font-weight: bold;"><?php echo $nom. ' '.$prenom; ?></td>
				         <td><?php echo $agence_ville; ?></td>
				         <td><?php echo $email; ?></td>
				         <td><?php echo $role; ?></td>
				         <td><?php echo $tel; ?></td>
				         <td>
                                                       <form method="POST" enctype="multipart/form-data" name="myForm" action="?idagent=<?php echo $id;?>"> 
				         	<div class="btn-group btn-group-sm">
				         		<button onclick="window.location.href='edit_agent.php?idagent=<?php echo $id;?>';" type="button" class="btn btn-info" data-toggle="tooltip" data-placement="top" title="Modifier">
				         			<i class="icon-edit1"></i>
				         		</button>
				         		<button name="delete" type="submit" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Supprimer" onclick="return window.confirm('Etes-vous sûr de vouloir supprimer ?');">
					<i class="icon-cancel"></i>
				</button>
                                                               <button onclick="window.location.href='edit_role.php?idagent=<?php echo $id;?>';" type="button" class="btn btn-success" data-toggle="tooltip" data-placement="top" title="Rôle d'autorisation">
				         			<i class="icon-user-check"></i>
				         		</button>
				         	</div>
                                                      </form>
				         </td>
				         </tr>
                                            <?php
				        
                                        
                                   }
                           
          
         
         ?>