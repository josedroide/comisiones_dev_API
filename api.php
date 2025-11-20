<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

// Función para generar los datos
function generarRespuesta() {
    return [
        "Error" => 0,
        "ListaDocumentos" => [
            [
                "Key" => "10",
                "Value" => [
                    "Detalle" => [
                        "Cantidad" => 1,
                        "CodigoComercial" => "01",
                        "CodigoDescuento" => "07",
                        "CodigoProducto" => "1101",
                        "DescDetalle" => "Cobro dispositivo BN servicios (primera vez)",
                        "Estado" => 0,
                        "MontoDescuento" => 0.00000,
                        "NaturalezaDescuento" => "Descuento Comercial",
                        "NumeroComprobante" => "00100179",
                        "ObservacionBN" => "",
                        "Oficina" => 1,
                        "PrecioUnitario" => 5850.00000,
                        "Secuencia" => 100179,
                        "Sistema" => 21,
                        "TipoProducto" => "01",
                        "UnidadComercial" => "1101",
                        "UnidadMedida" => "Os"
                    ],
                    "Encabezado" => [
                        "Actividad" => 651903,
                        "Clave" => "",
                        "ClaveRelacionada" => "",
                        "CodigoActividadReceptor" => "",
                        "Condicion" => "01",
                        "Correo" => "ERICKJIMBRE@HOTMAIL.COM",
                        "Estado" => 0,
                        "FecComprobante" => "/Date(1760335200000-0600)/",
                        "IdEncabezado" => 10,
                        "IdTransaccionReferencia" => "1277",
                        "Identificacion" => "000115560179",
                        "IdentificacionExtranjero" => "",
                        "MedioPago" => "01",
                        "Moneda" => 1,
                        "Nombre" => "ERICK ANDRES JIMENEZ BRENES",
                        "Observacion" => "Cobro de comision por transaccion: DFDFGDFGSDFGDFGDSFG",
                        "ObservacionBN" => "",
                        "Oficina" => 1,
                        "Plazo" => "0",
                        "Secuencia" => 100179,
                        "Sistema" => 21,
                        "Telefono" => [
                            "CodigoPais" => 506,
                            "NumTelefono" => 22122000
                        ],
                        "Tipo" => 1,
                        "TipoCambio" => 1.00000,
                        "TipoIdentificacion" => 1,
                        "Ubicacion" => [
                            "Barrio" => "",
                            "Canton" => "01",
                            "Distrito" => "011",
                            "OtrasSenas" => "COLONIA KENNEDY, RESIDENCIAL MONTECARLO DE LA ENTRADA PRINCIPAL 550 METROS NORTE, CASA 61A",
                            "OtrasSenasExtranjero" => "",
                            "Provincia" => "1"
                        ]
                    ],
                    "Exoneracion" => null,
                    "Impuesto" => [
                        "Codigo" => "01",
                        "CodigoTarifa" => "08",
                        "Estado" => 0,
                        "MontoImpuesto" => 760.50000,
                        "NumeroComprobante" => "00100179",
                        "ObservacionBN" => "",
                        "Oficina" => 1,
                        "Porcentaje" => 13.00000,
                        "Secuencia" => 100179,
                        "Sistema" => 21
                    ]
                ]
            ],
            [
                "Key" => "22",
                "Value" => [
                    "Detalle" => [
                        "Cantidad" => 1,
                        "CodigoComercial" => "01",
                        "CodigoDescuento" => "07",
                        "CodigoProducto" => "6",
                        "DescDetalle" => "Cobro por venta dispoti",
                        "Estado" => 0,
                        "MontoDescuento" => 0.00000,
                        "NaturalezaDescuento" => "Descuento Comercial",
                        "NumeroComprobante" => "98980308",
                        "ObservacionBN" => "",
                        "Oficina" => 1,
                        "PrecioUnitario" => 3390.00000,
                        "Secuencia" => 98980308,
                        "Sistema" => 21,
                        "TipoProducto" => "01",
                        "UnidadComercial" => "6",
                        "UnidadMedida" => "Os"
                    ],
                    "Encabezado" => [
                        "Actividad" => 651903,
                        "Clave" => "",
                        "ClaveRelacionada" => "",
                        "CodigoActividadReceptor" => "",
                        "Condicion" => "01",
                        "Correo" => "davidtestnv@yopmail.com",
                        "Estado" => 0,
                        "FecComprobante" => "/Date(1750974562000-0600)/",
                        "IdEncabezado" => 22,
                        "IdTransaccionReferencia" => "1291",
                        "Identificacion" => "2-300-042155",
                        "IdentificacionExtranjero" => "",
                        "MedioPago" => "01",
                        "Moneda" => 1,
                        "Nombre" => "CORTE SUPREMA DE JUSTICIA PODER JUDICIAL",
                        "Observacion" => "Prueba detalle asdasdsa",
                        "ObservacionBN" => "",
                        "Oficina" => 1,
                        "Plazo" => "0",
                        "Secuencia" => 98980308,
                        "Sistema" => 21,
                        "Telefono" => [
                            "CodigoPais" => 506,
                            "NumTelefono" => 12345678
                        ],
                        "Tipo" => 1,
                        "TipoCambio" => 1.00000,
                        "TipoIdentificacion" => 2,
                        "Ubicacion" => [
                            "Barrio" => "TESTS BARRIO 2",
                            "Canton" => "05",
                            "Distrito" => "111",
                            "OtrasSenas" => "200 m arriba 200 a un lado y 300 al fondo a la derecha",
                            "OtrasSenasExtranjero" => "",
                            "Provincia" => "1"
                        ]
                    ],
                    "Exoneracion" => [
                        "Articulo" => 43,
                        "CodigoTarifaEx" => 6,
                        "Estado" => 0,
                        "FechaEmision" => "/Date(1759816800000-0600)/",
                        "Inciso" => 43,
                        "Institucion" => "11",
                        "MontoEx" => 136,
                        "NombreInstitucion" => "Junta de Protección Social (JPS)",
                        "NombreInstitucionOtros" => "",
                        "NumeroComprobante" => "98980308",
                        "NumeroDocumento" => "443",
                        "ObservacionBN" => "",
                        "Oficina" => 1,
                        "PorcentajeEx" => 4.00000,
                        "Secuencia" => 98980308,
                        "Sistema" => 21,
                        "TipoDocumentoEx" => 2,
                        "TipoDocumentoOtro" => ""
                    ],
                    "Impuesto" => [
                        "Codigo" => "01",
                        "CodigoTarifa" => "08",
                        "Estado" => 0,
                        "MontoImpuesto" => 440.70000,
                        "NumeroComprobante" => "98980308",
                        "ObservacionBN" => "",
                        "Oficina" => 1,
                        "Porcentaje" => 13.00000,
                        "Secuencia" => 98980308,
                        "Sistema" => 21
                    ]
                ]
            ],
            [
                "Key" => "23",
                "Value" => [
                    "Detalle" => [
                        "Cantidad" => 1,
                        "CodigoComercial" => "01",
                        "CodigoDescuento" => "07",
                        "CodigoProducto" => "6",
                        "DescDetalle" => "Cobro por venta dispoti",
                        "Estado" => 0,
                        "MontoDescuento" => 0.00000,
                        "NaturalezaDescuento" => "Descuento Comercial",
                        "NumeroComprobante" => "98980309",
                        "ObservacionBN" => "",
                        "Oficina" => 1,
                        "PrecioUnitario" => 7800.00000,
                        "Secuencia" => 98980309,
                        "Sistema" => 21,
                        "TipoProducto" => "01",
                        "UnidadComercial" => "6",
                        "UnidadMedida" => "Os"
                    ],
                    "Encabezado" => [
                        "Actividad" => 651903,
                        "Clave" => "",
                        "ClaveRelacionada" => "",
                        "CodigoActividadReceptor" => "",
                        "Condicion" => "01",
                        "Correo" => "davidtestnv@yopmail.com",
                        "Estado" => 0,
                        "FecComprobante" => "/Date(1750974562000-0600)/",
                        "IdEncabezado" => 23,
                        "IdTransaccionReferencia" => "1292",
                        "Identificacion" => "02-0694-0153",
                        "IdentificacionExtranjero" => "",
                        "MedioPago" => "01",
                        "Moneda" => 1,
                        "Nombre" => "JOSE DAVID ARROYO ALVAREZ",
                        "Observacion" => "Prueba detalle asdasdsa",
                        "ObservacionBN" => "",
                        "Oficina" => 1,
                        "Plazo" => "0",
                        "Secuencia" => 98980309,
                        "Sistema" => 21,
                        "Telefono" => [
                            "CodigoPais" => 506,
                            "NumTelefono" => 12345678
                        ],
                        "Tipo" => 1,
                        "TipoCambio" => 1.00000,
                        "TipoIdentificacion" => 1,
                        "Ubicacion" => [
                            "Barrio" => "TESTS BARRIO 2",
                            "Canton" => "05",
                            "Distrito" => "111",
                            "OtrasSenas" => "200 m arriba 200 a un lado y 300 al fondo a la derecha",
                            "OtrasSenasExtranjero" => "",
                            "Provincia" => "1"
                        ]
                    ],
                    "Exoneracion" => null,
                    "Impuesto" => [
                        "Codigo" => "01",
                        "CodigoTarifa" => "08",
                        "Estado" => 0,
                        "MontoImpuesto" => 1014.00000,
                        "NumeroComprobante" => "98980309",
                        "ObservacionBN" => "",
                        "Oficina" => 1,
                        "Porcentaje" => 13.00000,
                        "Secuencia" => 98980309,
                        "Sistema" => 21
                    ]
                ]
            ],
            [
                "Key" => "24",
                "Value" => [
                    "Detalle" => [
                        "Cantidad" => 1,
                        "CodigoComercial" => "01",
                        "CodigoDescuento" => "07",
                        "CodigoProducto" => "6",
                        "DescDetalle" => "Cobro por venta dispoti",
                        "Estado" => 0,
                        "MontoDescuento" => 0.00000,
                        "NaturalezaDescuento" => "Descuento Comercial",
                        "NumeroComprobante" => "98980309",
                        "ObservacionBN" => "",
                        "Oficina" => 1,
                        "PrecioUnitario" => 7800.00000,
                        "Secuencia" => 98980309,
                        "Sistema" => 21,
                        "TipoProducto" => "01",
                        "UnidadComercial" => "6",
                        "UnidadMedida" => "Os"
                    ],
                    "Encabezado" => [
                        "Actividad" => 651903,
                        "Clave" => "",
                        "ClaveRelacionada" => "",
                        "CodigoActividadReceptor" => "",
                        "Condicion" => "01",
                        "Correo" => "davidtestnv@yopmail.com",
                        "Estado" => 0,
                        "FecComprobante" => "/Date(1750974562000-0600)/",
                        "IdEncabezado" => 24,
                        "IdTransaccionReferencia" => "1293",
                        "Identificacion" => "02-0694-0153",
                        "IdentificacionExtranjero" => "",
                        "MedioPago" => "01",
                        "Moneda" => 1,
                        "Nombre" => "JOSE DAVID ARROYO ALVAREZ",
                        "Observacion" => "Prueba detalle asdasdsa",
                        "ObservacionBN" => "",
                        "Oficina" => 1,
                        "Plazo" => "0",
                        "Secuencia" => 98980309,
                        "Sistema" => 21,
                        "Telefono" => [
                            "CodigoPais" => 506,
                            "NumTelefono" => 12345678
                        ],
                        "Tipo" => 3,
                        "TipoCambio" => 1.00000,
                        "TipoIdentificacion" => 1,
                        "Ubicacion" => [
                            "Barrio" => "TESTS BARRIO 2",
                            "Canton" => "05",
                            "Distrito" => "111",
                            "OtrasSenas" => "200 m arriba 200 a un lado y 300 al fondo a la derecha",
                            "OtrasSenasExtranjero" => "",
                            "Provincia" => "1"
                        ]
                    ],
                    "Exoneracion" => null,
                    "Impuesto" => [
                        "Codigo" => "01",
                        "CodigoTarifa" => "08",
                        "Estado" => 0,
                        "MontoImpuesto" => 1014.00000,
                        "NumeroComprobante" => "98980309",
                        "ObservacionBN" => "",
                        "Oficina" => 1,
                        "Porcentaje" => 13.00000,
                        "Secuencia" => 98980309,
                        "Sistema" => 21
                    ]
                ]
            ]
        ],
        "Message" => "TRANSACCION PROCESADA."
    ];
}

// Obtener los datos
$respuesta = generarRespuesta();

// Enviar respuesta JSON
echo json_encode($respuesta, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>