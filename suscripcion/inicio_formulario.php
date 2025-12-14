<?php

session_start();


if( isset( $_SESSION[ID]) or isset($_SESSION[TIPO_REGISTRO]) )
{

  require_once "../suscripcion/dao/dao_formularioLogin.php";
  //si existe sesion tipo RED_SOCIAL
   if($_SESSION[TIPO_REGISTRO] == "RED_SOCIAL")
   {
    $dao_formularioLogin = new dao_formularioLogin();
    $resultado = $dao_formularioLogin->datosUsuarioRedSocial($_SESSION);

   // var_dump($resultado);
  }

   

  
  include '../template/inicio.php';
 

}
else
{

 include '../template/login.php';

}



 ?>

