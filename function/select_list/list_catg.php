<?php
setlocale(LC_ALL, 'fr_FR.utf8');
         $sql ="SELECT g.id,g.categorie,COUNT(v.id) AS nbrcar FROM categorie g  LEFT JOIN vehicule v on g.id=v.id_categorie WHERE g.tenant_id=".(int)($_SESSION["tenant_id"]??1)." GROUP BY v.id_categorie,g.id";
                            $data=mysqli_query($bdd,$sql);
                            while($row=mysqli_fetch_array($data))
                                   {
                                       
                                        $id=$row["id"];
				    $categorie=$row["categorie"];
                                        $nbrcar=$row["nbrcar"];
                                       
                                        	?>
				         <tr>
				         <td style="font-weight: bold;"><?php echo $categorie; ?></td>
				         <td><?php echo $nbrcar; ?></td>
				         <td>
                                                       <form method="POST" enctype="multipart/form-data" name="myForm" action="?idcatg=<?php echo $id;?>"> 
				         	<div class="btn-group btn-group-sm">
				         		<button onclick="window.location.href='edit_catg.php?idcatg=<?php echo $id;?>';" type="button" class="btn btn-info" data-toggle="tooltip" data-placement="top" title="Modifier">
				         			<i class="icon-edit1"></i>
				         		</button>
				         		<button name="delete" type="submit" class="btn btn-danger link" data-toggle="tooltip" data-placement="top" title="Supprimer" onclick="return window.confirm('Etes-vous sûr de vouloir supprimer ?');">
					<i class="icon-cancel"></i>
				</button>
				         	</div>
                                                      </form>
				         </td>
				         </tr>
                                            <?php
				        
                                        
                                   }
                           
          
         
         ?>
         
         
         