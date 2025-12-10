<main class="main">
        <!-- Sección de inicio/Hero -->
        <section id="inicio" class="section-hero">
            <article class="hero-content">
                <section class="hero-text">
                    <section class="editable-wrapper">
                        <?php if ($isAdmin): ?>
                            <button class="fe-edit-btn hidden-pencil" data-type="general" data-action="update" style="top:50%; right:-40px; transform:translateY(-50%);"
                                data-data='<?php echo json_encode(["section_key" => "hero_title", "content" => $general_content["hero_title"] ?? "Solución Empresarial Innovadora", "inputType" => "text"]); ?>'>
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                            </button>
                        <?php endif; ?>
                        <h1 class="hero-title"><?php echo htmlspecialchars($general_content['hero_title'] ?? 'Solución Empresarial Innovadora'); ?></h1>
                    </section>

                    <section class="editable-wrapper">
                        <?php if ($isAdmin): ?>
                            <button class="fe-edit-btn hidden-pencil" data-type="general" data-action="update" style="top:50%; right:-40px; transform:translateY(-50%);"
                                data-data='<?php echo json_encode(["section_key" => "hero_subtitle", "content" => $general_content["hero_subtitle"] ?? "Transformamos tu negocio con nuestra plataforma integral", "inputType" => "textarea"]); ?>'>
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                            </button>
                        <?php endif; ?>
                        <p class="hero-subtitle"><?php echo htmlspecialchars($general_content['hero_subtitle'] ?? 'Transformamos tu negocio con nuestra plataforma integral'); ?></p>
                    </section>

                    <button id="btnOpenContact" class="cta-button">Contactar</button>

                    <!-- Enlaces rápidos como links simples -->
                    <nav class="enlaces-rapidos">
                        <p class="enlaces-titulo">Enlaces rápidos:</p>
                        <nav class="enlaces-links">
                            <a href="#equipo" class="enlace-link">Equipo</a>
                            <a href="#empresa" class="enlace-link">Empresa</a>
                        </nav>
                    </nav>
                </section>
                <figure class="hero-image editable-wrapper">
                    <?php if ($isAdmin): ?>
                        <button class="fe-edit-btn hidden-pencil" data-type="general" data-action="update"
                            data-data='<?php echo json_encode(["section_key" => "hero_image", "content" => $general_content["hero_image"] ?? "imagenes/Imagen 1.png", "inputType" => "image"]); ?>'>
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                        </button>
                    <?php endif; ?>
                    <img src="<?php echo htmlspecialchars($general_content['hero_image'] ?? 'imagenes/Imagen 1.png'); ?>" alt="Solución empresarial">
                </figure>
            </article>
        </section>
    </main>

    <!-- Sección de funcionamiento -->
    <section id="funcionamiento" class="section funcionamiento">
        <h2 class="section-title">Cómo funciona nuestro sistema</h2>
        <article class="funcionamiento-content">
            <!-- Imagen en lugar del SVG -->
            <figure class="diagrama-imagen">
                <img src="imagenes/Imagen 2.jpeg" alt="Diagrama de funcionamiento del sistema">
            </figure>
            <ul class="etapas-list">
                <li class="etapa">
                    <section class="editable-wrapper">
                        <?php if ($isAdmin): ?>
                            <button class="fe-edit-btn hidden-pencil" data-type="general" data-action="update" style="top:0; right:0;"
                                data-data='<?php echo json_encode(["section_key" => "func_step1_title", "content" => $general_content["func_step1_title"] ?? "Captura de datos", "inputType" => "text"]); ?>'>
                                <svg viewBox="0 0 24 24" width="12" height="12" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                            </button>
                        <?php endif; ?>
                        <h3><?php echo htmlspecialchars($general_content['func_step1_title'] ?? 'Captura de datos'); ?></h3>
                    </section>
                    <section class="editable-wrapper">
                        <?php if ($isAdmin): ?>
                            <button class="fe-edit-btn hidden-pencil" data-type="general" data-action="update" style="top:0; right:0;"
                                data-data='<?php echo json_encode(["section_key" => "func_step1_desc", "content" => $general_content["func_step1_desc"] ?? "", "inputType" => "textarea"]); ?>'>
                                <svg viewBox="0 0 24 24" width="12" height="12" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                            </button>
                        <?php endif; ?>
                        <p><?php echo htmlspecialchars($general_content['func_step1_desc'] ?? 'Inicialmente, el cliente inicia una interacción comunicativa...'); ?></p>
                    </section>
                </li>
                <li class="etapa">
                    <section class="editable-wrapper">
                        <?php if ($isAdmin): ?>
                            <button class="fe-edit-btn hidden-pencil" data-type="general" data-action="update" style="top:0; right:0;"
                                data-data='<?php echo json_encode(["section_key" => "func_step2_title", "content" => $general_content["func_step2_title"] ?? "Procesamiento de la IA", "inputType" => "text"]); ?>'>
                                <svg viewBox="0 0 24 24" width="12" height="12" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                            </button>
                        <?php endif; ?>
                        <h3><?php echo htmlspecialchars($general_content['func_step2_title'] ?? 'Procesamiento de la IA'); ?></h3>
                    </section>
                    <section class="editable-wrapper">
                        <?php if ($isAdmin): ?>
                            <button class="fe-edit-btn hidden-pencil" data-type="general" data-action="update" style="top:0; right:0;"
                                data-data='<?php echo json_encode(["section_key" => "func_step2_desc", "content" => $general_content["func_step2_desc"] ?? "", "inputType" => "textarea"]); ?>'>
                                <svg viewBox="0 0 24 24" width="12" height="12" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                            </button>
                        <?php endif; ?>
                        <p><?php echo htmlspecialchars($general_content['func_step2_desc'] ?? 'El proceso comienza con la interacción del cliente...'); ?></p>
                    </section>
                </li>
                <li class="etapa">
                    <section class="editable-wrapper">
                        <?php if ($isAdmin): ?>
                            <button class="fe-edit-btn hidden-pencil" data-type="general" data-action="update" style="top:0; right:0;"
                                data-data='<?php echo json_encode(["section_key" => "func_step3_title", "content" => $general_content["func_step3_title"] ?? "Resultados", "inputType" => "text"]); ?>'>
                                <svg viewBox="0 0 24 24" width="12" height="12" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                            </button>
                        <?php endif; ?>
                        <h3><?php echo htmlspecialchars($general_content['func_step3_title'] ?? 'Resultados'); ?></h3>
                    </section>
                    <section class="editable-wrapper">
                        <?php if ($isAdmin): ?>
                            <button class="fe-edit-btn hidden-pencil" data-type="general" data-action="update" style="top:0; right:0;"
                                data-data='<?php echo json_encode(["section_key" => "func_step3_desc", "content" => $general_content["func_step3_desc"] ?? "", "inputType" => "textarea"]); ?>'>
                                <svg viewBox="0 0 24 24" width="12" height="12" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                            </button>
                        <?php endif; ?>
                        <p><?php echo htmlspecialchars($general_content['func_step3_desc'] ?? 'Por ultimo el resultado final consiste en la generación...'); ?></p>
                    </section>
                </li>
            </ul>
        </article>
    </section>

    <!-- Sección de Servicios (Dinámica) -->
    <section id="servicios" class="section servicios">
        <div style="display: flex; align-items: center; justify-content: center; gap: 1rem; margin-bottom: 1rem;">
            <h2 class="section-title" style="margin: 0;">Nuestros Servicios</h2>
            <?php if ($isAdmin): ?>
                <button class="section-edit-btn" onclick="openManagementPanel('services')" style="background: #3b82f6; color: white; border: none; padding: 0.5rem; border-radius: 50%; width: 36px; height: 36px; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                </button>
            <?php endif; ?>
        </div>
        <?php if ($isAdmin): ?>
            <section style="text-align:center; margin-bottom: 1.5rem;">
                <button class="fe-add-btn fe-edit-btn" data-type="service" data-action="create" style="position:static; width:auto; height:auto; border-radius:4px; padding:0.5rem 1rem;">+ Agregar Servicio</button>
            </section>
        <?php endif; ?>

        <section class="servicios-grid">
            <?php if (count($services) > 0): ?>
                <?php foreach ($services as $service): ?>
                <article class="servicio-card">
                    <?php if ($isAdmin): ?>
                        <button class="fe-edit-btn" data-type="service" data-action="update" 
                            data-data='<?php echo json_encode(["id" => $service["id"], "title" => $service["title"], "description" => $service["description"], "image_url" => $service["image_url"]]); ?>'>
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                        </button>
                    <?php endif; ?>
                    <figure class="servicio-icon">
                        <?php if (strpos($service['image_url'], '<svg') !== false): ?>
                             <!-- Si es código SVG directo -->
                             <!-- Si es código SVG directo (Sanitizado muy básicamente para evitar scripts) -->
                             <?php 
                                $svgContent = $service['image_url'];
                                // Eliminar scripts maliciosos básicos
                                $svgContent = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', "", $svgContent);
                                $svgContent = preg_replace('/on[a-z]+="[^"]*"/i', "", $svgContent);
                                echo $svgContent; 
                             ?>
                        <?php elseif ($service['image_url']): ?>
                             <!-- Si es una URL de imagen o path -->
                             <img src="<?php echo htmlspecialchars($service['image_url']); ?>" alt="Icono" style="width: 48px; height: 48px;">
                        <?php else: ?>
                             <!-- Icono por defecto -->
                             <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="48" height="48" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 17h-2v-2h2v2zm2.07-7.75l-.9.92C13.45 12.9 13 13.5 13 15h-2v-.5c0-1.1.45-2.1 1.17-2.83l1.24-1.26c.37-.36.59-.86.59-1.41 0-1.1-.9-2-2-2s-2 .9-2 2H8c0-2.21 1.79-4 4-4s4 1.79 4 4c0 .88-.36 1.68-.93 2.25z"/></svg>
                        <?php endif; ?>
                    </figure>
                    <h3><?php echo htmlspecialchars($service['title']); ?></h3>
                    <p><?php echo htmlspecialchars($service['description']); ?></p>
                </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align: center; width: 100%;">No hay servicios activos en este momento.</p>
            <?php endif; ?>
        </section>
    </section>



    <!-- Sección del equipo -->
    <section id="equipo" class="section equipo">
        <div style="display: flex; align-items: center; justify-content: center; gap: 1rem; margin-bottom: 1rem;">
            <h2 class="section-title" style="margin: 0;">Nuestro equipo</h2>
            <?php if ($isAdmin): ?>
                <button class="section-edit-btn" onclick="openManagementPanel('team')" style="background: #3b82f6; color: white; border: none; padding: 0.5rem; border-radius: 50%; width: 36px; height: 36px; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                </button>
            <?php endif; ?>
        </div>
        <?php if ($isAdmin): ?>
              <section style="text-align:center;">
                  <button class="fe-add-btn fe-edit-btn" data-type="developer" data-action="create" style="position:static; width:auto; height:auto; border-radius:4px; padding:0.5rem 1rem;">+ Agregar Miembro</button>
              </section>
        <?php endif; ?>
        <article class="equipo-grid">
            <?php if (count($developers) > 0): ?>
                <?php foreach ($developers as $dev): ?>
                <figure class="miembro">
                    <?php if ($isAdmin): ?>
                        <button class="fe-edit-btn" data-type="developer" data-action="update" 
                            data-data='<?php echo json_encode(["id" => $dev["id"], "name" => $dev["name"], "role" => $dev["role"], "bio" => $dev["bio"], "image_url" => $dev["image_url"]]); ?>'>
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                        </button>
                    <?php endif; ?>
                    <img src="<?php echo htmlspecialchars($dev['image_url']); ?>" alt="Foto de <?php echo htmlspecialchars($dev['name']); ?>">
                    <figcaption class="miembro-info">
                        <h3><?php echo htmlspecialchars($dev['name']); ?></h3>
                        <p class="miembro-rol"><?php echo htmlspecialchars($dev['role']); ?></p>
                        <p class="miembro-bio"><?php echo htmlspecialchars($dev['bio']); ?></p>
                        <section class="linkedin">
                            <svg class="linkedin-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M22.23 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.46c.98 0 1.77-.77 1.77-1.73V1.73C24 .77 23.21 0 22.23 0zM7.12 20.45H3.56V9h3.56v11.45zM5.34 7.51c-1.14 0-2.06-.92-2.06-2.06s.92-2.06 2.06-2.06 2.06.92 2.06 2.06-.92 2.06-2.06 2.06zM20.45 20.45h-3.56v-5.6c0-1.34-.03-3.06-1.87-3.06-1.87 0-2.16 1.46-2.16 2.97v5.69h-3.56V9h3.42v1.56h.05c.48-.91 1.66-1.87 3.42-1.87 3.66 0 4.34 2.41 4.34 5.54v6.22z" />
                            </svg>
                            <a href="#" target="_blank">linkedin.com</a>
                        </section>
                    </figcaption>
                </figure>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No hay miembros del equipo registrados.</p>
            <?php endif; ?>
        </article>
    </section>

    <section id="faq" class="container content">
        <div style="display: flex; align-items: center; justify-content: center; gap: 1rem; margin-bottom: 1rem;">
            <h2 class="section-title" style="margin: 0;">Preguntas frecuentes</h2>
            <?php if ($isAdmin): ?>
                <button class="section-edit-btn" onclick="openManagementPanel('faqs')" style="background: #3b82f6; color: white; border: none; padding: 0.5rem; border-radius: 50%; width: 36px; height: 36px; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                </button>
            <?php endif; ?>
        </div>
        <?php if ($isAdmin): ?>
              <section style="text-align:center;">
                  <button class="fe-add-btn fe-edit-btn" data-type="faq" data-action="create" style="position:static; width:auto; height:auto; border-radius:4px; padding:0.5rem 1rem;">+ Agregar FAQ</button>
              </section>
        <?php endif; ?>
        <section class="faq">
            <?php if (count($faqs) > 0): ?>
                <?php foreach ($faqs as $faq): ?>
                <article class="faq-item-wrapper" style="position:relative;">
                    <?php if ($isAdmin): ?>
                        <button class="fe-edit-btn" data-type="faq" data-action="update" style="top:5px; right:5px; width:24px; height:24px;"
                            data-data='<?php echo json_encode(["id" => $faq["id"], "question" => $faq["question"], "answer" => $faq["answer"]]); ?>'>
                            <svg viewBox="0 0 24 24" width="12" height="12" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                        </button>
                    <?php endif; ?>
                    <button class="faq-item">
                        <span class="q"><?php echo htmlspecialchars($faq['question']); ?></span>
                        <span class="a"><?php echo htmlspecialchars($faq['answer']); ?></span>
                    </button>
                </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No hay preguntas frecuentes disponibles.</p>
            <?php endif; ?>
        </section>
    </section>

    <!-- Sección de la empresa -->
    <section id="empresa" class="section empresa">
        <h2 class="section-title">Nuestra empresa</h2>
        <article class="empresa-content" style="display: flex; justify-content: center; align-items: center;">
            <section class="mision-vision <?php echo $isAdmin ? 'editable-section-border' : ''; ?>" style="max-width: 800px; text-align: center;">
                <?php if ($isAdmin): ?>
                    <button class="fe-edit-btn" data-type="general" data-action="update" 
                        data-data='<?php echo json_encode(["section_key" => "mission_text", "content" => $general_content["mission_text"] ?? ""]); ?>'
                        style="display: none;">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                    </button>
                <?php endif; ?>
                <h3 style="<?php echo $isAdmin ? 'cursor: pointer;' : ''; ?>" 
                    <?php echo $isAdmin ? 'onclick="this.previousElementSibling.click();"' : ''; ?>>
                    Misión y Visión
                </h3>
                <p style="<?php echo $isAdmin ? 'cursor: pointer;' : ''; ?>" 
                   <?php echo $isAdmin ? 'onclick="this.previousElementSibling.previousElementSibling.click();"' : ''; ?>>
                    <?php echo nl2br(htmlspecialchars($general_content['mission_text'] ?? 'Ser proveedores de SOLUCIONES Tecnológicas...')); ?>
                </p>
            </section>
        </article>
    </section>