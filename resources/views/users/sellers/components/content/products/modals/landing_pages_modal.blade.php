{{-- Landing Pages Management Modal --}}
<div class="modal fade" id="landingPagesModal" tabindex="-1" aria-labelledby="landingPagesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0 pt-4 px-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar avatar-md rounded-3 text-white d-flex align-items-center justify-content-center shadow-sm"
                        style="background: linear-gradient(135deg, #B03882 0%, #7928ca 100%); width: 48px; height: 48px;">
                        <i class="fa-solid fa-wand-magic-sparkles fs-5"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-1" id="landingPagesModalLabel">
                            {{ __('dashboard.ai_landing_pages_title') }}
                        </h5>
                        <p class="text-muted small mb-0" id="landingProductSubtitle">
                            {{ __('dashboard.ai_landing_pages_desc') }}
                        </p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4">
                {{-- AI Credits Status Banner --}}
                <div class="card border-0 rounded-4 p-3 mb-4 shadow-2xs"
                    style="background: linear-gradient(135deg, rgba(176, 56, 130, 0.08) 0%, rgba(121, 40, 202, 0.08) 100%); border: 1px solid rgba(176, 56, 130, 0.2) !important;">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-white text-plum d-flex align-items-center justify-content-center shadow-xs"
                                style="width: 42px; height: 42px;">
                                <i class="fa-solid fa-coins fs-5"></i>
                            </div>
                            <div>
                                <span class="d-block text-muted small fw-bold">{{ __('dashboard.current_ai_credits') }}:</span>
                                <h4 class="mb-0 fw-bold text-plum">
                                    <span id="sellerAiCreditsBadge">0</span> <small class="fs-6 text-muted">{{ __('dashboard.points') }}</small>
                                </h4>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-white text-dark border px-3 py-2 rounded-pill fw-bold">
                                <i class="fa-solid fa-bolt text-warning me-1"></i> {{ __('dashboard.generation_cost', ['cost' => '<span id="generationCostBadge">10</span>']) }}
                            </span>
                            <a href="{{ route('seller.services.index') }}" class="btn btn-sm btn-plum rounded-pill px-3 py-1.5 fw-bold shadow-2xs">
                                <i class="fa-solid fa-plus me-1"></i> {{ __('dashboard.recharge_credits') }}
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Accordion: Generate New Landing Page --}}
                <div class="card border rounded-4 mb-4 shadow-2xs overflow-hidden">
                    <div class="card-header bg-white py-3 px-4 border-bottom-0 d-flex align-items-center justify-content-between cursor-pointer"
                        data-bs-toggle="collapse" data-bs-target="#generateFormCollapse" aria-expanded="true">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-sparkles text-plum"></i>
                            <h6 class="mb-0 fw-bold text-dark">{{ __('dashboard.generate_new_landing_page') }}</h6>
                        </div>
                        <span class="badge bg-light text-secondary rounded-pill"><i class="fa-solid fa-chevron-down"></i></span>
                    </div>

                    <div class="collapse show" id="generateFormCollapse">
                        <div class="card-body px-4 pt-0 pb-4">
                            <form id="generateLandingPageForm">
                                <input type="hidden" id="lpTargetProductId" name="product_id" value="">

                                {{-- Smart Description Extractor Preview --}}
                                <div id="sourceExtractorPreview" class="alert border rounded-3 p-2.5 mb-3 bg-light small d-none">
                                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                                        <span class="fw-bold text-dark">
                                            <i class="fa-solid fa-magnifying-glass-chart text-plum me-1"></i>
                                            {{ __('dashboard.source_extractor_title') }}:
                                        </span>
                                        <div class="d-flex flex-wrap gap-1.5" id="sourceExtractorBadges"></div>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small text-dark">
                                            {{ __('dashboard.generation_mode_label') }} <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-select rounded-3" name="generation_mode" id="lpGenerationMode" required>
                                            <option value="ai_enhanced" selected>{{ __('dashboard.generation_mode_ai') }}</option>
                                            <option value="local_extract">{{ __('dashboard.generation_mode_local') }}</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small text-dark">
                                            {{ __('dashboard.writing_tone_label') }}
                                        </label>
                                        <select class="form-select rounded-3" name="tone" id="lpTone">
                                            <option value="ar_standard" selected>{{ __('dashboard.tone_ar_standard') }}</option>
                                            <option value="ar_dz">{{ __('dashboard.tone_ar_dz') }}</option>
                                            <option value="fr">{{ __('dashboard.tone_fr') }}</option>
                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label fw-bold small text-dark">
                                            {{ __('dashboard.marketing_angle_label') }} <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-select rounded-3" name="marketing_angle" id="lpMarketingAngle" required>
                                            <option value="pain_relief" selected>{{ __('dashboard.angle_pain_relief') }}</option>
                                            <option value="gift">{{ __('dashboard.angle_gift') }}</option>
                                            <option value="luxury">{{ __('dashboard.angle_luxury') }}</option>
                                            <option value="savings">{{ __('dashboard.angle_savings') }}</option>
                                            <option value="speed">{{ __('dashboard.angle_speed') }}</option>
                                            <option value="general">{{ __('dashboard.angle_general') }}</option>
                                            <option value="custom">{{ __('dashboard.angle_custom') }}</option>
                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label fw-bold small text-dark">
                                            {{ __('dashboard.landing_template_label') }}
                                        </label>
                                        <select class="form-select rounded-3" name="template" id="lpTemplate">
                                            <option value="classic" selected>{{ __('dashboard.template_classic') }}</option>
                                            <option value="form_first_cod">{{ __('dashboard.template_form_first_cod') }}</option>
                                            <option value="luxury_dark">{{ __('dashboard.template_luxury_dark') }}</option>
                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label fw-bold small text-dark">
                                            {{ __('dashboard.primary_color_label') }}
                                        </label>
                                        <div class="input-group">
                                            <input type="color" class="form-control form-control-color rounded-start-3" name="primary_color" id="lpPrimaryColor" value="#B03882" style="max-width: 55px;">
                                            <input type="text" class="form-control rounded-end-3 bg-light" id="lpPrimaryColorText" value="#B03882" readonly dir="ltr">
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <label class="form-label fw-bold small text-dark">
                                            {{ __('dashboard.campaign_title_optional') }}
                                        </label>
                                        <input type="text" class="form-control rounded-3" name="title" id="lpCustomTitle"
                                            placeholder="{{ __('dashboard.campaign_title_placeholder') }}">
                                    </div>

                                    <div class="col-12" id="customPromptContainer" style="display: none;">
                                        <label class="form-label fw-bold small text-dark">
                                            {{ __('dashboard.custom_instructions_label') }}
                                        </label>
                                        <textarea class="form-control rounded-3" name="custom_prompt" id="lpCustomPrompt" rows="2"
                                            placeholder="{{ __('dashboard.custom_instructions_placeholder') }}"></textarea>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-check form-switch p-2.5 bg-light rounded-3 border d-flex align-items-center h-100">
                                            <input type="hidden" name="ab_enabled" value="0">
                                            <input class="form-check-input ms-0 me-3" type="checkbox" name="ab_enabled" id="lpAbEnabled" value="1" style="width: 2.2em; height: 1.2em;">
                                            <label class="form-check-label fw-bold small text-dark cursor-pointer mb-0" for="lpAbEnabled">
                                                <i class="fa-solid fa-flask text-primary me-1"></i>
                                                {{ __('dashboard.include_in_ab_test') }}
                                            </label>
                                        </div>
                                    </div>

                                    <div class="col-12 text-end pt-2">
                                        <button type="submit" class="btn btn-plum px-4 py-2 rounded-3 fw-bold shadow-sm" id="btnSubmitGenerateLp">
                                            <i class="fa-solid fa-wand-magic-sparkles me-1"></i> {{ __('dashboard.generate_landing_page_btn', ['cost' => 10]) }}
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Unified A/B Split Test Link Bar --}}
                <div id="abUnifiedUrlBox" class="alert border rounded-4 p-3 mb-3 d-none" style="background: rgba(13, 110, 253, 0.05); border-color: rgba(13, 110, 253, 0.2) !important;">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <div class="fw-bold text-primary small">
                                <i class="fa-solid fa-flask me-1"></i> {{ __('dashboard.ab_unified_link_title') }}
                            </div>
                            <div class="text-muted" style="font-size: 0.78rem;">{{ __('dashboard.ab_unified_link_desc') }}</div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <code id="abUnifiedUrlText" class="bg-white border px-2.5 py-1 rounded-2 small text-dark" dir="ltr"></code>
                            <button type="button" id="btnCopyAbUrl" class="btn btn-sm btn-primary rounded-2 copy-lp-link" data-url="">
                                <i class="fa-regular fa-copy"></i>
                            </button>
                            <a href="#" target="_blank" id="abUnifiedUrlLink" class="btn btn-sm btn-outline-primary rounded-2">
                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Existing Landing Pages Section --}}
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h6 class="fw-bold text-dark mb-0">
                        <i class="fa-solid fa-layer-group me-1 text-plum"></i> {{ __('dashboard.created_landing_pages') }}
                    </h6>
                    <span class="badge bg-light text-dark border px-2.5 py-1 rounded-pill fw-bold" id="lpCountBadge">0 {{ __('dashboard.page_unit') }}</span>
                </div>

                <div class="table-responsive border rounded-4 bg-white shadow-2xs">
                    <table class="table align-middle table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">{{ __('dashboard.landing_page_title_angle') }}</th>
                                <th>{{ __('dashboard.landing_page_link') }}</th>
                                <th class="text-center">{{ __('dashboard.conversion_rate_col') }}</th>
                                <th class="text-center">{{ __('dashboard.status') }}</th>
                                <th class="pe-3 text-end">{{ __('dashboard.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody id="landingPagesTableBody">
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <div class="spinner-border spinner-border-sm text-plum me-2" role="status"></div>
                                    {{ __('dashboard.loading_landing_pages') }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>
            <div class="modal-footer border-0 pt-0 px-4 pb-4">
                <button type="button" class="btn btn-light rounded-3 px-4 fw-bold" data-bs-dismiss="modal">{{ __('dashboard.close') }}</button>
            </div>
        </div>
    </div>
</div>

{{-- Edit Landing Page Modal --}}
<div class="modal fade" id="editLandingPageModal" tabindex="-1" aria-labelledby="editLandingPageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0 pt-4 px-4">
                <h5 class="modal-title fw-bold text-dark" id="editLandingPageModalLabel">
                    <i class="fa-solid fa-pen-to-square me-1 text-plum"></i> {{ __('dashboard.edit_landing_page_title') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="updateLandingPageForm">
                <div class="modal-body p-4" style="max-height: 72vh; overflow-y: auto;">
                    <input type="hidden" id="editLpId" name="id">

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-bold small text-dark">{{ __('dashboard.landing_page_internal_title') }} <span class="text-danger">*</span></label>
                            <input type="text" class="form-control rounded-3" id="editLpTitle" name="title" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-dark">{{ __('dashboard.publishing_status') }} <span class="text-danger">*</span></label>
                            <select class="form-select rounded-3" id="editLpStatus" name="status" required>
                                <option value="published">{{ __('dashboard.status_published') }}</option>
                                <option value="paused">{{ __('dashboard.status_paused') }}</option>
                                <option value="draft">{{ __('dashboard.status_draft') }}</option>
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold small text-dark">{{ __('dashboard.hero_headline') }} <span class="text-danger">*</span></label>
                            <input type="text" class="form-control rounded-3" id="editLpHeroHeadline" name="hero_headline" required>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold small text-dark">{{ __('dashboard.hero_subheadline') }}</label>
                            <textarea class="form-control rounded-3" id="editLpHeroSubheadline" name="hero_subheadline" rows="2"></textarea>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-dark">{{ __('dashboard.landing_template_label') }}</label>
                            <select class="form-select rounded-3" id="editLpTemplate" name="template">
                                <option value="classic">{{ __('dashboard.template_classic') }}</option>
                                <option value="form_first_cod">{{ __('dashboard.template_form_first_cod') }}</option>
                                <option value="luxury_dark">{{ __('dashboard.template_luxury_dark') }}</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-dark">{{ __('dashboard.primary_color_label') }}</label>
                            <div class="input-group">
                                <input type="color" class="form-control form-control-color rounded-start-3" id="editLpPrimaryColor" name="primary_color" value="#B03882" style="max-width: 55px;">
                                <input type="text" class="form-control rounded-end-3 bg-light" id="editLpPrimaryColorText" value="#B03882" readonly dir="ltr">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-dark">{{ __('dashboard.ab_weight_label') }}</label>
                            <input type="number" class="form-control rounded-3" id="editLpAbWeight" name="ab_weight" min="10" max="90" value="50">
                        </div>

                        <div class="col-md-8">
                            <label class="form-label fw-bold small text-dark">{{ __('dashboard.cta_button_text_label') }}</label>
                            <input type="text" class="form-control rounded-3" id="editLpCtaButtonText" name="cta_button_text" placeholder="{{ __('dashboard.cta_button_text_placeholder') }}">
                        </div>

                        <div class="col-md-4 d-flex align-items-end">
                            <div class="form-check form-switch p-2 bg-light rounded-3 border w-100 d-flex align-items-center">
                                <input type="hidden" name="ab_enabled" value="0">
                                <input class="form-check-input ms-0 me-2" type="checkbox" id="editLpAbEnabled" name="ab_enabled" value="1">
                                <label class="form-check-label small fw-bold mb-0" for="editLpAbEnabled">{{ __('dashboard.ab_test_active') }}</label>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold small text-dark mb-2">
                                <i class="fa-solid fa-arrows-up-down text-plum me-1"></i> {{ __('dashboard.blocks_order_visibility_label') }}
                            </label>
                            <input type="hidden" name="visible_sections[hero]" value="1">
                            <div id="editLpBlocksContainer" class="list-group rounded-3"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 px-4 pb-4">
                    <button type="button" class="btn btn-light rounded-3 px-4 fw-bold" data-bs-dismiss="modal">{{ __('dashboard.cancel') }}</button>
                    <button type="submit" class="btn btn-plum rounded-3 px-4 fw-bold" id="btnSaveEditLp">
                        <i class="fa-solid fa-floppy-disk me-1"></i> {{ __('dashboard.save_changes') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
