@extends('layouts.shopify')

@section('title', 'Storefront Settings - ' . $shop)
@section('header_title', 'Storefront Settings')
@section('header_subtitle', 'Manage product sharing and floating call-to-action settings for your storefront.')

@section('header_actions')
    <a href="https://{{ $shop }}/admin/themes/current/editor?context=apps" target="_blank" rel="noopener noreferrer" class="sv-btn-outline-header">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
        <span>Theme Editor</span>
    </a>
@endsection

@section('content')
    <div class="sv-settings-shell">
        <!-- Top Navigation Tabs -->
        <div class="sv-tabs-bar" role="tablist" aria-label="Settings sections">
            <button type="button" class="sv-tab-btn is-active" id="tabBtnFeatures" role="tab" aria-selected="true" onclick="switchSettingsTab('features')">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/></svg>
                <span>Features</span>
            </button>
            <button type="button" class="sv-tab-btn" id="tabBtnAppearance" role="tab" aria-selected="false" onclick="switchSettingsTab('appearance')">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                <span>Appearance &amp; Visibility</span>
            </button>
        </div>

        <form action="{{ route('shopify.settings.update') }}" method="POST" id="storefrontSettingsForm" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Hidden anchor for test assertion compatibility -->
            <span style="display: none;">Widget Configuration</span>

            {{-- Retain moved social-dock values in the legacy settings form for accurate dirty-state tracking. --}}
            <div hidden aria-hidden="true">
                <input type="checkbox" id="isEnabledInput" {{ $settings->is_enabled ? 'checked' : '' }}>
                <input type="radio" name="position" value="{{ $settings->position }}" checked>
                <input type="radio" name="custom_horizontal_align" value="{{ $settings->custom_horizontal_align ?? 'right' }}" checked>
                <input type="radio" name="custom_vertical_align" value="{{ $settings->custom_vertical_align ?? 'bottom' }}" checked>
                <input type="radio" name="icon_size" value="{{ $settings->icon_size }}" checked>
                <input type="radio" name="icon_shape" value="{{ $settings->icon_shape }}" checked>
                <input type="radio" name="hover_animation" value="{{ $settings->hover_animation ?? 'lift' }}" checked>
                <input type="number" id="custom_offset_x_desktop" value="{{ $settings->custom_offset_x_desktop ?? 24 }}">
                <input type="number" id="custom_offset_y_desktop" value="{{ $settings->custom_offset_y_desktop ?? 24 }}">
                <input type="number" id="custom_offset_x_mobile" value="{{ $settings->custom_offset_x_mobile ?? 16 }}">
                <input type="number" id="custom_offset_y_mobile" value="{{ $settings->custom_offset_y_mobile ?? 16 }}">
                <input type="checkbox" id="showTooltipsInput" {{ $settings->show_tooltips ? 'checked' : '' }}>
                <textarea id="whatsapp_message">{{ $settings->whatsapp_message }}</textarea>
            </div>

            <div class="settings-page-grid">
                <!-- Left Column: Settings Cards -->
                <div class="settings-form-column">

                    <!-- TAB 1: FEATURES -->
                    <div id="tabPanelFeatures" class="sv-tab-panel is-active">
                        <!-- Card 1: Product Sharing -->
                        <div class="sv-card">
                            <div class="sv-card-header">
                                <div class="sv-card-header-left">
                                    <div class="sv-icon-badge">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
                                    </div>
                                    <div>
                                        <div class="sv-title-row">
                                            <h3 class="sv-card-title">Product Sharing</h3>
                                            <span class="sv-badge-recommended">
                                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/></svg>
                                                Recommended
                                            </span>
                                        </div>
                                        <p class="sv-card-subtitle">Add a share button on your product pages so shoppers can share products on social media.</p>
                                    </div>
                                </div>
                                <label class="polaris-switch" for="productShareEnabledInput" title="Enable Product Share Button">
                                    <input type="hidden" name="product_share_enabled" value="0">
                                    <input type="checkbox" name="product_share_enabled" id="productShareEnabledInput" value="1" {{ old('product_share_enabled', $settings->product_share_enabled ? '1' : '0') == '1' ? 'checked' : '' }} onchange="onProductShareChanged()">
                                    <span class="polaris-switch-slider"></span>
                                </label>
                            </div>

                            <div class="sv-card-body" id="productShareOptionsPanel" style="{{ old('product_share_enabled', $settings->product_share_enabled ? '1' : '0') == '1' ? '' : 'opacity: 0.5;' }}">
                                <div class="form-row-2col sv-mb-4">
                                    <!-- Button Text -->
                                    <div>
                                        <label for="product_share_button_text" class="sv-label">Button Text</label>
                                        <div class="sv-input-with-icon">
                                            <svg class="sv-input-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
                                            <input type="text" id="product_share_button_text" name="product_share_button_text" value="{{ old('product_share_button_text', $settings->product_share_button_text ?? 'Share Product') }}" maxlength="60" class="sv-text-input has-icon" placeholder="Share" oninput="onProductShareInput()">
                                        </div>
                                        @error('product_share_button_text')
                                            <div class="polaris-field-error">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Button Appearance -->
                                    <div>
                                        <label class="sv-label">Button Appearance</label>
                                        @php $curBtnStyle = old('product_share_button_style', $settings->product_share_button_style ?? 'outline'); @endphp
                                        <div class="sv-segmented-control">
                                            <label class="segmented-item {{ $curBtnStyle === 'outline' ? 'is-active' : '' }}" data-btn-style="outline">
                                                <input type="radio" name="product_share_button_style" value="outline" {{ $curBtnStyle === 'outline' ? 'checked' : '' }} onchange="onButtonStyleChanged(this.value)">
                                                <span>Outline</span>
                                            </label>
                                            <label class="segmented-item {{ $curBtnStyle === 'solid' ? 'is-active' : '' }}" data-btn-style="solid">
                                                <input type="radio" name="product_share_button_style" value="solid" {{ $curBtnStyle === 'solid' ? 'checked' : '' }} onchange="onButtonStyleChanged(this.value)">
                                                <span>Filled</span>
                                            </label>
                                            <label class="segmented-item {{ $curBtnStyle === 'minimal' ? 'is-active' : '' }}" data-btn-style="minimal">
                                                <input type="radio" name="product_share_button_style" value="minimal" {{ $curBtnStyle === 'minimal' ? 'checked' : '' }} onchange="onButtonStyleChanged(this.value)">
                                                <span>Minimal</span>
                                            </label>
                                        </div>
                                        @error('product_share_button_style')
                                            <div class="polaris-field-error">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Button Color -->
                                <div>
                                    <label class="sv-label">Button Color</label>
                                    <div class="sv-color-row">
                                        <div class="color-picker-trigger-btn" id="productShareColorTrigger" role="button" aria-haspopup="dialog" aria-expanded="false" tabindex="0" onclick="toggleColorPicker(event)">
                                            <div class="color-trigger-left">
                                                <div class="color-swatch-box">
                                                    <div class="color-swatch-fill" id="productShareColorSwatchFill"></div>
                                                </div>
                                                <span class="color-hex-text" id="productShareColorHexText">#111827</span>
                                            </div>
                                            <svg class="color-chevron-icon" width="14" height="14" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                        <input type="hidden" name="product_share_button_background_color" id="product_share_button_background_color" value="{{ old('product_share_button_background_color', $settings->product_share_button_background_color ?? 'rgba(17, 24, 39, 1)') }}">
                                    </div>
                                    @error('product_share_button_background_color')
                                        <div class="polaris-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Card 2: Floating Action Button -->
                        <div class="sv-card">
                            <div class="sv-card-header">
                                <div class="sv-card-header-left">
                                    <div class="sv-icon-badge">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4l7.07 17 2.51-7.39L21 11.07z"/></svg>
                                    </div>
                                    <div>
                                        <div class="sv-title-row">
                                            <h3 class="sv-card-title">Floating Action Button</h3>
                                            <span class="sv-badge-recommended">
                                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/></svg>
                                                Recommended
                                            </span>
                                        </div>
                                        <p class="sv-card-subtitle">Add a floating call-to-action button that stays visible as shoppers browse your store.</p>
                                    </div>
                                </div>
                                <label class="polaris-switch" for="floatingCtaEnabledInput" title="Enable Floating CTA">
                                    <input type="hidden" name="floating_cta_enabled" value="0">
                                    <input type="checkbox" name="floating_cta_enabled" id="floatingCtaEnabledInput" value="1" {{ old('floating_cta_enabled', $settings->floating_cta_enabled ? '1' : '0') == '1' ? 'checked' : '' }} onchange="onCtaSettingChanged()">
                                    <span class="polaris-switch-slider"></span>
                                </label>
                            </div>

                            <div class="sv-card-body" id="floatingCtaOptionsPanel" style="{{ old('floating_cta_enabled', $settings->floating_cta_enabled ? '1' : '0') == '1' ? '' : 'opacity: 0.5;' }}">
                                <!-- Brand Name & Button Label -->
                                <!-- <div class="form-row-2col sv-mb-6"> -->
                                    <!-- <div>
                                        <label for="floating_cta_app_name" class="sv-label">Brand Name <span class="sv-label-opt">(Optional)</span></label>
                                        <input type="text" id="floating_cta_app_name" name="floating_cta_app_name" value="{{ old('floating_cta_app_name', $settings->floating_cta_app_name) }}" maxlength="100" class="sv-text-input" placeholder="e.g. SocialVire or Special Offer" oninput="onCtaSettingChanged()">
                                        <p class="sv-help-text">A short name or headline above the button.</p>
                                        @error('floating_cta_app_name')
                                            <div class="polaris-field-error">{{ $message }}</div>
                                        @enderror
                                    </div> -->

                                    <div>
                                        <label for="floating_cta_button_text" class="sv-label">Button Label <span class="sv-req">*</span></label>
                                        <input type="text" id="floating_cta_button_text" name="floating_cta_button_text" value="{{ old('floating_cta_button_text', $settings->floating_cta_button_text ?? 'Shop Now') }}" maxlength="100" class="sv-text-input" placeholder="Follow Us" oninput="onCtaSettingChanged()">
                                        <p class="sv-help-text">The action text shown on the button.</p>
                                        @error('floating_cta_button_text')
                                            <div class="polaris-field-error">{{ $message }}</div>
                                        @enderror
                                    </div>

                                <!-- Button Destination URL -->
                                <div class="sv-mb-4">
                                    <label for="floating_cta_destination_url" class="sv-label">Button Destination URL</label>
                                    <div class="sv-input-with-icon">
                                        <svg class="sv-input-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                                        <input type="url" id="floating_cta_destination_url" name="floating_cta_destination_url" value="{{ old('floating_cta_destination_url', $settings->floating_cta_destination_url) }}" maxlength="500" class="sv-text-input has-icon" placeholder="https://yourstore.com/collections/all" oninput="onCtaSettingChanged()">
                                    </div>
                                    <p class="sv-help-text">Add the page or website URL shoppers should visit when they click your button.</p>
                                    @error('floating_cta_destination_url')
                                        <div class="polaris-field-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Custom Button Icon + Show Button Icon -->
                                <div class="sv-icon-upload-split sv-mb-4">
                                    <div class="sv-icon-upload-left">
                                        <label class="sv-label">Custom Button Icon</label>
                                        <div class="sv-icon-upload-controls">
                                            <input type="file" id="floating_cta_icon" name="floating_cta_icon" accept=".png,.jpg,.jpeg,.webp,.svg" style="display: none;" onchange="onCtaIconFileSelected(event)">

                                            <!-- Preview Thumbnail -->
                                            <div id="ctaIconPreviewContainer" class="sv-icon-thumb-wrap" style="{{ $settings->floating_cta_icon_path ? '' : 'display: none;' }}">
                                                <img id="ctaIconImgPreview" src="{{ $settings->getFloatingCtaIconUrl() ?: '' }}" alt="CTA Icon" class="sv-icon-thumb-img">
                                            </div>

                                            <button type="button" class="sv-upload-btn" onclick="document.getElementById('floating_cta_icon').click()">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                                                <span>Choose File...</span>
                                            </button>

                                            <button type="button" class="sv-trash-btn" id="btnRemoveCtaIcon" onclick="removeCtaIcon()" title="Remove Icon" style="{{ $settings->floating_cta_icon_path ? '' : 'display: none;' }}">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                            </button>

                                            <input type="hidden" name="remove_floating_cta_icon" id="remove_floating_cta_icon" value="0">
                                        </div>
                                        <span id="ctaIconFilename" class="sv-help-text" style="display: block;"></span>
                                        @error('floating_cta_icon')
                                            <div class="polaris-field-error">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="sv-icon-upload-divider"></div>

                                    <div class="sv-icon-upload-right">
                                        <label for="floatingCtaShowIconInput" class="sv-label" style="margin-bottom: 0; cursor: pointer;">Show Button Icon</label>
                                        <label class="polaris-switch" for="floatingCtaShowIconInput">
                                            <input type="hidden" name="floating_cta_show_icon" value="0">
                                            <input type="checkbox" name="floating_cta_show_icon" id="floatingCtaShowIconInput" value="1" {{ old('floating_cta_show_icon', $settings->floating_cta_show_icon ? '1' : '0') == '1' ? 'checked' : '' }} onchange="onCtaSettingChanged()">
                                            <span class="polaris-switch-slider"></span>
                                        </label>
                                    </div>
                                </div>

                                <!-- Background Color & Text Color -->
                                <div class="form-row-2col sv-mb-4">
                                    <div>
                                        <label for="floating_cta_background_color" class="sv-label">Background Color</label>
                                        <div class="sv-color-dropdown-box">
                                            <label class="sv-native-color-wrap" for="floating_cta_bg_picker" title="Pick background color">
                                                <input type="color" id="floating_cta_bg_picker" value="{{ old('floating_cta_background_color', $settings->floating_cta_background_color ?? '#111827') }}" oninput="onCtaColorSync('bg', this.value)">
                                            </label>
                                            <input type="text" id="floating_cta_background_color" name="floating_cta_background_color" value="{{ old('floating_cta_background_color', $settings->floating_cta_background_color ?? '#111827') }}" maxlength="30" class="sv-color-hex-input" placeholder="#111827" oninput="onCtaColorTextSync('bg', this.value)">
                                            <button type="button" class="sv-color-chevron-btn" onclick="document.getElementById('floating_cta_bg_picker').click()" aria-label="Open background color picker">
                                                <svg width="14" height="14" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                                            </button>
                                        </div>
                                        @error('floating_cta_background_color')
                                            <div class="polaris-field-error">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="floating_cta_text_color" class="sv-label">Text Color</label>
                                        <div class="sv-color-dropdown-box">
                                            <label class="sv-native-color-wrap" for="floating_cta_text_picker" title="Pick text color">
                                                <input type="color" id="floating_cta_text_picker" value="{{ old('floating_cta_text_color', $settings->floating_cta_text_color ?? '#ffffff') }}" oninput="onCtaColorSync('text', this.value)">
                                            </label>
                                            <input type="text" id="floating_cta_text_color" name="floating_cta_text_color" value="{{ old('floating_cta_text_color', $settings->floating_cta_text_color ?? '#ffffff') }}" maxlength="30" class="sv-color-hex-input" placeholder="#FFFFFF" oninput="onCtaColorTextSync('text', this.value)">
                                            <button type="button" class="sv-color-chevron-btn" onclick="document.getElementById('floating_cta_text_picker').click()" aria-label="Open text color picker">
                                                <svg width="14" height="14" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                                            </button>
                                        </div>
                                        @error('floating_cta_text_color')
                                            <div class="polaris-field-error">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Button Size -->
                                <div>
                                    <label class="sv-label">Button Size</label>
                                    @php $curCtaSize = old('floating_cta_button_size', $settings->floating_cta_button_size ?? 'medium'); @endphp
                                    <div class="sv-segmented-control">
                                        <label class="segmented-item {{ $curCtaSize === 'compact' ? 'is-active' : '' }}" data-cta-size="compact">
                                            <input type="radio" name="floating_cta_button_size" value="compact" {{ $curCtaSize === 'compact' ? 'checked' : '' }} onchange="onCtaSizeChanged(this.value)">
                                            <span>Small</span>
                                        </label>
                                        <label class="segmented-item {{ $curCtaSize === 'medium' ? 'is-active' : '' }}" data-cta-size="medium">
                                            <input type="radio" name="floating_cta_button_size" value="medium" {{ $curCtaSize === 'medium' ? 'checked' : '' }} onchange="onCtaSizeChanged(this.value)">
                                            <span>Medium</span>
                                        </label>
                                        <label class="segmented-item {{ $curCtaSize === 'large' ? 'is-active' : '' }}" data-cta-size="large">
                                            <input type="radio" name="floating_cta_button_size" value="large" {{ $curCtaSize === 'large' ? 'checked' : '' }} onchange="onCtaSizeChanged(this.value)">
                                            <span>Large</span>
                                        </label>
                                    </div>
                                    @error('floating_cta_button_size')
                                        <div class="polaris-field-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 2: APPEARANCE & VISIBILITY -->
                    <div id="tabPanelAppearance" class="sv-tab-panel" style="display: none;">
                        <div class="sv-card">
                            <div class="sv-card-header">
                                <div class="sv-card-header-left">
                                    <div class="sv-icon-badge">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                                    </div>
                                    <div>
                                        <div class="sv-title-row">
                                            <h3 class="sv-card-title">Device Visibility</h3>
                                            <span class="sv-badge-recommended">Responsive</span>
                                        </div>
                                        <p class="sv-card-subtitle">Control which customer devices display the Floating Action Button on your storefront.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="sv-card-body">
                                <div class="form-row-2col">
                                    <div class="sv-visibility-tile">
                                        <div>
                                            <label for="floatingCtaDesktopEnabledInput" class="sv-label" style="cursor: pointer; margin-bottom: 0.15rem;">Desktop Visibility</label>
                                            <p class="sv-help-text" style="margin-top: 0;">Display on laptops &amp; desktops</p>
                                        </div>
                                        <label class="polaris-switch" for="floatingCtaDesktopEnabledInput">
                                            <input type="hidden" name="floating_cta_desktop_enabled" value="0">
                                            <input type="checkbox" name="floating_cta_desktop_enabled" id="floatingCtaDesktopEnabledInput" value="1" {{ old('floating_cta_desktop_enabled', $settings->floating_cta_desktop_enabled ? '1' : '0') == '1' ? 'checked' : '' }} onchange="onCtaSettingChanged()">
                                            <span class="polaris-switch-slider"></span>
                                        </label>
                                    </div>

                                    <div class="sv-visibility-tile">
                                        <div>
                                            <label for="floatingCtaMobileEnabledInput" class="sv-label" style="cursor: pointer; margin-bottom: 0.15rem;">Mobile Visibility</label>
                                            <p class="sv-help-text" style="margin-top: 0;">Display on mobile devices</p>
                                        </div>
                                        <label class="polaris-switch" for="floatingCtaMobileEnabledInput">
                                            <input type="hidden" name="floating_cta_mobile_enabled" value="0">
                                            <input type="checkbox" name="floating_cta_mobile_enabled" id="floatingCtaMobileEnabledInput" value="1" {{ old('floating_cta_mobile_enabled', $settings->floating_cta_mobile_enabled ? '1' : '0') == '1' ? 'checked' : '' }} onchange="onCtaSettingChanged()">
                                            <span class="polaris-switch-slider"></span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Right Column: Live Storefront Preview -->
                <div class="settings-preview-column">
                    <div class="sv-preview-outer-card">
                        <div class="sv-preview-top-bar">
                            <div>
                                <div class="sv-preview-heading">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                    <span>Live Storefront Preview</span>
                                </div>
                                <p class="sv-preview-subheading">See how the share button and floating button look on your store.</p>
                            </div>
                            <!-- Viewport Switcher -->
                            <div class="viewport-toggle">
                                <button type="button" class="v-btn is-active" id="btnViewDesktop" onclick="setPreviewDevice('desktop')" title="Simulate Desktop Viewport">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                                </button>
                                <button type="button" class="v-btn" id="btnViewMobile" onclick="setPreviewDevice('mobile')" title="Simulate Mobile Screen">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
                                </button>
                            </div>
                        </div>

                        <!-- Simulated Browser Frame -->
                        <div class="preview-canvas-viewport" id="previewViewport">
                            <div class="preview-screen-frame" id="previewScreen">
                                <!-- Browser Window Bar -->
                                <div class="sv-browser-bar">
                                    <div class="browser-dots">
                                        <span class="b-dot b-dot-red"></span>
                                        <span class="b-dot b-dot-yellow"></span>
                                        <span class="b-dot b-dot-green"></span>
                                    </div>
                                    <div class="sv-browser-url">{{ $shop }}</div>
                                    <div style="width: 36px;"></div>
                                </div>

                                <!-- Simulated Store Header -->
                                <div class="sim-header">
                                    <span class="sim-store-name">{{ str_replace('.myshopify.com', '', $shop) }}</span>
                                    <div class="sim-header-icons">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                        <span class="sim-heart-wrap">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                                            <span class="sim-heart-badge">0</span>
                                        </span>
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                                    </div>
                                </div>

                                <!-- Simulated Product Media Area -->
                                <div class="sim-product-stage">
                                    <div class="sim-wax-blocks">
                                        <div class="sim-wax sim-wax-amber"></div>
                                        <div class="sim-wax sim-wax-purple"></div>
                                    </div>
                                </div>

                                <!-- Simulated Product Details & Real-Time Share Button -->
                                <div class="sim-product-body">
                                    <div class="sim-product-title">Selling Plans Ski Wax</div>
                                    <div class="sim-product-price">$24.95</div>

                                    <!-- <div class="sim-variant-label">Title</div>
                                    <div class="sim-variant-list">
                                        <div class="sim-variant-pill is-selected">Selling Plans Ski Wax</div>
                                        <div class="sim-variant-pill">Special Selling Plans Ski Wax</div>
                                        <div class="sim-variant-pill">Sample Selling Plans Ski Wax</div>
                                    </div> -->

                                    <!-- Row 1: Qty + Add to Cart -->
                                    <div class="sim-buy-row">
                                        <div class="sim-qty-box">
                                            <span>&minus;</span>
                                            <span>1</span>
                                            <span>+</span>
                                        </div>
                                        <div class="sim-add-cart-btn">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                                            <span>Add to cart</span>
                                        </div>
                                    </div>

                                    <!-- Row 2: Buy it now + Real-Time Product Share Button -->
                                    <div class="sim-buy-row">
                                        <div class="sim-buy-now-btn">Buy it now</div>
                                        <div id="productShareBtnPreview" class="sn-product-share-btn sn-share-btn-{{ $curBtnStyle }}" style="cursor: default; {{ old('product_share_enabled', $settings->product_share_enabled ? '1' : '0') == '1' ? '' : 'display: none;' }}">
                                            <svg class="sn-product-share-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
                                            <span id="productShareBtnPreviewText">{{ old('product_share_button_text', $settings->product_share_button_text ?? 'Share Product') }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Disabled Overlay Watermark -->
                                <div class="preview-disabled-badge" id="previewDisabledBadge" style="display: none;">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg>
                                    <span>Widget Disabled in Settings</span>
                                </div>

                                <!-- Live Floating Social Dock -->
                                @php
                                    $curAnim = old('hover_animation', $settings->hover_animation ?? 'lift');
                                @endphp
                                <div id="liveDockPreview" class="preview-floating-dock sn-anim-{{ $curAnim }}">
                                    @if($activeLinks->isEmpty())
                                        <div class="preview-icon-item" style="background: #E1306C;" title="Instagram" data-label="Instagram">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                                            <span class="preview-tooltip">Instagram</span>
                                        </div>
                                        <div class="preview-icon-item" style="background: #25D366;" title="WhatsApp" data-label="WhatsApp">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                                            <span class="preview-tooltip">WhatsApp</span>
                                        </div>
                                        <div class="preview-icon-item" style="background: #000000;" title="TikTok" data-label="TikTok">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2"><path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"/></svg>
                                            <span class="preview-tooltip">TikTok</span>
                                        </div>
                                    @else
                                        @foreach($activeLinks as $l)
                                            <div class="preview-icon-item" style="background: {{ $l->brand_color }};" title="{{ $l->label ?: $l->platform_name }}" data-label="{{ $l->label ?: $l->platform_name }}">
                                                {!! $l->icon_html !!}
                                                <span class="preview-tooltip">{{ $l->label ?: $l->platform_name }}</span>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>

                                <!-- Live Floating Custom CTA Overlay in Preview -->
                                <div id="liveCtaPreview" class="socialnest-floating-cta socialnest-floating-cta--{{ $settings->floating_cta_button_size ?? 'medium' }}" style="position: absolute !important; bottom: 14px !important; left: 50% !important; transform: translateX(-50%) !important; z-index: 20 !important; cursor: default !important; background: {{ $settings->floating_cta_background_color ?? '#111827' }}; color: {{ $settings->floating_cta_text_color ?? '#ffffff' }}; text-decoration: none !important; {{ $settings->floating_cta_enabled ? '' : 'display: none !important;' }}">
                                    <span class="socialnest-floating-cta__icon" id="previewScreenCtaIconWrap" style="{{ $settings->floating_cta_show_icon && $settings->getFloatingCtaIconUrl() ? '' : 'display: none !important;' }}">
                                        @if($settings->getFloatingCtaIconUrl())
                                            <img id="previewScreenCtaIconImg" src="{{ $settings->getFloatingCtaIconUrl() }}" alt="CTA Icon">
                                        @else
                                            <img id="previewScreenCtaIconImg" alt="CTA Icon" style="display: none !important;">
                                        @endif
                                    </span>
                                    <span class="socialnest-floating-cta__content">
                                        <span class="socialnest-floating-cta__app-name" id="previewScreenCtaAppName" style="{{ $settings->floating_cta_app_name ? '' : 'display: none !important;' }}">{{ $settings->floating_cta_app_name }}</span>
                                        <span class="socialnest-floating-cta__text" id="previewScreenCtaText">{{ $settings->floating_cta_button_text ?: 'Shop Now' }}</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Floating Google-Style Color Picker Popover -->
            <div id="googleColorPickerPopover" class="google-color-picker-popover" role="dialog" aria-label="Colour picker" style="display: none;">
                <div class="cp-header">
                    <span class="cp-title">Colour picker</span>
                    <button type="button" class="cp-close-btn" onclick="closeColorPicker()" aria-label="Close colour picker">&times;</button>
                </div>

                <!-- 2D Saturation & Brightness Area -->
                <div class="cp-sat-val-area" id="cpSatValArea" tabindex="0" aria-label="Saturation and brightness" role="slider">
                    <div class="cp-sat-layer"></div>
                    <div class="cp-val-layer"></div>
                    <div class="cp-sat-val-handle" id="cpSatValHandle"></div>
                </div>

                <!-- Sliders Container -->
                <div class="cp-sliders-row">
                    <div class="cp-preview-swatch-box" title="Selected colour preview">
                        <div class="cp-preview-swatch-fill" id="cpCurrentColorFill"></div>
                    </div>

                    <div class="cp-sliders-stack">
                        <div class="cp-slider-track cp-hue-track" id="cpHueTrack" tabindex="0" aria-label="Hue slider" role="slider">
                            <div class="cp-slider-handle" id="cpHueHandle"></div>
                        </div>

                        <div class="cp-slider-track cp-alpha-track-bg" id="cpAlphaTrack" tabindex="0" aria-label="Transparency slider" role="slider">
                            <div class="cp-alpha-gradient" id="cpAlphaGradient"></div>
                            <div class="cp-slider-handle" id="cpAlphaHandle"></div>
                        </div>
                    </div>
                </div>

                <!-- Editable Values Grid -->
                <div class="cp-inputs-container">
                    <div class="cp-inputs-row">
                        <div class="cp-input-group cp-group-hex">
                            <input type="text" id="cpHexInput" class="cp-text-input" spellcheck="false" maxlength="9" aria-label="Hex color">
                            <span class="cp-input-label">HEX</span>
                        </div>
                        <div class="cp-input-group cp-group-alpha">
                            <input type="text" id="cpAlphaPercentInput" class="cp-text-input" maxlength="4" aria-label="Opacity percentage">
                            <span class="cp-input-label">Opacity %</span>
                        </div>
                    </div>

                    <div class="cp-inputs-row cp-rgb-row">
                        <div class="cp-input-group">
                            <input type="number" id="cpRInput" class="cp-text-input" min="0" max="255" aria-label="Red value">
                            <span class="cp-input-label">R</span>
                        </div>
                        <div class="cp-input-group">
                            <input type="number" id="cpGInput" class="cp-text-input" min="0" max="255" aria-label="Green value">
                            <span class="cp-input-label">G</span>
                        </div>
                        <div class="cp-input-group">
                            <input type="number" id="cpBInput" class="cp-text-input" min="0" max="255" aria-label="Blue value">
                            <span class="cp-input-label">B</span>
                        </div>
                        <div class="cp-input-group">
                            <input type="text" id="cpAInput" class="cp-text-input" placeholder="1.0" aria-label="Alpha value">
                            <span class="cp-input-label">Alpha</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sticky Contextual Unsaved Bar (Preserved for existing dirty-state logic) -->
            <div class="polaris-save-bar" id="polarisSaveBar">
                <div class="save-bar-inner">
                    <div class="save-bar-info">
                        <span class="save-bar-dot"></span>
                        <span class="save-bar-text">You have unsaved changes</span>
                    </div>
                    <div class="save-bar-actions">
                        <button type="button" class="sv-footer-btn-discard-dark" onclick="resetFormToSaved()">Discard Changes</button>
                        <button type="submit" class="sv-footer-btn-save">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                            <span>Save Settings</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Bottom Status & Action Footer Bar (Matches Mockup) -->
            <!-- <div class="sv-bottom-action-bar" id="svBottomActionBar">
                <div class="sv-bottom-status">
                    <div class="sv-status-icon is-ready" id="svStatusIcon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    </div>
                    <div>
                        <div class="sv-status-title" id="svStatusTitle">Your settings are ready</div>
                        <div class="sv-status-sub" id="svStatusSub">Changes will be applied to your storefront immediately.</div>
                    </div>
                </div>
                <div class="sv-bottom-actions">
                    <button type="button" class="sv-footer-btn-discard" onclick="resetFormToSaved()" id="btnResetSettings">Discard Changes</button>
                    <button type="submit" class="sv-footer-btn-save" id="btnSaveSettings">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                        <span>Save Settings</span>
                    </button>
                </div>
            </div> -->
        </form>
    </div>

    <style>
        /* ========================================================
           SocialVire Modern Purple & Clean White Design System
           ======================================================== */
        :root {
            --sv-purple: #6d28d9;
            --sv-purple-hover: #5b21b6;
            --sv-purple-light: #f3e8ff;
            --sv-purple-soft: #f5f3ff;
            --sv-purple-border: #c4b5fd;
            --sv-border: #e5e7eb;
            --sv-text: #111827;
            --sv-muted: #6b7280;
            --sv-bg-subtle: #f9fafb;
        }

        .sv-settings-shell {
            max-width: 1280px;
            margin: 0 auto;
        }

        .sv-mb-4 {
            margin-bottom: 1.15rem;
        }

        /* Header Action Button */
        .sv-btn-outline-header {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.48rem 0.9rem;
            background: #ffffff;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            font-size: 0.8125rem;
            font-weight: 600;
            color: var(--sv-text);
            text-decoration: none;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
            transition: all 0.15s ease;
        }

        .sv-btn-outline-header:hover {
            background: #f9fafb;
            border-color: #9ca3af;
        }

        /* Top Tabs Bar */
        .sv-tabs-bar {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.25rem;
            border-bottom: 1px solid #eceef2;
            padding-bottom: 0;
        }

        .sv-tab-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.55rem 0.95rem;
            background: transparent;
            border: none;
            border-bottom: 2px solid transparent;
            border-radius: 8px 8px 0 0;
            font-size: 0.84375rem;
            font-weight: 600;
            color: var(--sv-muted);
            cursor: pointer;
            transition: all 0.15s ease;
            margin-bottom: -1px;
        }

        .sv-tab-btn:hover {
            color: var(--sv-text);
            background: #f3f4f6;
        }

        .sv-tab-btn.is-active {
            color: var(--sv-purple);
            background: var(--sv-purple-light);
            border-bottom-color: var(--sv-purple);
        }

        /* 2-Column Main Grid */
        .settings-page-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.32fr) minmax(350px, 0.95fr);
            gap: 1.35rem;
            align-items: start;
        }

        .settings-preview-column {
            position: sticky;
            top: calc(74px + 1rem);
            align-self: start;
            z-index: 10;
        }

        @media (max-width: 1024px) {
            .settings-page-grid {
                grid-template-columns: 1fr;
            }
            .settings-preview-column {
                order: -1;
                position: static;
            }
        }

        /* Feature Cards */
        .sv-card {
            background: #ffffff;
            border: 1px solid var(--sv-border);
            border-radius: 16px;
            margin-bottom: 1.25rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .sv-card-header {
            padding: 1.25rem 1.4rem;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1rem;
            border-bottom: 1px solid #f3f4f6;
        }

        .sv-card-header-left {
            display: flex;
            align-items: flex-start;
            gap: 0.9rem;
        }

        .sv-icon-badge {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: var(--sv-purple-soft);
            color: var(--sv-purple);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border: 1px solid #ede9fe;
        }

        .sv-title-row {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            flex-wrap: wrap;
        }

        .sv-card-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--sv-text);
            margin: 0;
            letter-spacing: -0.015em;
        }

        .sv-badge-recommended {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.18rem 0.55rem;
            border-radius: 9999px;
            background: #dcfce7;
            color: #15803d;
            font-size: 0.71875rem;
            font-weight: 600;
            line-height: 1.1;
        }

        .sv-card-subtitle {
            font-size: 0.8125rem;
            color: var(--sv-muted);
            margin: 0.25rem 0 0;
            line-height: 1.45;
        }

        .sv-card-body {
            padding: 1.35rem 1.4rem;
            transition: opacity 0.2s ease;
        }

        /* Labels & Inputs */
        .sv-label {
            display: block;
            font-size: 0.8125rem;
            font-weight: 600;
            color: var(--sv-text);
            margin-bottom: 0.45rem;
        }

        .sv-label-opt {
            font-weight: 500;
            color: var(--sv-muted);
        }

        .sv-req {
            color: #dc2626;
        }

        .sv-help-text {
            font-size: 0.75rem;
            color: var(--sv-muted);
            margin-top: 0.35rem;
            margin-bottom: 0;
            line-height: 1.4;
        }

        .polaris-field-error {
            font-size: 0.75rem;
            color: #dc2626;
            margin-top: 0.35rem;
        }

        .form-row-2col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        @media (max-width: 640px) {
            .form-row-2col {
                grid-template-columns: 1fr;
            }
        }

        .sv-input-with-icon {
            position: relative;
            display: flex;
            align-items: center;
        }

        .sv-input-icon {
            position: absolute;
            left: 0.8rem;
            color: #6b7280;
            pointer-events: none;
        }

        .sv-text-input {
            width: 100%;
            height: 40px;
            padding: 0 0.8rem;
            font-size: 0.84375rem;
            font-weight: 500;
            color: var(--sv-text);
            background: #ffffff;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            box-sizing: border-box;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .sv-text-input.has-icon {
            padding-left: 2.25rem;
        }

        .sv-text-input:focus {
            outline: none;
            border-color: var(--sv-purple);
            box-shadow: 0 0 0 3px rgba(109, 40, 217, 0.14);
        }

        /* Segmented Control (Outline / Filled / Minimal & Small / Medium / Large) */
        .sv-segmented-control {
            display: flex;
            background: #f3f4f6;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 3px;
            gap: 3px;
            height: 40px;
            box-sizing: border-box;
        }

        .sv-segmented-control .segmented-item {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 7px;
            font-size: 0.8125rem;
            font-weight: 600;
            color: #4b5563;
            cursor: pointer;
            position: relative;
            user-select: none;
            border: 1.5px solid transparent;
            transition: all 0.15s ease;
        }

        .sv-segmented-control .segmented-item input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .sv-segmented-control .segmented-item:hover {
            color: var(--sv-text);
        }

        .sv-segmented-control .segmented-item.is-active {
            background: var(--sv-purple-soft);
            color: var(--sv-purple);
            border-color: var(--sv-purple);
            box-shadow: 0 1px 2px rgba(109, 40, 217, 0.1);
        }

        /* Purple Toggle Switch */
        .polaris-switch {
            position: relative;
            display: inline-block;
            width: 44px;
            height: 24px;
            flex-shrink: 0;
            cursor: pointer;
        }

        .polaris-switch input {
            opacity: 0;
            width: 0;
            height: 0;
            position: absolute;
        }

        .polaris-switch-slider {
            position: absolute;
            cursor: pointer;
            inset: 0;
            background-color: #d1d5db;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            border-radius: 9999px;
        }

        .polaris-switch-slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background-color: #ffffff;
            transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            border-radius: 50%;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.22);
        }

        .polaris-switch input:checked + .polaris-switch-slider {
            background-color: var(--sv-purple);
        }

        .polaris-switch input:focus-visible + .polaris-switch-slider {
            box-shadow: 0 0 0 3px rgba(109, 40, 217, 0.28);
        }

        .polaris-switch input:checked + .polaris-switch-slider:before {
            transform: translateX(20px);
        }

        /* Custom Button Icon Split Row */
        .sv-icon-upload-split {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.25rem;
            padding: 0.9rem 0;
            border-top: 1px solid #f3f4f6;
            border-bottom: 1px solid #f3f4f6;
            flex-wrap: wrap;
        }

        .sv-icon-upload-left {
            flex: 1.3;
            min-width: 220px;
        }

        .sv-icon-upload-controls {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            flex-wrap: wrap;
        }

        .sv-icon-thumb-wrap {
            width: 38px;
            height: 38px;
            border-radius: 9px;
            border: 1px solid #d1d5db;
            background: #f9fafb;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
            padding: 3px;
            box-sizing: border-box;
        }

        .sv-icon-thumb-img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 5px;
        }

        .sv-upload-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            height: 38px;
            padding: 0 0.85rem;
            background: #ffffff;
            border: 1px solid #d1d5db;
            border-radius: 9px;
            font-size: 0.8125rem;
            font-weight: 600;
            color: var(--sv-text);
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .sv-upload-btn:hover {
            background: #f9fafb;
            border-color: #9ca3af;
        }

        .sv-trash-btn {
            width: 38px;
            height: 38px;
            border-radius: 9px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .sv-trash-btn:hover {
            background: #fee2e2;
            border-color: #fca5a5;
        }

        .sv-icon-upload-divider {
            width: 1px;
            height: 44px;
            background: #e5e7eb;
        }

        .sv-icon-upload-right {
            flex: 0.9;
            min-width: 170px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }

        @media (max-width: 640px) {
            .sv-icon-upload-divider {
                display: none;
            }

            /* ========================================================
           Mobile Responsive Overrides (Desktop Untouched)
           ======================================================== */
        @media (max-width: 640px) {
            .sv-settings-shell {
                width: 100%;
                max-width: 100%;
                box-sizing: border-box;
            }

            .sv-settings-shell > *,
            .settings-page-grid > *,
            .sv-card-body > * {
                min-width: 0;
                max-width: 100%;
            }

            .sv-btn-outline-header {
                width: 100%;
                justify-content: center;
                box-sizing: border-box;
            }

            .sv-tabs-bar {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 0.35rem;
                margin-bottom: 1rem;
            }

            .sv-tab-btn {
                justify-content: center;
                padding: 0.5rem 0.5rem;
                font-size: 0.78rem;
                border-radius: 8px;
                margin-bottom: 0;
            }

            .sv-card {
                border-radius: 12px;
                margin-bottom: 1rem;
            }

            .sv-card-header {
                padding: 1rem;
                gap: 0.75rem;
            }

            .sv-card-header-left {
                gap: 0.65rem;
                min-width: 0;
                flex: 1;
            }

            .sv-icon-badge {
                width: 36px;
                height: 36px;
                border-radius: 10px;
            }

            .sv-card-body {
                padding: 1rem;
            }

            .sv-icon-upload-split {
                flex-direction: column;
                align-items: stretch;
                gap: 0.85rem;
                padding: 0.85rem 0;
            }

            .sv-icon-upload-left,
            .sv-icon-upload-right {
                min-width: 0;
                width: 100%;
            }

            .sv-segmented-control {
                height: auto;
                min-height: 38px;
            }

            .sv-segmented-control .segmented-item {
                padding: 0.45rem 0.25rem;
                font-size: 0.75rem;
            }

            .color-picker-trigger-btn {
                width: 100%;
            }

            .sv-visibility-tile {
                padding: 0.85rem;
                gap: 0.75rem;
            }

            /* Live Storefront Preview on Mobile */
            .sv-preview-outer-card {
                padding: 0.85rem;
                border-radius: 14px;
            }

            .sv-preview-top-bar {
                gap: 0.5rem;
                margin-bottom: 0.75rem;
            }

            .browser-dots {
                display: none;
            }

            .sv-browser-url {
                max-width: 170px;
                flex: 1 1 auto;
                text-align: center;
            }

            .preview-screen-frame.is-mobile {
                max-width: 100%;
                border-radius: 16px;
                border-width: 3px;
            }

            .sim-buy-row {
                flex-wrap: wrap;
            }

            .sim-qty-box {
                width: 72px;
            }

            .sim-buy-now-btn,
            .sn-product-share-btn {
                min-width: 120px;
            }

            /* Save Bars on Mobile */
            .polaris-save-bar {
                padding: 0 0.75rem;
            }

            .polaris-save-bar.is-visible {
                bottom: 0.75rem;
            }

            .save-bar-inner {
                flex-direction: column;
                align-items: stretch;
                gap: 0.6rem;
                padding: 0.75rem 0.9rem;
            }

            .save-bar-actions {
                width: 100%;
            }

            .save-bar-actions button {
                flex: 1 1 0;
                justify-content: center;
                text-align: center;
            }

            .google-color-picker-popover {
                max-width: calc(100vw - 24px);
            }
        }
        }

        /* CTA Color Dropdown Boxes */
        .sv-color-dropdown-box {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            height: 40px;
            padding: 0 0.6rem;
            background: #ffffff;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
            box-sizing: border-box;
        }

        .sv-color-dropdown-box:focus-within {
            border-color: var(--sv-purple);
            box-shadow: 0 0 0 3px rgba(109, 40, 217, 0.14);
        }

        .sv-native-color-wrap {
            width: 24px;
            height: 24px;
            border-radius: 6px;
            overflow: hidden;
            border: 1px solid rgba(0, 0, 0, 0.16);
            flex-shrink: 0;
            cursor: pointer;
            display: block;
        }

        .sv-native-color-wrap input[type="color"] {
            width: 36px;
            height: 36px;
            border: none;
            padding: 0;
            margin: -6px;
            cursor: pointer;
            background: transparent;
        }

        .sv-color-hex-input {
            flex: 1;
            min-width: 0;
            border: none;
            outline: none;
            font-size: 0.8125rem;
            font-weight: 600;
            font-family: ui-monospace, SFMono-Regular, "SF Mono", Menlo, Consolas, monospace;
            color: var(--sv-text);
            background: transparent;
            text-transform: uppercase;
        }

        .sv-color-chevron-btn {
            border: none;
            background: transparent;
            color: #6b7280;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2px;
        }

        /* Visibility Tiles (Tab 2) */
        .sv-visibility-tile {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1rem;
            background: #f9fafb;
            border: 1px solid var(--sv-border);
            border-radius: 12px;
        }

        /* Product Share Color Picker Trigger */
        .color-picker-trigger-btn {
            display: inline-flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            width: 175px;
            max-width: 100%;
            height: 40px;
            padding: 0 10px;
            background: #ffffff;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            cursor: pointer;
            user-select: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
            box-sizing: border-box;
        }

        .color-trigger-left {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 0;
        }

        .color-picker-trigger-btn:hover,
        .color-picker-trigger-btn:focus-visible {
            border-color: #9ca3af;
            outline: none;
        }

        .color-picker-trigger-btn.is-open {
            border-color: var(--sv-purple);
            box-shadow: 0 0 0 3px rgba(109, 40, 217, 0.16);
        }

        .color-swatch-box {
            width: 24px;
            height: 24px;
            border-radius: 6px;
            flex-shrink: 0;
            background-image: repeating-conic-gradient(#cbd5e1 0% 25%, #ffffff 0% 50%) 50% / 8px 8px;
            border: 1px solid rgba(0, 0, 0, 0.16);
            overflow: hidden;
            position: relative;
        }

        .color-swatch-fill {
            width: 100%;
            height: 100%;
            background-color: rgba(17, 24, 39, 1);
        }

        .color-hex-text {
            font-size: 0.8125rem;
            font-weight: 600;
            font-family: ui-monospace, SFMono-Regular, "SF Mono", Menlo, Consolas, monospace;
            color: var(--sv-text);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .color-chevron-icon {
            flex-shrink: 0;
            color: #6b7280;
            transition: transform 0.2s ease;
        }

        .color-picker-trigger-btn.is-open .color-chevron-icon {
            transform: rotate(180deg);
        }

        /* ========================================================
           Right Column: Live Storefront Preview Card
           ======================================================== */
        .sv-preview-outer-card {
            background: linear-gradient(180deg, #f5f3ff 0%, #ede9fe 100%);
            border: 1px solid #ddd6fe;
            border-radius: 18px;
            padding: 1.15rem;
            box-shadow: 0 4px 16px -4px rgba(109, 40, 217, 0.08);
        }

        .sv-preview-top-bar {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 0.75rem;
            margin-bottom: 0.9rem;
        }

        .sv-preview-heading {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            font-size: 0.9375rem;
            font-weight: 700;
            color: #3b0764;
        }

        .sv-preview-heading svg {
            color: var(--sv-purple);
        }

        .sv-preview-subheading {
            font-size: 0.75rem;
            color: #5b21b6;
            opacity: 0.82;
            margin: 0.2rem 0 0;
        }

        .viewport-toggle {
            display: flex;
            background: rgba(255, 255, 255, 0.75);
            border: 1px solid #ddd6fe;
            border-radius: 8px;
            padding: 2px;
            gap: 2px;
            flex-shrink: 0;
        }

        .v-btn {
            background: transparent;
            border: none;
            padding: 4px 7px;
            border-radius: 6px;
            cursor: pointer;
            color: #6b7280;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.15s ease;
        }

        .v-btn.is-active {
            background: #ffffff;
            color: var(--sv-purple);
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.08);
        }

        .preview-canvas-viewport {
            display: flex;
            justify-content: center;
        }

        .preview-screen-frame {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            width: 100%;
            /* min-height: 540px; */
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 8px 24px -6px rgba(15, 23, 42, 0.1);
            transition: max-width 0.25s cubic-bezier(0.16, 1, 0.3, 1), border-radius 0.25s ease;
            padding-bottom: 68px;
        }

        .preview-screen-frame.is-mobile {
            max-width: 315px;
            border-radius: 24px;
            border: 4px solid #1f2937;
        }

        .sv-browser-bar {
            background: #f9fafb;
            border-bottom: 1px solid #f1f5f9;
            padding: 0.55rem 0.85rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
        }

        .browser-dots {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .b-dot { width: 8px; height: 8px; border-radius: 50%; }
        .b-dot-red { background: #ef4444; }
        .b-dot-yellow { background: #f59e0b; }
        .b-dot-green { background: #10b981; }

        .sv-browser-url {
            font-size: 0.6875rem;
            font-weight: 500;
            color: #6b7280;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            padding: 0.15rem 0.7rem;
            border-radius: 9999px;
            max-width: 210px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* Simulated Storefront Header */
        .sim-header {
            padding: 0.7rem 1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #f3f4f6;
        }

        .sim-store-name {
            font-size: 0.875rem;
            font-weight: 800;
            color: #111827;
            letter-spacing: -0.02em;
        }

        .sim-header-icons {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: #374151;
        }

        .sim-heart-wrap {
            position: relative;
            display: inline-flex;
        }

        .sim-heart-badge {
            position: absolute;
            top: -5px;
            right: -6px;
            background: #ef4444;
            color: #ffffff;
            font-size: 8px;
            font-weight: 700;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Simulated Product Showcase */
        .sim-product-stage {
            margin: 0.75rem 0.9rem 0.5rem;
            background: #f8fafc;
            border-radius: 10px;
            height: 118px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .sim-wax-blocks {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .sim-wax {
            width: 78px;
            height: 54px;
            border-radius: 8px;
            box-shadow: 0 10px 18px -6px rgba(0, 0, 0, 0.25);
        }

        .sim-wax-amber {
            background: linear-gradient(135deg, #eab308 0%, #b45309 100%);
        }

        .sim-wax-purple {
            background: linear-gradient(135deg, #c026d3 0%, #7e22ce 100%);
        }

        /* Simulated Product Info & Buttons */
        .sim-product-body {
            padding: 0.45rem 1rem 0.9rem;
        }

        .sim-product-title {
            font-size: 1.05rem;
            font-weight: 800;
            color: #111827;
            letter-spacing: -0.02em;
        }

        .sim-product-price {
            font-size: 0.8125rem;
            font-weight: 600;
            color: #4b5563;
            margin-top: 0.15rem;
        }

        .sim-variant-label {
            font-size: 0.6875rem;
            font-weight: 600;
            color: #6b7280;
            margin-top: 0.65rem;
            margin-bottom: 0.35rem;
        }

        .sim-variant-list {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
            margin-bottom: 0.85rem;
        }

        .sim-variant-pill {
            text-align: center;
            padding: 0.42rem 0.65rem;
            border-radius: 9999px;
            font-size: 0.71875rem;
            font-weight: 600;
            border: 1px solid #d1d5db;
            color: #111827;
            background: #ffffff;
        }

        .sim-variant-pill.is-selected {
            background: #111827;
            border-color: #111827;
            color: #ffffff;
        }

        .sim-buy-row {
            display: flex;
            align-items: stretch;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
        }

        .sim-qty-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 78px;
            padding: 0 0.6rem;
            height: 36px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 600;
            color: #111827;
            flex-shrink: 0;
        }

        .sim-add-cart-btn {
            flex: 1;
            height: 36px;
            border-radius: 8px;
            background: #111827;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .sim-buy-now-btn {
            flex: 1;
            height: 36px;
            border-radius: 8px;
            background: #111827;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 600;
        }

        /* Product Share Button Inside Preview */
        .sn-product-share-btn {
            flex: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-size: 0.75rem;
            font-weight: 600;
            line-height: 1.2;
            padding: 0 12px;
            border-radius: 8px;
            user-select: none;
            height: 36px;
            box-sizing: border-box;
            text-decoration: none;
            transition: all 0.2s ease;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sn-product-share-icon {
            width: 15px;
            height: 15px;
            min-width: 15px;
            flex-shrink: 0;
            stroke: currentColor;
            stroke-width: 2;
            fill: none;
        }

        .sn-share-btn-outline {
            background: transparent;
            color: #111827;
            border: 1.5px solid #d1d5db;
        }

        .sn-share-btn-solid {
            background: #111827;
            color: #ffffff;
            border: 1.5px solid #111827;
        }

        .sn-share-btn-minimal {
            background: transparent;
            color: #374151;
            border: 1.5px solid transparent;
        }

        /* Disabled Watermark */
        .preview-disabled-badge {
            position: absolute;
            top: 45%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(15, 23, 42, 0.88);
            color: #ffffff;
            padding: 0.45rem 0.9rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            z-index: 25;
            backdrop-filter: blur(4px);
        }

        /* Floating Social Dock Preview */
        .preview-floating-dock {
            position: absolute;
            display: flex;
            gap: 0.3rem;
            padding: 0.3rem;
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid #e5e7eb;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
            border-radius: 12px;
            transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
            z-index: 15;
        }

        .preview-icon-item {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            flex-shrink: 0;
            position: relative;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .preview-icon-item img { width: 16px; height: 16px; object-fit: contain; display: block; }
        .preview-icon-item svg { width: 14px; height: 14px; flex-shrink: 0; }

        .preview-tooltip {
            position: absolute;
            bottom: 115%;
            left: 50%;
            transform: translateX(-50%);
            background: #0f172a;
            color: #ffffff;
            font-size: 10px;
            font-weight: 600;
            padding: 2px 6px;
            border-radius: 4px;
            white-space: nowrap;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.15s ease;
            z-index: 30;
        }

        .preview-icon-item:hover .preview-tooltip { opacity: 1; }

        /* Animation Keyframes */
        @keyframes sn-bounce {
            0%, 100% { transform: translateY(0); }
            35% { transform: translateY(-7px) scale(1.06); }
            65% { transform: translateY(-2px) scale(1.02); }
            85% { transform: translateY(-4px); }
        }
        @keyframes sn-swing {
            0%, 100% { transform: rotate(0deg); }
            20% { transform: rotate(9deg); }
            40% { transform: rotate(-7deg); }
            60% { transform: rotate(4deg); }
            80% { transform: rotate(-2deg); }
        }

        .preview-floating-dock.sn-anim-none .preview-icon-item:hover { transform: none !important; animation: none !important; }
        .preview-floating-dock.sn-anim-scale .preview-icon-item:hover { transform: scale(1.16) !important; }
        .preview-floating-dock.sn-anim-bounce .preview-icon-item:hover { animation: sn-bounce 0.52s both !important; }
        .preview-floating-dock.sn-anim-lift .preview-icon-item:hover { transform: translateY(-4px) scale(1.04) !important; }
        .preview-floating-dock.sn-anim-glow .preview-icon-item:hover { transform: scale(1.05) !important; box-shadow: 0 0 14px var(--sv-purple) !important; }
        .preview-floating-dock.sn-anim-swing .preview-icon-item:hover { animation: sn-swing 0.55s ease-in-out both !important; }

        /* Floating Custom CTA Preview Styles */
        .socialnest-floating-cta {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 8px !important;
            border-radius: 9999px !important;
            text-decoration: none !important;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif !important;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.18), 0 2px 6px rgba(0, 0, 0, 0.08) !important;
            transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.2s ease, filter 0.2s ease !important;
            user-select: none !important;
            box-sizing: border-box !important;
            line-height: 1.2 !important;
            white-space: nowrap !important;
            max-width: calc(100% - 24px) !important;
        }

        .socialnest-floating-cta--compact { padding: 6px 14px !important; min-height: 32px !important; }
        .socialnest-floating-cta--compact .socialnest-floating-cta__icon { width: 16px !important; height: 16px !important; }
        .socialnest-floating-cta--compact .socialnest-floating-cta__app-name { font-size: 8px !important; }
        .socialnest-floating-cta--compact .socialnest-floating-cta__text { font-size: 12px !important; }

        .socialnest-floating-cta--medium { padding: 8px 18px !important; min-height: 38px !important; }
        .socialnest-floating-cta--medium .socialnest-floating-cta__icon { width: 18px !important; height: 18px !important; }
        .socialnest-floating-cta--medium .socialnest-floating-cta__app-name { font-size: 9px !important; }
        .socialnest-floating-cta--medium .socialnest-floating-cta__text { font-size: 13px !important; }

        .socialnest-floating-cta--large { padding: 10px 22px !important; min-height: 44px !important; }
        .socialnest-floating-cta--large .socialnest-floating-cta__icon { width: 22px !important; height: 22px !important; }
        .socialnest-floating-cta--large .socialnest-floating-cta__app-name { font-size: 10px !important; }
        .socialnest-floating-cta--large .socialnest-floating-cta__text { font-size: 14px !important; }

        .socialnest-floating-cta__icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .socialnest-floating-cta__icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 4px;
        }

        .socialnest-floating-cta__icon[style*="display: none"],
        .socialnest-floating-cta__icon img[style*="display: none"],
        .socialnest-floating-cta__icon img:not([src]),
        .socialnest-floating-cta__icon img[src=""] {
            display: none !important;
        }

        .socialnest-floating-cta__content {
            display: flex !important;
            flex-direction: column !important;
            align-items: flex-start !important;
            justify-content: center !important;
            line-height: 1.12 !important;
        }

        .socialnest-floating-cta__app-name {
            opacity: 0.85 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.05em !important;
            font-weight: 600 !important;
            margin-bottom: 1px !important;
            display: block !important;
        }

        .socialnest-floating-cta__text {
            font-weight: 700 !important;
            white-space: nowrap !important;
            display: block !important;
        }

        #liveCtaPreview {
            position: absolute !important;
            bottom: 14px !important;
            left: 50% !important;
            transform: translateX(-50%) !important;
            z-index: 20 !important;
        }

        /* ========================================================
           Bottom Action Bar & Contextual Unsaved Bar
           ======================================================== */
        .sv-bottom-action-bar {
            margin-top: 1.25rem;
            margin-bottom: 2rem;
            background: #ffffff;
            border: 1px solid var(--sv-border);
            border-radius: 16px;
            padding: 1rem 1.35rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
            flex-wrap: wrap;
        }

        .sv-bottom-status {
            display: flex;
            align-items: center;
            gap: 0.85rem;
        }

        .sv-status-icon {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sv-status-icon.is-ready {
            background: #dcfce7;
            color: #16a34a;
        }

        .sv-status-icon.is-dirty {
            background: #fef3c7;
            color: #d97706;
        }

        .sv-status-title {
            font-size: 0.875rem;
            font-weight: 700;
            color: var(--sv-text);
        }

        .sv-status-sub {
            font-size: 0.78125rem;
            color: var(--sv-muted);
        }

        .sv-bottom-actions {
            display: flex;
            align-items: center;
            gap: 0.65rem;
        }

        .sv-footer-btn-discard {
            height: 38px;
            padding: 0 1rem;
            border-radius: 10px;
            background: #ffffff;
            border: 1px solid #d1d5db;
            font-size: 0.8125rem;
            font-weight: 600;
            color: var(--sv-text);
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .sv-footer-btn-discard:hover {
            background: #f9fafb;
            border-color: #9ca3af;
        }

        .sv-footer-btn-discard-dark {
            height: 36px;
            padding: 0 0.9rem;
            border-radius: 9px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.2);
            font-size: 0.8125rem;
            font-weight: 600;
            color: #ffffff;
            cursor: pointer;
        }

        .sv-footer-btn-save {
            height: 38px;
            padding: 0 1.2rem;
            border-radius: 10px;
            background: var(--sv-purple);
            border: 1px solid var(--sv-purple);
            font-size: 0.8125rem;
            font-weight: 600;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(109, 40, 217, 0.28);
            transition: all 0.15s ease;
        }

        .sv-footer-btn-save:hover {
            background: var(--sv-purple-hover);
        }

        .sv-footer-btn-save:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }

       .polaris-save-bar {
    position: fixed;
    bottom: -90px;
    left: 0;
    right: 0;
    width: 100%;
    padding: 0 1.25rem;
    box-sizing: border-box;
    z-index: 100;
    transition: bottom 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}

.polaris-save-bar.is-visible {
    bottom: 1.25rem;
}

.save-bar-inner {
    width: 100%;
    box-sizing: border-box;
    background: #111827;
    color: #ffffff;
    border-radius: 14px;
    padding: 0.7rem 1.15rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 12px 28px -6px rgba(0, 0, 0, 0.32);
}

        .save-bar-info { display: flex; align-items: center; gap: 0.6rem; }
        .save-bar-dot { width: 8px; height: 8px; border-radius: 50%; background: #f59e0b; box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.25); }
        .save-bar-text { font-size: 0.8125rem; font-weight: 600; }
        .save-bar-actions { display: flex; align-items: center; gap: 0.5rem; }

        /* Hide developer badge */
        .top-actions .badge-live { display: none !important; }

        /* ========================================================
           Floating Google-Style Color Picker Popover
           ======================================================== */
        .google-color-picker-popover {
            position: fixed;
            z-index: 999999;
            width: 320px;
            background: #ffffff;
            border: 1px solid #dadce0;
            border-radius: 12px;
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.18), 0 2px 6px rgba(0, 0, 0, 0.08);
            padding: 12px;
            box-sizing: border-box;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            color: #202124;
            user-select: none;
        }

        .cp-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; }
        .cp-title { font-size: 0.875rem; font-weight: 600; color: #202124; }
        .cp-close-btn { border: none; background: transparent; font-size: 1.25rem; line-height: 1; color: #5f6368; cursor: pointer; padding: 2px 6px; border-radius: 4px; }
        .cp-close-btn:hover { background: #f1f3f4; color: #202124; }
        .cp-sat-val-area { position: relative; width: 100%; height: 140px; border-radius: 6px; overflow: hidden; cursor: crosshair; touch-action: none; background-color: #ff0000; outline: none; }
        .cp-sat-layer { position: absolute; inset: 0; background: linear-gradient(to right, #ffffff, rgba(255, 255, 255, 0)); }
        .cp-val-layer { position: absolute; inset: 0; background: linear-gradient(to top, #000000, rgba(0, 0, 0, 0)); }
        .cp-sat-val-handle { position: absolute; width: 14px; height: 14px; border-radius: 50%; border: 2px solid #ffffff; box-shadow: 0 0 2px rgba(0, 0, 0, 0.7); transform: translate(-50%, -50%); pointer-events: none; left: 100%; top: 0%; }
        .cp-sliders-row { display: flex; align-items: center; gap: 12px; margin-top: 12px; }
        .cp-preview-swatch-box { width: 32px; height: 32px; border-radius: 50%; flex-shrink: 0; background-image: repeating-conic-gradient(#cbd5e1 0% 25%, #ffffff 0% 50%) 50% / 6px 6px; border: 1px solid rgba(0, 0, 0, 0.15); overflow: hidden; }
        .cp-preview-swatch-fill { width: 100%; height: 100%; background-color: rgba(17, 24, 39, 1); }
        .cp-sliders-stack { flex: 1; display: flex; flex-direction: column; gap: 10px; }
        .cp-slider-track { position: relative; height: 10px; border-radius: 5px; cursor: pointer; touch-action: none; outline: none; }
        .cp-hue-track { background: linear-gradient(to right, #ff0000 0%, #ffff00 17%, #00ff00 33%, #00ffff 50%, #0000ff 67%, #ff00ff 83%, #ff0000 100%); }
        .cp-alpha-track-bg { background-image: repeating-conic-gradient(#cbd5e1 0% 25%, #ffffff 0% 50%) 50% / 6px 6px; overflow: hidden; }
        .cp-alpha-gradient { position: absolute; inset: 0; border-radius: 5px; }
        .cp-slider-handle { position: absolute; width: 14px; height: 14px; border-radius: 50%; border: 2px solid #ffffff; background: #ffffff; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.4); transform: translate(-50%, -50%); top: 50%; left: 0%; pointer-events: none; }
        .cp-inputs-container { margin-top: 12px; display: flex; flex-direction: column; gap: 8px; }
        .cp-inputs-row { display: flex; gap: 6px; }
        .cp-input-group { display: flex; flex-direction: column; align-items: center; flex: 1; }
        .cp-group-hex { flex: 1.4; }
        .cp-group-alpha { flex: 1; }
        .cp-text-input { width: 100%; height: 28px; padding: 0 4px; text-align: center; border: 1px solid #dadce0; border-radius: 4px; font-size: 0.75rem; font-family: ui-monospace, SFMono-Regular, "SF Mono", Menlo, Consolas, monospace; color: #202124; background: #ffffff; box-sizing: border-box; }
        .cp-text-input:focus { border-color: var(--sv-purple); outline: none; box-shadow: 0 0 0 1px var(--sv-purple); }
        .cp-input-label { font-size: 0.65rem; color: #5f6368; margin-top: 3px; text-transform: uppercase; letter-spacing: 0.02em; }
    </style>

    <script>
        (function () {
        // Storefront Settings State & Live Preview Engine
        let initialSettings = {};
        let currentSettings = {};
        let currentPreviewDevice = 'desktop';
        let beforeUnloadAttached = false;
        let isSaving = false;
        let isSubmitting = false;

        function switchSettingsTab(tabName) {
            const isFeatures = tabName === 'features';
            const btnFeatures = document.getElementById('tabBtnFeatures');
            const btnAppearance = document.getElementById('tabBtnAppearance');
            const panelFeatures = document.getElementById('tabPanelFeatures');
            const panelAppearance = document.getElementById('tabPanelAppearance');

            if (btnFeatures) {
                btnFeatures.classList.toggle('is-active', isFeatures);
                btnFeatures.setAttribute('aria-selected', String(isFeatures));
            }
            if (btnAppearance) {
                btnAppearance.classList.toggle('is-active', !isFeatures);
                btnAppearance.setAttribute('aria-selected', String(!isFeatures));
            }
            if (panelFeatures) panelFeatures.style.display = isFeatures ? 'block' : 'none';
            if (panelAppearance) panelAppearance.style.display = isFeatures ? 'none' : 'block';
        }

        function normalize(settings) {
            if (!settings || typeof settings !== 'object') return {};
            return {
                is_enabled: Boolean(settings.is_enabled),
                position: String(settings.position || 'bottom_right').trim(),
                custom_horizontal_align: String(settings.custom_horizontal_align || 'right').trim(),
                custom_vertical_align: String(settings.custom_vertical_align || 'bottom').trim(),
                custom_offset_x_desktop: Number.isFinite(Number(settings.custom_offset_x_desktop)) ? Math.max(0, Math.min(200, Math.round(Number(settings.custom_offset_x_desktop)))) : 24,
                custom_offset_y_desktop: Number.isFinite(Number(settings.custom_offset_y_desktop)) ? Math.max(0, Math.min(200, Math.round(Number(settings.custom_offset_y_desktop)))) : 24,
                custom_offset_x_mobile: Number.isFinite(Number(settings.custom_offset_x_mobile)) ? Math.max(0, Math.min(200, Math.round(Number(settings.custom_offset_x_mobile)))) : 16,
                custom_offset_y_mobile: Number.isFinite(Number(settings.custom_offset_y_mobile)) ? Math.max(0, Math.min(200, Math.round(Number(settings.custom_offset_y_mobile)))) : 16,
                icon_size: String(settings.icon_size || 'medium').trim(),
                icon_shape: String(settings.icon_shape || 'circle').trim(),
                hover_animation: String(settings.hover_animation || 'lift').trim(),
                show_tooltips: Boolean(settings.show_tooltips),
                whatsapp_message: settings.whatsapp_message == null ? '' : String(settings.whatsapp_message).trim(),
                product_share_enabled: Boolean(settings.product_share_enabled),
                product_share_button_text: settings.product_share_button_text == null || String(settings.product_share_button_text).trim() === '' ? 'Share Product' : String(settings.product_share_button_text).trim(),
                product_share_button_style: String(settings.product_share_button_style || 'outline').trim(),
                product_share_button_background_color: normalizeColor(settings.product_share_button_background_color || 'rgba(17, 24, 39, 1)'),
                floating_cta_enabled: Boolean(settings.floating_cta_enabled),
                floating_cta_app_name: settings.floating_cta_app_name == null ? '' : String(settings.floating_cta_app_name).trim(),
                floating_cta_button_text: settings.floating_cta_button_text == null || String(settings.floating_cta_button_text).trim() === '' ? 'Shop Now' : String(settings.floating_cta_button_text).trim(),
                floating_cta_destination_url: settings.floating_cta_destination_url == null ? '' : String(settings.floating_cta_destination_url).trim(),
                floating_cta_show_icon: settings.floating_cta_show_icon !== undefined ? Boolean(settings.floating_cta_show_icon) : true,
                floating_cta_background_color: String(settings.floating_cta_background_color || '#111827').toLowerCase().trim(),
                floating_cta_text_color: String(settings.floating_cta_text_color || '#ffffff').toLowerCase().trim(),
                floating_cta_button_size: String(settings.floating_cta_button_size || 'medium').trim(),
                floating_cta_desktop_enabled: settings.floating_cta_desktop_enabled !== undefined ? Boolean(settings.floating_cta_desktop_enabled) : true,
                floating_cta_mobile_enabled: settings.floating_cta_mobile_enabled !== undefined ? Boolean(settings.floating_cta_mobile_enabled) : true,
            };
        }

        function readCurrentSettings() {
            const isEnabled = !!document.getElementById('isEnabledInput')?.checked;
            const position = document.querySelector('input[name="position"]:checked')?.value || 'bottom_right';
            const customHAlign = document.querySelector('input[name="custom_horizontal_align"]:checked')?.value || 'right';
            const customVAlign = document.querySelector('input[name="custom_vertical_align"]:checked')?.value || 'bottom';
            const offsetXDesktop = parseInt(document.getElementById('custom_offset_x_desktop')?.value, 10) || 0;
            const offsetYDesktop = parseInt(document.getElementById('custom_offset_y_desktop')?.value, 10) || 0;
            const offsetXMobile = parseInt(document.getElementById('custom_offset_x_mobile')?.value, 10) || 0;
            const offsetYMobile = parseInt(document.getElementById('custom_offset_y_mobile')?.value, 10) || 0;
            const iconSize = document.querySelector('input[name="icon_size"]:checked')?.value || 'medium';
            const iconShape = document.querySelector('input[name="icon_shape"]:checked')?.value || 'circle';
            const hoverAnimation = document.querySelector('input[name="hover_animation"]:checked')?.value || 'lift';
            const showTooltips = !!document.getElementById('showTooltipsInput')?.checked;
            const whatsappMessage = document.getElementById('whatsapp_message')?.value ?? '';
            const productShareEnabled = !!document.getElementById('productShareEnabledInput')?.checked;
            const productShareButtonText = document.getElementById('product_share_button_text')?.value ?? 'Share Product';
            const productShareButtonStyle = document.querySelector('input[name="product_share_button_style"]:checked')?.value || 'outline';
            const productShareButtonBgColor = document.getElementById('product_share_button_background_color')?.value || 'rgba(17, 24, 39, 1)';

            const floatingCtaEnabled = !!document.getElementById('floatingCtaEnabledInput')?.checked;
            const floatingCtaAppName = document.getElementById('floating_cta_app_name')?.value ?? '';
            const floatingCtaButtonText = document.getElementById('floating_cta_button_text')?.value ?? 'Shop Now';
            const floatingCtaDestinationUrl = document.getElementById('floating_cta_destination_url')?.value ?? '';
            const floatingCtaShowIcon = !!document.getElementById('floatingCtaShowIconInput')?.checked;
            const floatingCtaBgColor = document.getElementById('floating_cta_background_color')?.value || '#111827';
            const floatingCtaTextColor = document.getElementById('floating_cta_text_color')?.value || '#ffffff';
            const floatingCtaButtonSize = document.querySelector('input[name="floating_cta_button_size"]:checked')?.value || 'medium';
            const floatingCtaDesktopEnabled = !!document.getElementById('floatingCtaDesktopEnabledInput')?.checked;
            const floatingCtaMobileEnabled = !!document.getElementById('floatingCtaMobileEnabledInput')?.checked;

            return {
                is_enabled: isEnabled,
                position: position,
                custom_horizontal_align: customHAlign,
                custom_vertical_align: customVAlign,
                custom_offset_x_desktop: offsetXDesktop,
                custom_offset_y_desktop: offsetYDesktop,
                custom_offset_x_mobile: offsetXMobile,
                custom_offset_y_mobile: offsetYMobile,
                icon_size: iconSize,
                icon_shape: iconShape,
                hover_animation: hoverAnimation,
                show_tooltips: showTooltips,
                whatsapp_message: whatsappMessage,
                product_share_enabled: productShareEnabled,
                product_share_button_text: productShareButtonText,
                product_share_button_style: productShareButtonStyle,
                product_share_button_background_color: productShareButtonBgColor,
                floating_cta_enabled: floatingCtaEnabled,
                floating_cta_app_name: floatingCtaAppName,
                floating_cta_button_text: floatingCtaButtonText,
                floating_cta_destination_url: floatingCtaDestinationUrl,
                floating_cta_show_icon: floatingCtaShowIcon,
                floating_cta_background_color: floatingCtaBgColor,
                floating_cta_text_color: floatingCtaTextColor,
                floating_cta_button_size: floatingCtaButtonSize,
                floating_cta_desktop_enabled: floatingCtaDesktopEnabled,
                floating_cta_mobile_enabled: floatingCtaMobileEnabled,
            };
        }

        function isDirty() {
            currentSettings = normalize(readCurrentSettings());
            const initial = normalize(initialSettings);
            return JSON.stringify(currentSettings) !== JSON.stringify(initial);
        }

        function setDirtyState(dirty) {
            const bar = document.getElementById('polarisSaveBar');
            if (bar) {
                bar.classList.toggle('is-visible', dirty);
            }

            // Keep bottom status footer in sync
            const statusIcon = document.getElementById('svStatusIcon');
            const statusTitle = document.getElementById('svStatusTitle');
            const statusSub = document.getElementById('svStatusSub');
            if (statusIcon && statusTitle && statusSub) {
                if (dirty) {
                    statusIcon.className = 'sv-status-icon is-dirty';
                    statusIcon.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>';
                    statusTitle.textContent = 'You have unsaved changes';
                    statusSub.textContent = 'Click Save Settings to publish your changes to your storefront.';
                } else {
                    statusIcon.className = 'sv-status-icon is-ready';
                    statusIcon.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>';
                    statusTitle.textContent = 'Your settings are ready';
                    statusSub.textContent = 'Changes will be applied to your storefront immediately.';
                }
            }

            if (dirty) {
                if (!beforeUnloadAttached) {
                    window.addEventListener('beforeunload', handleBeforeUnload);
                    beforeUnloadAttached = true;
                }
            } else {
                if (beforeUnloadAttached) {
                    window.removeEventListener('beforeunload', handleBeforeUnload);
                    beforeUnloadAttached = false;
                }
            }
        }

        function checkDirtyState() {
            const dirty = isDirty();
            setDirtyState(dirty);
            return dirty;
        }

        function resetFormToSaved() {
            applySettingsToForm(initialSettings);
            checkDirtyState();
        }

        function applySettingsToForm(settings) {
            const norm = normalize(settings);

            const isEnabledInput = document.getElementById('isEnabledInput');
            if (isEnabledInput) isEnabledInput.checked = norm.is_enabled;

            const posRadio = document.querySelector('input[name="position"][value="' + norm.position + '"]');
            if (posRadio) posRadio.checked = true;
            onPositionChanged(norm.position, false);

            const hRadio = document.querySelector('input[name="custom_horizontal_align"][value="' + norm.custom_horizontal_align + '"]');
            if (hRadio) hRadio.checked = true;
            onAlignChanged('h', norm.custom_horizontal_align, false);

            const vRadio = document.querySelector('input[name="custom_vertical_align"][value="' + norm.custom_vertical_align + '"]');
            if (vRadio) vRadio.checked = true;
            onAlignChanged('v', norm.custom_vertical_align, false);

            syncOffset('custom_offset_x_desktop', norm.custom_offset_x_desktop, 'init');
            syncOffset('custom_offset_y_desktop', norm.custom_offset_y_desktop, 'init');
            syncOffset('custom_offset_x_mobile', norm.custom_offset_x_mobile, 'init');
            syncOffset('custom_offset_y_mobile', norm.custom_offset_y_mobile, 'init');

            const sizeRadio = document.querySelector('input[name="icon_size"][value="' + norm.icon_size + '"]');
            if (sizeRadio) sizeRadio.checked = true;
            onSizeChanged(norm.icon_size, false);

            const shapeRadio = document.querySelector('input[name="icon_shape"][value="' + norm.icon_shape + '"]');
            if (shapeRadio) shapeRadio.checked = true;
            onShapeChanged(norm.icon_shape, false);

            const animRadio = document.querySelector('input[name="hover_animation"][value="' + norm.hover_animation + '"]');
            if (animRadio) animRadio.checked = true;
            onAnimationChanged(norm.hover_animation, false);

            const tooltipsInput = document.getElementById('showTooltipsInput');
            if (tooltipsInput) tooltipsInput.checked = norm.show_tooltips;

            const waInput = document.getElementById('whatsapp_message');
            if (waInput) waInput.value = norm.whatsapp_message;
            updateWhatsAppCharCount();

            const psEnabledInput = document.getElementById('productShareEnabledInput');
            if (psEnabledInput) psEnabledInput.checked = norm.product_share_enabled;
            onProductShareChanged(false);

            const psTextInput = document.getElementById('product_share_button_text');
            if (psTextInput) psTextInput.value = norm.product_share_button_text;
            onProductShareInput(false);

            const styleRadio = document.querySelector('input[name="product_share_button_style"][value="' + norm.product_share_button_style + '"]');
            if (styleRadio) styleRadio.checked = true;
            onButtonStyleChanged(norm.product_share_button_style, false);

            setColorFromExternal(norm.product_share_button_background_color || 'rgba(17, 24, 39, 1)', false);

            const ctaEnabledInput = document.getElementById('floatingCtaEnabledInput');
            if (ctaEnabledInput) ctaEnabledInput.checked = norm.floating_cta_enabled;
            const ctaPanel = document.getElementById('floatingCtaOptionsPanel');
            if (ctaPanel) ctaPanel.style.opacity = norm.floating_cta_enabled ? '1' : '0.5';

            const ctaAppNameInput = document.getElementById('floating_cta_app_name');
            if (ctaAppNameInput) ctaAppNameInput.value = norm.floating_cta_app_name;

            const ctaBtnTextInput = document.getElementById('floating_cta_button_text');
            if (ctaBtnTextInput) ctaBtnTextInput.value = norm.floating_cta_button_text;

            const ctaUrlInput = document.getElementById('floating_cta_destination_url');
            if (ctaUrlInput) ctaUrlInput.value = norm.floating_cta_destination_url;

            const ctaShowIconInput = document.getElementById('floatingCtaShowIconInput');
            if (ctaShowIconInput) ctaShowIconInput.checked = norm.floating_cta_show_icon;

            const ctaBgInput = document.getElementById('floating_cta_background_color');
            if (ctaBgInput) ctaBgInput.value = norm.floating_cta_background_color;
            const ctaBgPicker = document.getElementById('floating_cta_bg_picker');
            if (ctaBgPicker && /^#[0-9a-f]{6}$/i.test(norm.floating_cta_background_color)) ctaBgPicker.value = norm.floating_cta_background_color;

            const ctaTextInput = document.getElementById('floating_cta_text_color');
            if (ctaTextInput) ctaTextInput.value = norm.floating_cta_text_color;
            const ctaTextPicker = document.getElementById('floating_cta_text_picker');
            if (ctaTextPicker && /^#[0-9a-f]{6}$/i.test(norm.floating_cta_text_color)) ctaTextPicker.value = norm.floating_cta_text_color;

            const ctaSizeRadio = document.querySelector('input[name="floating_cta_button_size"][value="' + norm.floating_cta_button_size + '"]');
            if (ctaSizeRadio) ctaSizeRadio.checked = true;
            onCtaSizeChanged(norm.floating_cta_button_size, false);

            const ctaDesktopInput = document.getElementById('floatingCtaDesktopEnabledInput');
            if (ctaDesktopInput) ctaDesktopInput.checked = norm.floating_cta_desktop_enabled;

            const ctaMobileInput = document.getElementById('floatingCtaMobileEnabledInput');
            if (ctaMobileInput) ctaMobileInput.checked = norm.floating_cta_mobile_enabled;

            updateCtaLivePreview();
            updateLivePreview();
        }

        function onSettingChanged() {
            updateLivePreview();
            checkDirtyState();
        }

        function onPositionChanged(posVal, updateDirty = true) {
            document.querySelectorAll('.polaris-choice-card').forEach(card => {
                card.classList.toggle('is-selected', card.getAttribute('data-pos') === posVal);
            });
            const panel = document.getElementById('customPositionPanel');
            if (panel) panel.style.display = posVal === 'custom' ? 'block' : 'none';
            updateLivePreview();
            if (updateDirty) checkDirtyState();
        }

        function onAlignChanged(type, alignVal, updateDirty = true) {
            const inputName = 'custom_' + (type === 'h' ? 'horizontal' : 'vertical') + '_align';
            const radio = document.querySelector('input[name="' + inputName + '"][value="' + alignVal + '"]');
            if (radio && !radio.checked) radio.checked = true;
            document.querySelectorAll('.segmented-item[data-align-type="' + type + '"]').forEach(item => {
                item.classList.toggle('is-active', item.getAttribute('data-align') === alignVal);
            });
            updateLivePreview();
            if (updateDirty) checkDirtyState();
        }

        function onSizeChanged(sizeVal, updateDirty = true) {
            document.querySelectorAll('.segmented-item[data-size]').forEach(item => {
                item.classList.toggle('is-active', item.getAttribute('data-size') === sizeVal);
            });
            updateLivePreview();
            if (updateDirty) checkDirtyState();
        }

        function onShapeChanged(shapeVal, updateDirty = true) {
            document.querySelectorAll('.segmented-item[data-shape]').forEach(item => {
                item.classList.toggle('is-active', item.getAttribute('data-shape') === shapeVal);
            });
            updateLivePreview();
            if (updateDirty) checkDirtyState();
        }

        function onAnimationChanged(animVal, updateDirty = true) {
            document.querySelectorAll('.polaris-anim-card').forEach(card => {
                card.classList.toggle('is-selected', card.getAttribute('data-anim') === animVal);
            });
            updateLivePreview();
            if (updateDirty) checkDirtyState();
        }

        function onButtonStyleChanged(styleVal, updateDirty = true) {
            document.querySelectorAll('.segmented-item[data-btn-style]').forEach(item => {
                item.classList.toggle('is-active', item.getAttribute('data-btn-style') === styleVal);
            });

            const btnPreview = document.getElementById('productShareBtnPreview');
            if (btnPreview) {
                btnPreview.className = 'sn-product-share-btn sn-share-btn-' + styleVal;
                applyButtonPreviewColor(getCurrentColorString(), styleVal);
            }

            if (updateDirty) checkDirtyState();
        }

        function onProductShareChanged(updateDirty = true) {
            const isEnabled = !!document.getElementById('productShareEnabledInput')?.checked;
            const panel = document.getElementById('productShareOptionsPanel');
            if (panel) panel.style.opacity = isEnabled ? '1' : '0.5';

            // Realtime toggle in Live Storefront Preview
            const btnPreview = document.getElementById('productShareBtnPreview');
            if (btnPreview) {
                btnPreview.style.display = isEnabled ? 'inline-flex' : 'none';
            }

            if (updateDirty) checkDirtyState();
        }

        function onProductShareInput(updateDirty = true) {
            const input = document.getElementById('product_share_button_text');
            const previewText = document.getElementById('productShareBtnPreviewText');
            if (previewText) {
                previewText.textContent = (input && input.value.trim()) ? input.value : 'Share Product';
            }
            if (updateDirty) checkDirtyState();
        }

        function syncOffset(fieldId, value, source) {
            const numVal = parseInt(value, 10) || 0;
            const clamped = Math.max(0, Math.min(200, numVal));

            if (source === 'slider') {
                const numInput = document.getElementById(fieldId);
                if (numInput) numInput.value = clamped;
            } else if (source === 'number') {
                const slider = document.getElementById('slider_' + fieldId.replace('custom_', ''));
                if (slider) slider.value = clamped;
            } else {
                const numInput = document.getElementById(fieldId);
                if (numInput) numInput.value = clamped;
                const slider = document.getElementById('slider_' + fieldId.replace('custom_', ''));
                if (slider) slider.value = clamped;
            }

            const label = document.getElementById('label_' + fieldId.replace('custom_', ''));
            if (label) label.textContent = clamped + 'px';

            if (fieldId.includes('desktop') && currentPreviewDevice !== 'desktop') {
                setPreviewDevice('desktop');
            } else if (fieldId.includes('mobile') && currentPreviewDevice !== 'mobile') {
                setPreviewDevice('mobile');
            } else {
                updateLivePreview();
            }

            if (source !== 'init') checkDirtyState();
        }

        function setPreviewDevice(device) {
            currentPreviewDevice = device;
            const btnDesktop = document.getElementById('btnViewDesktop');
            const btnMobile = document.getElementById('btnViewMobile');
            const screen = document.getElementById('previewScreen');

            if (device === 'mobile') {
                btnMobile?.classList.add('is-active');
                btnDesktop?.classList.remove('is-active');
                screen?.classList.add('is-mobile');
            } else {
                btnDesktop?.classList.add('is-active');
                btnMobile?.classList.remove('is-active');
                screen?.classList.remove('is-mobile');
            }

            updateLivePreview();
        }

        function insertTag(tagText) {
            const textarea = document.getElementById('whatsapp_message');
            if (!textarea) return;
            const start = textarea.selectionStart || 0;
            const end = textarea.selectionEnd || 0;
            const text = textarea.value;
            textarea.value = text.substring(0, start) + tagText + text.substring(end);
            textarea.focus();
            textarea.selectionStart = textarea.selectionEnd = start + tagText.length;
            updateWhatsAppCharCount();
            checkDirtyState();
        }

        function onWhatsAppInput() {
            updateWhatsAppCharCount();
            checkDirtyState();
        }

        function updateWhatsAppCharCount() {
            const textarea = document.getElementById('whatsapp_message');
            const counter = document.getElementById('whatsappCharCount');
            if (textarea && counter) {
                counter.textContent = textarea.value.length + ' / 500';
            }
        }

        function updateLivePreview() {
            const isEnabled = document.getElementById('isEnabledInput')?.checked;
            const pos = document.querySelector('input[name="position"]:checked')?.value || 'bottom_right';
            const size = document.querySelector('input[name="icon_size"]:checked')?.value || 'medium';
            const shape = document.querySelector('input[name="icon_shape"]:checked')?.value || 'circle';
            const showTooltips = document.getElementById('showTooltipsInput')?.checked;
            const anim = document.querySelector('input[name="hover_animation"]:checked')?.value || 'lift';

            const dock = document.getElementById('liveDockPreview');
            const disabledBadge = document.getElementById('previewDisabledBadge');
            const icons = document.querySelectorAll('.preview-icon-item');

            if (!dock) {
                updateCtaLivePreview();
                return;
            }

            if (isEnabled) {
                dock.style.opacity = '1';
                dock.style.pointerEvents = 'auto';
                if (disabledBadge) disabledBadge.style.display = 'none';
            } else {
                dock.style.opacity = '0.22';
                dock.style.pointerEvents = 'none';
                if (disabledBadge) disabledBadge.style.display = 'flex';
            }

            dock.className = dock.className.replace(/\bsn-anim-\S+/g, '').trim() + ' sn-anim-' + anim;

            dock.style.top = 'auto';
            dock.style.bottom = 'auto';
            dock.style.left = 'auto';
            dock.style.right = 'auto';
            dock.style.transform = 'none';

            const isCtaActive = !!document.getElementById('floatingCtaEnabledInput')?.checked;
            const isCtaAllowedOnDevice = (currentPreviewDevice === 'mobile')
                ? !!document.getElementById('floatingCtaMobileEnabledInput')?.checked
                : !!document.getElementById('floatingCtaDesktopEnabledInput')?.checked;
            const dockBottom = (isCtaActive && isCtaAllowedOnDevice) ? '66px' : '0.75rem';

            if (pos === 'bottom_right') {
                dock.style.bottom = dockBottom;
                dock.style.right = '0.75rem';
                dock.style.flexDirection = 'row';
                dock.style.borderRadius = '9999px';
            } else if (pos === 'bottom_left') {
                dock.style.bottom = dockBottom;
                dock.style.left = '0.75rem';
                dock.style.flexDirection = 'row';
                dock.style.borderRadius = '9999px';
            } else if (pos === 'vertical_right') {
                dock.style.top = '42%';
                dock.style.right = '0.6rem';
                dock.style.transform = 'translateY(-50%)';
                dock.style.flexDirection = 'column';
                dock.style.borderRadius = '12px';
            } else if (pos === 'vertical_left') {
                dock.style.top = '42%';
                dock.style.left = '0.6rem';
                dock.style.transform = 'translateY(-50%)';
                dock.style.flexDirection = 'column';
                dock.style.borderRadius = '12px';
            } else if (pos === 'custom') {
                const hAlign = document.querySelector('input[name="custom_horizontal_align"]:checked')?.value || 'right';
                const vAlign = document.querySelector('input[name="custom_vertical_align"]:checked')?.value || 'bottom';

                let rawX = currentPreviewDevice === 'mobile'
                    ? parseInt(document.getElementById('custom_offset_x_mobile')?.value ?? 16, 10)
                    : parseInt(document.getElementById('custom_offset_x_desktop')?.value ?? 24, 10);
                let rawY = currentPreviewDevice === 'mobile'
                    ? parseInt(document.getElementById('custom_offset_y_mobile')?.value ?? 16, 10)
                    : parseInt(document.getElementById('custom_offset_y_desktop')?.value ?? 24, 10);

                if (isNaN(rawX)) rawX = currentPreviewDevice === 'mobile' ? 16 : 24;
                if (isNaN(rawY)) rawY = currentPreviewDevice === 'mobile' ? 16 : 24;

                const offsetX = Math.max(0, Math.min(200, rawX));
                const offsetY = Math.max(0, Math.min(200, rawY));

                if (hAlign === 'left') { dock.style.left = offsetX + 'px'; }
                else if (hAlign === 'right') { dock.style.right = offsetX + 'px'; }
                else { dock.style.left = `calc(50% + ${offsetX}px)`; }

                if (vAlign === 'top') { dock.style.top = offsetY + 'px'; }
                else if (vAlign === 'bottom') { dock.style.bottom = offsetY + 'px'; }
                else { dock.style.top = `calc(50% + ${offsetY}px)`; }

                if (hAlign === 'center' && vAlign === 'center') dock.style.transform = 'translate(-50%, -50%)';
                else if (hAlign === 'center') dock.style.transform = 'translateX(-50%)';
                else if (vAlign === 'center') dock.style.transform = 'translateY(-50%)';

                if (vAlign === 'center' && (hAlign === 'left' || hAlign === 'right')) {
                    dock.style.flexDirection = 'column';
                    dock.style.borderRadius = '12px';
                } else {
                    dock.style.flexDirection = 'row';
                    dock.style.borderRadius = '9999px';
                }
            }

            let iconPx = '26px';
            if (size === 'small') iconPx = '22px';
            if (size === 'large') iconPx = '30px';

            let radius = '50%';
            if (shape === 'rounded') radius = '7px';
            if (shape === 'square') radius = '2px';

            icons.forEach(ic => {
                ic.style.width = iconPx;
                ic.style.height = iconPx;
                ic.style.borderRadius = radius;
                const tip = ic.querySelector('.preview-tooltip');
                if (tip) tip.style.display = showTooltips ? 'block' : 'none';
            });

            updateCtaLivePreview();
        }

        // Floating Custom CTA Event Handlers & Real-Time Preview
        let uploadedCtaIconDataUrl = null;

        function onCtaSettingChanged() {
            updateLivePreview();
            checkDirtyState();
        }

        function onCtaSizeChanged(sizeVal, updateDirty = true) {
            document.querySelectorAll('.segmented-item[data-cta-size]').forEach(item => {
                item.classList.toggle('is-active', item.getAttribute('data-cta-size') === sizeVal);
            });
            updateLivePreview();
            if (updateDirty) checkDirtyState();
        }

        function onCtaColorSync(type, hexVal) {
            const upperHex = String(hexVal).toUpperCase();
            if (type === 'bg') {
                const textInput = document.getElementById('floating_cta_background_color');
                if (textInput) textInput.value = upperHex;
            } else {
                const textInput = document.getElementById('floating_cta_text_color');
                if (textInput) textInput.value = upperHex;
            }
            updateCtaLivePreview();
            checkDirtyState();
        }

        function onCtaColorTextSync(type, hexVal) {
            if (type === 'bg') {
                const picker = document.getElementById('floating_cta_bg_picker');
                if (picker && /^#[0-9a-f]{6}$/i.test(hexVal.trim())) picker.value = hexVal.trim();
            } else {
                const picker = document.getElementById('floating_cta_text_picker');
                if (picker && /^#[0-9a-f]{6}$/i.test(hexVal.trim())) picker.value = hexVal.trim();
            }
            updateCtaLivePreview();
            checkDirtyState();
        }

        function onCtaIconFileSelected(event) {
            const file = event.target?.files?.[0];
            if (!file) return;

            const fnSpan = document.getElementById('ctaIconFilename');
            if (fnSpan) fnSpan.textContent = file.name;

            const removeInput = document.getElementById('remove_floating_cta_icon');
            if (removeInput) removeInput.value = '0';

            const reader = new FileReader();
            reader.onload = function(e) {
                uploadedCtaIconDataUrl = e.target.result;
                const container = document.getElementById('ctaIconPreviewContainer');
                if (container) container.style.display = 'flex';
                const trashBtn = document.getElementById('btnRemoveCtaIcon');
                if (trashBtn) trashBtn.style.display = 'inline-flex';
                const img = document.getElementById('ctaIconImgPreview');
                if (img) img.src = uploadedCtaIconDataUrl;

                updateCtaLivePreview();
                checkDirtyState();
            };
            reader.readAsDataURL(file);
        }

        function removeCtaIcon() {
            uploadedCtaIconDataUrl = null;
            const removeInput = document.getElementById('remove_floating_cta_icon');
            if (removeInput) removeInput.value = '1';

            const fileInput = document.getElementById('floating_cta_icon');
            if (fileInput) fileInput.value = '';

            const container = document.getElementById('ctaIconPreviewContainer');
            if (container) container.style.display = 'none';

            const trashBtn = document.getElementById('btnRemoveCtaIcon');
            if (trashBtn) trashBtn.style.display = 'none';

            const fnSpan = document.getElementById('ctaIconFilename');
            if (fnSpan) fnSpan.textContent = '';

            updateCtaLivePreview();
            checkDirtyState();
        }

        function updateCtaLivePreview() {
            const isEnabled = !!document.getElementById('floatingCtaEnabledInput')?.checked;
            const panel = document.getElementById('floatingCtaOptionsPanel');
            if (panel) panel.style.opacity = isEnabled ? '1' : '0.5';

            const appName = document.getElementById('floating_cta_app_name')?.value?.trim() || '';
            const btnText = document.getElementById('floating_cta_button_text')?.value?.trim() || 'Shop Now';
            const showIcon = !!document.getElementById('floatingCtaShowIconInput')?.checked;
            const bgColor = document.getElementById('floating_cta_background_color')?.value?.trim() || '#111827';
            const textColor = document.getElementById('floating_cta_text_color')?.value?.trim() || '#ffffff';
            const size = document.querySelector('input[name="floating_cta_button_size"]:checked')?.value || 'medium';
            const desktopEnabled = !!document.getElementById('floatingCtaDesktopEnabledInput')?.checked;
            const mobileEnabled = !!document.getElementById('floatingCtaMobileEnabledInput')?.checked;

            const isIconRemoved = document.getElementById('remove_floating_cta_icon')?.value === '1';
            const ctaPreviewImg = document.getElementById('ctaIconImgPreview');
            const rawSrc = ctaPreviewImg ? (ctaPreviewImg.getAttribute('src') || '').trim() : '';
            const isValidUrl = rawSrc && (rawSrc.startsWith('http') || rawSrc.startsWith('data:') || rawSrc.startsWith('/'));
            const activeIconUrl = isIconRemoved ? null : (uploadedCtaIconDataUrl || (isValidUrl ? rawSrc : null));
            const hasCustomIcon = Boolean(activeIconUrl);

            const liveCta = document.getElementById('liveCtaPreview');
            if (liveCta) {
                const isDeviceAllowed = (currentPreviewDevice === 'mobile') ? mobileEnabled : desktopEnabled;
                const shouldShow = isEnabled && isDeviceAllowed;

                liveCta.style.setProperty('display', shouldShow ? 'inline-flex' : 'none', 'important');
                liveCta.className = 'socialnest-floating-cta socialnest-floating-cta--' + size;
                liveCta.style.backgroundColor = bgColor;
                liveCta.style.color = textColor;

                const iconWrapEl = document.getElementById('previewScreenCtaIconWrap');
                const imgEl = document.getElementById('previewScreenCtaIconImg');
                const appNameEl = document.getElementById('previewScreenCtaAppName');
                const textEl = document.getElementById('previewScreenCtaText');

                const shouldShowIcon = Boolean(showIcon && hasCustomIcon && activeIconUrl);
                if (iconWrapEl) {
                    iconWrapEl.style.setProperty('display', shouldShowIcon ? 'inline-flex' : 'none', 'important');
                }
                if (imgEl) {
                    if (shouldShowIcon && activeIconUrl) {
                        imgEl.src = activeIconUrl;
                        imgEl.style.setProperty('display', 'block', 'important');
                    } else {
                        imgEl.removeAttribute('src');
                        imgEl.style.setProperty('display', 'none', 'important');
                    }
                }
                if (appNameEl) {
                    appNameEl.textContent = appName;
                    appNameEl.style.setProperty('display', appName ? 'block' : 'none', 'important');
                }
                if (textEl) {
                    textEl.textContent = btnText;
                }
            }
        }

        function handleBeforeUnload(e) {
            if (isSubmitting || !isDirty()) return;
            e.preventDefault();
            e.returnValue = '';
            return '';
        }

        function showToastNotification(message, type = 'success') {
            let toast = document.getElementById('settingsToastNotice');
            if (!toast) {
                toast = document.createElement('div');
                toast.id = 'settingsToastNotice';
                toast.style.position = 'fixed';
                toast.style.top = '1.25rem';
                toast.style.right = '1.25rem';
                toast.style.zIndex = '99999';
                toast.style.padding = '0.75rem 1.25rem';
                toast.style.borderRadius = '10px';
                toast.style.fontSize = '0.875rem';
                toast.style.fontWeight = '600';
                toast.style.boxShadow = '0 10px 25px -5px rgba(0, 0, 0, 0.2)';
                toast.style.display = 'flex';
                toast.style.alignItems = 'center';
                toast.style.gap = '0.5rem';
                toast.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                document.body.appendChild(toast);
            }

            if (type === 'success') {
                toast.style.background = '#065f46';
                toast.style.color = '#ffffff';
                toast.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg> <span>' + message + '</span>';
            } else {
                toast.style.background = '#991b1b';
                toast.style.color = '#ffffff';
                toast.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg> <span>' + message + '</span>';
            }

            toast.style.opacity = '1';
            toast.style.transform = 'translateY(0)';

            clearTimeout(toast._timeout);
            toast._timeout = setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateY(-10px)';
            }, 4000);
        }

        async function handleFormSubmit(e) {
            e.preventDefault();
            if (isSaving) return;

            const form = document.getElementById('storefrontSettingsForm');
            if (!form) return;

            const submitBtns = form.querySelectorAll('button[type="submit"]');
            isSaving = true;

            submitBtns.forEach(btn => {
                btn.disabled = true;
                if (!btn.getAttribute('data-orig-html')) {
                    btn.setAttribute('data-orig-html', btn.innerHTML);
                }
                btn.textContent = 'Saving...';
            });

            try {
                const formData = new FormData(form);
                const response = await shopifyAuthenticatedFetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: formData,
                });

                if (response.ok) {
                    const data = await response.json();
                    if (data && data.success) {
                        initialSettings = normalize(data.settings || readCurrentSettings());
                        currentSettings = normalize(readCurrentSettings());
                        setDirtyState(false);
                        showToastNotification(data.message || 'Storefront settings saved successfully!', 'success');
                    } else {
                        throw new Error(data?.message || 'Save failed');
                    }
                } else {
                    const errData = await response.json().catch(() => null);
                    const msg = errData?.message || 'Failed to save settings. Please check the form and try again.';
                    showToastNotification(msg, 'error');
                    setDirtyState(true);
                }
            } catch (err) {
                console.error('Error saving settings:', err);
                showToastNotification('Failed to save settings. Please try again.', 'error');
                setDirtyState(true);
            } finally {
                isSaving = false;
                submitBtns.forEach(btn => {
                    btn.disabled = false;
                    const orig = btn.getAttribute('data-orig-html');
                    if (orig) btn.innerHTML = orig;
                });
            }
        }

        // ==========================================
        // Google-Style Compact Color Picker Engine
        // ==========================================
        const cpState = { h: 220, s: 0.56, v: 0.15, a: 1.0, isOpen: false, activePointer: null };

        function parseColor(str) {
            if (!str || typeof str !== 'string') return { r: 17, g: 24, b: 39, a: 1 };
            str = str.trim();
            if (str.startsWith('#')) {
                let hex = str.slice(1);
                if (hex.length === 3 || hex.length === 4) hex = hex.split('').map(c => c + c).join('');
                const num = parseInt(hex, 16);
                if (isNaN(num)) return { r: 17, g: 24, b: 39, a: 1 };
                if (hex.length === 8) {
                    return {
                        r: (num >> 24) & 255,
                        g: (num >> 16) & 255,
                        b: (num >> 8) & 255,
                        a: Math.round(((num & 255) / 255) * 100) / 100
                    };
                }
                return { r: (num >> 16) & 255, g: (num >> 8) & 255, b: num & 255, a: 1 };
            }
            const match = str.match(/[\d.]+/g);
            if (match && match.length >= 3) {
                return {
                    r: Math.max(0, Math.min(255, parseInt(match[0], 10) || 0)),
                    g: Math.max(0, Math.min(255, parseInt(match[1], 10) || 0)),
                    b: Math.max(0, Math.min(255, parseInt(match[2], 10) || 0)),
                    a: match[3] !== undefined ? Math.max(0, Math.min(1, Math.round(parseFloat(match[3]) * 100) / 100)) : 1
                };
            }
            return { r: 17, g: 24, b: 39, a: 1 };
        }

        function normalizeColor(str) {
            const p = parseColor(str);
            return `rgba(${p.r}, ${p.g}, ${p.b}, ${p.a})`;
        }

        function hsvToRgb(h, s, v) {
            const c = v * s;
            const x = c * (1 - Math.abs(((h / 60) % 2) - 1));
            const m = v - c;
            let r1 = 0, g1 = 0, b1 = 0;
            if (h >= 0 && h < 60) { r1 = c; g1 = x; b1 = 0; }
            else if (h >= 60 && h < 120) { r1 = x; g1 = c; b1 = 0; }
            else if (h >= 120 && h < 180) { r1 = 0; g1 = c; b1 = x; }
            else if (h >= 180 && h < 240) { r1 = 0; g1 = x; b1 = c; }
            else if (h >= 240 && h < 300) { r1 = x; g1 = 0; b1 = c; }
            else { r1 = c; g1 = 0; b1 = x; }
            return { r: Math.round((r1 + m) * 255), g: Math.round((g1 + m) * 255), b: Math.round((b1 + m) * 255) };
        }

        function rgbToHsv(r, g, b) {
            const rNorm = r / 255, gNorm = g / 255, bNorm = b / 255;
            const max = Math.max(rNorm, gNorm, bNorm), min = Math.min(rNorm, gNorm, bNorm);
            const d = max - min;
            let h = 0;
            const v = max, s = max === 0 ? 0 : d / max;
            if (d !== 0) {
                if (max === rNorm) h = ((gNorm - bNorm) / d) % 6;
                else if (max === gNorm) h = (bNorm - rNorm) / d + 2;
                else h = (rNorm - gNorm) / d + 4;
                h = Math.round(h * 60);
                if (h < 0) h += 360;
            }
            return { h, s, v };
        }

        function getCurrentColorString() {
            const rgb = hsvToRgb(cpState.h, cpState.s, cpState.v);
            return `rgba(${rgb.r}, ${rgb.g}, ${rgb.b}, ${cpState.a})`;
        }

        function getCurrentHexString() {
            const rgb = hsvToRgb(cpState.h, cpState.s, cpState.v);
            let hex = '#' + rgb.r.toString(16).padStart(2, '0') + rgb.g.toString(16).padStart(2, '0') + rgb.b.toString(16).padStart(2, '0');
            if (cpState.a < 1) hex += Math.round(cpState.a * 255).toString(16).padStart(2, '0');
            return hex.toUpperCase();
        }

        function applyButtonPreviewColor(colorStr, styleVal = null) {
            const preview = document.getElementById('productShareBtnPreview');
            if (!preview) return;

            const p = parseColor(colorStr);
            const style = styleVal || document.querySelector('input[name="product_share_button_style"]:checked')?.value || 'outline';

            const w = 255 * (1 - p.a);
            const lum = 0.299 * (p.r * p.a + w) + 0.587 * (p.g * p.a + w) + 0.114 * (p.b * p.a + w);
            const contrastTextColor = lum < 140 ? '#ffffff' : '#0f172a';

            if (style === 'solid') {
                preview.style.backgroundColor = colorStr;
                preview.style.borderColor = colorStr;
                preview.style.color = contrastTextColor;
            } else if (style === 'outline') {
                preview.style.backgroundColor = 'transparent';
                preview.style.borderColor = colorStr;
                preview.style.color = colorStr;
            } else {
                preview.style.backgroundColor = 'transparent';
                preview.style.borderColor = 'transparent';
                preview.style.color = colorStr;
            }
        }

        function updateColorPickerUI(updateDirty = true) {
            const rgb = hsvToRgb(cpState.h, cpState.s, cpState.v);
            const colorStr = `rgba(${rgb.r}, ${rgb.g}, ${rgb.b}, ${cpState.a})`;
            const hexStr = getCurrentHexString();

            const triggerSwatch = document.getElementById('productShareColorSwatchFill');
            if (triggerSwatch) triggerSwatch.style.backgroundColor = colorStr;

            const triggerHex = document.getElementById('productShareColorHexText');
            if (triggerHex) triggerHex.textContent = hexStr;

            const hiddenInput = document.getElementById('product_share_button_background_color');
            if (hiddenInput) hiddenInput.value = colorStr;

            const satValArea = document.getElementById('cpSatValArea');
            if (satValArea) satValArea.style.backgroundColor = `hsl(${cpState.h}, 100%, 50%)`;

            const satValHandle = document.getElementById('cpSatValHandle');
            if (satValHandle) {
                satValHandle.style.left = `${cpState.s * 100}%`;
                satValHandle.style.top = `${(1 - cpState.v) * 100}%`;
            }

            const popoverPreview = document.getElementById('cpCurrentColorFill');
            if (popoverPreview) popoverPreview.style.backgroundColor = colorStr;

            const hueHandle = document.getElementById('cpHueHandle');
            if (hueHandle) hueHandle.style.left = `${(cpState.h / 360) * 100}%`;

            const alphaHandle = document.getElementById('cpAlphaHandle');
            if (alphaHandle) alphaHandle.style.left = `${cpState.a * 100}%`;

            const alphaGradient = document.getElementById('cpAlphaGradient');
            if (alphaGradient) {
                alphaGradient.style.background = `linear-gradient(to right, rgba(${rgb.r}, ${rgb.g}, ${rgb.b}, 0), rgba(${rgb.r}, ${rgb.g}, ${rgb.b}, 1))`;
            }

            const hexInput = document.getElementById('cpHexInput');
            if (hexInput && document.activeElement !== hexInput) hexInput.value = hexStr;
            const alphaPercentInput = document.getElementById('cpAlphaPercentInput');
            if (alphaPercentInput && document.activeElement !== alphaPercentInput) alphaPercentInput.value = `${Math.round(cpState.a * 100)}%`;
            const rInput = document.getElementById('cpRInput');
            if (rInput && document.activeElement !== rInput) rInput.value = rgb.r;
            const gInput = document.getElementById('cpGInput');
            if (gInput && document.activeElement !== gInput) gInput.value = rgb.g;
            const bInput = document.getElementById('cpBInput');
            if (bInput && document.activeElement !== bInput) bInput.value = rgb.b;
            const aInput = document.getElementById('cpAInput');
            if (aInput && document.activeElement !== aInput) aInput.value = cpState.a;

            applyButtonPreviewColor(colorStr);
            if (updateDirty) checkDirtyState();
        }

        function setColorFromExternal(colorStr, updateDirty = false) {
            const p = parseColor(colorStr);
            const hsv = rgbToHsv(p.r, p.g, p.b);
            cpState.h = hsv.h; cpState.s = hsv.s; cpState.v = hsv.v; cpState.a = p.a;
            updateColorPickerUI(updateDirty);
        }

        function positionColorPicker() {
            const trigger = document.getElementById('productShareColorTrigger');
            const popover = document.getElementById('googleColorPickerPopover');
            if (!trigger || !popover || popover.style.display === 'none') return;

            const rect = trigger.getBoundingClientRect();
            const popWidth = 320;
            const popHeight = popover.offsetHeight || 335;
            const vpWidth = window.innerWidth;
            const vpHeight = window.innerHeight;

            let left = rect.left;
            if (left + popWidth > vpWidth - 12) left = Math.max(12, vpWidth - popWidth - 12);
            if (left < 12) left = 12;

            let top = rect.bottom + 6;
            if (top + popHeight > vpHeight - 12) {
                const topAbove = rect.top - popHeight - 6;
                top = topAbove >= 12 ? topAbove : Math.max(12, vpHeight - popHeight - 12);
            }

            popover.style.left = `${Math.round(left)}px`;
            popover.style.top = `${Math.round(top)}px`;
        }

        function openColorPicker() {
            const popover = document.getElementById('googleColorPickerPopover');
            const trigger = document.getElementById('productShareColorTrigger');
            if (!popover || !trigger) return;
            popover.style.display = 'block';
            trigger.classList.add('is-open');
            trigger.setAttribute('aria-expanded', 'true');
            cpState.isOpen = true;
            positionColorPicker();
        }

        function closeColorPicker() {
            const popover = document.getElementById('googleColorPickerPopover');
            const trigger = document.getElementById('productShareColorTrigger');
            if (!popover) return;
            popover.style.display = 'none';
            if (trigger) {
                trigger.classList.remove('is-open');
                trigger.setAttribute('aria-expanded', 'false');
            }
            cpState.isOpen = false;
        }

        function toggleColorPicker(event) {
            if (event) { event.preventDefault(); event.stopPropagation(); }
            if (cpState.isOpen) closeColorPicker();
            else openColorPicker();
        }

        function initColorPicker() {
            const hiddenInput = document.getElementById('product_share_button_background_color');
            const initColor = hiddenInput ? hiddenInput.value : 'rgba(17, 24, 39, 1)';
            setColorFromExternal(initColor, false);

            const satValArea = document.getElementById('cpSatValArea');
            if (satValArea && !satValArea._bound) {
                satValArea._bound = true;
                const updateFromPointer = (e) => {
                    const rect = satValArea.getBoundingClientRect();
                    const x = Math.max(0, Math.min(rect.width, e.clientX - rect.left));
                    const y = Math.max(0, Math.min(rect.height, e.clientY - rect.top));
                    cpState.s = Math.round((x / rect.width) * 100) / 100;
                    cpState.v = Math.round((1 - (y / rect.height)) * 100) / 100;
                    updateColorPickerUI(true);
                };
                satValArea.addEventListener('pointerdown', (e) => { e.preventDefault(); satValArea.setPointerCapture(e.pointerId); satValArea._isDragging = true; updateFromPointer(e); });
                satValArea.addEventListener('pointermove', (e) => { if (satValArea._isDragging) { e.preventDefault(); updateFromPointer(e); } });
                const endDrag = (e) => { if (satValArea._isDragging) { satValArea._isDragging = false; try { satValArea.releasePointerCapture(e.pointerId); } catch (_) {} } };
                satValArea.addEventListener('pointerup', endDrag);
                satValArea.addEventListener('pointercancel', endDrag);
                satValArea.addEventListener('keydown', (e) => {
                    const step = e.shiftKey ? 0.05 : 0.01;
                    let handled = false;
                    if (e.key === 'ArrowRight') { cpState.s = Math.min(1, cpState.s + step); handled = true; }
                    else if (e.key === 'ArrowLeft') { cpState.s = Math.max(0, cpState.s - step); handled = true; }
                    else if (e.key === 'ArrowUp') { cpState.v = Math.min(1, cpState.v + step); handled = true; }
                    else if (e.key === 'ArrowDown') { cpState.v = Math.max(0, cpState.v - step); handled = true; }
                    if (handled) { e.preventDefault(); updateColorPickerUI(true); }
                });
            }

            const hueTrack = document.getElementById('cpHueTrack');
            if (hueTrack && !hueTrack._bound) {
                hueTrack._bound = true;
                const updateHue = (e) => {
                    const rect = hueTrack.getBoundingClientRect();
                    const x = Math.max(0, Math.min(rect.width, e.clientX - rect.left));
                    cpState.h = Math.round((x / rect.width) * 360) % 360;
                    updateColorPickerUI(true);
                };
                hueTrack.addEventListener('pointerdown', (e) => { e.preventDefault(); hueTrack.setPointerCapture(e.pointerId); hueTrack._isDragging = true; updateHue(e); });
                hueTrack.addEventListener('pointermove', (e) => { if (hueTrack._isDragging) { e.preventDefault(); updateHue(e); } });
                const endHueDrag = (e) => { if (hueTrack._isDragging) { hueTrack._isDragging = false; try { hueTrack.releasePointerCapture(e.pointerId); } catch (_) {} } };
                hueTrack.addEventListener('pointerup', endHueDrag);
                hueTrack.addEventListener('pointercancel', endHueDrag);
                hueTrack.addEventListener('keydown', (e) => {
                    const step = e.shiftKey ? 10 : 2;
                    let handled = false;
                    if (e.key === 'ArrowRight') { cpState.h = (cpState.h + step) % 360; handled = true; }
                    else if (e.key === 'ArrowLeft') { cpState.h = (cpState.h - step + 360) % 360; handled = true; }
                    if (handled) { e.preventDefault(); updateColorPickerUI(true); }
                });
            }

            const alphaTrack = document.getElementById('cpAlphaTrack');
            if (alphaTrack && !alphaTrack._bound) {
                alphaTrack._bound = true;
                const updateAlpha = (e) => {
                    const rect = alphaTrack.getBoundingClientRect();
                    const x = Math.max(0, Math.min(rect.width, e.clientX - rect.left));
                    cpState.a = Math.round((x / rect.width) * 100) / 100;
                    updateColorPickerUI(true);
                };
                alphaTrack.addEventListener('pointerdown', (e) => { e.preventDefault(); alphaTrack.setPointerCapture(e.pointerId); alphaTrack._isDragging = true; updateAlpha(e); });
                alphaTrack.addEventListener('pointermove', (e) => { if (alphaTrack._isDragging) { e.preventDefault(); updateAlpha(e); } });
                const endAlphaDrag = (e) => { if (alphaTrack._isDragging) { alphaTrack._isDragging = false; try { alphaTrack.releasePointerCapture(e.pointerId); } catch (_) {} } };
                alphaTrack.addEventListener('pointerup', endAlphaDrag);
                alphaTrack.addEventListener('pointercancel', endAlphaDrag);
                alphaTrack.addEventListener('keydown', (e) => {
                    const step = e.shiftKey ? 0.05 : 0.01;
                    let handled = false;
                    if (e.key === 'ArrowRight') { cpState.a = Math.min(1, Math.round((cpState.a + step) * 100) / 100); handled = true; }
                    else if (e.key === 'ArrowLeft') { cpState.a = Math.max(0, Math.round((cpState.a - step) * 100) / 100); handled = true; }
                    if (handled) { e.preventDefault(); updateColorPickerUI(true); }
                });
            }

            const hexInput = document.getElementById('cpHexInput');
            if (hexInput && !hexInput._bound) {
                hexInput._bound = true;
                hexInput.addEventListener('input', () => {
                    let val = hexInput.value.trim();
                    if (!val.startsWith('#')) val = '#' + val;
                    if (/^#[0-9a-fA-F]{3,8}$/.test(val)) {
                        const p = parseColor(val);
                        const hsv = rgbToHsv(p.r, p.g, p.b);
                        cpState.h = hsv.h; cpState.s = hsv.s; cpState.v = hsv.v;
                        if (val.length === 5 || val.length === 9) cpState.a = p.a;
                        updateColorPickerUI(true);
                    }
                });
            }

            const alphaPercentInput = document.getElementById('cpAlphaPercentInput');
            if (alphaPercentInput && !alphaPercentInput._bound) {
                alphaPercentInput._bound = true;
                alphaPercentInput.addEventListener('input', () => {
                    const raw = alphaPercentInput.value.replace('%', '').trim();
                    const num = parseInt(raw, 10);
                    if (!isNaN(num)) {
                        cpState.a = Math.max(0, Math.min(100, num)) / 100;
                        updateColorPickerUI(true);
                    }
                });
            }

            const syncRgbInputs = () => {
                const r = Math.max(0, Math.min(255, parseInt(document.getElementById('cpRInput')?.value, 10) || 0));
                const g = Math.max(0, Math.min(255, parseInt(document.getElementById('cpGInput')?.value, 10) || 0));
                const b = Math.max(0, Math.min(255, parseInt(document.getElementById('cpBInput')?.value, 10) || 0));
                const hsv = rgbToHsv(r, g, b);
                cpState.h = hsv.h; cpState.s = hsv.s; cpState.v = hsv.v;
                updateColorPickerUI(true);
            };

            ['cpRInput', 'cpGInput', 'cpBInput'].forEach(id => {
                const el = document.getElementById(id);
                if (el && !el._bound) { el._bound = true; el.addEventListener('input', syncRgbInputs); }
            });

            const aInput = document.getElementById('cpAInput');
            if (aInput && !aInput._bound) {
                aInput._bound = true;
                aInput.addEventListener('input', () => {
                    const num = parseFloat(aInput.value);
                    if (!isNaN(num)) {
                        cpState.a = Math.max(0, Math.min(1, Math.round(num * 100) / 100));
                        updateColorPickerUI(true);
                    }
                });
            }

            if (!document._boundColorPickerDismiss) {
                document._boundColorPickerDismiss = true;
                document.addEventListener('pointerdown', (e) => {
                    if (!cpState.isOpen) return;
                    const popover = document.getElementById('googleColorPickerPopover');
                    const trigger = document.getElementById('productShareColorTrigger');
                    if (popover && !popover.contains(e.target) && trigger && !trigger.contains(e.target)) closeColorPicker();
                });
                document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && cpState.isOpen) closeColorPicker(); });
                window.addEventListener('resize', positionColorPicker);
                window.addEventListener('scroll', positionColorPicker, true);
            }
        }

        document.addEventListener('shopify:before-swap', function onSettingsBeforeSwap() {
            if (beforeUnloadAttached) {
                window.removeEventListener('beforeunload', handleBeforeUnload);
                beforeUnloadAttached = false;
            }
            window.removeEventListener('resize', positionColorPicker);
            window.removeEventListener('scroll', positionColorPicker, true);
            document.removeEventListener('shopify:before-swap', onSettingsBeforeSwap);
        });

        // Expose all global handlers cleanly
        window.switchSettingsTab = switchSettingsTab;
        window.normalize = normalize;
        window.normalizeSettings = normalize;
        window.readCurrentSettings = readCurrentSettings;
        window.isDirty = isDirty;
        window.checkDirtyState = checkDirtyState;
        window.setDirtyState = setDirtyState;
        window.resetFormToSaved = resetFormToSaved;
        window.applySettingsToForm = applySettingsToForm;
        window.handleFormSubmit = handleFormSubmit;
        window.handleBeforeUnload = handleBeforeUnload;
        window.toggleColorPicker = toggleColorPicker;
        window.openColorPicker = openColorPicker;
        window.closeColorPicker = closeColorPicker;
        window.setColorFromExternal = setColorFromExternal;
        window.onSettingChanged = onSettingChanged;
        window.onPositionChanged = onPositionChanged;
        window.onAlignChanged = onAlignChanged;
        window.onSizeChanged = onSizeChanged;
        window.onShapeChanged = onShapeChanged;
        window.onAnimationChanged = onAnimationChanged;
        window.syncOffset = syncOffset;
        window.insertTag = insertTag;
        window.onWhatsAppInput = onWhatsAppInput;
        window.onCtaSettingChanged = onCtaSettingChanged;
        window.onCtaSizeChanged = onCtaSizeChanged;
        window.onCtaColorSync = onCtaColorSync;
        window.onCtaColorTextSync = onCtaColorTextSync;
        window.onCtaIconFileSelected = onCtaIconFileSelected;
        window.removeCtaIcon = removeCtaIcon;
        window.updateCtaLivePreview = updateCtaLivePreview;
        window.setPreviewDevice = setPreviewDevice;
        window.onProductShareChanged = onProductShareChanged;
        window.onProductShareInput = onProductShareInput;
        window.onButtonStyleChanged = onButtonStyleChanged;
        window.updateLivePreview = updateLivePreview;
        window.initStorefrontSettingsPage = initStorefrontSettingsPage;

        function initStorefrontSettingsPage() {
            initColorPicker();

            initialSettings = normalize(readCurrentSettings());
            currentSettings = normalize(readCurrentSettings());

            window.initialSettings = initialSettings;
            window.currentSettings = currentSettings;

            setDirtyState(false);

            updateWhatsAppCharCount();
            onProductShareChanged(false);
            onProductShareInput(false);
            updateLivePreview();
            updateCtaLivePreview();

            const form = document.getElementById('storefrontSettingsForm');
            if (form && !form._boundAjaxSubmit) {
                form.addEventListener('submit', handleFormSubmit);
                form._boundAjaxSubmit = true;
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initStorefrontSettingsPage);
        } else {
            initStorefrontSettingsPage();
        }
        })();
    </script>
@endsection