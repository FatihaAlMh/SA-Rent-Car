function validateForm()
{
  var id_vehicule=document.forms["myForm"]["id_vehicule"].value;
  var type_reparation=document.forms["myForm"]["type_reparation"].value;
  var frais_reparation=document.forms["myForm"]["frais_reparation"].value;
  var date_reparation=document.forms["myForm"]["date_reparation"].value;
  
 
  
  var notes = $('#notes').notify({
            removeIcon: '<i class="icon-close"></i>'
            });
  
   
						

     if (id_vehicule=== ""||type_reparation=== ""||frais_reparation=== ""||date_reparation=== "")
      {
          notes.show("Remplire Les Champs *", {
        type: "warning",
        title: "Attention",
        icon: "<i class='icon-alert-octagon'></i>"
      });
        return false;
      }
    	
  
  
 
  
  
}