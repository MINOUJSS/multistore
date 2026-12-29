<script>
    let currentLandingPagesProductId = null;
    let tenantBaseStoreUrl = '';
    let baseGenerationCost = 10;

    // Color picker sync
    $(document).on('input', '#lpPrimaryColor', function() {
        $('#lpPrimaryColorText').val($(this).val());
    });
    $(document).on('input', '#editLpPrimaryColor', function() {
        $('#editLpPrimaryColorText').val($(this).val());
    });

    // Update submit button label based on generation mode (AI vs Free Local Extractor)
    $(document).on('change', '#lpGenerationMode', function() {
        const mode = $(this).val();
        if (mode === 'local_extract') {
            $('#btnSubmitGenerateLp').html('<i class="fa-solid fa-bolt me-1"></i> ' + @json(__('dashboard.generate_lp_free_btn')));
        } else {
            $('#btnSubmitGenerateLp').html('<i class="fa-solid fa-wand-magic-sparkles me-1"></i> ' + @json(__('dashboard.generate_landing_page_btn', ['cost' => '__COST__'])).replace('__COST__', baseGenerationCost));
        }
    });

    // Show custom prompt if custom angle is selected
    $(document).on('change', '#lpMarketingAngle', function() {
        if ($(this).val() === 'custom') {
            $('#customPromptContainer').slideDown(200);
        } else {
            $('#customPromptContainer').slideUp(200);
        }
    });

    // Open landing pages modal
    $(document).on('click', '.manage-landing-pages', function(e) {
        e.preventDefault();
        const productId = $(this).data('product-id');
        const productName = $(this).data('product-name');

        currentLandingPagesProductId = productId;
        $('#lpTargetProductId').val(productId);
        $('#landingProductSubtitle').text(@json(__('dashboard.manage_lps_for_product')) + ' ' + productName);

        $('#landingPagesTableBody').html(`
            <tr>
                <td colspan="5" class="text-center py-4 text-muted">
                    <div class="spinner-border spinner-border-sm text-plum me-2" role="status"></div>
                    {{ __('dashboard.fetching_lps_and_balance') }}
                </td>
            </tr>
        `);

        $('#landingPagesModal').modal('show');
        loadProductLandingPages(productId);
    });

    // Fetch landing pages & credits
    function loadProductLandingPages(productId) {
        $.ajax({
            url: `/seller-panel/product/${productId}/landing-pages`,
            type: 'GET',
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    baseGenerationCost = res.cost_per_generation ?? 10;
                    $('#sellerAiCreditsBadge').text(res.remaining_credits);
                    $('#generationCostBadge').text(baseGenerationCost);
                    tenantBaseStoreUrl = res.tenant_url || '';

                    // Update Unified A/B URL bar
                    if (res.ab_url && res.landing_pages && res.landing_pages.length > 0) {
                        $('#abUnifiedUrlText').text(res.ab_url.replace(/^https?:\/\//, ''));
                        $('#btnCopyAbUrl').attr('data-url', res.ab_url).data('url', res.ab_url);
                        $('#abUnifiedUrlLink').attr('href', res.ab_url);
                        $('#abUnifiedUrlBox').removeClass('d-none');
                    } else {
                        $('#abUnifiedUrlBox').addClass('d-none');
                    }

                    // Render Smart Description Extractor Preview
                    if (res.source_preview) {
                        const sp = res.source_preview;
                        let badges = '';
                        badges += sp.has_description
                            ? `<span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill"><i class="fa-solid fa-check me-1"></i>${@json(__('dashboard.source_desc_detected'))}</span>`
                            : `<span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill"><i class="fa-solid fa-circle-info me-1"></i>${@json(__('dashboard.source_desc_missing'))}</span>`;
                        badges += `<span class="badge bg-white text-dark border rounded-pill">${sp.bullets_count || 0} ${@json(__('dashboard.source_bullets_count'))}</span>`;
                        badges += `<span class="badge bg-white text-dark border rounded-pill">${sp.specs_count || 0} ${@json(__('dashboard.source_specs_count'))}</span>`;
                        if (sp.has_discount) {
                            badges += `<span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill"><i class="fa-solid fa-tag me-1"></i>${@json(__('dashboard.source_discount_active'))}</span>`;
                        }
                        $('#sourceExtractorBadges').html(badges);
                        $('#sourceExtractorPreview').removeClass('d-none');
                    } else {
                        $('#sourceExtractorPreview').addClass('d-none');
                    }

                    renderLandingPagesTable(res.landing_pages, res.winner_id || null);
                }
            },
            error: function(xhr) {
                $('#landingPagesTableBody').html(`
                    <tr>
                        <td colspan="5" class="text-center py-4 text-danger">
                            <i class="fa-solid fa-triangle-exclamation me-1"></i> {{ __('dashboard.failed_to_load_lps_try_later') }}
                        </td>
                    </tr>
                `);
            }
        });
    }

    // Render table rows
    function renderLandingPagesTable(pages, winnerId = null) {
        $('#lpCountBadge').text(pages.length + ' ' + @json(__('dashboard.page_unit')));

        if (!pages || pages.length === 0) {
            $('#landingPagesTableBody').html(`
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">
                        <i class="fa-solid fa-layer-group fa-2x mb-2 text-secondary d-block"></i>
                        {{ __('dashboard.no_lps_for_product_yet') }}<br>
                        <small class="text-muted">{{ __('dashboard.choose_angle_and_generate') }}</small>
                    </td>
                </tr>
            `);
            return;
        }

        let html = '';
        pages.forEach(function(page) {
            const publicUrl = page.public_url || `${tenantBaseStoreUrl}/lp/${page.slug}`;
            const displayUrl = publicUrl.replace(/^https?:\/\//, '');
            const angleName = getMarketingAngleTitle(page.marketing_angle);
            const templateLabel = getTemplateTitle(page.template || 'classic');
            const isPublished = page.status === 'published';
            const isAb = Boolean(page.ab_enabled);
            const isWinner = winnerId && page.id === winnerId && (page.orders_count > 0);
            const cr = typeof page.conversion_rate !== 'undefined' ? Number(page.conversion_rate).toFixed(1) : '0.0';
            const ordersCount = page.orders_count || 0;

            html += `
                <tr id="lp-row-${page.id}">
                    <td class="ps-3">
                        <div class="fw-bold text-dark fs-6 d-flex flex-wrap align-items-center gap-1">
                            <span>${escapeHtml(page.title)}</span>
                            ${isWinner ? `<span class="badge bg-warning-subtle text-warning border border-warning rounded-pill" style="font-size:0.7rem;">${@json(__('dashboard.ab_winner_badge'))}</span>` : ''}
                        </div>
                        <div class="d-flex flex-wrap gap-1 mt-1">
                            <span class="badge bg-light text-secondary border rounded-pill small">
                                <i class="fa-solid fa-bullseye me-1 text-plum"></i> ${angleName}
                            </span>
                            <span class="badge bg-light text-dark border rounded-pill small">
                                <i class="fa-solid fa-palette me-1 text-muted"></i> ${templateLabel}
                            </span>
                            <span class="badge ${isAb ? 'bg-primary-subtle text-primary border border-primary-subtle' : 'bg-light text-muted border'} rounded-pill small">
                                <i class="fa-solid fa-flask me-1"></i> ${isAb ? @json(__('dashboard.ab_test_active')) : @json(__('dashboard.ab_test_inactive'))}
                            </span>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-1">
                            <a href="${publicUrl}" target="_blank" class="text-plum fw-semibold text-truncate small d-inline-block" style="max-width: 210px;" title="${publicUrl}" dir="ltr">
                                ${escapeHtml(displayUrl)}
                            </a>
                            <button type="button" class="btn btn-sm btn-light border p-1 rounded-2 copy-lp-link" data-url="${publicUrl}" title="{{ __('dashboard.copy_link') }}">
                                <i class="fa-regular fa-copy"></i>
                            </button>
                            <a href="${publicUrl}" target="_blank" class="btn btn-sm btn-light border p-1 rounded-2 text-primary" title="{{ __('dashboard.preview_page') }}">
                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            </a>
                        </div>
                    </td>
                    <td class="text-center">
                        <div class="d-flex flex-column align-items-center gap-1">
                            <span class="badge bg-light text-dark border px-2 py-1 rounded-pill fw-semibold">
                                <i class="fa-regular fa-eye me-1 text-muted"></i> ${page.views_count} • ${ordersCount} ${@json(__('dashboard.orders_count_short'))}
                            </span>
                            <span class="badge ${Number(cr) > 0 ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-light text-muted border'} rounded-pill" style="font-size: 0.72rem;">
                                CR ${cr}%
                            </span>
                        </div>
                    </td>
                    <td class="text-center">
                        <span class="badge ${isPublished ? 'bg-success-subtle text-success border border-success' : 'bg-warning-subtle text-warning border border-warning'} px-2.5 py-1 rounded-pill fw-bold">
                            ${isPublished ? @json(__('dashboard.published')) : @json(__('dashboard.disabled'))}
                        </span>
                    </td>
                    <td class="pe-3 text-end text-nowrap">
                        <button type="button" class="btn btn-sm btn-outline-info rounded-2 px-2 py-1 sync-lp-product" data-id="${page.id}" title="{{ __('dashboard.sync_from_product') }}">
                            <i class="fa-solid fa-rotate"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-2 px-2 py-1 create-ab-variant" data-id="${page.id}" title="{{ __('dashboard.create_variant_b') }}">
                            <i class="fa-solid fa-code-branch"></i>
                        </button>
                        <button type="button" class="btn btn-sm ${isAb ? 'btn-primary' : 'btn-outline-primary'} rounded-2 px-2 py-1 toggle-ab-btn" data-id="${page.id}" title="{{ __('dashboard.toggle_ab_test') }}">
                            <i class="fa-solid fa-flask"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-warning rounded-2 px-2 py-1 promote-winner-btn" data-id="${page.id}" title="{{ __('dashboard.promote_winner') }}">
                            <i class="fa-solid fa-trophy"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-2 px-2 py-1 toggle-lp-status" data-id="${page.id}" title="${isPublished ? @json(__('dashboard.pause_publishing')) : @json(__('dashboard.enable_publishing'))}">
                            <i class="fa-solid ${isPublished ? 'fa-pause' : 'fa-play'}"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-plum rounded-2 px-2 py-1 edit-lp-btn" data-id="${page.id}" title="{{ __('dashboard.edit_content') }}">
                            <i class="fa-solid fa-pen"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-danger rounded-2 px-2 py-1 delete-lp-btn" data-id="${page.id}" title="{{ __('dashboard.delete') }}">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
        });

        $('#landingPagesTableBody').html(html);
    }

    function getTemplateTitle(template) {
        switch(template) {
            case 'form_first_cod': return @json(__('dashboard.template_form_first_cod'));
            case 'luxury_dark': return @json(__('dashboard.template_luxury_dark'));
            default: return @json(__('dashboard.template_classic'));
        }
    }

    function getMarketingAngleTitle(angle) {
        switch(angle) {
            case 'pain_relief': return @json(__('dashboard.angle_pain_relief'));
            case 'gift': return @json(__('dashboard.angle_gift'));
            case 'luxury': return @json(__('dashboard.angle_luxury'));
            case 'savings': return @json(__('dashboard.angle_savings'));
            case 'speed': return @json(__('dashboard.angle_speed'));
            case 'custom': return @json(__('dashboard.angle_custom'));
            default: return @json(__('dashboard.angle_general'));
        }
    }

    function escapeHtml(text) {
        if (!text) return '';
        return text.replace(/[&<>"']/g, function(m) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[m];
        });
    }

    // Copy URL to clipboard
    $(document).on('click', '.copy-lp-link', function() {
        const url = $(this).data('url');
        navigator.clipboard.writeText(url).then(() => {
            const btn = $(this);
            btn.html('<i class="fa-solid fa-check text-success"></i>');
            setTimeout(() => { btn.html('<i class="fa-regular fa-copy"></i>'); }, 2000);
        });
    });

    // Generate Form Submit
    $('#generateLandingPageForm').on('submit', function(e) {
        e.preventDefault();
        const productId = $('#lpTargetProductId').val();
        const btn = $('#btnSubmitGenerateLp');
        const originalHtml = btn.html();

        btn.prop('disabled', true).html(`
            <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
            {{ __('dashboard.writing_generating_lp_ai') }}
        `);

        $.ajax({
            url: `/seller-panel/product/${productId}/landing-pages/generate`,
            type: 'POST',
            data: $(this).serialize(),
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(res) {
                btn.prop('disabled', false).html(originalHtml);
                if (res.success) {
                    Swal.fire({
                        icon: 'success',
                        title: @json(__('dashboard.generated_success_rocket')),
                        text: res.message,
                        confirmButtonText: @json(__('dashboard.excellent')),
                        confirmButtonColor: '#B03882'
                    });

                    $('#lpCustomTitle').val('');
                    $('#lpCustomPrompt').val('');
                    $('#customPromptContainer').hide();
                    $('#lpMarketingAngle').val('pain_relief');

                    // Reload
                    loadProductLandingPages(productId);
                }
            },
            error: function(xhr) {
                btn.prop('disabled', false).html(originalHtml);
                let msg = @json(__('dashboard.error_generating_lp'));
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }
                Swal.fire({
                    icon: 'warning',
                    title: @json(__('dashboard.warning')),
                    text: msg,
                    confirmButtonText: @json(__('dashboard.ok')),
                    confirmButtonColor: '#B03882'
                });
            }
        });
    });

    // Toggle Status
    $(document).on('click', '.toggle-lp-status', function() {
        const id = $(this).data('id');
        $.ajax({
            url: `/seller-panel/landing-pages/${id}/toggle-status`,
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(res) {
                if (res.success) {
                    loadProductLandingPages(currentLandingPagesProductId);
                }
            }
        });
    });

    // Delete Landing Page
    $(document).on('click', '.delete-lp-btn', function() {
        const id = $(this).data('id');
        Swal.fire({
            title: @json(__('dashboard.confirm_delete_lp_title')),
            text: @json(__('dashboard.cannot_recover_lp_after_delete')),
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: @json(__('dashboard.yes_delete_page')),
            cancelButtonText: @json(__('dashboard.cancel'))
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/seller-panel/landing-pages/${id}/delete`,
                    type: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(res) {
                        if (res.success) {
                            $(`#lp-row-${id}`).fadeOut(300, function() { $(this).remove(); });
                            Swal.fire({
                                icon: 'success',
                                title: @json(__('dashboard.deleted_success')),
                                timer: 1500,
                                showConfirmButton: false
                            });
                        }
                    }
                });
            }
        });
    });

    // Sync Specifications & Gallery from Original Product
    $(document).on('click', '.sync-lp-product', function() {
        const id = $(this).data('id');
        const btn = $(this);
        btn.prop('disabled', true);
        $.ajax({
            url: `/seller-panel/landing-pages/${id}/sync-product`,
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(res) {
                btn.prop('disabled', false);
                if (res.success) {
                    Swal.fire({ icon: 'success', title: res.message, timer: 1600, showConfirmButton: false });
                    loadProductLandingPages(currentLandingPagesProductId);
                }
            },
            error: function() {
                btn.prop('disabled', false);
            }
        });
    });

    // Create A/B Variant B
    $(document).on('click', '.create-ab-variant', function() {
        const id = $(this).data('id');
        const btn = $(this);
        btn.prop('disabled', true);
        $.ajax({
            url: `/seller-panel/landing-pages/${id}/ab-variant`,
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(res) {
                btn.prop('disabled', false);
                if (res.success) {
                    Swal.fire({ icon: 'success', title: res.message, timer: 1800, showConfirmButton: false });
                    loadProductLandingPages(currentLandingPagesProductId);
                }
            },
            error: function() {
                btn.prop('disabled', false);
            }
        });
    });

    // Toggle A/B Participation
    $(document).on('click', '.toggle-ab-btn', function() {
        const id = $(this).data('id');
        $.ajax({
            url: `/seller-panel/landing-pages/${id}/toggle-ab`,
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(res) {
                if (res.success) {
                    loadProductLandingPages(currentLandingPagesProductId);
                }
            }
        });
    });

    // Promote Winner
    $(document).on('click', '.promote-winner-btn', function() {
        const id = $(this).data('id');
        Swal.fire({
            title: @json(__('dashboard.confirm_promote_winner_title')),
            text: @json(__('dashboard.confirm_promote_winner_desc')),
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#B03882',
            cancelButtonColor: '#6b7280',
            confirmButtonText: @json(__('dashboard.yes_promote_winner')),
            cancelButtonText: @json(__('dashboard.cancel'))
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/seller-panel/landing-pages/${id}/promote-winner`,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(res) {
                        if (res.success) {
                            Swal.fire({ icon: 'success', title: res.message, timer: 1600, showConfirmButton: false });
                            loadProductLandingPages(currentLandingPagesProductId);
                        }
                    }
                });
            }
        });
    });

    const lpBlockLabels = {
        hero: @json(__('dashboard.block_hero')),
        pain_points: @json(__('dashboard.block_pain_points')),
        benefits: @json(__('dashboard.block_benefits')),
        guarantees: @json(__('dashboard.block_guarantees')),
        testimonials: @json(__('dashboard.block_testimonials')),
        order_form: @json(__('dashboard.block_order_form')),
        faqs: @json(__('dashboard.block_faqs'))
    };

    function renderEditBlocksOrder(blocksOrder, visibleSections) {
        const defaultOrder = ['hero', 'pain_points', 'benefits', 'guarantees', 'testimonials', 'order_form', 'faqs'];
        const order = Array.isArray(blocksOrder) && blocksOrder.length ? blocksOrder : defaultOrder;
        const vis = visibleSections || {};
        let html = '';

        order.forEach(function(key) {
            if (!lpBlockLabels[key]) return;
            const checked = (key === 'hero' || vis[key] !== false);
            html += `
                <div class="list-group-item d-flex align-items-center justify-content-between py-2 px-3 lp-block-row" data-block="${key}">
                    <input type="hidden" name="blocks_order[]" value="${key}">
                    <div class="d-flex align-items-center gap-2">
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" ${key === 'hero' ? 'checked disabled' : `name="visible_sections[${key}]" value="1" ${checked ? 'checked' : ''}`}>
                        </div>
                        <span class="fw-semibold small text-dark">${lpBlockLabels[key]}</span>
                    </div>
                    <div class="btn-group btn-group-sm">
                        <button type="button" class="btn btn-light border move-block-up" title="Up"><i class="fa-solid fa-arrow-up"></i></button>
                        <button type="button" class="btn btn-light border move-block-down" title="Down"><i class="fa-solid fa-arrow-down"></i></button>
                    </div>
                </div>
            `;
        });
        $('#editLpBlocksContainer').html(html);
    }

    $(document).on('click', '.move-block-up', function() {
        const row = $(this).closest('.lp-block-row');
        const prev = row.prev('.lp-block-row');
        if (prev.length) row.insertBefore(prev);
    });

    $(document).on('click', '.move-block-down', function() {
        const row = $(this).closest('.lp-block-row');
        const next = row.next('.lp-block-row');
        if (next.length) row.insertAfter(next);
    });

    // Open Edit Modal
    $(document).on('click', '.edit-lp-btn', function() {
        const id = $(this).data('id');
        $.ajax({
            url: `/seller-panel/landing-pages/${id}/edit`,
            type: 'GET',
            success: function(res) {
                if (res.success && res.landing_page) {
                    const lp = res.landing_page;
                    const theme = lp.theme_settings || {};
                    const content = lp.content_json || {};
                    const color = theme.primary_color || '#B03882';

                    $('#editLpId').val(lp.id);
                    $('#editLpTitle').val(lp.title);
                    $('#editLpHeroHeadline').val(lp.hero_headline);
                    $('#editLpHeroSubheadline').val(lp.hero_subheadline);
                    $('#editLpStatus').val(lp.status);
                    $('#editLpTemplate').val(lp.template || theme.template || 'classic');
                    $('#editLpPrimaryColor').val(color);
                    $('#editLpPrimaryColorText').val(color);
                    $('#editLpCtaButtonText').val(content.cta_button_text || '');
                    $('#editLpAbEnabled').prop('checked', Boolean(lp.ab_enabled));
                    $('#editLpAbWeight').val(lp.ab_weight || 50);

                    renderEditBlocksOrder(theme.blocks_order, theme.visible_sections);

                    $('#editLandingPageModal').modal('show');
                }
            }
        });
    });

    // Submit Edit Form
    $('#updateLandingPageForm').on('submit', function(e) {
        e.preventDefault();
        const id = $('#editLpId').val();
        const btn = $('#btnSaveEditLp');
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> ' + @json(__('dashboard.saving_ellipsis')));

        $.ajax({
            url: `/seller-panel/landing-pages/${id}/update`,
            type: 'POST',
            data: $(this).serialize(),
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(res) {
                btn.prop('disabled', false).html('<i class="fa-solid fa-floppy-disk me-1"></i> ' + @json(__('dashboard.save_changes')));
                if (res.success) {
                    $('#editLandingPageModal').modal('hide');
                    Swal.fire({
                        icon: 'success',
                        title: @json(__('dashboard.updated_successfully')),
                        timer: 1500,
                        showConfirmButton: false
                    });
                    loadProductLandingPages(currentLandingPagesProductId);
                }
            },
            error: function() {
                btn.prop('disabled', false).html('<i class="fa-solid fa-floppy-disk me-1"></i> ' + @json(__('dashboard.save_changes')));
                Swal.fire({
                    icon: 'error',
                    title: @json(__('dashboard.error')),
                    text: @json(__('dashboard.error_saving_changes'))
                });
            }
        });
    });
</script>
