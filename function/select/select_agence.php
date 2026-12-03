<?php
         if(isset($_GET["idagence"]))
                  {
                          
                           
                            $idagence = $_GET["idagence"];
                            $sql = "SELECT an.id as id_agence, an.adresse, an.ville, an.tel, an.fax, an.email,a.id,COUNT(a.id) AS nbr
			 from agence an  LEFT join agent a on an.id=a.id_agence where an.id='$idagence' GROUP BY a.id_agence,an.id";
                            $data=mysqli_query($bdd,$sql);
                            if (mysqli_num_rows($data) > 0)
                            {
                            while($row=mysqli_fetch_array($data))
                                   {
                                       
                                        $id_agence=$row["id_agence"];
                                        $adresse=$row["adresse"];
                                        $ville=$row["ville"];
                                        $tel=$row["tel"];
                                        $fax=$row["fax"];
                                        $email=$row["email"];
                                         $nbr=$row["nbr"];
                                        
                                   }
                                   mysqli_close($bdd);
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