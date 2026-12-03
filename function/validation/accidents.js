function validateForm()
{
    
  var lieu_accident=document.forms["myForm"]["lieu_accident"].value;
  var notes = $('#notes').notify({
            removeIcon: '<i class="icon-close"></i>'
            });
  
   
						

     if (lieu_accident=== "")
      {
          notes.show("Remplire Les Champs *", {
        type: "warning",
        title: "Attention",
        icon: "<i class='icon-alert-octagon'></i>"
      });
        return false;
      }
    	
  
  
 
  
  
}