// estadisticas.js
document.addEventListener('DOMContentLoaded', function() {
    const statsContainer = document.getElementById('stats-container');
    
    function cargarEstadisticas() {
        // Datos de prueba para desarrollo
        const mockData = {
            success: true,
            estadisticas: {
                "Centro Norte": {
                    "ubicacion": "Av. Principal 123",
                    "donaciones": [
                        {
                            "donante": "Juan Pérez",
                            "tipo": "Alimentos",
                            "cantidad_inicial": "100",
                            "cantidad_actual": "85"
                        },
                        {
                            "donante": "María García",
                            "tipo": "Medicamentos",
                            "cantidad_inicial": "50",
                            "cantidad_actual": "45"
                        }
                    ]
                },
                "Centro Sur": {
                    "ubicacion": "Calle 45 #789",
                    "donaciones": [
                        {
                            "donante": "Pedro Ramírez",
                            "tipo": "Ropa",
                            "cantidad_inicial": "200",
                            "cantidad_actual": "150"
                        }
                    ]
                }
            }
        };

        // Simular la llamada al servidor
        setTimeout(() => {
            mostrarEstadisticas(mockData.estadisticas);
        }, 500);
    }
    
    function mostrarEstadisticas(estadisticas) {
        statsContainer.innerHTML = '';
        
        for (const [centro, datos] of Object.entries(estadisticas)) {
            const card = document.createElement('div');
            card.className = 'stats-card';
            
            let totalRecursos = datos.donaciones.length;
            let cantidadTotalInicial = datos.donaciones.reduce((sum, don) => 
                sum + parseFloat(don.cantidad_inicial), 0);
            let cantidadTotalActual = datos.donaciones.reduce((sum, don) => 
                sum + parseFloat(don.cantidad_actual), 0);
            
            let donacionesHTML = '';
            datos.donaciones.forEach(donacion => {
                donacionesHTML += `
                    <div class="donation-info">
                        <p><strong>Donante:</strong> ${donacion.donante}</p>
                        <p><strong>Tipo:</strong> ${donacion.tipo}</p>
                        <p><strong>Cantidad inicial:</strong> ${donacion.cantidad_inicial}</p>
                        <p><strong>Cantidad actual:</strong> ${donacion.cantidad_actual}</p>
                    </div>
                `;
            });
            
            card.innerHTML = `
                <div class="stats-header">
                    <h3>${centro}</h3>
                    <p><strong>Ubicación:</strong> ${datos.ubicacion}</p>
                    <p><strong>Total de donaciones:</strong> ${totalRecursos}</p>
                    <p><strong>Total recursos iniciales:</strong> ${cantidadTotalInicial.toFixed(2)}</p>
                    <p><strong>Total recursos actuales:</strong> ${cantidadTotalActual.toFixed(2)}</p>
                </div>
                <div class="donations-container">
                    ${donacionesHTML}
                </div>
            `;
            
            statsContainer.appendChild(card);
        }
    }
    
    cargarEstadisticas();
});