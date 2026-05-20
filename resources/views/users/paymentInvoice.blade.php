
<html>
	<head>
	<style type="text/css">
/*	.apv {  
		font-family:Cambria, "Hoefler Text", "Liberation Serif", Times, "Times New Roman", serif;
  		position: absolute;
  		text-align: center;
  		width: 120px;
  		height: 100px;	
  		top: 18px;
  		left: 30px;
  		-ms-transform: rotate(-90deg); 
    	-webkit-transform: rotate(-90deg); 
    	transform: rotate(-90deg);
	}*/
	.com_name{
		font-family:Cambria, "Hoefler Text", "Liberation Serif", Times, "Times New Roman", serif;
  		position: absolute;
  		text-align: center;
		alignment-baseline: center;
  		left: 180px;
  		top: 20px;
/*  		right: 200px;*/
		/* border: 2px solid #ff0000; */
	}
	.cname_text{
	font-family:Cambria, "Hoefler Text", "Liberation Serif", Times, "Times New Roman", serif;
    font-size: 2.0em;
  }
h1 {
	font-family:Cambria, "Hoefler Text", "Liberation Serif", Times, "Times New Roman", serif;
    margin-top: 0;
	margin-bottom: -20;
}
#narrow {
  float: right;
  width: 285px;
	text-align: right;
  margin-right: 0px;
/*  padding-right: 10px;*/
/*  background: lightblue; */ 
}
		.f1{
			font-family:Cambria, "Hoefler Text", "Liberation Serif", Times, "Times New Roman", serif;
			font-size: 19px;
		}	
		.f2{
			font-size: 15px;
		}	
		.f3{
			font-size: 16.5px;
		}	
		.f4{
			font-size: 12px;
		}
#wide {
  float: left;
  width: 385px;
  margin-left: 0px;
/*  background: lightgreen;*/
}	
.watermark
  {
	  width:690px;
	  height:100%;
	  background:url(https://erp.dfnbd.net/upload/48407085.png);
	  background-repeat:no-repeat;
	  background-position:center;
	  z-index: -1;
	  position: absolute;
	  opacity: 0.2;
	  
  }

.transparentbox
  {
	  width:690px;
	  height:1085px;
	  margin-top:40px;
	  margin-left: 50px;
	  background: transparent;
/*	  border:1px solid;
	  border-color:#CD853F;*/
/*	  opacity:0.6;
	  filter:alpha(opacity=60);*/
  }
	</style>
	</head>
		<body>
						
			<div class="transparentbox">
				<div class="watermark"></div>
			<div id="wide">
				<img style="width: 60px; height: 60px;" src="https://erp.dfnbd.net/upload/48407085.png">
				<h1 class="cname_text"><b>Dhaka Fiber Net Ltd.(Head Office)</b></h1>
			</div>
			<div id="narrow"><font class="f2">House #89/2, West Panthapath, Haque Chamber, Suit # 10-A,B,C, Dhaka-1215.</font><!--<br><font class="f2">89/2, West Panthapath, Dhaka-1215.</font>--><br><font class="f3">Contact: +88-01866975621,01866975622</font><br><font class="f4">E-mail : support@dfnbd.net, Web: www.dfnbd.net</font></div>
<br><br>
    <div style="clear:both; margin-top: 100px;">
	<table width="100%" cellspacing="2" cellpadding="0" border="1">	
	<td style="text-align: center; font-size: 16px; font-weight: bold;">Internet Bill : Month of  {{ Carbon\Carbon::parse($paid)->format('M Y ') }} {{ $sys_date }}</td>
	</table>
    	<table border="1" width="100%" cellpadding="0" cellspacing="2" style="font-size:12px;">
        	<tr>
            	<td align="center" width="45%"><h4 style=" color:#0000A0; padding:0; margin:0;">CUSTOMER DETAILS</h4></td>
            	<td align="center" width="30%"><h4 style=" color:#0000A0; padding:0; margin:0;">Technical Info</h4></td>
                <td align="center" width="25%"><h4 style=" color:#0000A0; padding:0; margin:0;">Monthly Bill</h4></td>
            </tr>
            <tr>
            	<td style="padding-left: 10px;" height="500" valign="top"><b>Name : MD RAISUL ISLAM</b><br><b>Address:</b> 
															House: 71,
																				Road: CRECENT ROOD,
																				APT/Flat: 6 TH FLOOR,
																				Crecent rood,
																				P.O.: N/A,
						</br><b>Package</b> : <br />
        	<br><b>Client Account No.</b> : DhaH89141 <br><b> Invoice No </b>: dfn-112688403/25 <br />
		<b>Isssue Date</b> : 09-01-2025<br />
		<b>Due Date</b> : 16-01-2025</td>
            	<td style="padding-left: 5px;" height="80" valign="top">
                <table border="0">
                						<tr><td style="font-size: 12px;"><b>IP Address: </b></td><td style="font-size: 12px; text-align: right;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;10.10.4.104</td></tr>
                		<tr><td style="font-size: 12px;"><b>Physical Address: </b></td><td style="font-size: 12px; text-align: right;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;D8:44:89:C6:6F:69</td></tr>
                		<!--<tr><td style="font-size: 12px;"><b>Default-gateway: </b></td><td style="font-size: 12px; text-align: right;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td></tr>
                		<tr><td style="font-size: 12px;"><b>Dns Server1: </b></td><td style="font-size: 12px; text-align: right;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td></tr>
                		<tr><td style="font-size: 12px;"><b>Dns Server2: </b></td><td style="font-size: 12px; text-align: right;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td></tr>-->
					                </table>
                </td>
                <td align="center" valign="top">1/-</td>
            </tr>
			            <tr>
            	<td align="right" colspan="2" >Arear = &nbsp;</td>
                <td align="center">
					0/-</td>
            </tr>
			            <tr>
            	<td align="right" colspan="2"><b>Total Amount = &nbsp;</b></td>
                <td align="center"><div id="total_amount"><b>1/-</b></div></td>
            </tr>
			            <tr>
            	<td colspan="3" style="padding-left: 10px;" >In Words : <span id="inwords"></span><input type="hidden" name="total" id="total" value="">One Taka Only.</td>
            </tr>
            <script>
				dipositNumber(,);
			</script>
        </table>
    </div>
    <div style="clear:both; width:100%; height:0px"></div>
    <div style="  margin-top: 30px; float:left;" style="font-size:12px;">
    	<p style="padding:0; margin:0;">
        	<span style="font-size:12px;">* প্রতিস্থাপন চার্য অফেরৎ যোগ্য।</span><br />
            <span style="font-size:12px;">* প্রতি মাসের ০৭ তারিখের মধ্যে ঐ মাসের বিল পরিশোধ করতে হবে।</span><br />
            <span style="font-size:12px;">* সেবাটি বন্ধ করতে হলে অবশ্যই ১(এক) মাস পূর্বে জানাতে হবে।</span>
        </p>
    </div>
    <div style=" margin-top: 65px; float:right; font-size:12px; color:#F90004; "> 
    This is Computer Generated Bill, No Signature is Required 
    </div>
    <div style="clear:both; padding-top:75px; font-size:14px;">Help Line Number: 02-58151464, 01866975621-22<!--02-9133084-5, 01911-710303, 01611-707210, 01196094451, 01196094458, 01911-185627--></div>
</div>
	</div>
			</body>
</html>
{{-- <script>
window.print();
</script> --}}