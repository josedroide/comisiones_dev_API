<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, PUT, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Manejar preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

// Función para cargar los datos actuales
function cargarDatos() {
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

// Función para actualizar los datos - SIN el campo Observacion
function actualizarDocumento($datos, $payload) {
    $numeroComprobante = $payload['NumeroComprobante'];
    $encontrado = false;
    
    foreach ($datos['ListaDocumentos'] as &$documento) {
        // Buscar por NumeroComprobante en Detalle
        if ($documento['Value']['Detalle']['NumeroComprobante'] == $numeroComprobante) {
            // Actualizar los campos del Encabezado - SIN Observacion
            if (isset($payload['Tipo'])) {
                $documento['Value']['Encabezado']['Tipo'] = $payload['Tipo'];
            }
            if (isset($payload['Estado'])) {
                $documento['Value']['Encabezado']['Estado'] = $payload['Estado'];
            }
            if (isset($payload['Clave'])) {
                $documento['Value']['Encabezado']['Clave'] = $payload['Clave'];
            }
            if (isset($payload['ClaveRelacionada'])) {
                $documento['Value']['Encabezado']['ClaveRelacionada'] = $payload['ClaveRelacionada'];
            }
            if (isset($payload['ObservacionesBN'])) {
                $documento['Value']['Encabezado']['ObservacionBN'] = $payload['ObservacionesBN'];
            }
            
            $encontrado = true;
            break; // Salir del loop una vez encontrado
        }
    }
    
    return [
        'datos' => $datos,
        'encontrado' => $encontrado
    ];
}

// Procesar la solicitud
if ($_SERVER['REQUEST_METHOD'] == 'POST' || $_SERVER['REQUEST_METHOD'] == 'PUT') {
    // Obtener el payload JSON
    $input = file_get_contents('php://input');
    
    // Verificar si se recibió data
    if (empty($input)) {
        http_response_code(400);
        echo json_encode([
            "Error" => 1,
            "Message" => "No se recibieron datos en el payload"
        ]);
        exit;
    }
    
    $inputData = json_decode($input, true);
    
    // Verificar si el JSON es válido
    if (json_last_error() !== JSON_ERROR_NONE) {
        http_response_code(400);
        echo json_encode([
            "Error" => 1,
            "Message" => "JSON inválido: " . json_last_error_msg()
        ]);
        exit;
    }
    
    // Validar campos requeridos
    if (!isset($inputData['NumeroComprobante'])) {
        http_response_code(400);
        echo json_encode([
            "Error" => 1,
            "Message" => "El campo NumeroComprobante es requerido"
        ]);
        exit;
    }
    
    // Cargar datos actuales
    $datos = cargarDatos();
    
    // Actualizar el documento
    $resultado = actualizarDocumento($datos, $inputData);
    
    if ($resultado['encontrado']) {
        // Respuesta exitosa
        echo json_encode([
            "Error" => 0,
            "Message" => "Documento actualizado correctamente",
            "NumeroComprobante" => $inputData['NumeroComprobante']
        ]);
    } else {
        http_response_code(404);
        echo json_encode([
            "Error" => 1,
            "Message" => "Documento no encontrado con NumeroComprobante: " . $inputData['NumeroComprobante']
        ]);
    }
} else {
    http_response_code(405);
    echo json_encode([
        "Error" => 1,
        "Message" => "Método no permitido. Use POST o PUT."
    ]);
}
?>