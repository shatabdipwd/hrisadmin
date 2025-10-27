// Global Variables
//var ; 
  var cookieName = 'navCookie';
  var divNames = new Array("left_obj_01","left_obj_02","left_obj_03","left_obj_04","left_obj_05","left_obj_06","left_obj_07","left_obj_08");

/*-.....................................................................................-*/
// function for show and hide a box. normally the appear fade mode is using here. but it can be change by changing just the mode 
function hide_show_obj(div_to_hide, change_img) { 
  $(change_img).src =  ( $(div_to_hide).visible() ) ?  './images/maximize.gif' : './images/minimize.gif';
  new Effect.toggle(div_to_hide, 'appear');
  }
  
  
  
  

function hide_show_obj_left(div_to_hide, change_img) { 
  $(change_img).src =  ( $(div_to_hide).visible() ) ?  './images/maximize.gif' : './images/minimize.gif';
  new Effect.toggle(div_to_hide, 'appear');
  
  for(i = 0; i < divNames.length; i++) {
	  if( div_to_hide != divNames[i] ){
		  $(divNames[i]).style.display = 'none';
		  $('left_obj_img' + divNames[i].substr(9)).src = './images/maximize.gif' ;
	  }
  }
}


/*-.....................................................................................-*/
function show_hide_left(change_img) { 
   if ( $('leftcolumn').visible() ) { 
	   $(change_img).src = './images/show.gif';
	   Element.setStyle($('content'),{background:'url()'});
       $('leftcolumn').style.display = 'none';
       Element.setStyle($('leftcolumn'),{width: '0px'});
	   Element.setStyle($('contentpanel'),{marginLeft: '30px'});
   }
   else { 
	   Element.setStyle($('content'),{background:'url(./images/lef-nav-bg.gif) repeat-y'})
	   Element.setStyle($('content'),{overflow:'hidden'})
	   Element.setStyle($('content'),{position:'relative'})
	   Element.setStyle($('content'),{backgroundColor:'#30353B'})
	   $(change_img).src = './images/hide.gif';
       $('leftcolumn').style.display = 'block';
       Element.setStyle($('contentpanel'),{marginLeft: '265px'});
       Element.setStyle($('leftcolumn'),{width: '235px'});
   }
}


/*-.....................................................................................-*/
// change middle contents when click on the left navigation
function load_page(pagetoload) { 
  document.body.style.cursor = "wait";
  loadreq = (window.XMLHttpRequest ? new XMLHttpRequest(): ((window.ActiveXObject) ? new ActiveXObject("Microsoft.XMLHTTP") : null) );
  if (loadreq) { 
     loadreq.onreadystatechange = state_loadreq;
     loadreq.open("POST",'load-page.php',true);
     loadreq.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
     loadreq.send('pagetoload='+pagetoload);
  }
}
function state_loadreq() {
  if ( loadreq.readyState == 4 ) {
     if (loadreq.status == 200) {
	  document.getElementById('contentpanel').innerHTML = loadreq.responseText;
	 }
     document.body.style.cursor = "default";
  }
}
/*-........................................................................................-*/
// change the mode like dashboard, todo list and msgboard
function switch_mode(which) { 
  var divlist = new Array('dashboard','msgboard','todolist');
  for (var i = 0; i < divlist.length; i++) { 
	  if ( which == divlist[i] ) { 
	     $(which+'img1').src = './images/top-nav-bullet.png';
	     $(which+'img2').src = './images/top-nav-tail.png';
		 $(which).className = 'top-nav-txt';
	  }
	  else { 
	     $(divlist[i]+'img1').src = './images/top-nav-bullet2.png';
	     $(divlist[i]+'img2').src = './images/top-nav-tail2.png';
	     $(divlist[i]).className = 'top-nav-txt2';
	  }
  }
}

/*-......................................................................................... -*/
// adding a category form the add portfolio part into database
function isEmpty(frm,cat) { 
  
 var category = eval("document."+frm+"('"+cat+"').value");
 var setval=true

 if ( ( category == '') || (category == null) )  {
   alert('This Field Should Not Be Empty.');	 
   setval=false 
 }
 if(setval) return true
}


/*-......................................................................................... -*/
// editing a color scheme
// just show the edit pane with the value
function show_edit_color(colorid) { 
  $('editpane').style.display = 'block';
  $('addcolor').style.display = 'none';
}

function confirm_delete()
{
	var val;
	val = confirm("Do you want to delete?");
	return val;
}

 //
  // Here nevigation js code are added
  

  // expand all divs
  function expandAll(ob)
  {
  	for(i = 0; i < ob.length; i++) {

  		$(ob[i]).style.display = "block" ;
  	}
  }

  // collapse all divs
  function collapseAll(ob) {
  	for(i = 0; i < ob.length; i++) {

  		$(ob[i]).style.display = "none" ;
  	}
  }
  
  // open/close the section div
  function openClose(ob, timg)  {
	collapseAll(divNames);
	if (ob.style.display != "none") {
		ob.style.display= "none";
		timg.src = "./images/plus.gif";
	} 
	else {
		ob.style.display= "block";
		timg.src = "./images/minus.gif";
	}
  }

  // store the values of section div's display property on cookie
  function setCookie(Cookie, value, expiredays)  {
  	var ExpireDate = new Date ();
  	ExpireDate.setTime(ExpireDate.getTime() + (expiredays * 24 * 3600 * 1000));
  	document.cookie = Cookie + "=" + escape(value) +
  	((expiredays == null) ? "" : "; expires=" + ExpireDate.toGMTString());
  }

  // retrieve the values of section div's display property from cookie
  function getCookie(Cookie)  {
  	if (document.cookie.length > 0)	{
  		begin = document.cookie.indexOf(Cookie+"=");
  		if (begin != -1) {
  			begin += Cookie.length+1;
  			end = document.cookie.indexOf(";", begin);
  			if (end == -1) end = document.cookie.length;
  			return unescape(document.cookie.substring(begin, end)); 
  		}
  	}
  	return null;
  }

  // set the section div's display property according to the cookie
  function LoadMenu() {
  	cookieMenu = getCookie(cookieName);//alert("--   "+cookieMenu);
  	if(cookieMenu != null)	{
  		for(i = 0; i < divNames.length; i++)  {
  			if(cookieMenu.indexOf(divNames[i]) != -1) {
  				new Effect.toggle(divNames[i], 'appear');
				//$(divNames[i]).style.display = 'block';
  				$('left_obj_img' + divNames[i].substr(9)).src = './images/minimize.gif';
  			}
  			else  {
  				$(divNames[i]).style.display = 'none';
  				$('left_obj_img' + divNames[i].substr(9)).src = './images/maximize.gif' ;
  			}
  		}
  	}
	else  {
  		for(i = 0; i < divNames.length; i++)  {
			$(divNames[i]).style.display = 'none';
			$('left_obj_img' + divNames[i].substr(9)).src = './images/maximize.gif' ;
  		}
  	}
  }

  // save the values of section div's display property on cookie before unload
  function SaveMenu()  {
  	var cookiestring = '';
  	for(i = 0; i < divNames.length; i++) {
  		var block = $(divNames[i]);
  		if(block.style.display != 'none') {
  			cookiestring += divNames[i] + '|';
  		}
  	}
  	setCookie(cookieName,cookiestring,1);
  }







function add_image_show()
{
	document.getElementById('div_thumb').style.visibility = 'visible';
	document.getElementById('div_thumb').style.display = 'block';
	document.getElementById('img_thumb').src = document.getElementById('photo_file').value	
}

function add_image_show1()
{
	document.getElementById('div_thumb').style.visibility = 'visible';
	document.getElementById('div_thumb').style.display = 'block';
	document.getElementById('img_thumb').src = document.getElementById('product_file').value	
}

function add_image_show2()
{
  document.getElementById('div_thumb').style.visibility = 'visible';
  document.getElementById('div_thumb').style.display = 'block';
  document.getElementById('img_thumb').src = document.getElementById('freeproduct_file').value	
}
function show_popup(str)
{
  var arg = 'resizable=no, toolbar=no,location=no,directories=no,addressbar=no,scrollbars=yes,status=no,menubar=no,width=600,height=600,top=20,left=250';
  window.open(str, "_blank", arg);
}









/*---functions for songpapers---*/

function showContent(id){
  var parms = 'page_id='+id;
  var add_temp = new Ajax.Request('show-content.php', {method: 'post', parameters: parms,onComplete: showAllContent});

  }
  
function showAllContent(re_id){
	alert(re_id.responseText);
	if(re_id.responseText) {
	    $('HTML').value=re_id.responseText;	
	}
}

function viewimg(){
	$('vimg').update('<img  src="file:///D|/Apache2/htdocs/songpapers/big-images/8_houseone.jpg"/>');
	$('vimg').innerHTML;
	
 }


function showProduct(id){
	$('tbl-product').innerHTML='';
	if ($('for_edit')){
		$('for_edit').hide();
	}
    var parms = 'pro_id='+id;
	var add_temp = new Ajax.Request('show-product.php', {method: 'post', parameters: parms,onComplete: showAllPro});
}


function showAllPro(re_id){
	if(re_id.responseText) {	
	    var p=re_id.responseText.split('###');
		var inner='<div class="item-box"><div class="tb-wrap" style="background-color:#333333"><div class="tb-left"><b>Product Name</b></div><div class="tb-mid"><b>Edit</b></div><div class="tb-right"><b>Delete</b></div></div>';
		for(var i=0;i<p.length;i++){
			var q= p[i].split("##!");
			inner=inner+'<div class="tb-wrap"><div class="tb-left">'+q[1]+'</div><div class="tb-mid"><a href="product-edit.php?edit=y&amp;tmp_id='+q[0]+'"><img src="./images/edit.gif" alt="Edit"  /></a></div><div class="tb-right"><a href="product-edit.php?delete=y&amp;tmp_id='+q[0]+'" onclick="return delalert()"><img src="./images/delete.gif" alt="Delete"  /></a></div></div>';
		}
		inner=inner+'</div></div>';
		$('tbl-product').innerHTML=inner;
	}
	
	else{
	    $('tbl-product').innerHTML='<span style="margin-left:155px;"><b>NO PRODUCT IS AVAILABLE FOR THIS CATEGORY</b></span>';	
	}
}






function showSearch(){
    $('search_cap').innerHTML='';
	$('search_box').innerHTML='';
	$('view_button').innerHTML='';
	
	
	
	if($('search').value=='order_id'){
	    $('search_cap').innerHTML='Order Number :';
		$('search_box').innerHTML='<input type="text" name="search_val" style="width:195px;"/>';
		$('view_button').innerHTML='<input type="hidden" name="view" value="number"><input class="img_input" type="image" src="images/view.jpg" alt="View" border="0"  />'
	}
	else if($('search').value=='date'){
	    $('search_cap').innerHTML='Date Between :';
		$('search_box').innerHTML='<input type="text" name="search_val_1" id="search_val_1" style="width:195px;"/><img id="cal" src="./images/icon.gif" style="cursor: pointer; border: 0px;" title="Date selector" ><span style="margin: 0 15px 0 15px;">To</span><input type="text" name="search_val_2" id="search_val_2" style="width:195px;"/><img id="cal2" src="./images/icon.gif" style="cursor: pointer; border: 0px;" title="Date selector">';
		$('view_button').innerHTML='<input type="hidden" name="view" value="date"><input class="img_input" type="image" src="images/view.jpg" alt="View" border="0"  />'
	    calsetup(); 
		calsetup2();
	}
	else if($('search').value=='order_status'){
	    $('search_cap').innerHTML='Order Status :';
		$('search_box').innerHTML='<select name="search_val" style="width:200px; height:25px; border:none"><option value="on process">on process</option><option value="order received">order received</option><option value="pending authorization">pending authorization</option><option value="order in production" >order in production</option><option value="order shipped" >order shipped</option><option value="order canceled">order canceled</option></select>';
		$('view_button').innerHTML='<input type="hidden" name="view" value="order"><input class="img_input" type="image" src="images/view.jpg" alt="View" border="0"  />'

	}
	else if($('search').value=='pay_status'){
	    $('search_cap').innerHTML='Payment_status :';
		$('search_box').innerHTML='<select name="search_val" style="width:200px; height:25px; border:none"/><option value="Pending">Pending</option><option value="Received">Received</option></select>';
		$('view_button').innerHTML='<input type="hidden" name="view" value="pay"><input class="img_input" type="image" src="images/view.jpg" alt="View" border="0"  />'
	}
	else if($('search').value=='none'){
		$('view_button').innerHTML='';
	}
	
}

function showStates(id,country){
    if(country=='United States'){
	    var parms = 'show_id='+id;
	    var add_temp = new Ajax.Request('state.php', {method: 'post', parameters: parms,onComplete: showStateRes});
	}
	else{
        $('reg_sp').innerHTML='<input name="state" type="text"/>';
	}
}


function showStateRes(re_id){
	if(re_id.responseText) {
	    var p=re_id.responseText.split("##!");
		
		if(p[0]==3){
		    $('reg_sp').innerHTML='<select name="state" id="state" style="width:303px; height:25px; border:none"><option value="">---Select a state---</option></select>';
			$('state').options.length=p.length;
			$('state').options[0].value= p[0];
			$('state').options[0].text='---Select a state---';
			for(var i=1;i<p.length;i++){
			    $('state').options[i].value= p[i];
			    $('state').options[i].text= p[i];
		    }
		}
		
	
	}
}

function checkNumberAll(id){
	var all_id=id.split('##');
	for(var i=0; i < all_id.length; i++){
		
	    var val = $(all_id[i]).value;     
	
	    if (isNaN(val)) {
            alert('Must be a number!!!');
			$(all_id[i]).value='';
	        return false;
        }
	
	}
	
	return true;
}



























