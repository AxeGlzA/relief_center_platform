// Esperar a que el DOM esté completamente cargado
document.addEventListener('DOMContentLoaded', function() {
    // Obtener el formulario de registro de centro
    const registroForm = document.querySelector('#registro form');
    
    if (registroForm) {
        registroForm.addEventListener('submit', function(e) {
            // Prevenir el comportamiento por defecto del formulario
            e.preventDefault();
            
            // Crear un objeto FormData con los datos del formulario
            const formData = new FormData(this);
            
            // Realizar la petición AJAX
            fetch('registro_centro.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Si el registro fue exitoso
                    alert(`¡Registro exitoso!\nID del centro: ${data.id}\n${data.message}`);
                    
                    // Opcional: Limpiar el formulario después del registro exitoso
                    registroForm.reset();
                } else {
                    // Si hubo un error en el registro
                    alert(`Error: ${data.message}`);
                }
            })
            .catch(error => {
                // Si hubo un error en la petición
                alert('Error en el sistema. Por favor, intente nuevamente más tarde.');
                console.error('Error:', error);
            });
        });
    }
});