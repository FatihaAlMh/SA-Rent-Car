<?php
        setlocale(LC_ALL, 'fr_FR.utf8');
       
                            $sql = "SELECT an.id as id_agence, an.adresse, an.ville, an.tel, an.fax, an.email,a.id,COUNT(a.id) AS nbr
			 from agence an  LEFT join agent a on an.id=a.id_agence WHERE an.tenant_id=".(int)($_SESSION["tenant_id"]??1)." GROUP BY a.id_agence,an.id";
                            $data=mysqli_query($bdd,$sql);
                            while($row=mysqli_fetch_array($data))
                                   {
                                       
                                        $id=$row["id_agence"];
                                        $adresse=$row["adresse"];
                                        $ville=$row["ville"];
                                        $tel=$row["tel"];
                                        $fax=$row["fax"];
                                        $email=$row["email"];
				    $nbr=$row["nbr"];
                                        	?>
                                            		<tr>
												
                            <td style="font-weight: bold;"><?php echo $ville; ?></td>
							<td><?php echo $adresse; ?></td>
							<td><?php echo $tel; ?></td>
							<td><?php echo $nbr; ?></td>
							<td>
                           <form method="POST" enctype="multipart/form-data" name="myForm" action="?idagence=<?php echo $id;?>">    
			<div class="btn-group btn-group-sm">
				<button onclick="window.location.href='details_agence.php?idagence=<?php echo $id;?>'" type="button" class="btn btn-warning" data-toggle="tooltip" data-placement="top" title="DÉTAILS">
					<i class="icon-eye"></i>
				</button>
				<button onclick="window.location.href='edit_agence.php?idagence=<?php echo $id;?>'" type="button" class="btn btn-info" data-toggle="tooltip" data-placement="top" title="Modifier">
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