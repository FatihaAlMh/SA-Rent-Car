<?php session_start();
if(empty($_SESSION['auth_username'])) { header("Location: ../index.php");}
require_once ('../connection/connection.php');
include("language.php");
// Récupérer les voitures
    $sql = "SELECT id, matricule, type FROM voiture";
    $result = $conn->query($sql);

?>
<!DOCTYPE html>
<html lang="en">
<head>
        <!-- Meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <meta name="description" content="">
        <meta name="author" content="">
         
        <!-- Title -->
        <title>AJOUTER PERSONNEL</title>
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
        <!-- adaptinventory CSS -->
        <link rel="stylesheet" href="../adaptinventory/bootstrap4/css/bootstrap.min.css">
        <link rel="stylesheet" href="../adaptinventory/themify-icons/themify-icons.css">
        <link rel="stylesheet" href="../adaptinventory/font-awesome/css/font-awesome.min.css">
        <link rel="stylesheet" href="../adaptinventory/animate.css/animate.min.css">
        <link rel="stylesheet" href="../adaptinventory/jscrollpane/jquery.jscrollpane.css">
        <link rel="stylesheet" href="../adaptinventory/waves/waves.min.css">
        <link rel="stylesheet" href="../adaptinventory/switchery/dist/switchery.min.css">
        <link rel="stylesheet" href="../adaptinventory/nprogress/nprogress.css">
        <link rel="stylesheet" href="../adaptinventory/toastr/toastr.min.css">
        
        <!-- Neptune CSS -->
        <link rel="stylesheet" href="css/core.css">

        <!-- HTML5 Shiv and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
        <![endif]-->
    </head>
    <body class="fixed-sidebar fixed-header skin-3 content-appear">
        <div class="wrapper">

            <!-- Preloader -->
            <div class="preloader"></div>

            <!-- Sidebar -->
            <div class="site-overlay"></div>
            
            <?php include("sidebar.php");?>
            <!-- Sidebar second -->
            <?php include("rightsidebar.php");?>

            <!-- Template options -->
            <?php include("template-options-menu.php");?>

            <!-- Header -->
            <?php include("headermenu.php");?>

            <div class="site-content">
                <!-- Content -->
                <div class="container mt-5">
        <h2>Ajouter plusieurs entretiens de véhicules</h2>
        <button type="button" id="addRow" class="btn btn-success mb-3">Ajouter une ligne</button>
        <form id="multiEntretienForm">
            <table id="entretienTable" class="display table table-bordered">
                <thead>
                    <tr>
                        <th>Nom du véhicule</th>
                        <th>Date de l'entretien</th>
                        <th>Type d'entretien</th>
                        <th>Montant</th>
                        <th>Commentaires</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
            <button type="submit" class="btn btn-primary mt-3">Enregistrer tous les entretiens</button>
        </form>
        <div id="responseMessage" class="mt-3"></div>
    </div>

    <script>
        $(document).ready(function() {
            let count = 0;

            // Ajouter une nouvelle ligne au tableau
            $('#addRow').click(function() {
                count++;
                let html = `
                    <tr id="row${count}">
                
                        <td><input type="text" name="vehicule[]" class="form-control" required></td>
                        <td><input type="date" name="date_entretien[]" class="form-control" required></td>
                        <td><input type="text" name="type_entretien[]" class="form-control"></td>
                        <td><input type="number" step="0.01" name="montant[]" class="form-control"></td>
                        <td><input type="text" name="commentaires[]" class="form-control"></td>
                        <td><button type="button" class="btn btn-danger removeRow">Supprimer</button></td>
                    </tr>
                `;
                $('#entretienTable tbody').append(html);
            });

            // Supprimer une ligne du tableau
            $(document).on('click', '.removeRow', function() {
                $(this).closest('tr').remove();
            });

            // Soumettre le formulaire avec AJAX
            $('#multiEntretienForm').on('submit', function(e) {
                e.preventDefault();
                $.ajax({
                    url: 'modal/save_multiple_entretien.php',
                    type: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        $('#responseMessage').html('<div class="alert alert-success">' + response + '</div>');
                        $('#entretienTable tbody').empty(); // Vider le tableau après succès
                    },
                    error: function() {
                        $('#responseMessage').html('<div class="alert alert-danger">Une erreur est survenue.</div>');
                    }
                });
            });
        });
    </script>
                <!-- Footer -->
                <?php include("footermenu.php");?>
            </div>

        </div>

        <!-- adaptinventory JS -->
        <script type="text/javascript" src="../adaptinventory/jquery/jquery-1.12.3.min.js"></script>
        <script type="text/javascript" src="../adaptinventory/tether/js/tether.min.js"></script>
        <script type="text/javascript" src="../adaptinventory/bootstrap4/js/bootstrap.min.js"></script>
        <script type="text/javascript" src="../adaptinventory/detectmobilebrowser/detectmobilebrowser.js"></script>
        <script type="text/javascript" src="../adaptinventory/jscrollpane/jquery.mousewheel.js"></script>
        <script type="text/javascript" src="../adaptinventory/jscrollpane/mwheelIntent.js"></script>
        <script type="text/javascript" src="../adaptinventory/jscrollpane/jquery.jscrollpane.min.js"></script>
        <script type="text/javascript" src="../adaptinventory/jquery-fullscreen-plugin/jquery.fullscreen-min.js"></script>
        <script type="text/javascript" src="../adaptinventory/waves/waves.min.js"></script>
        <script type="text/javascript" src="../adaptinventory/switchery/dist/switchery.min.js"></script>
        <script type="text/javascript" src="../adaptinventory/toastr/toastr.min.js"></script>
        <script type="text/javascript" src="../adaptinventory/nprogress/nprogress.js"></script>
        <!-- Neptune JS -->
        <script type="text/javascript" src="js/app.js"></script>
        <script type="text/javascript" src="js/demo.js"></script>
        <script type="text/javascript" src="js/jquery.validate.min.js"></script>
        <script type="text/javascript" src="js/ui-notifications.js"></script>
        <script>
            jQuery(document).ready(function(){
                
              
              // add supplier Form
              jQuery("#addstaff").validate({
                            
                rules:
               {
                    user_name: {
                    required: true,
                    minlength: 3
                    },
                    
                    password: {
                    required: true,
                    minlength: 6
                    },
                    
                    full_name: {
                    required: true,
                    minlength: 6
                     }
               },
                submitHandler: submitForm
              });
              
              
               function submitForm()
                {
                    
                    NProgress.start();
                    var data = $("#addstaff").serialize();
            
                    $.ajax({
            
                        type : 'POST',
                        url  : 'modal/save_multiple_entretien.php',
                        data : data,
                        dataType : 'json',
                        
                        beforeSend: function()
                        {
                            //alert(data);
                            $("#error").fadeOut();
                            $("#btn-submit").html(' <img src="img/loader1.gif" /> &nbsp; sending ...');
                        },
                        success :  function (data)
                        {                   
                        //alert(data.status);
                            if(data.status==='error'){
            
                                $("#error").fadeIn(1000, function(){
                                    $("#error").html('<div class="alert alert-danger"> &nbsp; Sorry try again!</div>');
            
                                    $("#btn-submit").html(' &nbsp; Try Again');
                                });
                            }
                            else if(data.status==='successfully')
                            {
                                
                                    $("#btn-submit").html('Add Staff');                                 
                                    toastr.options = {
                                    positionClass: 'toast-top-right'
                                    };
                                    toastr.success('Success!');
                                    NProgress.done();
                                    $("#addstaff").trigger('reset');

                   
                              }
                           
                        }
                    });
                    return false;
                }
              
              
                
            });



</script>
    </body>

</html>