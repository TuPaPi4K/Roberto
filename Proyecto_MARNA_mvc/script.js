// Lógica principal: navegación, formularios y autenticación (registro/login)
document.addEventListener('DOMContentLoaded', function () {
    // --- Navegación suave entre secciones ---
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = this.getAttribute('href').substring(1);
            const targetSection = document.getElementById(targetId);
            if (targetSection) {
                window.scrollTo({ top: targetSection.offsetTop - 60, behavior: 'smooth' });
                navLinks.forEach(l => l.classList.remove('active'));
                this.classList.add('active');
            }
        });
    });

    // --- FAQ interactivo ---
    document.querySelectorAll('.faq-item').forEach(btn => {
        btn.addEventListener('click', () => {
            btn.classList.toggle('open');
            document.querySelectorAll('.faq-item').forEach(other => { if (other !== btn) other.classList.remove('open'); });
        });
    });

    // --- Formulario de contacto ---
    // --- Formulario de contacto eliminado ---

    // --- CTA genérico ---
    // --- Chat Bubble Logic ---
    const btnChat = document.getElementById('btnChat');
    const chatBubble = document.getElementById('chat-bubble');
    const chatWindow = document.getElementById('chat-window');
    const chatClose = document.getElementById('chat-close');

    function toggleChat() {
        chatWindow.classList.toggle('hidden');
    }

    if (btnChat) btnChat.addEventListener('click', toggleChat);
    if (chatBubble) chatBubble.addEventListener('click', toggleChat);
    if (chatClose) chatClose.addEventListener('click', toggleChat);

    // --- CTA genérico (si hay otros) ---
    document.querySelectorAll('.cta-button').forEach(button => {
        if (button.id !== 'btnChat' && (!button.type || button.type !== 'submit')) {
            button.addEventListener('click', () => { alert('¡Gracias por tu interés! Te contactaremos para coordinar una demo.'); });
        }
    });

    // --- Click to Edit: Hacer que todos los elementos editables sean clickeables ---
    if (document.body.dataset.admin === 'true') {
        document.querySelectorAll('.editable-wrapper').forEach(wrapper => {
            // Buscar el botón de edición dentro del wrapper
            const editBtn = wrapper.querySelector('.fe-edit-btn');
            if (!editBtn) return;

            // Buscar el elemento de contenido (h1, h2, h3, p, img, etc.)
            const contentElements = wrapper.querySelectorAll('h1, h2, h3, p, img, .service-card, .faq-item, .team-member');

            contentElements.forEach(element => {
                element.style.cursor = 'pointer';
                element.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    // Hacer click en el botón de edición oculto
                    editBtn.click();
                });
            });
        });
    }

    // --- Inicializar autenticación ---
    initAuth();

    // --- Modal de Contacto ---
    const btnOpenContact = document.getElementById('btnOpenContact');
    const contactModal = document.getElementById('contact-modal');
    const contactClose = document.getElementById('contact-close');
    const contactForm = document.getElementById('contact-form');
    const contactFeedback = document.getElementById('contact-message-feedback');

    // Abrir modal de contacto
    if (btnOpenContact) {
        btnOpenContact.addEventListener('click', function () {
            // Verificar si el usuario está logueado
            const isLoggedIn = document.querySelector('.auth-actions a[href*="logout"]') !== null;

            if (!isLoggedIn) {
                // Si no está logueado, mostrar modal de login
                const btnOpenLogin = document.getElementById('btnOpenLogin');
                if (btnOpenLogin) {
                    btnOpenLogin.click();
                }
                alert('Debes iniciar sesión para enviar un mensaje');
            } else {
                // Si está logueado, abrir modal de contacto
                contactModal.style.display = 'flex';
                contactModal.setAttribute('aria-hidden', 'false');
            }
        });
    }

    // Cerrar modal de contacto
    if (contactClose) {
        contactClose.addEventListener('click', function () {
            contactModal.style.display = 'none';
            contactModal.setAttribute('aria-hidden', 'true');
            contactForm.reset();
            contactFeedback.textContent = '';
            contactFeedback.className = 'auth-message';
        });
    }

    // Click fuera del modal para cerrar
    if (contactModal) {
        contactModal.addEventListener('click', function (e) {
            if (e.target === contactModal) {
                contactClose.click();
            }
        });
    }

    // Enviar formulario de contacto
    if (contactForm) {
        contactForm.addEventListener('submit', function (e) {
            e.preventDefault();

            contactFeedback.textContent = 'Enviando mensaje...';
            contactFeedback.className = 'auth-message';

            const formData = new FormData(contactForm);

            fetch('index.php?controller=message&action=send', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    contactFeedback.textContent = data.message;

                    if (data.success) {
                        contactFeedback.style.color = '#10b981';
                        contactForm.reset();

                        // Cerrar modal después de 2 segundos
                        setTimeout(() => {
                            contactClose.click();
                        }, 2000);
                    } else {
                        contactFeedback.style.color = '#ef4444';
                    }
                })
                .catch(err => {
                    console.error('Error:', err);
                    contactFeedback.textContent = 'Error de conexión. Por favor, intenta de nuevo.';
                    contactFeedback.style.color = '#ef4444';
                });
        });
    }

    // Aplicar cambios de vista previa persistidos en localStorage (si existen)
    try { applyPreviewModsToPage('index.html'); } catch (e) { console.warn('applyPreviewModsToPage error', e); }
});

// Función para abrir panel de gestión de servicios, equipo o FAQs
function openManagementPanel(type) {
    const titles = {
        'services': 'Gestionar Servicios',
        'team': 'Gestionar Equipo',
        'faqs': 'Gestionar Preguntas Frecuentes'
    };

    const title = titles[type] || 'Gestionar Items';

    // Obtener los items actuales de la página
    let items = [];
    let itemsHtml = '';

    if (type === 'services') {
        const serviceCards = document.querySelectorAll('.servicio-card');
        serviceCards.forEach((card, index) => {
            const editBtn = card.querySelector('.fe-edit-btn');
            if (editBtn) {
                const title = card.querySelector('h3')?.textContent || 'Sin título';
                itemsHtml += `
                    <div style="padding: 1rem; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center;">
                        <span>${title}</span>
                        <button onclick="this.closest('.management-panel').remove(); document.querySelectorAll('.servicio-card .fe-edit-btn')[${index}].click();" 
                                style="background: #3b82f6; color: white; border: none; padding: 0.5rem 1rem; border-radius: 4px; cursor: pointer;">
                            Editar
                        </button>
                    </div>
                `;
            }
        });
    } else if (type === 'team') {
        const teamMembers = document.querySelectorAll('.miembro');
        teamMembers.forEach((member, index) => {
            const editBtn = member.querySelector('.fe-edit-btn');
            if (editBtn) {
                const name = member.querySelector('h3')?.textContent || 'Sin nombre';
                itemsHtml += `
                    <div style="padding: 1rem; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center;">
                        <span>${name}</span>
                        <button onclick="this.closest('.management-panel').remove(); document.querySelectorAll('.miembro .fe-edit-btn')[${index}].click();" 
                                style="background: #3b82f6; color: white; border: none; padding: 0.5rem 1rem; border-radius: 4px; cursor: pointer;">
                            Editar
                        </button>
                    </div>
                `;
            }
        });
    } else if (type === 'faqs') {
        const faqItems = document.querySelectorAll('.faq-item-wrapper');
        faqItems.forEach((item, index) => {
            const editBtn = item.querySelector('.fe-edit-btn');
            if (editBtn) {
                const question = item.querySelector('.q')?.textContent || 'Sin pregunta';
                itemsHtml += `
                    <div style="padding: 1rem; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center;">
                        <span style="flex: 1; margin-right: 1rem;">${question}</span>
                        <button onclick="this.closest('.management-panel').remove(); document.querySelectorAll('.faq-item-wrapper .fe-edit-btn')[${index}].click();" 
                                style="background: #3b82f6; color: white; border: none; padding: 0.5rem 1rem; border-radius: 4px; cursor: pointer;">
                            Editar
                        </button>
                    </div>
                `;
            }
        });
    }

    // Crear el panel
    const panel = document.createElement('div');
    panel.className = 'management-panel';
    panel.style.cssText = `
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: white;
        border-radius: 12px;
        box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04);
        z-index: 10000;
        max-width: 600px;
        width: 90%;
        max-height: 80vh;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    `;

    panel.innerHTML = `
        <div style="padding: 1.5rem; border-bottom: 2px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center;">
            <h2 style="margin: 0; font-size: 1.25rem; color: #111827;">${title}</h2>
            <button onclick="this.closest('.management-panel').remove(); document.getElementById('panel-overlay').remove();" 
                    style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: #6b7280;">×</button>
        </div>
        <div style="flex: 1; overflow-y: auto;">
            ${itemsHtml || '<p style="padding: 2rem; text-align: center; color: #9ca3af;">No hay items para mostrar</p>'}
        </div>
    `;

    // Crear overlay
    const overlay = document.createElement('div');
    overlay.id = 'panel-overlay';
    overlay.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.5);
        z-index: 9999;
    `;
    overlay.onclick = () => {
        panel.remove();
        overlay.remove();
    };

    document.body.appendChild(overlay);
    document.body.appendChild(panel);
}

// Aplica las modificaciones guardadas en 'marnas_preview_mods' a la página actual
function applyPreviewModsToPage(pagePath) {
    try {
        const raw = localStorage.getItem('marnas_preview_mods');
        if (!raw) return;
        const modsObj = JSON.parse(raw || '{}');
        const pageMods = modsObj[pagePath] || [];
        pageMods.forEach(m => {
            try {
                const el = document.querySelector(m.path);
                if (!el) return;
                // Prefer text property (safe), fallback to html
                if (m.text !== undefined) el.innerText = m.text;
                else if (m.html !== undefined) el.innerHTML = m.html;
            } catch (err) {
                console.warn('applyPreviewModsToPage: selector invalid or error applying', m.path, err);
            }
        });
        if (pageMods.length > 0) {
            console.info(`Se aplicaron ${pageMods.length} cambios desde la vista previa.`);
            try {
                // show a small confirmation toast
                let toast = document.getElementById('marnas-changes-toast');
                if (!toast) {
                    toast = document.createElement('section');
                    toast.id = 'marnas-changes-toast';
                    toast.style.position = 'fixed';
                    toast.style.right = '1rem';
                    toast.style.bottom = '1rem';
                    toast.style.background = 'rgba(37,99,235,0.95)';
                    toast.style.color = '#fff';
                    toast.style.padding = '0.6rem 1rem';
                    toast.style.borderRadius = '6px';
                    toast.style.boxShadow = '0 6px 18px rgba(0,0,0,0.12)';
                    toast.style.zIndex = '3000';
                    toast.textContent = `Se aplicaron ${pageMods.length} cambios desde la vista previa.`;
                    document.body.appendChild(toast);
                    setTimeout(() => { try { toast.remove(); } catch (e) { }; }, 2500);
                }
            } catch (e) { }
        }
    } catch (e) { console.error('Error leyendo marnas_preview_mods:', e); }
}

// ----- Autenticación (registro + login) 
function initAuth() {
    const authModal = document.getElementById('auth-modal');
    const btnOpenLogin = document.getElementById('btnOpenLogin');
    const btnOpenRegister = document.getElementById('btnOpenRegister');
    const authClose = document.getElementById('auth-close');
    const loginForm = document.getElementById('login-form');
    const registerForm = document.getElementById('register-form');
    const showRegister = document.getElementById('show-register');
    const showLogin = document.getElementById('show-login');
    const loginMessage = document.getElementById('login-message');
    const registerMessage = document.getElementById('register-message');

    function openModal(mode = 'login') {
        if (!authModal) return;
        authModal.setAttribute('aria-hidden', 'false');
        authModal.style.display = 'flex';
        if (mode === 'login') { loginForm.classList.remove('hidden'); registerForm.classList.add('hidden'); }
        else { registerForm.classList.remove('hidden'); loginForm.classList.add('hidden'); }
    }

    function closeModal() {
        if (!authModal) return;
        authModal.setAttribute('aria-hidden', 'true');
        authModal.style.display = 'none';
        if (loginMessage) loginMessage.textContent = '';
        if (registerMessage) registerMessage.textContent = '';
        if (loginForm) loginForm.reset();
        if (registerForm) registerForm.reset();
    }

    if (btnOpenLogin) btnOpenLogin.addEventListener('click', () => openModal('login'));
    if (btnOpenRegister) btnOpenRegister.addEventListener('click', () => openModal('register'));
    if (authClose) authClose.addEventListener('click', closeModal);
    if (authModal) authModal.addEventListener('click', (e) => { if (e.target === authModal) closeModal(); });

    if (showRegister) showRegister.addEventListener('click', () => openModal('register'));
    if (showLogin) showLogin.addEventListener('click', () => openModal('login'));

    // Registro
    if (registerForm) {
        registerForm.addEventListener('submit', function (e) {
            e.preventDefault();
            registerMessage.textContent = 'Procesando...';
            registerMessage.className = 'auth-message';

            const formData = new FormData(registerForm);
            formData.append('action', 'register');

            // Validar contraseñas
            const pwd = formData.get('password');
            const pwdConfirm = formData.get('passwordConfirm');
            if (pwd !== pwdConfirm) {
                registerMessage.textContent = 'Las contraseñas no coinciden.';
                return;
            }

            fetch('index.php?controller=auth&action=api', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        registerMessage.textContent = data.message;
                        registerMessage.classList.add('success');
                        setTimeout(() => openModal('login'), 1500);
                    } else {
                        registerMessage.textContent = data.message;
                    }
                })
                .catch(err => {
                    console.error(err);
                    registerMessage.textContent = 'Error de conexión.';
                });
        });
    }

    // Login
    if (loginForm) {
        loginForm.addEventListener('submit', function (e) {
            e.preventDefault();
            loginMessage.textContent = 'Verificando...';

            const formData = new FormData(loginForm);
            formData.append('action', 'login');

            fetch('index.php?controller=auth&action=api', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        loginMessage.textContent = data.message;
                        loginMessage.classList.add('success');
                        // Recargar la página para actualizar el estado de la sesión
                        setTimeout(() => window.location.reload(), 1000);
                    } else {
                        loginMessage.textContent = data.message;
                    }
                })
                .catch(err => {
                    console.error(err);
                    loginMessage.textContent = 'Error de conexión.';
                });
        });
    }
}

