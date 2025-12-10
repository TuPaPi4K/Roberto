// frontend_editor.js - Lógica para edición en el frontend

document.addEventListener('DOMContentLoaded', function () {
    // Crear el modal de edición dinámicamente si no existe
    if (!document.getElementById('editor-modal')) {
        createEditorModal();
    }

    const modal = document.getElementById('editor-modal');
    const form = document.getElementById('editor-form');
    const closeBtn = document.getElementById('editor-close');
    const msgArea = document.getElementById('editor-message');

    // Cerrar modal
    closeBtn.onclick = () => modal.classList.add('hidden');
    window.onclick = (e) => { if (e.target == modal) modal.classList.add('hidden'); }

    // Manejar envío del formulario
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        msgArea.textContent = 'Guardando...';
        msgArea.className = '';

        const formData = new FormData(form);

        fetch('index.php?controller=content&action=update', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    msgArea.textContent = data.message;
                    msgArea.className = 'success';
                    setTimeout(() => {
                        location.reload(); // Recargar para ver cambios
                    }, 1000);
                } else {
                    msgArea.textContent = 'Error: ' + data.message;
                    msgArea.className = 'error';
                }
            })
            .catch(err => {
                console.error(err);
                msgArea.textContent = 'Error de conexión.';
                msgArea.className = 'error';
            });
    });

    // Delegación de eventos para botones de editar
    document.body.addEventListener('click', function (e) {
        // Handle click on editable wrapper to toggle pencil
        if (e.target.closest('.editable-wrapper')) {
            const wrapper = e.target.closest('.editable-wrapper');
            // Toggle active class
            wrapper.classList.toggle('active');

            // Optional: Close others
            document.querySelectorAll('.editable-wrapper.active').forEach(w => {
                if (w !== wrapper) w.classList.remove('active');
            });
        }

        if (e.target.closest('.fe-edit-btn')) {
            const btn = e.target.closest('.fe-edit-btn');
            const type = btn.dataset.type;
            const action = btn.dataset.action || 'update';
            const data = JSON.parse(btn.dataset.data || '{}');

            openEditor(type, action, data);
            e.stopPropagation(); // Prevent wrapper toggle if button clicked
        }
    });

    function openEditor(type, action, data) {
        // Limpiar formulario
        form.innerHTML = '';
        msgArea.textContent = '';

        // Campos ocultos comunes
        addHiddenField('type', type);
        addHiddenField('action', action);
        if (data.id) addHiddenField('id', data.id);
        if (data.section_key) addHiddenField('section_key', data.section_key);

        // Generar campos según tipo
        const fieldsContainer = document.createElement('section');
        fieldsContainer.className = 'editor-fields';

        if (type === 'service') {
            document.getElementById('editor-title').textContent = action === 'create' ? 'Nuevo Servicio' : 'Editar Servicio';
            addTextField(fieldsContainer, 'title', 'Título', data.title || '');
            addTextArea(fieldsContainer, 'description', 'Descripción', data.description || '');
            addImageField(fieldsContainer, 'image', 'Icono/Imagen', data.image_url);
        }
        else if (type === 'faq') {
            document.getElementById('editor-title').textContent = action === 'create' ? 'Nueva Pregunta' : 'Editar Pregunta';
            addTextField(fieldsContainer, 'question', 'Pregunta', data.question || '');
            addTextArea(fieldsContainer, 'answer', 'Respuesta', data.answer || '');
        }
        else if (type === 'developer') {
            document.getElementById('editor-title').textContent = action === 'create' ? 'Nuevo Miembro' : 'Editar Miembro';
            addTextField(fieldsContainer, 'name', 'Nombre', data.name || '');
            addTextField(fieldsContainer, 'role', 'Rol', data.role || '');
            addTextArea(fieldsContainer, 'bio', 'Biografía', data.bio || '');
            addImageField(fieldsContainer, 'image', 'Foto', data.image_url);
        }
        else if (type === 'general') {
            document.getElementById('editor-title').textContent = 'Editar Contenido';
            const inputType = data.inputType || 'textarea';

            if (inputType === 'text') {
                addTextField(fieldsContainer, 'content', 'Contenido', data.content || '');
            } else if (inputType === 'image') {
                // Soporte para editar imágenes
                document.getElementById('editor-title').textContent = 'Cambiar Imagen';
                addImageField(fieldsContainer, 'content', 'Imagen', data.content);
            } else {
                addTextArea(fieldsContainer, 'content', 'Contenido', data.content || '', 10);
            }
        }

        form.appendChild(fieldsContainer);

        // Botón Guardar
        const submitBtn = document.createElement('button');
        submitBtn.type = 'submit';
        submitBtn.className = 'cta-button';
        submitBtn.textContent = 'Guardar Cambios';
        submitBtn.style.marginTop = '1rem';
        submitBtn.style.width = '100%';
        form.appendChild(submitBtn);

        // Si es edición, botón eliminar (excepto general)
        if (action === 'update' && type !== 'general') {
            const deleteBtn = document.createElement('button');
            deleteBtn.type = 'button';
            deleteBtn.className = 'delete-button';
            deleteBtn.textContent = 'Eliminar este elemento';
            deleteBtn.style.marginTop = '0.5rem';
            deleteBtn.onclick = () => {
                if (confirm('¿Estás seguro de eliminar esto?')) {
                    deleteItem(type, data.id);
                }
            };
            form.appendChild(deleteBtn);
        }

        modal.classList.remove('hidden');
    }

    function deleteItem(type, id) {
        const formData = new FormData();
        formData.append('type', type);
        formData.append('action', 'delete');
        formData.append('id', id);

        fetch('index.php?controller=content&action=update', { method: 'POST', body: formData })
            .then(r => r.json())
            .then(d => {
                if (d.success) location.reload();
                else alert(d.message);
            });
    }

    // Helpers para crear campos
    function addHiddenField(name, value) {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = name;
        input.value = value;
        form.appendChild(input);
    }

    function addTextField(parent, name, label, value) {
        const div = document.createElement('section');
        div.className = 'form-group';
        div.innerHTML = `<label>${label}</label><input type="text" name="${name}" value="${escapeHtml(value)}" required>`;
        parent.appendChild(div);
    }

    function addTextArea(parent, name, label, value, rows = 4) {
        const div = document.createElement('section');
        div.className = 'form-group';
        div.innerHTML = `<label>${label}</label><textarea name="${name}" rows="${rows}" required>${escapeHtml(value)}</textarea>`;
        parent.appendChild(div);
    }

    function addImageField(parent, name, label, currentUrl) {
        const div = document.createElement('section');
        div.className = 'form-group';
        let html = `<label>${label}</label>`;
        if (currentUrl) {
            html += `
                <section style="margin-bottom:5px; display:flex; align-items:center; gap:10px;">
                    <img src="${currentUrl}" style="height:50px; vertical-align:middle; border:1px solid #ddd; border-radius:4px;">
                    <span>
                        <span style="font-size:0.8rem; display:block;">Actual</span>
                        <label style="font-size:0.8rem; color:#d32f2f; cursor:pointer; font-weight:normal;">
                            <input type="checkbox" name="delete_image" value="1"> Eliminar imagen
                        </label>
                    </span>
                </section>`;
            addHiddenField('current_image', currentUrl);
        }
        html += `<input type="file" name="${name}" accept="image/*">`;
        div.innerHTML = html;
        parent.appendChild(div);
    }

    function escapeHtml(text) {
        if (!text) return '';
        return text
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    function createEditorModal() {
        const modalHtml = `
            <aside id="editor-modal" class="editor-modal hidden">
                <section class="editor-content">
                    <header class="editor-header">
                        <h3 id="editor-title">Editar</h3>
                        <button id="editor-close">&times;</button>
                    </header>
                    <form id="editor-form"></form>
                    <p id="editor-message"></p>
                </section>
            </aside>
        `;
        document.body.insertAdjacentHTML('beforeend', modalHtml);
    }
});
