function validateForm() {
  var form = document.forms["myForm"];
  var etatclient = form["etatclient"] ? form["etatclient"].value : "new";
  var id_vehicule = form["id_vehicule"] ? form["id_vehicule"].value : "";
  var id_client = form["id_client"] ? form["id_client"].value : "";
  var date_livraison = form["date_livraison"] ? form["date_livraison"].value : "";
  var date_reception = form["date_reception"] ? form["date_reception"].value : "";
  var Nom = (form["nom"] && form["nom"].value) ? form["nom"].value.trim() : "";
  var Prenom = (form["prenom"] && form["prenom"].value) ? form["prenom"].value.trim() : "";
  var Tel = (form["tel"] && form["tel"].value) ? form["tel"].value.trim() : "";

  function showWarn(msg) {
    try {
      if (window.jQuery && window.jQuery('#notes').length && typeof window.jQuery.fn.notify === 'function') {
        var notes = window.jQuery('#notes').notify({ removeIcon: '<i class="icon-close"></i>' });
        notes.show(msg, { type: "warning", title: "Attention", icon: "<i class='icon-alert-octagon'></i>" });
        return;
      }
    } catch (e) {}
    alert(msg);
  }

  if (form["id_vehicule"] && id_vehicule === "") {
    showWarn("Veuillez sélectionner un véhicule *");
    return false;
  }

  if (etatclient === "old") {
    if (id_client === "" || date_livraison === "" || date_reception === "") {
      showWarn("Veuillez remplir tous les champs obligatoires *");
      return false;
    }
  } else {
    if (Nom === "" || Prenom === "" || Tel === "" || date_livraison === "" || date_reception === "") {
      showWarn("Veuillez remplir Nom, Prénom, Téléphone et les dates *");
      return false;
    }
  }

  if (date_reception < date_livraison) {
    showWarn("La date de réception doit être postérieure ou égale à la date de livraison.");
    return false;
  }

  return true;
}
