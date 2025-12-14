<?php
// Incluye la configuración de sesión mejorada
require_once __DIR__ . '/../config/session_config.php';

// Destruir cualquier sesión existente para evitar conflictos
if (session_status() === PHP_SESSION_ACTIVE) {
    session_unset();
    session_destroy();
}

// Iniciar una nueva sesión limpia
session_start();

// Incluye las dependencias de Google
require_once '../vendor/autoload.php';

// Configura el cliente de Google



// Facebook
$fb = new Facebook\Facebook([
    'app_id' => '532204452726117', // your app id
    'app_secret' => '960c2b3392f9eea518b696bbc2374220', // your app secret
    'default_graph_version' => 'v2.4',
    ]);
    
    $helper = $fb->getRedirectLoginHelper();
    $permissions = ['email']; // optional
    try {
    if (isset($_SESSION['facebook_access_token'])) {
    $accessToken = $_SESSION['facebook_access_token'];
    } else {
    $accessToken = $helper->getAccessToken();
    }
    } catch(Facebook\Exceptions\facebookResponseException $e) {
    // When Graph returns an error
    echo 'Graph returned an error: ' . $e->getMessage();
    exit;
    } catch(Facebook\Exceptions\FacebookSDKException $e) {
    // When validation fails or other local issues
    echo 'Facebook SDK returned an error: ' . $e->getMessage();
    exit;
    }


    if (isset($accessToken)) {
        if (isset($_SESSION['facebook_access_token'])) {
        $fb->setDefaultAccessToken($_SESSION['facebook_access_token']);
        } else {
        // getting short-lived access token
        $_SESSION['facebook_access_token'] = (string) $accessToken;
        // OAuth 2.0 client handler
        $oAuth2Client = $fb->getOAuth2Client();
        // Exchanges a short-lived access token for a long-lived one
        $longLivedAccessToken = $oAuth2Client->getLongLivedAccessToken($_SESSION['facebook_access_token']);
        $_SESSION['facebook_access_token'] = (string) $longLivedAccessToken;
        // setting default access token to be used in script
        $fb->setDefaultAccessToken($_SESSION['facebook_access_token']);
        }
        // redirect the user to the profile page if it has "code" GET variable
        if (isset($_GET['code'])) {
        header('Location: https://certificaciones.dmc.pe/suscripcion/inicio_formulario');
        }
        // getting basic info about user
        try {
        $profile_request = $fb->get('/me?fields=name,first_name,last_name,email');
        $profile = $profile_request->getGraphUser();
        
        $fbid = $profile->getProperty('id');           // To Get Facebook ID
        $fbfullname = $profile->getProperty('name');   // To Get Facebook full name
        $fbemail = $profile->getProperty('email');    //  To Get Facebook email
        $first_name = $profile->getProperty('first_name'); 
        $last_name = $profile->getProperty('last_name'); 
        $fbpic = "<img src='https://graph.facebook.com/$fbid/picture?redirect=true'>";
    

        $_SESSION[TIPO_REGISTRO]  = "RED_SOCIAL";
        $_SESSION[NOMBRE]   = $first_name;
        $_SESSION[APELLIDO]   = $last_name;
        $_SESSION[USUARIO]   = $fbemail;
        $_SESSION[CORREO] = $fbemail;
        $_SESSION[FORMULARIO] = 5; 

        } catch(Facebook\Exceptions\FacebookResponseException $e) {
        // When Graph returns an error
        echo 'Graph returned an error: ' . $e->getMessage();
        session_destroy();
        // redirecting user back to app login page
        header("Location: ./");
        exit;
        } catch(Facebook\Exceptions\FacebookSDKException $e) {
        // When validation fails or other local issues
        echo 'Facebook SDK returned an error: ' . $e->getMessage();
        exit;
        }
        }
?>

<!DOCTYPE html>

<html lang="es">

<head>

	<meta charset="UTF-8">

	<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">

	<title>Login | DMC Institute</title>

<!-- Css -->

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">





<!-- Css Datatable -->

<link rel="stylesheet" href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css">



<!-- Css FontAwesome -->

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">



<!-- Sweet Alert -->

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.min.js"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">

<link rel="icon"  href="../img/1 (5).png" >

 <!-- Pega el código del pixel de Facebook justo antes de la etiqueta de cierre </head> -->
 <script>
        !function(f,b,e,v,n,t,s)
        {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
        n.callMethod.apply(n,arguments):n.queue.push(arguments)};
        if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
        n.queue=[];t=b.createElement(e);t.async=!0;
        t.src=v;s=b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t,s)}(window, document,'script',
        'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '1064200720291743');
        fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=1064200720291743&ev=PageView&noscript=1"
    /></noscript>
    <!-- Fin del código del pixel de Facebook -->

<style media="screen">

@import url('https://fonts.googleapis.com/css?family=Raleway&display=swap');

* {

	box-sizing: border-box;

}

body {

	margin: 0;

	padding: 0;

	font-family: 'Raleway', sans-serif;

}

.box {
    display: flex;
    background-color: white;
    align-items: center;
    justify-content: center;
    background-color: #225694;
    min-height: 100vh; /* Altura mínima de la ventana */
    width: 100%; /* Asegura que ocupe todo el ancho */
    flex-wrap: wrap; /* Permite que el contenido se ajuste si es necesario */
    padding: 20px; /* Añade espacio interno para evitar que los elementos se peguen a los bordes */
    box-sizing: border-box; /* Asegura que padding y border estén incluidos en el tamaño */
}




.login-form {

  	min-width: 250px;

  	max-width: 400px;

	/* border-radius: 24px; */

	padding: 15px;

	/* background-color: white; */

	/* box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19); */

}

.login-form h1 {

	text-align: center;

	font-size: 2.5rem;

	margin-top: 35px;

}

.login-form input[type = "text"] {

	margin-top: 30px;

}

.login-form input[type = "password"] {

	margin-top: 10px;

}

input {

  outline: none;

 }

.links {

	margin-top: 10px;

	display: flex;

	flex-wrap: wrap;

	flex-direction: row;

}

.links > a:first-of-type {

	margin-right: 5px;

}

.links > a {

	background-color: #E0E0E0;

	border-radius: 24px;

	font-weight: 400;

	color: black;

	line-height: 12px;

	flex: 1;

	text-align: center;

	padding: 10px;

	text-decoration: none;

  font-family: 'Raleway';

	transition: 0.25s;

}

.links > a:hover {

	opacity: 0.6;

}

.login-form input[type = "submit"] {

	background-color:  #2E9CE3;

	/* background-image: linear-gradient(19deg, #21D4FD 0%, #B721FF 100%); */

	width: 100%;

	color: white;

  	border: none;

	margin-top: 35px;

  	cursor: pointer;

	padding: 10px;

  	font-family: 'Raleway', sans-seriff;

  	font-size: 1.3rem;

	font-weight: bold;

	border-radius: 54px;

	transition: 0.25s;

}

.login-form input[type = "submit"]:hover {

	/* opacity: 0.8; */

}

.login-form input[type = "text"]:focus, .login-form input[type = "password"]:focus {

 	border: 2px #21D4FD solid;

 }

.login-form input[type = "text"], .login-form input[type = "password"] {

	width: 100%;

	border: none;

	border-radius: 24px;

  	font-size: 1rem;

  	font-family: 'Raleway', sans-seriff;

	background-color: #2865A6;

	padding: 15px;



}



.login-form input[type="text"]::placeholder,

.login-form input[type="password"]::placeholder {

    color: white;

}



.login-form input[type="text"]:not(:placeholder-shown),

.login-form input[type="password"]:not(:placeholder-shown) {

    color: #E0F0FF;

}


.google-login-btn {
            display: inline-block;
            background-color: #DD4B39;
            color: white;
            padding: 10px 20px;
            text-align: center;
            text-decoration: none;
            border-radius: 5px;
            font-size: 16px;
            margin-top: 10px;
        }
        .google-login-btn .fa-google {
            margin-right: 8px;
        }
        .google-login-btn:hover {
            background-color:#E07050;
            color: white;
        }

        .facebook-login-btn {
            background-color: #3b5998;
          
            color: white;
            padding: 10px 15px;
            text-align: center;
            text-decoration: none;
            border-radius: 5px;
            font-size: 16px;
            margin: 20px;
       
        }
        .facebook-login-btn:hover {
            background-color: #2d4373;
        }
        .facebook-login-btn i {
            margin-right: 10px;
        }
      
</style>





</head>

<body >





		<div class="box" >

			

			<form class="login-form" id="login" autocomplete="off">

			<!-- <h4 style="text-align:center; color:white" >CERTIFICACIONES </h4>  -->

				<div style="text-align:center" ><img src="../../img/logo secundario dmc institute-02.png"  width="70%"></div>

				<p style="text-align:center; color:white" class="pt-4" >Ingrese sus datos de acceso.</p>



				<input type="text" name="usuario" placeholder="Correo" required>

				<input type="password" name="password" placeholder="Password" required>

				<input type="submit" value="Ingresar" ><br>

				

				 <br> 

    <!-- <p > <b style="text-align:center; color:white" >¿No tienes cuenta? Registrate</b> <a href="https://certificaciones.dmc.pe/suscripcion/registro-certificado.php"> Aquí </a> </p> -->


   <p> <a style="color:white" href="https://certificaciones.dmc.pe/suscripcion/reset">Recuperar contraseña</a> </p>

			</form>



		</div>







<!-- JS -->

<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>

<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>



<!-- JS Datatable -->



<script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>



<script src="https://cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js"></script>







<script>

$(document).on('submit','#login',function(e){



parametros = $(this).serialize();



//

$.ajax({



url:'../suscripcion/dao/dao_login.php',

type:'POST',

data:parametros,

 dataType:'JSON', 

 beforeSend:function()

{



swal({



title:'Cargando',

text:'Espere un momento',

imageUrl:"../img/loader2.gif",

showConfirmButton:true



});





}, 

success:function(data)

{



// console.log(data.text);





swal({



title:data.title,

text:data.text,

type:data.type,

timer:3000,

showConfirmButton:false

});





//refres login

if(data.type=='success')

{



setTimeout(function(){



window.location.href='../suscripcion/inicio_formulario'





},3000);





}











}









});





//



e.preventDefault();

});







</script>



</body>

</html>

