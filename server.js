const express = require('express');
const cors = require('cors');
const fs = require('fs');
const path = require('path');

const app = express();
app.use(cors());
app.use(express.json());

// Endpoint para obtener documentos
app.get('/api.php', (req, res) => {
    try {
        const dataPath = path.join(__dirname, 'Docs', 'doc.json');
        
        if (!fs.existsSync(dataPath)) {
            return res.json({
                Error: 1,
                ListaDocumentos: [],
                Message: "Archivo no encontrado"
            });
        }

        const fileData = fs.readFileSync(dataPath, 'utf8');
        const jsonData = JSON.parse(fileData);
        
        res.json({
            Error: 0,
            ListaDocumentos: jsonData.ListaDocumentos || [],
            Message: "TRANSACCION PROCESADA."
        });
    } catch (error) {
        res.json({
            Error: 1,
            ListaDocumentos: [],
            Message: "Error: " + error.message
        });
    }
});

// Endpoint para actualizar
app.post('/update.php', (req, res) => {
    const { Tipo, Estado, NumeroComprobante, Clave, ClaveRelacionada, ObservacionesBN } = req.body;
    
    if (!NumeroComprobante) {
        return res.json({
            Error: 1,
            Message: "NumeroComprobante es requerido"
        });
    }
    
    // Aquí tu lógica de actualización
    res.json({
        Error: 0,
        Message: "Documento actualizado correctamente",
        NumeroComprobante: NumeroComprobante
    });
});

const PORT = process.env.PORT || 3000;
app.listen(PORT, () => {
    console.log(`API running on port ${PORT}`);
});
