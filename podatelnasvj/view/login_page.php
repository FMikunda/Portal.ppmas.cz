<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,400i,500,700&amp;subset=latin-ext" rel="stylesheet">
    <style type="text/css">
    
      body{
          padding:0px;
          margin: 0px auto;
      }
      .header{
          background-image:url("images/header-line.gif");
          background-repeat:repeat-x;
          height:73px;
          padding:0px;
          margin:0px auto;
      }
      .container{
              max-width:1640px;
              margin: 0px auto;
              padding:0px;
              border:0px;
              position:relative;
              text-align:center;
              clear:both;
      }
      .container2{
              max-width:800px;
              margin: 0px auto;
              padding:10px;
              padding-bottom:0px;
              margin-top:30px;
              font-size:14px;
              position:relative;
              clear:both;
      }
      .container3{
              max-width:1200px;
              margin: 0px auto;
              padding:10px;
              padding-bottom:0px;
              margin-top:30px;
              font-size:16px;
              position:relative;
              text-align:left;
              clear:both;
      }
          
      .header-left{
          left:50px;
          position:absolute;
          
      }
      .header-middle{
          text-align:center;
          font-size:25px !important;
          font-weight:400 !important;
          line-height:35px !important;
          padding-top: 12px !important;

      }
      .header-right{
          position:absolute;
          text-align:right;
          right:0px;
          font-size:25px !important;
          font-weight:600 !important;
          padding:0px !important;
          padding-top:20px !important;
          padding-right:26px !important;
          line-height:35px !important;
          
      }
      .fg-violet2{
          color:#ED135D !important;
      }
      .bg-violet2{
          background-color:#ED135D !important;
      }
      .fg-grey{
          color:#172C49;
      }
      .roboto{
          font-family: 'Roboto' !important;
      }
      .outage {
          text-align:left;
          line-height:130%;
          font-size:110%;
      }
      .notice {
          text-align:center;
          line-height:130%;
          font-size:110%;
      }

      #loginform{
          width:400px;
          margin: 0px auto;
          margin-top:60px;
          text-align:left;
      }

      .input-text{
          float:right;
          background-color:#8995A3;
          padding:10px;
          width:370px;
          color:#fff;
          font-size:18px;
          border:0px;
          margin:10px;
      }
      .input-submit{
          width:200px;
          float:right;
           border: 0;
           background: none;
           box-shadow:none;
           border-radius: 4px;
           color:#fff;
           padding:15px;
           margin:15px 10px 0px 0px;
           font-size:20px;

      }
      h2{
          font-weight:400 !important;
          font-size:30px !important;
          line-height:40px;
          padding:0px;
          margin-bottom:10px;
          letter-spacing:2px;
      }
      .titles{
          display:flex;
      }
      .title{
          padding:10px;
          height:460px;
          -webkit-flex: 1;  /* Safari 6.1+ */
          -ms-flex: 1;  /* IE 10 */    
          flex: 1;
      }
      .title h2{
          text-align:center;
          letter-spacing:3px;
          font-size:20px !important;
          font-weight:400 !important;
          text-transform: uppercase;

      }
      .title IMG{
          width:100%;
          max-width:485px;
          height:auto;
      }
      .title P{
          font-size:18px;
          text-align:left;
          padding:0px 10px 0px 10px;
          line-height:25px;
          letter-spacing:1px;

      }
      .title A, .title A:hover, .title A:visited {
          text-decoration:none;
          color:inherit;
      }
      .footer{
          clear:both;
          font-size: 12px !important;
      }
      .errormessage{
          padding:5px;
          color:orange;
          font-weight:400 !important;
          font-size:18px;
      }
      .bd-orange{
          border:1px solid orange !important;
      }
      ::-webkit-input-placeholder { /* WebKit, Blink, Edge */
          color:    #FFF;
      }
      :-moz-placeholder { /* Mozilla Firefox 4 to 18 */
         color:    #FFF;
         opacity:  1;
      }
      ::-moz-placeholder { /* Mozilla Firefox 19+ */
         color:    #FFF;
         opacity:  1;
      }
      :-ms-input-placeholder { /* Internet Explorer 10-11 */
         color:    #FFF;
      }

      @media all AND (max-width:768px){
          .titles{
              display:block;
          }
          .header{
              height:inherit;
              position:relative;
              text-align:center;
          }
          .header-left{
              display:block;
              position:relative;
              text-align:inherit;
              padding:0px !important;
              margin: 0px !important;
              left:inherit;
          }
          .header-middle{
              display:block;
              position:relative;
              text-align:inherit;
              
          }
          .header-right{
              display:block;
              position:relative;
              text-align:inherit;
          }
      }

  
      @media all AND (max-width:380px){
          h2{
              font-weight:400 !important;
              font-size:25px !important;
              line-height:35px;
              padding:0px;
              margin-bottom:5px;
              letter-spacing:2px;
          }

          #loginform{
              width:100% !important;
              max-width:400px;
              padding:5px;
              display:block;
              margin-top:5px;
          }
          .input-text{
              width:90%
          }
          .input-submit{
              width:50%;
          }
          .header-middle{
              font-size:15px !important;
              line-height:auto;
              padding:0px !important;
              margin: 0px !important;
          }
          .header-middle IMG{
              height:30px;
          }
          .header-right{
              padding:0px !important;
              margin: 0px !important;
              line-height:inherit !important;
          }
          .title{
              display:none;
          }
          .adds{
              display:none;	
          }
      }

    </style>
</head>

<body class="test">

	

	<div class="container">
	


			<form action="oauth.php" method="get" class="" id="loginform">
                <input type="hidden" name="action" value="login"/>
				<h2 class="fg-violet2 roboto">Vítejte !</h2>

                <?php
                    if(IsSet($_GET["error"])){
                        if ($_GET["error"]=="notdefined"){
                            echo "<h3 class='fg-violet2 roboto'>Chyba : Uživatel nemá přístup do Podatelny SVJ</h3>";
                        }
                    }
                ?>
                


                <button class="input-submit bg-violet2 roboto">přihlásit se</button>
			</form>

            
		
	</div>


	

			






  



</body>