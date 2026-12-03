function validateForm()
{
  var id_vehicule=document.forms["myForm"]["id_vehicule"].value;
  var dateInfractions=document.forms["myForm"]["dateInfractions"].value;
  
  var notes = $('#notes').notify({
            removeIcon: '<i class="icon-close"></i>'
            });
  
   
						

     if (id_vehicule=== "" || dateInfractions=== "")
      {
          notes.show("Remplire Les Champs *", {
        type: "warning",
        title: "Attention",
        icon: "<i class='icon-alert-octagon'></i>"
      });
        return false;
      }
	
	
	 
    	
  
  
 
  
  
}