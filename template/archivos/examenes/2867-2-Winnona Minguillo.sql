SELECT *
  FROM PACIFICO.dbo.siniestros where siniestro_id = 12
 SELECT count(*)
  FROM PACIFICO.dbo.maestro_clientes where not region  = 'Cusco' and not region  = 'Lima' and not region = 'Trujillo'
  
 SELECT *
  FROM PACIFICO.dbo.maestro_clientes

   
   SELECT count(canal)
  FROM PACIFICO.dbo.siniestros inner join PACIFICO.dbo.ventas on PACIFICO.dbo.ventas.venta_id = PACIFICO.dbo.siniestros.venta_id where canal ='Telemarketing'
  --1060

  
   SELECT count(canal)
  FROM PACIFICO.dbo.siniestros inner join PACIFICO.dbo.ventas on PACIFICO.dbo.ventas.venta_id = PACIFICO.dbo.siniestros.venta_id where canal ='Ecommerce'
  --2167

     SELECT count(canal)
  FROM PACIFICO.dbo.siniestros inner join PACIFICO.dbo.ventas on PACIFICO.dbo.ventas.venta_id = PACIFICO.dbo.siniestros.venta_id where canal ='FuerzaDeVentas'
  --975


  SELECT count(canal)
  FROM PACIFICO.dbo.siniestros inner join PACIFICO.dbo.ventas on PACIFICO.dbo.ventas.venta_id = PACIFICO.dbo.siniestros.venta_id where canal ='Corredor'
  --998


  SELECT count(PACIFICO.dbo.siniestros.siniestro_id)
  FROM PACIFICO.dbo.ventas  inner join PACIFICO.DBO.siniestros ON pacifico.dbo.siniestros.venta_id = pacifico.dbo.ventas.venta_id where prima_usd < 65;