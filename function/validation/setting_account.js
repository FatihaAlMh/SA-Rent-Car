function validateForm() {

           
            
            var tel= document.forms["myForm"]["tel"].value;
            var email= document.forms["myForm"]["email"].value;
           
            
            
            
            
           
           
            var notes = $('#notes').notify({
            removeIcon: '<i class="icon-close"></i>'
            });
            
  if (tel === "" || email === "")
  {
    	notes.show("Remplire Les Champs *", {
		type: "warning",
    title: "Attention",
		icon: "<i class='icon-alert-octagon'></i>"
	});
    return false;
  }
}









