//1


//2

$(document).ready(function(){
 $(document).on('change', '#file_Assurance', function(){
  var name = document.getElementById("file_Assurance").files[0].name;
  var form_data = new FormData();
  var ext = name.split('.').pop().toLowerCase();
  if(jQuery.inArray(ext, ['pdf']) == -1) 
  {
   alert("Invalid pdf File");
  }
  var oFReader = new FileReader();
  oFReader.readAsDataURL(document.getElementById("file_Assurance").files[0]);
  var f = document.getElementById("file_Assurance").files[0];
  var fsize = f.size||f.fileSize;
  
   form_data.append("file_Assurance", document.getElementById('file_Assurance').files[0]);
   $.ajax({
    url:"function/upload_live/upload_file_Assurance.php",
    method:"POST",
    data: form_data,
    contentType: false,
    cache: false,
    processData: false,
    beforeSend:function(){
     $('#uploaded_pdf2').html("<label class='text-success'>PDF Uploading...</label>");
    },   
    success:function(data)
    {
     $('#uploaded_pdf2').html(data);
    }
   });

 });
});


//3

$(document).ready(function(){
 $(document).on('change', '#file_Visitetechnique', function(){
  var name = document.getElementById("file_Visitetechnique").files[0].name;
  var form_data = new FormData();
  var ext = name.split('.').pop().toLowerCase();
  if(jQuery.inArray(ext, ['pdf']) == -1) 
  {
   alert("Invalid pdf File");
  }
  var oFReader = new FileReader();
  oFReader.readAsDataURL(document.getElementById("file_Visitetechnique").files[0]);
  var f = document.getElementById("file_Visitetechnique").files[0];
  var fsize = f.size||f.fileSize;
  
   form_data.append("file_Visitetechnique", document.getElementById('file_Visitetechnique').files[0]);
   $.ajax({
    url:"function/upload_live/upload_file_Visitetechnique.php",
    method:"POST",
    data: form_data,
    contentType: false,
    cache: false,
    processData: false,
    beforeSend:function(){
     $('#uploaded_pdf3').html("<label class='text-success'>PDF Uploading...</label>");
    },   
    success:function(data)
    {
     $('#uploaded_pdf3').html(data);
    }
   });

 });
});


//4

$(document).ready(function(){
 $(document).on('change', '#file_Autorisation', function(){
  var name = document.getElementById("file_Autorisation").files[0].name;
  var form_data = new FormData();
  var ext = name.split('.').pop().toLowerCase();
  if(jQuery.inArray(ext, ['pdf']) == -1) 
  {
   alert("Invalid pdf File");
  }
  var oFReader = new FileReader();
  oFReader.readAsDataURL(document.getElementById("file_Autorisation").files[0]);
  var f = document.getElementById("file_Autorisation").files[0];
  var fsize = f.size||f.fileSize;
  
   form_data.append("file_Autorisation", document.getElementById('file_Autorisation').files[0]);
   $.ajax({
    url:"function/upload_live/upload_file_Autorisation.php",
    method:"POST",
    data: form_data,
    contentType: false,
    cache: false,
    processData: false,
    beforeSend:function(){
     $('#uploaded_pdf4').html("<label class='text-success'>PDF Uploading...</label>");
    },   
    success:function(data)
    {
     $('#uploaded_pdf4').html(data);
    }
   });

 });
});



//5

$(document).ready(function(){
 $(document).on('change', '#file_Vignette', function(){
  var name = document.getElementById("file_Vignette").files[0].name;
  var form_data = new FormData();
  var ext = name.split('.').pop().toLowerCase();
  if(jQuery.inArray(ext, ['pdf']) == -1) 
  {
   alert("Invalid pdf File");
  }
  var oFReader = new FileReader();
  oFReader.readAsDataURL(document.getElementById("file_Vignette").files[0]);
  var f = document.getElementById("file_Vignette").files[0];
  var fsize = f.size||f.fileSize;
  
   form_data.append("file_Vignette", document.getElementById('file_Vignette').files[0]);
   $.ajax({
    url:"function/upload_live/upload_file_Vignette.php",
    method:"POST",
    data: form_data,
    contentType: false,
    cache: false,
    processData: false,
    beforeSend:function(){
     $('#uploaded_pdf5').html("<label class='text-success'>PDF Uploading...</label>");
    },   
    success:function(data)
    {
     $('#uploaded_pdf5').html(data);
    }
   });

 });
});
