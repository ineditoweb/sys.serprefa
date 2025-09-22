$('#btnEmpty').click(function() {

	//var inlineRSer1 = $('input[name=inlineRSer1]:checked', '#formEmpty').val();

	var inlineRRed1 = formEmpty.inlineRRed1.selectedIndex;

	if(inlineRRed1==0){

			location.href ="http://appserver:8787/sys.serprefa/sys.serprefa/login.php";			
			//location.href ="http://appserver:8787/sys.serprefasur/sys.serprefa/login.php";			
	
	}

	if(inlineRRed1==1){

			location.href ="http://147.135.120.151:8787/sys.serprefa/sys.serprefa/login.php";			
			//location.href ="http://147.135.120.151:8787/sys.serprefasur/sys.serprefa/login.php";			

	}
	});