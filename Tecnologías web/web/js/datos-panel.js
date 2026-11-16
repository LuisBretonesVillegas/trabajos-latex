/* =====================================================================
   Hermagas SL · Datos de ejemplo de los paneles
   Presupuestos, pedidos, clientes, alquileres, trabajos y servicios de
   ejemplo, con los nombres de campo de la base de datos. Los usan los
   formularios de «Editar...» y «Responder...» para rellenarse mientras
   no exista el servidor. Ninguno es un dato real.
   ===================================================================== */

'use strict';

const DATOS_PANEL = {
  "clientes": [
    {
      "id": 2,
      "razon_social": "Construcciones Almanzora SL",
      "cif": "B04123451",
      "contacto": "María López Ruiz",
      "telefono": "600 12 34 56",
      "login": "maria@almanzora.es",
      "como_nos_conocio": "google",
      "activo": true,
      "alta": "12/09/2026"
    },
    {
      "id": 3,
      "razon_social": "Reformas Indalo SL",
      "cif": "B04654323",
      "contacto": "Antonio Gómez",
      "telefono": "600 33 34 44",
      "login": "antonio@reformasindalo.es",
      "como_nos_conocio": "recomendacion",
      "activo": true,
      "alta": "20/09/2026"
    },
    {
      "id": 4,
      "razon_social": "Obras Cabo de Gata SL",
      "cif": "B04789012",
      "contacto": "Carmen Ruiz Sola",
      "telefono": "600 55 56 66",
      "login": "carmen@obrascabodegata.es",
      "como_nos_conocio": "google",
      "activo": true,
      "alta": "01/10/2026"
    },
    {
      "id": 5,
      "razon_social": "José Martín",
      "cif": "12345678Z",
      "contacto": "José Martín",
      "telefono": "600 77 78 88",
      "login": "jose.martin@correo.es",
      "como_nos_conocio": "otro",
      "activo": true,
      "alta": "15/10/2026"
    },
    {
      "id": 6,
      "razon_social": "Transportes del Andarax SL",
      "cif": "B04112231",
      "contacto": "Francisco Pérez",
      "telefono": "600 99 90 00",
      "login": "francisco@andarax.es",
      "como_nos_conocio": "",
      "activo": false,
      "alta": "22/10/2026"
    }
  ],
  "presupuestos": [
    {
      "id": 15,
      "numero": "0015",
      "fecha": "05/11/2026",
      "contacto": "María López Ruiz",
      "empresa": "Construcciones Almanzora SL",
      "telefono": "600 12 34 56",
      "email": "maria@almanzora.es",
      "municipio_obra": "Almería",
      "articulos": 3,
      "estado": "pendiente_hermagas",
      "importe": "",
      "mensaje": "Si la grúa va una semana completa, ¿podéis dejarlo en 3.993 €?",
      "respuesta": "",
      "nota_interna": "Cliente habitual: tiene otros dos presupuestos este año.",
      "validez_hasta": "2026-11-30",
      "condicion": "cliente_habitual"
    },
    {
      "id": 14,
      "numero": "0014",
      "fecha": "04/11/2026",
      "contacto": "Antonio Gómez",
      "empresa": "Reformas Indalo SL",
      "telefono": "600 33 34 44",
      "email": "antonio@reformasindalo.es",
      "municipio_obra": "Roquetas de Mar",
      "articulos": 1,
      "estado": "pendiente_hermagas",
      "importe": "",
      "mensaje": "Lo necesito para una obra de dos semanas.",
      "respuesta": "",
      "nota_interna": "",
      "validez_hasta": "",
      "condicion": "estandar"
    },
    {
      "id": 13,
      "numero": "0013",
      "fecha": "03/11/2026",
      "contacto": "Carmen Ruiz Sola",
      "empresa": "Obras Cabo de Gata SL",
      "telefono": "600 55 56 66",
      "email": "carmen@obrascabodegata.es",
      "municipio_obra": "Níjar",
      "articulos": 2,
      "estado": "pendiente_cliente",
      "importe": "2310.00",
      "mensaje": "Pido descuento por pago inmediato.",
      "respuesta": "Le ofrecemos el transporte de vuelta sin coste.",
      "nota_interna": "",
      "validez_hasta": "2026-11-25",
      "condicion": "pack"
    },
    {
      "id": 12,
      "numero": "0012",
      "fecha": "30/10/2026",
      "contacto": "José Martín",
      "empresa": "Autónomo",
      "telefono": "600 77 78 88",
      "email": "jose.martin@correo.es",
      "municipio_obra": "El Ejido",
      "articulos": 1,
      "estado": "aceptado",
      "importe": "4598.00",
      "mensaje": "Necesito el manipulador en noviembre.",
      "respuesta": "Presupuesto con entrega en la obra.",
      "nota_interna": "",
      "validez_hasta": "2026-11-20",
      "condicion": "estandar"
    },
    {
      "id": 11,
      "numero": "0011",
      "fecha": "28/10/2026",
      "contacto": "Francisco Pérez",
      "empresa": "Transportes del Andarax SL",
      "telefono": "600 99 90 00",
      "email": "francisco@andarax.es",
      "municipio_obra": "Gádor",
      "articulos": 2,
      "estado": "cerrado_sin_acuerdo",
      "importe": "1890.00",
      "mensaje": "Busco precio para dos traslados.",
      "respuesta": "No podemos bajar de este importe.",
      "nota_interna": "Buscaba un precio que no cubre costes.",
      "validez_hasta": "2026-11-10",
      "condicion": "estandar"
    }
  ],
  "pedidos": [
    {
      "id": 8,
      "numero": "0008",
      "fecha": "05/11/2026",
      "contacto": "María López Ruiz",
      "empresa": "Construcciones Almanzora SL",
      "telefono": "600 12 34 56",
      "email": "maria@almanzora.es",
      "origen": "Compra online",
      "importe": "1.349,15 €",
      "estado": "pagado",
      "articulos": "Plataforma de tijera 12 m (alquiler, 5 días) y Elevación con operador (2 días)",
      "entrega": "Entrega en la obra: Calle Rambla de Belén, 14, 04007 Almería",
      "referencia_pago": "TPV0000000008"
    },
    {
      "id": 7,
      "numero": "0007",
      "fecha": "02/11/2026",
      "contacto": "José Martín",
      "empresa": "Autónomo",
      "telefono": "600 77 78 88",
      "email": "jose.martin@correo.es",
      "origen": "Presupuesto 0012",
      "importe": "4.598,00 €",
      "estado": "en_preparacion",
      "articulos": "Manipulador telescópico 17 m (alquiler, 20 días)",
      "entrega": "Entrega en la obra: Polígono 5, nave 2, 04700 El Ejido",
      "referencia_pago": "TPV0000000007"
    },
    {
      "id": 6,
      "numero": "0006",
      "fecha": "27/10/2026",
      "contacto": "Antonio Gómez",
      "empresa": "Reformas Indalo SL",
      "telefono": "600 33 34 44",
      "email": "antonio@reformasindalo.es",
      "origen": "Compra online",
      "importe": "574,75 €",
      "estado": "entregado",
      "articulos": "Plataforma de tijera 12 m (alquiler, 5 días)",
      "entrega": "Recogida en el taller",
      "referencia_pago": "TPV0000000006"
    }
  ],
  "alquileres": [
    {
      "id": 3,
      "numero": "A-003",
      "cliente": "Construcciones Almanzora SL",
      "cliente_id": 2,
      "maquina": "Plataforma de tijera 12 m",
      "pedido": "0008",
      "fecha_inicio": "2026-11-10",
      "fecha_fin": "2026-11-14",
      "municipio_obra": "Almería",
      "estado": "en_curso"
    },
    {
      "id": 2,
      "numero": "A-002",
      "cliente": "José Martín",
      "cliente_id": 5,
      "maquina": "Manipulador telescópico 17 m",
      "pedido": "0007",
      "fecha_inicio": "2026-11-20",
      "fecha_fin": "2026-12-09",
      "municipio_obra": "El Ejido",
      "estado": "reservado"
    },
    {
      "id": 1,
      "numero": "A-001",
      "cliente": "Reformas Indalo SL",
      "cliente_id": 3,
      "maquina": "Plataforma de tijera 12 m",
      "pedido": "0006",
      "fecha_inicio": "2026-10-28",
      "fecha_fin": "2026-11-01",
      "municipio_obra": "Roquetas de Mar",
      "estado": "finalizado"
    }
  ],
  "trabajos": [
    {
      "id": 1,
      "titulo": "Montaje de fachada ventilada",
      "servicio": "Elevación con operador",
      "servicio_id": "elevacion_operador",
      "municipio": "Roquetas de Mar",
      "anio": "2025",
      "descripcion": "Trabajos en fachada con plataforma y operador.",
      "nombre_cliente": "Construcciones Almanzora SL",
      "autoriza_nombre": true,
      "visible_inicio": true,
      "foto": "grua-con-operador.jpg"
    },
    {
      "id": 2,
      "titulo": "Estructura de nave agrícola",
      "servicio": "Elevación con operador",
      "servicio_id": "elevacion_operador",
      "municipio": "El Ejido",
      "anio": "2025",
      "descripcion": "Montaje de la estructura metálica de una nave.",
      "nombre_cliente": "Cliente privado",
      "autoriza_nombre": false,
      "visible_inicio": true,
      "foto": "trabajo-nave.jpg"
    },
    {
      "id": 3,
      "titulo": "Traslado de excavadora a Murcia",
      "servicio": "Transporte de maquinaria",
      "servicio_id": "transporte",
      "municipio": "Almería a Murcia",
      "anio": "2024",
      "descripcion": "Traslado en góndola con fecha acordada.",
      "nombre_cliente": "Obras Cabo de Gata SL",
      "autoriza_nombre": false,
      "visible_inicio": false,
      "foto": "transporte.jpg"
    }
  ],
  "servicios": [
    {
      "id": 1,
      "tipo": "elevacion_operador",
      "nombre": "Elevación con operador",
      "titulo_seo": "Elevación con operador en Almería",
      "descripcion": "Plataforma o grúa con operador titulado para su obra, por horas o por días.",
      "puntos_incluye": "Máquina revisada y operador titulado\nTransporte a la obra incluido en Almería\nSeguro de responsabilidad civil",
      "tarifa": "387.20",
      "unidad_tarifa": "dia",
      "precio_consultar": false,
      "estado_publicacion": "publicada"
    },
    {
      "id": 2,
      "tipo": "transporte",
      "nombre": "Transporte de maquinaria",
      "titulo_seo": "Transporte de maquinaria a toda España",
      "descripcion": "Su máquina o la nuestra, desde Almería a cualquier punto de España.",
      "puntos_incluye": "Recogida en el origen y entrega en la obra\nServicio en toda España\nFecha acordada con usted",
      "tarifa": "1.45",
      "unidad_tarifa": "km",
      "precio_consultar": false,
      "estado_publicacion": "publicada"
    },
    {
      "id": 3,
      "tipo": "reparacion_montaje",
      "nombre": "Reparación y montaje",
      "titulo_seo": "Reparación y montaje de maquinaria en Almería",
      "descripcion": "Reparamos y montamos maquinaria en nuestro taller.",
      "puntos_incluye": "Diagnóstico en el taller\nPresupuesto antes de empezar",
      "tarifa": "",
      "unidad_tarifa": "",
      "precio_consultar": true,
      "estado_publicacion": "publicada"
    }
  ]
};
