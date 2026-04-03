jQuery(document).ready(function($) {
    const $widgetContainer = $('.waleads-widget-container');
    const $ctaBubble = $('.waleads-cta-bubble');
    const $parentButton = $('.waleads-parent-button');
    const $singleButton = $('.waleads-button');
    const $leadModal = $('.waleads-lead-form-modal');
    const $agentModal = $('.waleads-agent-list-modal');
    const config = waleads_frontend_data;

    if ($widgetContainer.length) {
        setTimeout(function() {
            $widgetContainer.addClass('is-visible');
            if ($ctaBubble.length && config.cta_enabled) {
                let ctaDismissed = false;
                try {
                    ctaDismissed = (sessionStorage.getItem('waleads_cta_dismissed') === 'true');
                } catch (e) {}
                if (!ctaDismissed) {
                    $ctaBubble.addClass('is-visible');
                }
            }
        }, config.delay || 1000);
    }

    function hideCtaBubble() {
        if ($ctaBubble.hasClass('is-visible')) {
            $ctaBubble.addClass('is-hiding');
        }
    }

    $widgetContainer.on('click', '.waleads-cta-close', function() {
        hideCtaBubble();
        try {
            sessionStorage.setItem('waleads_cta_dismissed', 'true');
        } catch (e) {}
    });

    $parentButton.on('click', function() {
        $widgetContainer.toggleClass('is-open');
    });

    $widgetContainer.on('click', '.waleads-button, .waleads-whatsapp-action', function(e) {
        const $this = $(this);
        const hasLeadForm = $this.data('form-enabled');
        const hasAgentList = $this.data('agent-list-enabled');
        hideCtaBubble();
        if (hasLeadForm || hasAgentList) {
            e.preventDefault();
        }
        if (hasLeadForm) {
            $leadModal.addClass('is-visible');
        } else if (hasAgentList) {
            $agentModal.addClass('is-visible');
        }
        if (config.gtm_enabled) {
            window.dataLayer = window.dataLayer || [];
            window.dataLayer.push({'event': config.gtm_click_event_name, 'event_category': 'Waleads', 'event_action': 'WhatsApp Button Click'});
        }
    });

    $('.waleads-modal-overlay').on('click', function(e) {
        if (e.target === this) {
            $(this).removeClass('is-visible');
        }
    });
    $('.waleads-modal-content').on('click', '.waleads-modal-close', function() {
        $(this).closest('.waleads-modal-overlay').removeClass('is-visible');
    });

    $('#waleads-lead-form').on('submit', function(e) {
        e.preventDefault();
        const $form = $(this);
        const $submitButton = $form.find('.waleads-form-submit');
        const originalButtonText = $submitButton.text();
        const $whatsappButton = $('.waleads-whatsapp-action, .waleads-button');
        const hasAgentList = $whatsappButton.data('agent-list-enabled');
        $submitButton.text('Enviando...').prop('disabled', true);
        const formData = $form.serialize() + '&action=waleads_submit_lead&nonce=' + config.nonce;
        $.ajax({
            type: 'POST', url: config.ajax_url, data: formData,
            success: function(response) {
                if (response.success) {
                    if (config.gtm_enabled) { window.dataLayer.push({'event': config.gtm_lead_event_name}); }
                    const userMessage = $form.find('#waleads-message').val();
                    if (userMessage) {
                        const encodedMessage = encodeURIComponent(userMessage);
                        let mainHref = $whatsappButton.attr('href').split('?')[0];
                        if (mainHref !== '#') { $whatsappButton.attr('href', mainHref + '?text=' + encodedMessage); }
                        if (hasAgentList) {
                            $('.waleads-agent-item').each(function() {
                                let agentHref = $(this).attr('href').split('?')[0];
                                $(this).attr('href', agentHref + '?text=' + encodedMessage);
                            });
                        }
                    }
                    $leadModal.removeClass('is-visible');
                    $submitButton.text(originalButtonText).prop('disabled', false);
                    if (hasAgentList) {
                        $agentModal.addClass('is-visible');
                    } else {
                        const whatsappUrl = $whatsappButton.attr('href');
                        if (whatsappUrl && whatsappUrl !== '#') { window.open(whatsappUrl, '_blank'); }
                    }
                } else {
                    alert('Error: ' + response.data.message);
                    $submitButton.text(originalButtonText).prop('disabled', false);
                }
            },
            error: function() {
                alert('Ha ocurrido un error de conexión.');
                $submitButton.text(originalButtonText).prop('disabled', false);
            }
        });
    });
});