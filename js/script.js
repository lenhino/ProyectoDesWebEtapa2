// =======================================================
// Funciones Reutilizables (con this y parámetros)
// =======================================================

/**
 * Función 1: Resalta el título de una sección
 * @param {HTMLElement} element El elemento que disparó el evento (usando 'this')
 * @param {string} color El color para resaltar el texto
 */
function highlightSection(element, color) {
    console.log(`Función 1: Resaltando título de la sección [${element.id}] con color: ${color}`);
    // Buscamos el título h2 dentro de la sección
    const title = element.querySelector('h2');
    if (title) {
        title.style.color = color;
    }
}

/**
 * Función 2: Loggea la información de un botón clickeado
 * @param {HTMLElement} buttonElement El botón clickeado (usando 'this')
 * @param {string} eventType El tipo de evento (e.g., 'click')
 */
function logButtonClick(buttonElement, eventType) {
    console.log(`Función 2: Evento [${eventType}] detectado en el botón con clase: .${buttonElement.className}`);
    console.log(`Texto del botón: ${buttonElement.textContent.trim()}`);
}

/**
 * Función 3: Actualiza el placeholder de un campo de entrada
 * @param {HTMLElement} inputElement El elemento input/textarea (usando 'this')
 */
function updatePlaceholder(inputElement) {
    console.log(`Función 3: Actualizando placeholder para el campo con ID: ${inputElement.id}`);
    inputElement.placeholder = `¡Comienza a escribir aquí, ${inputElement.id}!`;
}

// =======================================================
// Manejadores de Eventos
// =======================================================

// 1. Navegación suave (Existente) - Evento 'click'
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        console.log('Evento 1: Navegación suave clickeada.');
        const target = document.querySelector(this.getAttribute('href'));
        target.scrollIntoView({
            behavior: 'smooth'
        });
    });
});

// 2. Animación al hacer scroll (Existente) - Evento 'scroll'
const sections = document.querySelectorAll('section');

window.addEventListener('scroll', () => {
    sections.forEach(section => {
        const sectionTop = section.getBoundingClientRect().top;
        const windowHeight = window.innerHeight;
        // La sección es visible cuando su top está por encima del 75% de la ventana
        if (sectionTop < windowHeight * 0.75) {
            section.classList.add('visible');
        }
    });
});

// 3. Evento 'mouseover' en la sección Servicios
const servicesSection = document.getElementById('servicios');
if (servicesSection) {
    // Uso de 'this' como primer parámetro en Función 1
    servicesSection.addEventListener('mouseover', function() {
        console.log('Evento 3: mouseover detectado en la sección Servicios.');
        highlightSection(this, '#023e8a'); // Llama a Función 1
    });
}

// 4. Evento 'mouseout' en la sección Servicios (Función anónima)
if (servicesSection) {
    servicesSection.addEventListener('mouseout', function() {
        console.log('Evento 4: mouseout detectado en la sección Servicios.');
        const title = this.querySelector('h2');
        if (title) {
            title.style.color = '#2c3e50'; // Vuelve al color original
        }
    });
}

// 5. Evento 'click' en el botón principal del Hero (Función con nombre)
const heroButton = document.querySelector('.hero__button');
if (heroButton) {
    // Uso de 'this' como primer parámetro en Función 2
    heroButton.addEventListener('click', function() {
        logButtonClick(this, 'click'); // Llama a Función 2
    });
}

// 6. Evento 'focus' en campo de Contacto
const contactInputs = document.querySelectorAll('.contact__input, .contact__textarea');
contactInputs.forEach(input => {
    // Uso de 'this' como parámetro para Función 3
    input.addEventListener('focus', function() {
        updatePlaceholder(this); // Llama a Función 3
    });
});

// 7. Evento 'blur' en campo de Contacto (Función anónima)
contactInputs.forEach(input => {
    input.addEventListener('blur', function() {
        console.log(`Evento 7: blur detectado en el campo con ID: ${this.id}`);
        // Restaura el placeholder original
        const originalPlaceholder = this.getAttribute('placeholder');
        if (originalPlaceholder) {
             this.placeholder = originalPlaceholder;
        }
    });
});

// =======================================================
// FETCH: Cargar detalles de proyecto (JSON)
// =======================================================

// Simulación de la estructura de datos JSON local (lo que vendría de una BD/API)
const mockPortfolioData = [
    { id: 'web-restaurante', name: 'Página Web Restaurante', client: 'Sabor Local S.A.', year: 2024, stack: ['HTML', 'CSS', 'JS'], description: 'Desarrollo de un sitio web de una sola página con menú interactivo y formulario de reservas.' },
    { id: 'sistema-inventario', name: 'Sistema de Inventario', client: 'TiendaTech', year: 2023, stack: ['PHP', 'MySQL', 'Bootstrap'], description: 'Aplicación web para la gestión de stock, entradas y salidas de productos.' },
];

/**
 * Función que simula una petición FETCH para cargar y mostrar datos JSON.
 */
function loadPortfolioDetails(projectId) {
    console.log(`FETCH: Intentando cargar detalles para el proyecto: ${projectId}`);
    
    // Simulación de FETCH con Promise y setTimeout
    new Promise((resolve) => {
        setTimeout(() => {
            const data = mockPortfolioData.find(p => p.id === projectId);
            if (data) {
                console.log('FETCH exitoso. Datos JSON recibidos.');
                resolve({ json: () => Promise.resolve(data) }); // Simula la respuesta
            } else {
                console.warn('FETCH: Proyecto no encontrado. Simulando error 404.');
                resolve({ json: () => Promise.resolve({ error: 'Proyecto no encontrado' }) });
            }
        }, 500);
    })
    .then(response => response.json())
    .then(data => {
        const container = document.getElementById('portfolio-details-container');
        if (!container) return;

        if (data.error) {
            container.innerHTML = `<p style="color: red;">Error al cargar: ${data.error}</p>`;
            return;
        }

        // Mostrar la información en el contenedor
        container.innerHTML = `
            <h3>Detalles de ${data.name}</h3>
            <p><strong>Cliente:</strong> ${data.client}</p>
            <p><strong>Año:</strong> ${data.year}</p>
            <p><strong>Tecnologías:</strong> ${data.stack.join(', ')}</p>
            <p><strong>Descripción Detallada:</strong> ${data.description}</p>
        `;
        console.log('Datos del proyecto mostrados en el contenedor.');
    })
    .catch(error => {
        console.error('Error durante la simulación de FETCH:', error);
        document.getElementById('portfolio-details-container').innerHTML = `<p style="color: red;">Ocurrió un error: ${error.message}</p>`;
    });
}

// Evento 8: 'click' para la funcionalidad FETCH
const loadDetailsButton = document.getElementById('load-details-btn');
if (loadDetailsButton) {
    loadDetailsButton.addEventListener('click', function() {
        loadPortfolioDetails('web-restaurante'); // Llama a la función FETCH con un ID fijo
    });
}