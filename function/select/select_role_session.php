<?php
    
                          
                           
                            $idagent = $_SESSION['id_Gbutkm'];
                            $sql2 = "SELECT r.id_role, r.code_agent, r.vehicule, r.categorie, r.reservation, r.client,
                            r.agence, r.agent, r.entretien, r.devis, r.contrat, r.facture, r.parametre, r.statistique
                            FROM role r, agent g WHERE r.code_agent=g.id AND g.id='$idagent'";
                            $data2=mysqli_query($bdd,$sql2);
                            if (mysqli_num_rows($data2) > 0)
                            {
                            while($row2=mysqli_fetch_array($data2))
                                   {
                                       
                                        
                                        $id_role_session=$row2["id_role"];
                                        $code_agent_session=$row2["code_agent"];
                                        $vehicule_session=$row2["vehicule"];
                                        $categorie_session=$row2["categorie"];
                                        $reservation_session=$row2["reservation"];
                                        $client_session=$row2["client"];
                                        $agence_session=$row2["agence"];
                                        $agent_session=$row2["agent"];
                                        $entretien_session=$row2["entretien"];
                                        $devis_session=$row2["devis"];
                                        $contrat_session=$row2["contrat"];
                                        $facture_session=$row2["facture"];
                                        $parametre_session=$row2["parametre"];
                                        $statistique_session=$row2["statistique"];
                                        
                                   }
                                  
                            }
                            else
                            {
                                 echo"<script>window.open('error2.php', '_self');</script>  ";   
                            }
                         
                          
                        
           
        
                                        
                         $sql3 = "SELECT * FROM `compte`";
                            $data3=mysqli_query($bdd,$sql3);
                            if (mysqli_num_rows($data3) > 0)
                            {
                            while($row3=mysqli_fetch_array($data3))
                                   {
                                       
                                        
                                        $ice=$row3["ice"];
                                          $idf=$row3["idf"];
                                          $pt=$row3["patente"];
                                          $cnss=$row3["cnss"];
                                      
                                      
                                       
                                        
                                   }}
                                      
                           

                             
                             
          
         
         ?>