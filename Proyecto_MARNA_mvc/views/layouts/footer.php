<footer>
    <section class="editable-wrapper" style="display:inline-block;">
        <?php if ($isAdmin): ?>
            <button class="fe-edit-btn" data-type="general" data-action="update"
                data-data='<?php echo json_encode(["section_key" => "footer_text", "content" => $general_content["footer_text"] ?? "© 2025 Marna. Todos los derechos reservados.", "inputType" => "text"]); ?>'
                style="position: relative; margin-right: 0.5rem;">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
            </button>
        <?php endif; ?>
        <p style="<?php echo $isAdmin ? 'cursor: pointer;' : ''; ?>" 
           <?php echo $isAdmin ? 'onclick="this.previousElementSibling.click();"' : ''; ?>>
            <?php echo htmlspecialchars($general_content['footer_text'] ?? '© 2025 Marna. Todos los derechos reservados.'); ?>
        </p>
    </section>
</footer>

    <!-- Modal / panel de autenticación -->
    <aside id="auth-modal" class="auth-modal" aria-hidden="true">
        <section class="auth-panel">
            <button id="auth-close" class="auth-close" aria-label="Cerrar">×</button>

            <section class="auth-forms">
                <!-- Formulario de login -->
                <form id="login-form" class="auth-form" aria-label="Iniciar sesión">
                    <h2>Iniciar sesión</h2>
                    <section class="form-group">
                        <label for="login-email">Email</label>
                        <input id="login-email" name="email" type="email" required>
                    </section>
                    <section class="form-group">
                        <label for="login-password">Contraseña</label>
                        <input id="login-password" name="password" type="password" required>
                    </section>
                    <section class="form-actions">
                        <button type="submit" class="cta-button">Entrar</button>
                        <button type="button" id="show-register" class="link-button">¿No tienes cuenta?
                            Regístrate</button>
                    </section>
                    <p id="login-message" class="auth-message" aria-live="polite"></p>
                </form>

                <!-- Formulario de registro -->
                <form id="register-form" class="auth-form hidden" aria-label="Registrarse">
                    <h2>Registrarse</h2>
                    <section class="form-group">
                        <label for="reg-name">Nombre</label>
                        <input id="reg-name" name="name" type="text" required>
                    </section>
                    <section class="form-group">
                        <label for="reg-email">Email</label>
                        <input id="reg-email" name="email" type="email" required>
                    </section>
                    <section class="form-group">
                        <label for="reg-password">Contraseña</label>
                        <input id="reg-password" name="password" type="password" required>
                    </section>
                    <section class="form-group">
                        <label for="reg-password-confirm">Confirmar contraseña</label>
                        <input id="reg-password-confirm" name="passwordConfirm" type="password" required>
                    </section>
                    <section class="form-actions">
                        <button type="submit" class="cta-button">Crear cuenta</button>
                        <button type="button" id="show-login" class="link-button">¿Ya tienes cuenta? Inicia
                            sesión</button>
                    </section>
                    <p id="register-message" class="auth-message" aria-live="polite"></p>
                </form>
            </section>
        </section>
    </aside>

    <!-- Modal de Contacto -->
    <aside id="contact-modal" class="auth-modal" aria-hidden="true" style="display: none;">
        <section class="auth-panel" style="max-width: 550px;">
            <button id="contact-close" class="auth-close" aria-label="Cerrar">×</button>
            
            <h2 style="margin-bottom: 0.5rem; color: #111827; font-size: 1.75rem;">Enviar Mensaje</h2>
            <p style="margin-bottom: 1.5rem; color: #6b7280; font-size: 0.95rem; line-height: 1.5;">
                Déjanos tu mensaje y te responderemos a tu correo electrónico lo antes posible.
            </p>
            
            <form id="contact-form" class="auth-form">
                <section class="form-group" style="margin-bottom: 1.25rem;">
                    <label for="contact-subject" style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: #374151; font-size: 0.95rem;">
                        Asunto <span style="color: #9ca3af; font-weight: 400;">(opcional)</span>
                    </label>
                    <input 
                        id="contact-subject" 
                        name="subject" 
                        type="text" 
                        placeholder="Ej: Consulta sobre servicios"
                        style="width: 100%; padding: 0.75rem 1rem; border: 1.5px solid #d1d5db; border-radius: 8px; font-size: 0.95rem; transition: all 0.2s; background: #f9fafb;"
                        onfocus="this.style.borderColor='#3b82f6'; this.style.background='#ffffff';"
                        onblur="this.style.borderColor='#d1d5db'; this.style.background='#f9fafb';">
                </section>
                
                <section class="form-group" style="margin-bottom: 1.5rem;">
                    <label for="contact-message" style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: #374151; font-size: 0.95rem;">
                        Mensaje <span style="color: #ef4444;">*</span>
                    </label>
                    <textarea 
                        id="contact-message" 
                        name="message" 
                        rows="6" 
                        required 
                        placeholder="Escribe tu mensaje aquí..."
                        style="width: 100%; padding: 0.75rem 1rem; border: 1.5px solid #d1d5db; border-radius: 8px; font-size: 0.95rem; resize: vertical; min-height: 140px; font-family: inherit; line-height: 1.6; transition: all 0.2s; background: #f9fafb;"
                        onfocus="this.style.borderColor='#3b82f6'; this.style.background='#ffffff';"
                        onblur="this.style.borderColor='#d1d5db'; this.style.background='#f9fafb';"></textarea>
                    <small style="display: block; margin-top: 0.5rem; color: #9ca3af; font-size: 0.85rem;">
                        Máximo 5000 caracteres
                    </small>
                </section>
                
                <section class="form-actions">
                    <button type="submit" class="cta-button" style="width: 100%; padding: 0.875rem 1.5rem; font-size: 1rem; font-weight: 600; border-radius: 8px; transition: all 0.2s;">
                        Enviar Mensaje
                    </button>
                </section>
                
                <p id="contact-message-feedback" class="auth-message" aria-live="polite" style="margin-top: 1rem; text-align: center; font-size: 0.9rem;"></p>
            </form>
        </section>
    </aside>

    <div id="n8n-chat"></div>

    <script type="module">
        import { createChat } from 'https://cdn.jsdelivr.net/npm/@n8n/chat/dist/chat.bundle.es.js';

        createChat({
            webhookUrl: 'https://tuasistenteia-n8n.fpsdoq.easypanel.host/webhook/619ef983-aab1-48cf-a029-b048d21de39d/chat', // <--- Poner URL real aquí
            webhookConfig: {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                }
            },
            target: '#n8n-chat',
            mode: 'window',
            chatInputKey: 'chatInput',
            chatSessionKey: 'sessionId',
            loadPreviousSession: true,
            showWelcomeScreen: false,
            initialMessages: [
                '¡Hola! 👋',
                'Soy Marnita. ¿En qué puedo ayudarte hoy?'
            ],
            i18n: {
                en: {
                    title: 'Agente Asistente',
                    subtitle: "Estamos aquí para ayudarte.",
                    getStarted: 'Nueva Conversación',
                    inputPlaceholder: 'Escribe tu pregunta...',
                },
            },
        });
    </script>
       
    <?php if ($isAdmin): ?>
        <script src="frontend_editor.js?v=<?php echo time(); ?>"></script>
    <?php endif; ?>
</body>

</html>