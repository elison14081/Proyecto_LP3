sequenceDiagram
    autonumber
    actor Comprador
    participant frmCatalogo as <<boundary>> frmCatalogo
    participant ctrlProcesar as <<control>> ctrlCURegistrarCompra
    participant carrito as <<entity>> Carrito
    participant pasarela as <<entity>> PasarelaPago

    Comprador->>frmCatalogo: 1.0 seleccionarProducto(idProducto)
    activate frmCatalogo
    frmCatalogo->>ctrlProcesar: 1.1 aniadirAlCarrito(idProducto)
    activate ctrlProcesar
    
    ctrlProcesar->>carrito: 1.2 stockDisponible = verificarStock(idProducto):bool
    activate carrito
    carrito-->>ctrlProcesar: 
    deactivate carrito

    ctrlProcesar->>carrito: 1.3 totalCalculado = calcularSubtotal():float
    activate carrito
    carrito-->>ctrlProcesar: 
    deactivate carrito

    ctrlProcesar->>pasarela: 1.4 transaccionValida = procesarPagoSeguro(datosPago):bool
    activate pasarela
    pasarela-->>ctrlProcesar: 
    deactivate pasarela

    ctrlProcesar->>frmCatalogo: 1.5 mostrarComprobante(detallePedido)
    deactivate ctrlProcesar
    
    frmCatalogo-->>Comprador: 1.6 renderizarVistaExito()
    deactivate frmCatalogo