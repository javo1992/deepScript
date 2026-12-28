<?php 
return [
    
    'POST' => [ '/articulo' => ['endpoint' => 'ArticuloApi','action'   => 'addArticulo','auth'     => 'required',   ],
                '/aliStock/{id}' => ['endpoint' => 'ArticuloApi','action'   => 'aliStock','auth'     => 'required',   ],
                '/addfotoArt/{id}' => ['endpoint' => 'ArticuloApi','action'   => 'addfotoArt','auth'     => 'required',   ],
                '/articuloKit' => ['endpoint' => 'ArticuloApi','action'   => 'addarticuloKit','auth'     => 'required',   ],
    
    ],
    'GET' => [
        '/articulo/{id}/{servicio}/{categoria}/{articulo}/{referencia}' => 
                            ['endpoint' => 'ArticuloApi','action'   => 'lista_articulos','auth'     =>  'required', ],
        '/articuloKit/{idproducto}/{servicio}/{categoria}/{articulo}/{referencia}' => 
                            ['endpoint' => 'ArticuloApi','action'   => 'articuloKit','auth'     =>  'required', ],
    ],

    'PUT' => [
        '/articulo/{id}' => ['endpoint' => 'ArticuloApi','action'   => 'update','auth'     => 'required', ],
    ],

    'DELETE' => [
        '/deleteLineaKit/{id}' => [    'endpoint' => 'ArticuloApi',    'action'   => 'deleteLineaKit',    'auth'     => 'required',],
         '/deleteProducto/{id}' => [    'endpoint' => 'ArticuloApi',    'action'   => 'deleteProducto',    'auth'     => 'required',],
    ],
];

?>