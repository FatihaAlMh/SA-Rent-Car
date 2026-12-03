function validateForm() {

            var nom= document.forms["myForm"]["nom"].value;
            var prenom= document.forms["myForm"]["prenom"].value;
            var sexe= document.forms["myForm"]["sexe"].value;
            var tel= document.forms["myForm"]["tel"].value;
            var email= document.forms["myForm"]["email"].value;
            var pass= document.forms["myForm"]["pass"].value;
            var type= document.forms["myForm"]["type"].value;
            var agence= document.forms["myForm"]["agence"].value;
            
            
           
           
            var notes = $('#notes').notify({
            removeIcon: '<i class="icon-close"></i>'
            });
            
  if (nom === "" || prenom === "" || sexe === "" || tel === "" || email === "" || pass === "" || type === "" || agence === "")
  {
    	notes.show("Remplire Les Champs *", {
		type: "warning",
    title: "Attention",
		icon: "<i class='icon-alert-octagon'></i>"
	});
    return false;
  }
}









