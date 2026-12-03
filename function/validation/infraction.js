function validateForm()
{
  var num_infraction=document.forms["myForm"]["num_infraction"].value;
  var dateInfractions=document.forms["myForm"]["dateInfractions"].value;
  
  var notes = $('#notes').notify({
            removeIcon: '<i class="icon-close"></i>'
            });
  
   
						

     if (num_infraction=== "" || dateInfractions=== "")
      {
          notes.show("Remplire Les Champs *", {
        type: "warning",
        title: "Attention",
        icon: "<i class='icon-alert-octagon'></i>"
      });
        return false;
      }
	
	
	 
    	
  
  
 
  
  
}