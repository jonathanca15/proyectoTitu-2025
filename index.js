document.addEventListener('DOMContentLoaded', (event) => {

    
    // PERSONAS DEPENDIENTES 
    
    const cantidadInput = document.getElementById('dependientes_cant');
    const parentescoContenedor = document.getElementById('parentesco_contenedor');
    const parentescoTextarea = document.getElementById('parentesco_detalle');

    if (cantidadInput && parentescoContenedor) {
        function actualizarDetalleParentesco() {
            const cantidad = parseInt(cantidadInput.value);
            if (cantidad > 0) {
                parentescoContenedor.style.display = 'block';
                parentescoTextarea.required = true;
            } else {
                parentescoContenedor.style.display = 'none';
                parentescoTextarea.required = false;
            }
        }
        cantidadInput.addEventListener('input', actualizarDetalleParentesco);
        actualizarDetalleParentesco(); 
    }

    // SERVICIOS DE SALUD PERTENICIENTES
    const coberturaRadios = document.querySelectorAll('input[name="cobertura_psicologica"]');
    const detalleCoberturaContenedor = document.getElementById('detalle_cobertura_contenedor');
    const detalleCoberturaTextarea = document.getElementById('detalle_cobertura');

    if (coberturaRadios.length > 0 && detalleCoberturaContenedor) {
        function actualizarDetalleCobertura() {
            
            const seleccionado = document.querySelector('input[name="cobertura_psicologica"]:checked');

            if (seleccionado && seleccionado.value === 'si') {
                
                detalleCoberturaContenedor.style.display = 'block'; 
                detalleCoberturaTextarea.required = true;
            } else {
                detalleCoberturaContenedor.style.display = 'none';
                detalleCoberturaTextarea.required = false;
            }
        }
        
        coberturaRadios.forEach(radio => {
            radio.addEventListener('change', actualizarDetalleCobertura);
        });
        actualizarDetalleCobertura();
    }


    // MOTIVO CONSULTA
    const motivoRadios = document.querySelectorAll('input[name="motivo_principal"]');
    const motivoOtroContenedor = document.getElementById('motivo_otro_contenedor');
    
    motivoRadios.forEach(radio => {
        radio.addEventListener('change', () => {
            if (radio.value === 'OTRO' && radio.checked) {
                motivoOtroContenedor.style.display = 'block';
            } else if (motivoOtroContenedor.style.display === 'block' && radio.value !== 'OTRO') {
                motivoOtroContenedor.style.display = 'none';
            }
        });
    });

    // CONCENTRACION
    const suenoRadios = document.querySelectorAll('input[name="cambio_sueno_conc"]');
    const suenoDetalleContenedor = document.getElementById('sueno_detalle_contenedor');
    
    suenoRadios.forEach(radio => {
        radio.addEventListener('change', () => {
            if (radio.value === 'si' && radio.checked) {
                suenoDetalleContenedor.style.display = 'block';
            } else {
                suenoDetalleContenedor.style.display = 'none';
            }
        });
    });

    // TERAPIA PREVIA 
    const terapiaRadios = document.querySelectorAll('input[name="terapia_previa"]');
    const terapiaDetalleContenedor = document.getElementById('terapia_detalle_contenedor');
    
    terapiaRadios.forEach(radio => {
        radio.addEventListener('change', () => {
            if (radio.value === 'si' && radio.checked) {
                terapiaDetalleContenedor.style.display = 'block';
            } else {
                terapiaDetalleContenedor.style.display = 'none';
            }
        });
    });

    // ===============================================
    // LÓGICA 6: CÁLCULO DE TARIFA (ESQUELETO)
    // ===============================================
    // LÓGICA 6: CÁLCULO DE TARIFA (FINAL)
    // ===============================================
    
    const formulario = document.querySelector('form');
    const resultadoDiv = document.getElementById('resultado_costo');
    const COSTO_MAXIMO = 400;
    const UMBRAL_GRATUIDAD_INGRESO = 500;
    
    formulario.addEventListener('submit', function(e) {
        e.preventDefault(); 
        
        let costoFinal = COSTO_MAXIMO;
        let factorDescuento = 0;
        
        // --- 1. Obtener Datos Socioeconómicos ---
        
        // **IMPORTANTE: Obtener el valor del INPUT de ingreso**
        const ingresoInput = document.getElementById('ingreso_mensual')?.value;
        const situacionLaboral = document.querySelector('input[name="situacion_laboral"]:checked')?.value;
        const dependientes = parseInt(document.getElementById('dependientes_cant')?.value) || 0;
        const esAmaDeCasa = document.getElementById('rol_ama_casa_cb')?.checked || false;


        // 1.1. Validar y Parsear Ingreso
        const ingreso = parseFloat(ingresoInput);
        
        if (isNaN(ingreso) || ingresoInput.trim() === '' || ingreso < 0) {
            resultadoDiv.innerHTML = `<p style="color: red; font-weight: bold;">⚠️ Por favor, introduce tu Ingreso Neto Mensual (debe ser un número) para calcular la tarifa.</p>`;
            return; // Detiene el cálculo si falta el ingreso
        }

        // --- 2. Aplicar Lógica de Descuento ---
        
        // A. Condición de Gratuidad por AMA DE CASA (Máxima Prioridad)
        if (esAmaDeCasa) {
            factorDescuento = 1.0; // 100% de descuento (Gratuito)
        } 
        // B. Descuento por Ingreso y Dependientes (Si no es Ama de Casa)
        else if (ingreso <= UMBRAL_GRATUIDAD_INGRESO || dependientes >= 3) {
             factorDescuento = 1.0; // Descuento del 100%
        } else {
            // C. Descuento por Situación Laboral
            if (situacionLaboral === 'desempleado' || situacionLaboral === 'estudiante') {
                factorDescuento += 0.40;
            } else if (situacionLaboral === 'medio_tiempo' || situacionLaboral === 'independiente') {
                factorDescuento += 0.20;
            }
            
            // D. Descuento por Número de Dependientes (Extra)
            factorDescuento += Math.min((dependientes) * 0.05, 0.20); 
        }

        // --- 3. Calcular Costo Final ---
        
        factorDescuento = Math.min(factorDescuento, 1.0);
        costoFinal = COSTO_MAXIMO * (1 - factorDescuento);
        costoFinal = Math.round(costoFinal); 
        
        // 🚨 PASO CLAVE: ACTUALIZAR EL CAMPO OCULTO PARA PHP
        const campoOcultoTarifa = document.getElementById('tarifa_calculada_final'); 
        campoOcultoTarifa.value = costoFinal; // Envía el valor a PHP
        // ----------------------------------------------------
        
        // --- 4. Mostrar Resultado ---
        
        if (costoFinal === 0) {
            resultadoDiv.innerHTML = `
                <h3 style="color: #483D8B;">🎉 ¡Tarifa Cero Aplicada!</h3>
                <p>Basado en tu perfil socioeconómico, tu consulta es **TOTALMENTE GRATUITA**.</p>

                <a href="agendar_consulta.html" 
           class="btn-agendar-final" 
           style="text-decoration: none; background-color: #40E0D0; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; display: inline-block;">
            Proceder a Agendar Ahora
        </a>
            `;
        } else {
            // Recalculamos el descuento porcentual para mostrarlo al usuario
            const descuentoMostrado = Math.round((1 - (costoFinal / COSTO_MAXIMO)) * 100);
            
            resultadoDiv.innerHTML = `
                <h3 style="color: #483D8B;">💰 Tarifa Calculada: $${costoFinal}</h3>
                <p>Se ha aplicado un descuento de **${descuentoMostrado}%** sobre la tarifa máxima ($${COSTO_MAXIMO}).</p>

                <a href="agendar_consulta.html" 
                class="btn-agendar-final" 
                style="text-decoration: none; background-color: #40E0D0; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; display: inline-block;">
                    Proceder a Agendar Ahora
                </a>
            `;
        }
        
    });
});