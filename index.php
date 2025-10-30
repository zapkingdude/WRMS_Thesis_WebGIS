<?php 
session_start();
?>
<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
		<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
		
		<title>WRMS</title>
		<style type="text/css">
				@import url('./Resources/css/chk.css');
		</style>
	<script type="text/javascript" src="./Resources/Js/jquery-1.10.1.min.js"></script>
		<script type="text/javascript" src="./Resources/Js/modernizr.custom.71422.js"></script>
		<script type='text/javascript' src='./Resources/Js/menu_jquery.js'></script>
		<script type='text/javascript' src='./Resources/Js/Chart.js'></script>
		<script type="text/javascript"
			  src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAWIjwVe5IcNZhqQ8zKV7hP0OtbfNMWdbA&sensor=false">
		</script>
		<script type="text/javascript" src="https://www.google.com/jsapi"></script>
		<script type="text/javascript">

		function initialize(value) {
		  var vellore = new google.maps.LatLng(12.933056,79.133056);
		  var mapOptions = {
			zoom: 10,
			center: vellore,
			mapTypeId: google.maps.MapTypeId.TERRAIN,
			mapTypeControl: true,
			mapTypeControlOptions: {
			  style: google.maps.MapTypeControlStyle.DROPDOWN_MENU,
			  position: google.maps.ControlPosition.BOTTOM_CENTER
			},
			zoomControl: true,
			zoomControlOptions: {
			  style: google.maps.ZoomControlStyle.DEFAULT,
			   position: google.maps.ControlPosition.RIGHT_CENTER
			},
			scaleControl: true,
			scaleControlOptions: {
			   position: google.maps.ControlPosition.RIGHT_TOP
			},
			streetViewControl: false,
			panControl: true,
			panControlOptions: {
				position: google.maps.ControlPosition.TOP_RIGHT
			}

		  }
			var urlValue = value;
		  var map = new google.maps.Map(document.getElementById('map-canvas'), mapOptions);
		  
		 if (value == 1)
		  {
			 var ctaLayer = new google.maps.KmlLayer({
				//url: 'https://docs.google.com/file/d/0B2cIQdwJ7ncDMVBtMV9zR3BQSDA/edit?usp=drive_web'
				/*url: 'https://dl.dropboxusercontent.com/s/pnzpfryf49bsh7k/Vellore_SubdivisionsPopulation.kml?dl=1&token_hash=AAHvmsIy8yQ3CCAvWseXGKdBQhRD05vmEtZlVzvdHQ2aYA' */
				url: 'https://www.dropbox.com/s/by3gbsilm9acg9l/Vellore_PopulationData.kml?dl=1',preserveViewport: false
				
			  });
			ctaLayer.setMap(map);

			}
			else if(value == 2)
			{
				 var ctaLayer = new google.maps.KmlLayer({
					url: 'https://dl.dropboxusercontent.com/s/ah3k5poxtgbpoyz/PlacesName_kml.kml?dl=1&token_hash=AAHAWHuSYHUAjZUoRZdggPkQCStftTxlu3yq8R2hYbfwbA',preserveViewport: false 
				});
				ctaLayer.setMap(map);
			}
			else if(value == "2_1")
			{
				 var ctaLayer = new google.maps.KmlLayer({
					url: 'https://www.dropbox.com/s/sa1ezt8ouko3fb4/PopGrowth.kml?dl=1',preserveViewport: false 
				});
				ctaLayer.setMap(map);
			}
			else if(value == 3)
			{
				 var ctaLayer = new google.maps.KmlLayer({
					url: 'https://dl.dropboxusercontent.com/s/vlq7ky7p2j23et2/WaterSupply_Daily.kml?dl=1&token_hash=AAEBneFb9Vrk3VcXhGvss6h2yAifNl1voZDfYOgvaaiYWA',preserveViewport: false 
					 });
				ctaLayer.setMap(map);	
			}
			else if(value == 4)
			{		
				var ctaLayer = new google.maps.KmlLayer({
					url: 'https://dl.dropboxusercontent.com/s/mhisf3isdyderz7/Vellore_SubdivisionsWaterLevel_1.kml?dl=1&token_hash=AAHhK_ZNYoxKvvLX3EThrnUponAFJ5c2E-QnB2h4V0O24g',preserveViewport: false 
				 });
				ctaLayer.setMap(map);	
			}
			else if(value == "4_1")
			{		
				var ctaLayer = new google.maps.KmlLayer({
					url: 'https://www.dropbox.com/s/7jiuz603vu950lk/AvgGrnLevelPlaces.kml?dl=1',preserveViewport: false 
				 });
				ctaLayer.setMap(map);	
			}
			else if(value == 5)
			{		
				var ctaLayer = new google.maps.KmlLayer({
					url: /*https://dl.dropboxusercontent.com/s/9cqhayfkpsyjxed/Vellore_PopWaterSupply.kml?dl=1&token_hash=AAFqvT0Ln7dKJV90wcIoVUis-PYIMMZeQh413Mc7sPN14A&expiry=1399630432'*/'https://www.dropbox.com/s/z07onjw6wv3cug8/Vellore_PopPipedWtrCoverage.kml?dl=1',preserveViewport: false 
				 });
				ctaLayer.setMap(map);	
			}
			else if(value == 6)
			{		
				var ctaLayer = new google.maps.KmlLayer({
					url: 'https://dl.dropboxusercontent.com/s/51ojo7xs06he2ro/Vellore_PopWaterSupplyWithinPremises.kml?dl=1&token_hash=AAEKfw_l3s3AfbZZjpNJAZ6uelciX97zmxfLWQYDkNKUSQ&expiry=1399638297',preserveViewport: false 
				 });
				ctaLayer.setMap(map);	
			}
			else if(value == 7)
			{		
				var ctaLayer = new google.maps.KmlLayer({
					url: 'https://dl.dropboxusercontent.com/s/cklehwm92dt0td9/Vellore_PopWaterSupplyNearPremises.kml?dl=1&token_hash=AAEz7vNWKbXr50cmwVQqpjUSkrgUnkMs9x3FIOqtF8jsNw&expiry=1399637708',preserveViewport: false 
				 });
				ctaLayer.setMap(map);	
			}
			else if(value == 8)
			{		
				var ctaLayer = new google.maps.KmlLayer({
					url: 'https://dl.dropboxusercontent.com/s/z2yhclr26lu4ocz/Vellore_PopWaterSupplyAwayPremises.kml?dl=1&token_hash=AAHVi6lMWuLALQntSvIDWmhW0O651nP6lLGhXBQ86unSNg&expiry=1399638359',preserveViewport: false 
				 });
				ctaLayer.setMap(map);	
			}
			
		}

		google.maps.event.addDomListener(window, 'load', initialize);
		
		
    </script>
		<?php
	if(isset($_SESSION['username'])){
				echo ' <script type="text/javascript">
      google.load("visualization", "1", {packages: ["corechart"]});
    </script>
				<script type="text/javascript">
				var divTitle = document.getElementById("RepTitle"); 
function changeTitle(getName)
		{
			
			//document.getElementById("Reports").style.display = "block";
			alert(getName);
			divTitle = getName;
		}
		function drawVisualization(a) {
        // Create and populate the data table.
        var flag = a;
        var dataPopGrtRt = google.visualization.arrayToDataTable([
          ["Sub-District", "Growth Rate (%)"],
          ["Arakonam",  9.7],
          ["Arcot",  8.6],
          ["Vellore",  8.1],
          ["Wallajah",  17],
          ["Katpadi",  17.7],
          ["Gudiyatham",  12.3],
					["Thirupathur",  12.2]
        ]);
        
        var dataTotPop = google.visualization.arrayToDataTable([
          ["Sub-District", "TotPopulation (2011)", "TotPopulation (2001)"],
          ["Arakonam",  504026, 459643],
          ["Arcot",  250517, 230673],
          ["Vellore",  696110, 643645],
          ["Wallajah",  444758, 380396],
          ["Katpadi",  391100, 332363],
          ["Gudiyatham",  425353, 378674],
					["Ambur",  326211, 1],
					["Vaniyambadi",  336548, 551468],
					["Thirupathur",  561708, 500455]
        ]);
				
				var dataAvgGrnWtr = google.visualization.arrayToDataTable([
          ["Sub-Divisions", "Avg Ground Water Level (m bgl) - 2011"],
          ["Arakonam",  3.15],
          ["Arcot",  3.5],
          ["Vellore",  6.55],
          ["Wallajah",  5.43],
          ["Gudiyatham",  9],
					["Vaniyambadi",  5.43],
					["Thirupathur",  7.2]
        ]);
				
				var dataAvgGrnWtrPlaces = google.visualization.arrayToDataTable([
          ["Sub-Divisions", "Avg Ground Water Level (m bgl) - 2011", "Avg Ground Water Level (m bgl) - 2008"],
          ["Ambur",4.87,5.23],
["Arakonam",1.36,2.33],
["Kalavai",8.93,5.56],
["Peranambattu",9,18],
["Sholinghur",3.82,3.53],
["Vaniyambadi",2.58,2.94],
["Vellore",6.55,3.98],
["Alangayam",7.61,7.43],
["Ranippettai",1.61,1.57],
["Arcot",2.46,2.42],
["Kandhili",15.36,17.04],
["Katpadi",8.44,12.49],
["Anaicut",3.15,3.43],
["Thimiri",10.57,20.23],
["K.V.Kuppam",23.75,14.62],
["Lalpet",4.53,6.39],
["Kathiyawadi",3.58,2.14]

        ]);
				
				var dataPopWtrSplyAllSrc = google.visualization.arrayToDataTable([
          ["Sub-District", "Population with piped water supply", "Population with water supply within premises", "Population with water supply near premises", "Population with water supply away from premises"],
          ["Arakonam", 498225,  183204, 287006,28015],
          ["Arcot",250387 , 123367, 113262,13758],
          ["Vellore",693333 ,  297561, 339796, 55976],
          ["Wallajah", 446436,  254867, 172272, 19296],
          ["Katpadi", 389365 , 142288  , 220227, 26850],
          ["Gudiyatham", 424630 , 128239 , 260608, 35783],
					["Ambur", 326198 , 70692 , 223223, 32283],
					["Vaniyambadi",337752 , 78060 , 219730, 39961],
					["Thirupathur", 564423 , 90877 , 392751, 80795]
        ]);
      
        // Create and draw the visualization.
        if(a == "2_1"){
        new google.visualization.LineChart(document.getElementById("visualization")).
            draw(dataPopGrtRt,
                 {title:divTitle,
                  width:500, height:200,
                  hAxis: {title: "Sub-District"}}
                );
								}
								else if (a == 1){ 
								new google.visualization.ColumnChart(document.getElementById("visualization")).
            draw(dataTotPop,
                 {title:divTitle,
                  width:500, height:200,
                  hAxis: {title: "Sub-District"}}
                );
								}
								else if (a == 4){ 
								new google.visualization.ColumnChart(document.getElementById("visualization")).
            draw(dataAvgGrnWtr,
                 {title:divTitle,
                  width:500, height:200,
                  hAxis: {title: "Sub-District"}}
                );
								}
								else if (a == "4_1"){ 
								new google.visualization.LineChart(document.getElementById("visualization")).
            draw(dataAvgGrnWtrPlaces,
                 {title:divTitle,
                  width:500, height:200,
									legend:"bottom",
                  hAxis: {title: "Sub-District"}}
                );
								}
								else if ((a == 5)||(a == 6)||(a == 7)||(a == 8)){ 
								new google.visualization.ColumnChart(document.getElementById("visualization")).
            draw(dataPopWtrSplyAllSrc,
                 {title:divTitle,
                  width:500, height:400,
									legend:"bottom",
									isVertical:"true",
                  hAxis: {title: "Sub-District"}}
                );
								}
                  
      }
      

      google.setOnLoadCallback(drawVisualization);
		</script>';}?>

		<!--script type="text/javascript">
		   function initialize() {
				var mapOptions = {
				  center: new google.maps.LatLng(12.933056,79.133056),
				  zoom: 8
			};
			var map = new google.maps.Map(document.getElementById("map-canvas"),
				mapOptions);
		    }
		  google.maps.event.addDomListener(window, 'load', initialize);
		</script-->
	</head>
	<body>
		<div id="wrap">
			<div id="top">
				<h1>Water Resource Monitoring System.</h1>
				<div class="topLinks">
					<ul>
						<li><a href="#">About Us</a></li>
						<li></li>
						<li><a href="#">Contact Us</a></li>
						<li></li>
						<li class="afterLogin"><a href="#">Profile Settings</a></li>
						<li class="afterLogin"></li>
						<li><?php
	if(isset($_SESSION['username']))
	{
		echo "Hello " . $_SESSION['username']."!"; 
		echo '</li><li><a href="logout.php">Logout</a>';
	}
	else 
	{
		echo '<a href="login.php">Login</a>';
	}
?></li>
					</ul>
				</div>
				<div class="userDets">
					Welcome <span class="userName">XYZ!</span>
				</div>
			</div>
			<div id="slide-menu">
				<ul class="navigation">
					<li id="close"><a href="#"><img src="./Resources/images/navi.png" alt="Close"></a></li>
					<li>
						<div id='cssmenu'>
							<ul>
								 <!--li class='active'><a href='index.html'><span>Home</span></a></li-->
								 <li class='has-sub'><a href='#'><span>Census Population Data(2011)</span></a>
										<ul>
											 <li><a id="1" href="#" onclick="initialize(this.id); changeTitle(this.innerText); drawVisualization(this.id);"><span>Population Data - Taluk level (2001 and 2011)</span></a></li>
											 <li><a id="2" href="#" onclick="initialize(this.id)"><span>Population Data - Individual Areas(2011)</span></a></li>
											  <li class='last'><a id="2_1" href="#" onclick="initialize(this.id); changeTitle(this.innerText); drawVisualization(this.id);"><span>Population Growth Rate (%) - 2001 to 2011</span></a></li>
											 <!--li class='last'><a href='#'><span>Products</span></a></li-->
										</ul>
								 </li>
								 <?php
								if(isset($_SESSION['username']))
								{
									echo '
								 <li class="has-sub"><a href="#"><span>Water Level and other Water Data</span></a>
										<ul>
											 <li><a id="3" href="#" onclick="initialize(this.id);"><span>Daily Water Supply In Urban Areas</span></a></li>
											 <li><a id="4" href="#" onclick="initialize(this.id); changeTitle(this.innerText); drawVisualization(this.id);"><span>Avg. Ground Water Level - 2011 (m bgl)</span></a></li>
											 <li><a id="4_1" href="#" onclick="initialize(this.id); changeTitle(this.innerText); drawVisualization(this.id);"><span>Avg. Ground Water Level in CGWB monitored wells (m bgl)</span></a></li>
											 <li><a id="5" href="#" name="Population distribution based on piped water supply - taluk level" onclick="initialize(this.id); changeTitle(this.name); drawVisualization(this.id);"><span>Population With Water Supply Availability<br/>(All Sources)</span></a></li>
											 <li><a id="6" href="#" name="Population distribution based on piped water supply - taluk level" onclick="initialize(this.id); changeTitle(this.name); drawVisualization(this.id);"><span>Population With Water Supply Availability<br/>(Within Premises)</span></a></li>
											 <li><a id="7" href="#" name="Population distribution based on piped water supply - taluk level" onclick="initialize(this.id); changeTitle(this.name); drawVisualization(this.id);"><span>Population With Water Supply Availability<br/>(Near Premises)</span></a></li>
											 <li class="last"><a id="8" href="#" name="Population distribution based on piped water supply - taluk level" onclick="initialize(this.id); changeTitle(this.name); drawVisualization(this.id);"><span>Population With Water Supply Availability<br/>(Away Premises)</span></a></li>
										</ul>
								 </li>';
	}
	else 
	{
		echo '<br/><a href="login.php">Login for accessing the water resources data</a>';
	}
?>
							</ul>
						</div>

					</li>
				</ul>
			</div>
			<div id="middle">
				<div id="push"> <a href="#" class="btn btn-success btn-lg">Menu</a> 
				</div>
				<?php
	if(isset($_SESSION['username'])){
				echo '
					
					<div id="visualization"></div>
				';
				}?>
				<div id="map-canvas"></div>
				
			</div>
			
		</div>
		<div id="footer">
			Created and maintained by Department Of Remote Sensing, Birla Institute Of Technology.
            <br/><br/>
			Valid CSS!
			<p>
			<a href="http://jigsaw.w3.org/css-validator/check/referer">
				<img style="border:0;width:88px;height:31px"
					src="http://jigsaw.w3.org/css-validator/images/vcss-blue"
					alt="Valid CSS!" />
			</a>
			</p>
		</div>	
		<script>
				$(document).ready(function () {
				$('#push, #close').click(function () {
						var $navigacia = $('body, #slide-menu'),
								val = $navigacia.css('left') === '350px' ? '0px' : '350px';
						var $navigacia1 = $('#push'),
							val = val = $navigacia.css('left') === '350px' ? '0px' : '350px';
						
						$navigacia.animate({
								left: val
						}, 500)
		
				});
		
		});
		</script>
		<?php
	if(isset($_SESSION['username'])){
				echo '<script>

	   </script> ';}?>
	</body>
</html>