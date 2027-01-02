@php
    $isEdit = isset($product) && $product;
    $existingGallery = $galleryImages ?? collect();
    $existingVars = $existingVariations ?? collect();
    $existingComboKeys = $existingVars->map(function ($pv) {
        return ($pv->size_id ?: 0) . '_' . ($pv->color_id ?: 0);
    })->values()->all();
    $coverPreview = $isEdit ? $product->image_url : asset('backend/images/no_images.png');
@endphp

<div class="col-md-12 mt-3">
    <div class="p-3" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px;">
        <h6 class="font-weight-bold text-dark mb-3" style="font-size: 14px;">
            <i class="feather icon-image mr-1 text-primary"></i> {{ __('Product Images & Gallery') }}
        </h6>

        <div class="row align-items-start">
            {{-- Primary / Cover Image --}}
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold text-dark">{{ __('Main / Cover Image') }}</label>
                <input class="form-control image-uploadify" type="file" name="images" accept="image/*" onchange="readURL(this);">
                @if ($isEdit)
                    <input type="hidden" name="old_image" value="{{ $product->images }}">
                @endif
                <small class="text-muted d-block mt-1">{{ __('Shown on product cards, POS, and as the first gallery photo.') }}</small>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold text-dark d-block">{{ __('Cover Preview') }}</label>
                <img id="image"
                     src="{{ $coverPreview }}"
                     style="border-radius: 8px; border: 1px solid #cbd5e1; object-fit: cover; background: #fff;"
                     width="110" height="110" />
            </div>

            {{-- Additional Multi-Image Gallery --}}
            <div class="col-md-12 pt-2" style="border-top: 1px dashed #cbd5e1;">
                <label class="form-label fw-bold text-dark">
                    <i class="feather icon-layers mr-1 text-info"></i> {{ __('Additional Gallery Images (Multiple Upload)') }}
                </label>
                <input id="galleryImagesInput"
                       class="form-control"
                       type="file"
                       name="gallery_images[]"
                       accept="image/*"
                       multiple>
                <small class="text-muted d-block mt-1">{{ __('Select multiple images at once (JPG, PNG, WEBP, max 5MB each). All images will appear in the website product details gallery.') }}</small>

                {{-- Newly selected gallery previews --}}
                <div id="galleryNewPreviewWrap" class="mt-2" style="display: none;">
                    <div class="small font-weight-bold text-success mb-1">{{ __('New Images Selected (Ready to Save):') }}</div>
                    <div id="galleryNewPreviewList" class="d-flex flex-wrap" style="gap: 10px;"></div>
                </div>

                {{-- Existing saved gallery images (Edit page) --}}
                @if ($isEdit && $existingGallery->isNotEmpty())
                    <div class="mt-3">
                        <div class="small font-weight-bold text-dark mb-2">{{ __('Uploaded Gallery Images:') }}</div>
                        <div id="existingGalleryList" class="d-flex flex-wrap" style="gap: 10px;">
                            @foreach ($existingGallery as $gImg)
                                <div class="position-relative existing-gallery-item"
                                     id="gallery-item-{{ $gImg->id }}"
                                     style="width: 96px; height: 96px; border-radius: 8px; overflow: hidden; border: 1px solid #cbd5e1; background: #fff;">
                                    <img src="{{ $gImg->image_url }}" alt="Gallery" style="width: 100%; height: 100%; object-fit: cover;">
                                    <button type="button"
                                            class="btn btn-danger btn-sm p-0 btn-delete-gallery-img"
                                            data-id="{{ $gImg->id }}"
                                            data-url="{{ route('product.gallery-image.delete', $gImg->id) }}"
                                            title="{{ __('Delete Image') }}"
                                            style="position: absolute; top: 4px; right: 4px; width: 22px; height: 22px; border-radius: 50%; line-height: 1; font-size: 12px;">
                                        &times;
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Variation-wise Image Upload Section --}}
<div class="col-md-12 mt-3" id="variationImagesCard" style="{{ ($isEdit && $existingVars->isNotEmpty()) ? '' : 'display: none;' }}">
    <div class="p-3" style="background: #fff7fb; border: 1px solid #f5c2d9; border-radius: 10px;">
        <div class="d-flex align-items-center justify-content-between flex-wrap mb-2" style="gap: 8px;">
            <h6 class="font-weight-bold text-dark mb-0" style="font-size: 14px;">
                <i class="feather icon-grid mr-1 text-danger"></i> {{ __('Variation-wise Images') }}
            </h6>
            <small class="text-muted">{{ __('Upload a specific photo for each color or size+color variation. Website will auto-switch image when customer selects that variation.') }}</small>
        </div>

        {{-- Existing Variations (Edit Page) --}}
        @if ($isEdit && $existingVars->isNotEmpty())
            <div class="mb-3">
                <div class="small font-weight-bold text-dark mb-2">{{ __('Existing Variations:') }}</div>
                <div class="row">
                    @foreach ($existingVars as $pv)
                        @php
                            $vParts = [];
                            if ($pv->color?->color) $vParts[] = 'Color: ' . $pv->color->color;
                            if ($pv->size?->size) $vParts[] = 'Size: ' . $pv->size->size;
                            $vLabel = !empty($vParts) ? implode(' | ', $vParts) : ('Variation #' . $pv->id);
                            $hasVImg = !empty($pv->image);
                        @endphp
                        <div class="col-md-4 col-sm-6 mb-2">
                            <div class="p-2 bg-white border rounded d-flex align-items-center" style="gap: 10px;">
                                <div class="position-relative flex-shrink-0" style="width: 62px; height: 62px; border-radius: 6px; overflow: hidden; border: 1px solid #cbd5e1; background: #f8fafc;">
                                    <img id="var-preview-{{ $pv->id }}"
                                         src="{{ $hasVImg ? $pv->image_url : asset('backend/images/no_images.png') }}"
                                         style="width: 100%; height: 100%; object-fit: cover;">
                                    @if ($hasVImg)
                                        <button type="button"
                                                class="btn btn-danger btn-sm p-0 btn-delete-var-img"
                                                data-id="{{ $pv->id }}"
                                                data-url="{{ route('product.variation-image.delete', $pv->id) }}"
                                                title="{{ __('Remove Variation Image') }}"
                                                style="position: absolute; top: 2px; right: 2px; width: 18px; height: 18px; border-radius: 50%; line-height: 1; font-size: 11px;">
                                            &times;
                                        </button>
                                    @endif
                                </div>
                                <div style="min-width: 0; flex: 1;">
                                    <div class="font-weight-bold text-dark text-truncate" style="font-size: 12px;" title="{{ $vLabel }}">{{ $vLabel }}</div>
                                    <input type="file"
                                           name="variation_images[{{ $pv->id }}]"
                                           accept="image/*"
                                           class="form-control form-control-sm mt-1 var-img-input"
                                           data-preview="#var-preview-{{ $pv->id }}"
                                           style="font-size: 11px; padding: 2px;">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Color-wise Quick Upload (applies to all sizes of that color without an exact variation upload) --}}
        <div id="colorQuickImagesWrap" class="mb-3" style="display: none;">
            <div class="small font-weight-bold text-primary mb-2">
                <i class="feather icon-droplet mr-1"></i> {{ __('Quick Upload by Color (Optional — applies to all sizes of the same color):') }}
            </div>
            <div id="colorQuickImagesList" class="row"></div>
        </div>

        {{-- Dynamic Newly Selected Variation Combos --}}
        <div id="dynamicVarImagesWrap" style="display: none;">
            <div class="small font-weight-bold text-dark mb-2">{{ __('New Variation Combination Images:') }}</div>
            <div id="dynamicVarImagesList" class="row"></div>
        </div>
    </div>
</div>

@push('js')
<script>
(function() {
    const existingComboKeys = new Set(@json($existingComboKeys));
    const placeholderSrc = @json(asset('backend/images/no_images.png'));
    const csrfToken = @json(csrf_token());

    // Helper: live preview for any file input with data-preview selector
    $(document).on('change', '.var-img-input', function() {
        const previewSel = $(this).data('preview');
        if (this.files && this.files[0] && previewSel) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $(previewSel).attr('src', e.target.result);
            };
            reader.readAsDataURL(this.files[0]);
        }
    });

    // Multi-image gallery live preview + removable before upload via DataTransfer
    const galleryInput = document.getElementById('galleryImagesInput');
    let galleryDT = new DataTransfer();

    function renderGalleryPreviews() {
        const wrap = document.getElementById('galleryNewPreviewWrap');
        const list = document.getElementById('galleryNewPreviewList');
        if (!wrap || !list) return;
        list.innerHTML = '';

        if (galleryDT.files.length === 0) {
            wrap.style.display = 'none';
            return;
        }

        wrap.style.display = 'block';
        Array.from(galleryDT.files).forEach((file, idx) => {
            const box = document.createElement('div');
            box.style.cssText = 'position:relative;width:88px;height:88px;border-radius:8px;overflow:hidden;border:2px solid #22c55e;background:#fff;';
            const img = document.createElement('img');
            img.style.cssText = 'width:100%;height:100%;object-fit:cover;';
            const reader = new FileReader();
            reader.onload = function(e) { img.src = e.target.result; };
            reader.readAsDataURL(file);

            const rm = document.createElement('button');
            rm.type = 'button';
            rm.innerHTML = '&times;';
            rm.title = 'Remove';
            rm.style.cssText = 'position:absolute;top:3px;right:3px;width:20px;height:20px;border:none;border-radius:50%;background:#ef4444;color:#fff;font-size:12px;line-height:1;cursor:pointer;padding:0;';
            rm.addEventListener('click', function() {
                const nextDT = new DataTransfer();
                Array.from(galleryDT.files).forEach((f, i) => {
                    if (i !== idx) nextDT.items.add(f);
                });
                galleryDT = nextDT;
                if (galleryInput) galleryInput.files = galleryDT.files;
                renderGalleryPreviews();
            });

            box.appendChild(img);
            box.appendChild(rm);
            list.appendChild(box);
        });
    }

    if (galleryInput) {
        galleryInput.addEventListener('change', function() {
            Array.from(this.files || []).forEach(f => galleryDT.items.add(f));
            this.files = galleryDT.files;
            renderGalleryPreviews();
        });
    }

    // AJAX delete existing gallery image
    $(document).on('click', '.btn-delete-gallery-img', function() {
        const btn = $(this);
        const id = btn.data('id');
        const url = btn.data('url');
        if (!confirm('Delete this gallery image?')) return;
        btn.prop('disabled', true);
        $.ajax({
            url: url,
            type: 'POST',
            data: { _token: csrfToken },
            success: function(res) {
                $('#gallery-item-' + id).fadeOut(200, function() { $(this).remove(); });
                if (typeof toastr !== 'undefined') toastr.success(res.message || 'Deleted');
            },
            error: function() {
                btn.prop('disabled', false);
                if (typeof toastr !== 'undefined') toastr.error('Failed to delete image');
            }
        });
    });

    // AJAX delete existing variation image
    $(document).on('click', '.btn-delete-var-img', function() {
        const btn = $(this);
        const id = btn.data('id');
        const url = btn.data('url');
        if (!confirm('Remove this variation image?')) return;
        btn.prop('disabled', true);
        $.ajax({
            url: url,
            type: 'POST',
            data: { _token: csrfToken },
            success: function(res) {
                $('#var-preview-' + id).attr('src', placeholderSrc);
                btn.remove();
                if (typeof toastr !== 'undefined') toastr.success(res.message || 'Removed');
            },
            error: function() {
                btn.prop('disabled', false);
                if (typeof toastr !== 'undefined') toastr.error('Failed to remove image');
            }
        });
    });

    // Dynamically render Color Quick Upload & New Variation Combo rows when Select2 changes
    function getSelectedOptions(selector) {
        const items = [];
        $(selector).find('option:selected').each(function() {
            const val = $(this).val();
            if (val !== '' && val !== null && val !== undefined) {
                items.push({ id: String(val), label: $(this).text().trim() });
            }
        });
        return items;
    }

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function rebuildDynamicVariationImageInputs() {
        const card = $('#variationImagesCard');
        const colorWrap = $('#colorQuickImagesWrap');
        const colorList = $('#colorQuickImagesList');
        const comboWrap = $('#dynamicVarImagesWrap');
        const comboList = $('#dynamicVarImagesList');

        const sizes = getSelectedOptions('select.product_size');
        const colors = getSelectedOptions('select.product_color');

        // Keep existing uploaded file inputs intact if already rendered
        const keptColorInputs = {};
        colorList.find('[data-color-card]').each(function() {
            keptColorInputs[$(this).attr('data-color-card')] = this;
        });
        const keptComboInputs = {};
        comboList.find('[data-combo-card]').each(function() {
            keptComboInputs[$(this).attr('data-combo-card')] = this;
        });

        // 1. Color quick-upload inputs
        colorList.children().detach();
        if (colors.length > 0) {
            colorWrap.show();
            colors.forEach(c => {
                if (keptColorInputs[c.id]) {
                    colorList.append(keptColorInputs[c.id]);
                } else {
                    const pid = 'color-quick-preview-' + c.id;
                    const colHtml = `
                        <div class="col-md-4 col-sm-6 mb-2" data-color-card="${escapeHtml(c.id)}">
                            <div class="p-2 bg-white border rounded d-flex align-items-center" style="gap: 10px;">
                                <img id="${pid}" src="${placeholderSrc}" style="width: 52px; height: 52px; border-radius: 6px; object-fit: cover; border: 1px solid #cbd5e1; flex-shrink: 0;">
                                <div style="min-width: 0; flex: 1;">
                                    <div class="font-weight-bold text-primary text-truncate" style="font-size: 12px;">Color: ${escapeHtml(c.label)}</div>
                                    <input type="file" name="color_images[${escapeHtml(c.id)}]" accept="image/*" class="form-control form-control-sm mt-1 var-img-input" data-preview="#${pid}" style="font-size: 11px; padding: 2px;">
                                </div>
                            </div>
                        </div>`;
                    colorList.append(colHtml);
                }
            });
        } else {
            colorWrap.hide();
        }

        // 2. New variation combo inputs
        const combos = [];
        if (sizes.length > 0 && colors.length > 0) {
            sizes.forEach(s => {
                colors.forEach(c => {
                    combos.push({ key: s.id + '_' + c.id, label: 'Color: ' + c.label + ' | Size: ' + s.label });
                });
            });
        } else if (sizes.length > 0) {
            sizes.forEach(s => {
                combos.push({ key: s.id + '_0', label: 'Size: ' + s.label });
            });
        } else if (colors.length > 0) {
            colors.forEach(c => {
                combos.push({ key: '0_' + c.id, label: 'Color: ' + c.label });
            });
        }

        const newCombos = combos.filter(cb => !existingComboKeys.has(cb.key));
        comboList.children().detach();
        if (newCombos.length > 0) {
            comboWrap.show();
            newCombos.forEach(cb => {
                if (keptComboInputs[cb.key]) {
                    comboList.append(keptComboInputs[cb.key]);
                } else {
                    const pid = 'combo-preview-' + cb.key;
                    const cardHtml = `
                        <div class="col-md-4 col-sm-6 mb-2" data-combo-card="${escapeHtml(cb.key)}">
                            <div class="p-2 bg-white border rounded d-flex align-items-center" style="gap: 10px;">
                                <img id="${pid}" src="${placeholderSrc}" style="width: 52px; height: 52px; border-radius: 6px; object-fit: cover; border: 1px solid #cbd5e1; flex-shrink: 0;">
                                <div style="min-width: 0; flex: 1;">
                                    <div class="font-weight-bold text-dark text-truncate" style="font-size: 12px;" title="${escapeHtml(cb.label)}">${escapeHtml(cb.label)}</div>
                                    <input type="file" name="variation_combo_images[${escapeHtml(cb.key)}]" accept="image/*" class="form-control form-control-sm mt-1 var-img-input" data-preview="#${pid}" style="font-size: 11px; padding: 2px;">
                                </div>
                            </div>
                        </div>`;
                    comboList.append(cardHtml);
                }
            });
        } else {
            comboWrap.hide();
        }

        if (existingComboKeys.size > 0 || colors.length > 0 || newCombos.length > 0) {
            card.show();
        } else {
            card.hide();
        }
    }

    $(document).ready(function() {
        rebuildDynamicVariationImageInputs();
        $(document).on('change', 'select.product_size, select.product_color', function() {
            setTimeout(rebuildDynamicVariationImageInputs, 30);
        });
    });
})();
</script>
@endpush
