<!doctype html>
<html>
<head>
<meta charset="UTF-8">
<title>Document sans nom</title>
	<link rel="stylesheet" href="css_cland.css" type="text/css">
	
	<script src="dhtmlxscheduler.js" type="text/javascript"></script>
	<script src="dhtmlxscheduler_timeline.js" type="text/javascript"></script>
	<script src="dhtmlxscheduler_readonly.js" type="text/javascript" charset="utf-8"></script>
	<script src="locale_fr.js" charset="utf-8"></script>
	<link rel="stylesheet" href="dhtmlxscheduler.css" type="text/css">
	
		
		
		<!-- Icomoon Font Icons css -->
		
		<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/meyer-reset/2.0/reset.min.css">


	
	<style>
	.dhx_cancel_btn_set
	{
    background-color: #fc9709;
    color: #FFF;
		float: right;
		margin-right: 10px;
	}
	a{
		text-decoration: none;
		color: #FFFFFF;
		font-size: 10pt;
	}
	
	a:hover{
		text-decoration: underline;
		
	}
	
	#iconetl{
	font-size: 1.5em;
  font-weight: 700;
	color: #747473;
	}

</style>
</head>

<body>
	<?php include('../function/connection_BD/index.php'); ?>
		<div id="scheduler_here" class="dhx_cal_container" style='width:100%; height:100%;'>
		<div class="dhx_cal_navline">
			<div class="dhx_cal_prev_button"><center><i class="fa fa-angle-left" aria-hidden="true" id="iconetl"></i></center></div>
			<div class="dhx_cal_next_button"><center><i class="fa fa-angle-right" aria-hidden="true" id="iconetl"></i></center></div>
			<div class="dhx_cal_today_button"></div>
			<div class="dhx_cal_date"></div>
			<select  id="car_filter" onchange='showcars(this.value)'></select>
		</div>
		<div class="dhx_cal_header">
		</div>
		<div class="dhx_cal_data">
		</div>		
	</div>

</body>
	<script type="text/javascript">
		
		window.showcars = function showcars(type) {
  var allcars = scheduler.serverList("cars");
	var visiblecars ;
	if (type == 'all') {
		visiblecars = allcars.slice();
	}else{
        visiblecars = allcars
          .filter(function(car){
             return car.type == type;
        });
    }

  scheduler.updateCollection("visiblecars", visiblecars);
};
scheduler.config.readonly = true;
scheduler.locale.labels.section_custom="Section";
scheduler.config.details_on_create=true;
scheduler.config.details_on_dblclick=true;
scheduler.config.dblclick_create = false;




//===============
//Configuration
//===============

scheduler.serverList("carTypes");
scheduler.serverList("carStatuses");
scheduler.serverList("bookingStatuses");
scheduler.serverList("cars");

scheduler.createTimelineView({
	name:	"timeline",
	x_unit: "day",
	x_date: "%j",
	x_step: 1,
	x_size: 31,
	section_autoheight: false,
	y_unit:	scheduler.serverList("visiblecars"),
	y_property:	"car",
	render:"bar",
	round_position:true,
    event_dy: "full",
	dy:60,
	second_scale:{
		x_unit: "month", 
		x_date: "%F, %Y" 
	}
});

scheduler.attachEvent("onBeforeViewChange", function(old_mode,old_date,mode,date){
	var year = date.getFullYear();
	var month= (date.getMonth() + 1);
	var d = new Date(year, month, 0);
	var daysInMonth = d.getDate();
  var timeline = scheduler.getView('timeline'); 
  timeline.x_size = daysInMonth;
	return true;
});

scheduler.date.timeline_start = scheduler.date.month_start;

scheduler.date.add_timeline = function(date, step){
	if(step > 0){
		step = 1;
	}else if(step < 0){
		step = -1;
	}
	return scheduler.date.add(date, step, "month")
};



//===============
//Data loading
//===============
	

scheduler.attachEvent("onParse", function(){
  showcars("all");
  
  var carSelect = document.querySelector("#car_filter");
  var types = scheduler.serverList("carTypes");
  var typeElements = ["<option value='all'>Tous</option>"];
  types.forEach(function(type){
     typeElements.push("<option value='"+type.key+"'>" + type.label +"</option>");
  });
  carSelect.innerHTML = typeElements.join("")
});


var headerHTML ="<div class='timeline_item_cell'>Voitures</div>";

scheduler.locale.labels.timeline_scale_header = headerHTML;

scheduler.attachEvent("onTemplatesReady", function(){
  
  function findInArray(array, key) {
    for (var i = 0; i < array.length; i++) {
      if (key == array[i].key)
        return array[i];
    }
    return null;
  }

   
 
  
  scheduler.templates.event_class = function (start, end, event) {
    return "event_" + (event.status || "");
  };

  function getBookingStatus(key) {
    var bookingStatus = findInArray(scheduler.serverList("bookingStatuses"), key);
    return !bookingStatus ? '' : bookingStatus.label;
  }

  function getPaidStatus(isPaid) {
    return isPaid ? "paid" : "";
  }

 
  
  scheduler.templates.tooltip_text = function (start, end, event) {
    var car = getcar(event.car) || {label: ""};

    var html = [];
    html.push("Booking: <b>" + event.text + "</b>");
    html.push("car: <b>" + car.label + "</b>");
    html.push("Check-in: <b>" + eventDateFormat(start) + "</b>");
    html.push("Check-out: <b>" + eventDateFormat(end) + "</b>");
    html.push(getBookingStatus(event.status) + ", " + getPaidStatus(event.is_paid));
    return html.join("<br>")
  };

});


scheduler.init('scheduler_here',new Date(),"timeline");
scheduler.parse(JSON.stringify({
	"data":[
		
			<?php include_once('../function/select_planning/contrats.php'); ?>
		
		],
	
	"collections":{
		"carTypes":[
			<?php include_once('../function/select_planning/Type_car.php'); ?>
			
		],
		 
		"cars":[
			<?php include_once('../function/select_planning/cars.php'); ?>
		
			
		]
	}
}),"json");

	</script>
</html>
