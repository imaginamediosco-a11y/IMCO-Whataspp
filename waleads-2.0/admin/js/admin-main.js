jQuery(document).ready(function($) {

    // Lógica para el cargador de imágenes de WordPress
    (function() {
        $('body').on('click', '.upload-image-button', function(e) {
            e.preventDefault();
            const button = $(this);
            const wrapper = button.closest('.image-uploader-wrapper');
            const hiddenInput = wrapper.find('.image-url');
            const previewContainer = wrapper.find('.image-preview');
            const removeButton = wrapper.find('.remove-image-button');

            const frame = wp.media({
                title: 'Seleccionar o Subir Imagen',
                button: { text: 'Usar esta imagen' },
                multiple: false
            });

            frame.on('select', function() {
                const attachment = frame.state().get('selection').first().toJSON();
                hiddenInput.val(attachment.url);
                previewContainer.html('<img src="' + attachment.url + '" style="max-width:150px;height:auto;margin-bottom:10px;">');
                removeButton.show();
            });

            frame.open();
        });

        $('body').on('click', '.remove-image-button', function(e) {
            e.preventDefault();
            const button = $(this);
            const wrapper = button.closest('.image-uploader-wrapper');
            const hiddenInput = wrapper.find('.image-url');
            const previewContainer = wrapper.find('.image-preview');
            hiddenInput.val('');
            previewContainer.html('');
            button.hide();
        });
    })();
    
    // Lógica para mostrar/ocultar secciones dependientes de un checkbox
    function toggleConditionalVisibility(checkbox, target) {
        if (checkbox.is(':checked')) {
            target.fadeIn(200);
        } else {
            target.fadeOut(200);
        }
    }

    // Aplicar lógica condicional a los elementos correspondientes
    $('body').on('change', 'input[name="waleads_design_settings[enable_schedule]"], .waleads-schedule-table input[type="checkbox"], .form-fields-manager input[name*="[enabled]"]', function() {
        const $this = $(this);
        if ($this.closest('.waleads-schedule-table').length) {
            toggleConditionalVisibility($this, $this.closest('tr').find('.time-range'));
        } else if ($this.closest('.form-fields-manager').length) {
            toggleConditionalVisibility($this, $this.closest('.field-controls').find('.required-control'));
        } else {
            toggleConditionalVisibility($this, $this.closest('form').find('.waleads-schedule-table'));
        }
    });
    // Disparar al cargar la página para establecer el estado inicial
    $('input[name="waleads_design_settings[enable_schedule]"]').trigger('change');
    $('.waleads-schedule-table input[type="checkbox"]').trigger('change');
    $('.form-fields-manager input[name*="[enabled]"]').trigger('change');

    // Lógica para mostrar/ocultar secciones de agentes en "Canales de Contacto"
    (function() {
        const modoContactoRadios = $('input[name="waleads_channels_settings[contact_mode]"]');
        if (!modoContactoRadios.length) return;
        const seccionAgenteUnico = $('h2:contains("Configuración de Agente Único")').next('table.form-table');
        const seccionMultiAgente = $('h2:contains("Gestión de Múltiples Agentes")').next('table.form-table');
        const opcionDisplayMulti = $('#multi_agent_display_mode_wrapper').closest('tr');
        
        function toggleModeSections() {
            const modoSeleccionado = $('input[name="waleads_channels_settings[contact_mode]"]:checked').val();
            seccionAgenteUnico.hide();
            seccionMultiAgente.hide();
            opcionDisplayMulti.hide();
            if (modoSeleccionado === 'single_agent') { 
                seccionAgenteUnico.fadeIn(200);
            } else if (modoSeleccionado === 'multi_agent') { 
                seccionMultiAgente.fadeIn(200);
                opcionDisplayMulti.fadeIn(200);
            }
        }
        toggleModeSections();
        modoContactoRadios.on('change', toggleModeSections);
    })();

    // Lógica para el repetidor de Agentes
    (function() {
        const container = $('#agents-repeater-container');
        if (!container.length) return;
        $('body').on('click', '.add-agent-row', function() {
            let newIndex = container.find('.agent-row').length ? Math.max(...container.find('.agent-row').map(function() { return $(this).data('index'); }).get()) + 1 : 0;
            let template = $('#tmpl-agent-row').html().replace(/__INDEX__/g, newIndex);
            $(template).appendTo(container).hide().fadeIn(300).find('.agent-body').slideDown();
        });
        container.on('click', '.remove-agent-row', function() { $(this).closest('.agent-row').fadeOut(300, function() { $(this).remove(); }); });
        container.on('click', '.agent-header', function() { $(this).siblings('.agent-body').slideToggle(200); $(this).parent('.agent-row').toggleClass('is-open'); });
        container.on('keyup', '.agent-name-input', function() {
            const $input = $(this); let newName = $input.val(); const $headerTitle = $input.closest('.agent-row').find('.agent-title-display');
            if (newName) { $headerTitle.text(newName); } else { $headerTitle.text('Nuevo Agente'); }
        });
    })();

    // Lógica para el repetidor de Preguntas
    (function() {
        const container = $('#questions-repeater-container');
        if (!container.length) return;
        $('body').on('click', '.add-question-row', function() {
            let template = $('#tmpl-question-row').html();
            $(template).appendTo(container).hide().fadeIn(300);
        });
        container.on('click', '.remove-question-row', function() { $(this).closest('.question-row').fadeOut(300, function() { $(this).remove(); }); });
    })();

    // Lógica para inicializar el Color Picker de WordPress
    if ($('.waleads-color-picker').length) {
        $('.waleads-color-picker').wpColorPicker();
    }

    // Lógica para Pestaña de Integraciones
    (function() {
        const providerSelect = $('select[name="waleads_integrations_settings[provider]"]');
        if (!providerSelect.length) return;
        const mailchimpSection = $('h2:contains("Ajustes de Mailchimp")').next('table.form-table');
        const brevoSection = $('h2:contains("Ajustes de Brevo")').next('table.form-table');
        
        function toggleProviderSections() {
            const selectedProvider = providerSelect.val();
            mailchimpSection.hide();
            brevoSection.hide();
            if (selectedProvider === 'mailchimp') {
                mailchimpSection.show();
            } else if (selectedProvider === 'brevo') {
                brevoSection.show();
            }
        }
        toggleProviderSections();
        providerSelect.on('change', toggleProviderSections);
    })();
});