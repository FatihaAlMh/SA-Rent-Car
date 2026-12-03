<?php
         if(isset($_GET["idagent"]))
                  {
                          
                           
                            $idagent = $_GET["idagent"];
                            $sql2 = "SELECT `id_role`, `code_agent`, `vehicule`, `categorie`, `reservation`, `client`, `agence`,
                            `agent`, `entretien`, `devis`, `contrat`, `facture`, `parametre`, `statistique` FROM `role` WHERE code_agent='$idagent'";
                            $data2=mysqli_query($bdd,$sql2);
                            if (mysqli_num_rows($data2) > 0)
                            {
                            while($row2=mysqli_fetch_array($data2))
                                   {
                                       
                                        
                                        $id_role=$row2["id_role"];
                                        $code_agent=$row2["code_agent"];
                                        $vehicule=$row2["vehicule"];
                                        $categorie=$row2["categorie"];
                                        $reservation=$row2["reservation"];
                                        $client=$row2["client"];
                                        $agence=$row2["agence"];
                                        $agent=$row2["agent"];
                                        $entretien=$row2["entretien"];
                                        $devis=$row2["devis"];
                                        $contrat=$row2["contrat"];
                                        $facture=$row2["facture"];
                                        $parametre=$row2["parametre"];
                                        $statistique=$row2["statistique"];
                                   }
                                  
                            }
                            else
                            {
                                 echo"<script>window.open('error2.php', '_self');</script>  ";   
                            }
                         
                          
                            
                            
                           
                            
                  }
         else
                  {
                           
                           echo"<script>window.open('error2.php', '_self');</script>  ";
                  }
                                        
                                   
                           

                             
                             
          
         
         ?>