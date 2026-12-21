@extends('backend.layouts.master')

@section('title')
    {{ __('product.title') }}
@endsection

@section('styles')
    <!-- DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.18/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.bootstrap.min.css">
    <link rel="stylesheet" type="text/css"
        href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.jqueryui.min.css">
    <style>
        .card {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        .step {
            margin-bottom: 30px;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .step-header {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .form-control {
            border-radius: 6px;
        }

        .btn {
            border-radius: 6px;
        }

        .btn-back,
        .btn-next,
        .btn-new-variant {
            margin-top: 10px;
        }

        /* Loader Style */
        .loader {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #3498db;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            animation: spin 2s linear infinite;
            margin: auto;
            display: block;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>
@endsection

@section('admin-content')
    <div class="page-title-area">
        <div class="row align-items-center">
            <div class="col-sm-6">
                <div class="breadcrumbs-area clearfix">
                    <h4 class="page-title pull-left">{{ __('product.title') }}</h4>
                    <ul class="breadcrumbs pull-left">
                        <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li><span>{{ __('product.title') }}</span></li>
                    </ul>
                </div>
            </div>
            <div class="col-sm-6 clearfix">
                @include('backend.layouts.partials.logout')
            </div>
        </div>
    </div>

    <div class="main-content-inner">
        <div class="row">
            <div class="col-lg-12 mt-5">
                <div class="card p-4">
                    <h2 class="mb-4" id="step_1_title">{{ __('product.search_product_ean') }}</h2>
                    <div id="route-container" data-manufacturer-search="{{ route('product.manufacturerSearch') }}"></div>

                    <div id="route-container-sw-manufacturer-search" data-sw-manufacturer-search="{{ route('sw.manufacturers.search') }}"></div>

                    <div id="route-container-sales" data-sales-search="{{ route('product.salesChannelSearch') }}"></div>
                    <div id="route-container-category" data-category-search="{{ route('product.categorySearch') }}"></div>
                    <div id="route-container-tax" data-tax-search="{{ route('product.fetchTax') }}"></div>
                    <div id="route-container-property" data-property-search="{{ route('product.propertyGroupSearch') }}">
                    </div>
                    <div id="route-container-property-option"
                        data-property-search-option="{{ route('product.propertyGroupOptionSearch') }}"></div>
                    <div id="route-container-property-option-save"
                        data-property-option-save="{{ route('product.savePropertyOption') }}"></div>
                    <div id="route-container-variant-save" data-variant-save="{{ route('product.saveVariantProduct') }}">
                    </div>
                    <div id="route-container-product-update" data-product-update="{{ route('product.updateProduct') }}">
                    </div>

                    <div id="route-container-sw-category-search"
                        data-sw-category-search="{{ route('sw.category.search') }}"></div>

                    <div id="route-container-sw-create-category"
                        data-sw-create-category="{{ route('sw.create.category') }}">

                        <div id="route-container-save-bol-data" data-save-bol-data="{{ route('product.SaveBolData') }}">

                            <div id="route-container-tax" data-tax-search="{{ route('product.fetchTax') }}"></div>
                            <div id="route-container-property"
                                data-property-search="{{ route('product.propertyGroupSearch') }}"></div>
                            <div id="route-container-property-option"
                                data-property-search-option="{{ route('product.propertyGroupOptionSearch') }}"></div>
                            <div id="route-container-property-option-save"
                                data-property-option-save="{{ route('product.savePropertyOption') }}"></div>

                            {{-- Include Step 1 Partial --}}
                            @include('backend.pages.product.partials.step1-ean-search')

                            {{-- Include Step 2 Partial --}}
                            @include('backend.pages.product.partials.step2-show-product-data')

                            {{-- Include Step 3 Partial --}}
                            @include('backend.pages.product.partials.step3')

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- Summernote CSS & JS -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>

    <script>
        window.selectGradeAlert = @json(__('product.product_created_successfully'));
        window.selectGradeAlertError = @json(__('product.failed_to_create_product'));
        window.selectCategoryAlertError = @json(__('product.selectCategoryAlertError'));
        let allProductData = [];
        let apiResponse = [];
        let bolApiResponse = []
        const fieldMapping = {
            "migration_DMG_product_bol_nl_active": "bolNlActive",
            "migration_DMG_product_bol_be_active": "bolBeActive",
            "migration_DMG_product_bol_price_nl": "bolNlPrice",
            "migration_DMG_product_bol_price_be": "bolBePrice",
            "migration_DMG_product_bol_nl_delivery_code": "bolNLDeliveryTime",
            "migration_DMG_product_bol_be_delivery_code": "bolBEDeliveryTime",
            "migration_DMG_product_bol_condition": "bolCondition",
            "migration_DMG_product_bol_condition_desc": "bolConditionDescription",
            "migration_DMG_product_proposition_1": "bolOrderBeforeTomorrow",
            "migration_DMG_product_proposition_2": "bolOrderBefore",
            "migration_DMG_product_proposition_3": "bolLetterboxPackage",
            "migration_DMG_product_proposition_4": "bolLetterboxPackageUp",
            "migration_DMG_product_proposition_5": "bolPickUpOnly"
        };
        let customFieldData = [];
        // Define ckEditors as a global variable
        window.ckEditors = {};

        // Real Conditie property options, for the inline relink dropdown on unlinked
        // variants. Prefetched once here so it's ready by the time the variant grid
        // renders.
        let conditieOptionsCache = [];
        let conditieOptionIdSet = new Set();
        $.get("{{ route('product.getConditieOptions') }}", function(response) {
            conditieOptionsCache = response.options || [];
            conditieOptionIdSet = new Set(conditieOptionsCache.map(o => o.id));
        });

        function buildConditieOptionsHtml() {
            if (!conditieOptionsCache.length) {
                return '<option value="">...</option>';
            }
            let html = '<option value="">{{ __('product.select_option_first') }}</option>';
            conditieOptionsCache.forEach(function(option) {
                html += `<option value="${option.id}">${option.name}</option>`;
            });
            return html;
        }

        // Whether a variant actually has a real Conditie option linked. This is
        // deliberately independent of the "N/A" label text: a variant can be missing
        // its Condition entirely (no such optionId at all) while still showing a
        // resolved label for some other property (color, size, ...), which the plain
        // N/A-label check alone would miss.
        function hasConditieOption(product) {
            const optionIds = product.attributes?.optionIds || [];
            return optionIds.some(id => conditieOptionIdSet.has(id));
        }

        $(document).ready(function() {
            document.querySelectorAll('.description-editor').forEach((el, index) => {
                const editorId = el.id || `editor-${index}`;
                if (!window.ckEditors[editorId]) {
                    $(el).summernote({
                        height: 200,
                        toolbar: [
                            ['style', ['style']],
                            ['font', [
                                'fontname',
                                'fontsize',
                                'forecolor',
                                'backcolor',
                                'bold',
                                'italic',
                                'underline',
                                'clear'
                            ]],
                            ['para', ['ul', 'ol', 'paragraph']],
                            ['table', ['table']],
                            ['insert', ['picture']],
                            ['view', ['undo', 'redo', 'codeview']]
                        ],
                        fontSizes: ['10', '12', '14', '16', '18', '20', '24', '28', '32']
                    });
                    window.ckEditors[editorId] = $(el);
                }
            });
            const apiUrl = "{{ url('/api/product') }}";

            // DGM-310 feedback: the "create new variant" flow's own serial-number toggle only
            // checked productData's own has_serial_number, with no parent fallback — unlike the
            // already-working "update variant" flow, which has its own local parentData. The
            // create-new-variant handler (.edit-details-btn) never derives a local parentData at
            // all, so this reads allProductData.parentData directly (the same source every other
            // handler's local parentData is itself just assigned from) rather than requiring a
            // parameter that handler doesn't have. When a variant doesn't yet carry the flag
            // itself but its parent requires it, the field never showed at all, even though the
            // backend still enforced the requirement — forcing Rory's manual
            // toggle-off/create/toggle-on workaround.
            // Assigned on window explicitly (not a plain function declaration): this whole
            // block sits inside the page's main $(document).ready(...) closure, so a plain
            // declaration here would be local to that closure and invisible to
            // common-select2.js — a separate <script src> that populates the same Stap 4
            // modal through a different, duplicate code path and needs to call this too.
            window.dgm310NewVariantRequiresSerialNumber = function(productData) {
                if (productData?.attributes?.customFields?.has_serial_number) {
                    return true;
                }
                const parentData = allProductData?.parentData;
                return !!(parentData && parentData.attributes?.customFields?.has_serial_number);
            };

            // DGM-307 follow-up #2 — every unit needs its own distinct serial number
            // (confirmed by Giel), so the single text input is replaced with one input
            // per unit of stock, regenerated whenever the quantity field changes.
            // Window-level for the same reason as dgm310NewVariantRequiresSerialNumber
            // above: common-select2.js (the create-flow "Stap 4" modal, loaded as a
            // separate <script src> after this inline block) needs to call this too.
            window.dgm307RegenerateSerialInputs = function(containerSelector, count) {
                const $container = $(containerSelector);
                const existingValues = $container.find('input').map(function() {
                    return $(this).val();
                }).get();

                $container.empty();
                const safeCount = Math.max(0, parseInt(count, 10) || 0);

                for (let i = 0; i < safeCount; i++) {
                    const $input = $('<input>', {
                        type: 'text',
                        class: 'form-control mb-2',
                        name: 'serialNumbers[]',
                        placeholder: '{{ __('product.enter_serial_number') }} ' + (i + 1),
                        value: existingValues[i] || '',
                    });
                    $container.append($input);
                }
            };

            window.dgm307ClearSerialInputs = function(containerSelector) {
                $(containerSelector).empty();
            };

            let productDetails = {};
            let selectedGrade = "";
            let productRow = "";
            let selectedPropertyGroup = "";

            // Step 1: Search product by EAN
            $('#searchBtn').on('click', function() {
                const ean = $('#ean').val();

                if (!ean) {
                    alert('{{ __('product.enter_ean_alert') }}');
                    return;
                }

                // Show loader while fetching product data
                $('#full-page-preloader').show();

                // Hide Step 1 and show Step 2 after the loader
                $('#step1').hide();
                $('#step_1_title').hide();

                // Fetch product data
                $.ajax({
                    url: "{{ route('product.search') }}",
                    method: "POST",
                    data: {
                        ean,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        if (response.product.bol === true) {
                            $('#step2').show();
                            bolApiResponse = response;
                            $('#gradeSection').hide();
                            $('#bolSection').show();
                            const categories = response.product.productData[0].categories;
                            const manufacturer = response.product.productData[0].brand ||
                                response.product.productData[0].manufacturer;
                            var productCategories = `
                            <h3 class="mb-2">{{ __('product.product_name') }}:
                                    <span class="p-1 fw-normal fs-4" id="bolCat">
                                        ${response.product.name}
                                    </span>
                                    </h3>`;
                            if (categories && categories.length != 0) {
                                productCategories += `<h6 class="mb-2">{{ __('product.category_structure') }}:
                                    <span class="p-1 fw-normal fs-6" id="categoryValue">
                                        ${categories.map(category => `${category}`).join(' > ')}
                                    </span>
                                    </h6>`;

                                $('#productCategories').html(productCategories);

                            } else {
                                productCategories += `
                            <h5 class="mb-2">{{ __('product.categories') }}:
                                <span class="p-1 fw-normal fs-6" id="bolCat">{{ __('product.productCategoriesErrorMessage') }}</span></h5>
                            `;
                                $('#productCategories').html(productCategories);
                                $('#searchSwCategory').hide();
                            }
                            if (manufacturer) {
                                let productManufacturer = `
                            <h5 class="mb-2">{{ __('product.manufacturer') }}:
                                <span class="p-1 fw-normal fs-6" id="manufacturerValue">${manufacturer}</span></h5>
                            `;
                                $('#productManufacturer').html(productManufacturer);
                            } else {
                                let productManufacturer = `
                            <h5 class="mb-2">{{ __('product.manufacturer') }}:
                                <span class="p-1 fw-normal fs-6" id="manufacturerValue">{{ __('product.manufacturerErrorMessage') }}</span></h5>
                            `;
                                $('#productManufacturer').html(productManufacturer);
                                $('#searchSwManufacturer').hide();
                            }


                            $('#backBolBtn').show();
                            $('#nextBolBtn').show();
                            $('#productDetails').html(' ');
                            $('#backBtn').hide();
                            $('#full-page-preloader').hide();
                        } else {
                            // $('#gradeSection').show();
                            // steps 3 show start
                            $('#yesStepDetails').show();
                            $("#propertyGroupSection").hide();


                            if (response.product) {
                                allProductData = response.product;
                                apiResponse = response;
                                const productName = response.product.name || '-';
                                const eanNumber = response.product.ean || '-';
                                // const categories = response.product.productData[0].categories || '-';
                                const categories = response.product.productData[0].categories ||
                                    '-';
                                // const eanNumber = response.product.ean || '-';

                                let productTable = `
                                    <p class="fs-6"><strong>{{ __('product.product_name') }}:</strong> ${productName}</p>
                                    <p class="fs-6"><strong>{{ __('product.ean_number') }}:</strong> ${eanNumber}</p>
                                    `;

                                $('#step3productDetails').html(productTable);

                                //$('#gradeSection').show();
                                // $('#backBtn').show();
                                // $('#nextBtn').show();
                                $('#full-page-preloader').hide();
                            } else {
                                $('#step3productDetails').html(
                                    '<p class="text-danger">{{ __('product.error_notfound') }}</p><p class="text-success">{{ __('product.create_product_message') }}</p><a href="{{ route('product.create') }}" class="btn btn-xs btn-success">{{ __('product.create_product') }}</a>'
                                );
                                // $('#nextBtn').hide();
                                // $('#backBtn').show();
                                $('#full-page-preloader').hide();
                            }
                            $('#productTable-update tbody').empty();
                            $('#productTable tbody').empty();
                            const productLength = allProductData.productData.length;

                            if (Array.isArray(allProductData.productData)) {
                                allProductData.productData.forEach(product => {
                                    let propertyGroupNames = '';
                                    if (productLength == 1 && product.attributes
                                        .parentId) {
                                        $('#newVariantButton').hide();
                                    } else {
                                        $('#newVariantButton').show();
                                    }
                                    // Handling product attributes like options (property group)
                                    if (product.attributes?.optionIds?.length) {
                                        product.attributes.optionIds.forEach(
                                            optionId => {

                                                // Find matching property group options from the included data
                                                const matchingOption =
                                                    allProductData.included.find(
                                                        data => {
                                                            return data.id ===
                                                                optionId && data
                                                                .type ===
                                                                "property_group_option";
                                                        });

                                                if (matchingOption && matchingOption
                                                    .attributes?.name) {
                                                    propertyGroupNames +=
                                                        `${matchingOption.attributes.name}<br>`;
                                                } else {
                                                    propertyGroupNames += 'N/A<br>';
                                                }
                                            });
                                    }

                                    if (propertyGroupNames == '') {
                                        propertyGroupNames = 'N/A';
                                    }

                                    // Get price data
                                    const dgmPrice = product.attributes.price?.[0]?.gross ? parseFloat(product.attributes.price[0].gross).toFixed(2).replace('.', ',') : '-';

                                    // Get BOL prices from variant or fallback to parent
                                    let bolNlPrice = product.attributes.customFields?.migration_DMG_product_bol_price_nl;
                                    let bolBePrice = product.attributes.customFields?.migration_DMG_product_bol_price_be;

                                    // If variant prices are null and parentData exists, get parent prices
                                    if ((!bolNlPrice || !bolBePrice) && allProductData.parentData) {
                                        bolNlPrice = bolNlPrice || allProductData.parentData.attributes?.customFields?.migration_DMG_product_bol_price_nl;
                                        bolBePrice = bolBePrice || allProductData.parentData.attributes?.customFields?.migration_DMG_product_bol_price_be;
                                    }

                                    bolNlPrice = bolNlPrice ? parseFloat(bolNlPrice).toFixed(2).replace('.', ',') : '-';
                                    bolBePrice = bolBePrice ? parseFloat(bolBePrice).toFixed(2).replace('.', ',') : '-';

                                    // Ghost-variant cleanup: gated delete (stock must be 0; the server
                                    // re-checks stock and orders regardless of this client-side hint)
                                    // and an inline relink for variants showing N/A.
                                    const rowStock = parseInt(product.attributes.stock || 0);
                                    const deleteDisabledAttr = rowStock > 0 ? 'disabled title="{{ __('product.variant_delete_blocked_stock') }}"' : '';
                                    // Only actual variants that are genuinely missing a real Conditie
                                    // option get the control — checked directly (hasConditieOption),
                                    // not via the N/A label text, since a variant can be missing its
                                    // Condition entirely while still showing a label for some other
                                    // property (color, size, ...). The parent's own row is excluded
                                    // since relinking a parent isn't a real action.
                                    const conditieRelinkHtml = (!hasConditieOption(product) && product.attributes.parentId) ? `
                                        <div class="input-group input-group-sm mt-1" style="min-width:200px;">
                                            <select class="form-control conditie-relink-select">${buildConditieOptionsHtml()}</select>
                                            <button type="button" class="btn btn-outline-success conditie-relink-btn" data-product-id="${product.id}">{{ __('product.link_conditie') }}</button>
                                        </div>` : '';

const rowProductName = product.attributes.translated?.name || product.attributes.name || response.product.name || '-';
                                    const rowDisplayName = propertyGroupNames ? `${rowProductName} (${propertyGroupNames})` : rowProductName;
                                    const productRow = `
                                        <tr data-product-id="${product.id}">
                                        <td>${rowDisplayName}</td>
                                        <td class="d-none">${product.attributes.ean || '-'}</td>
                                        <td>${product.attributes.productNumber || '-'}</td>
                                        <td><input type="number" class="form-control" value="${product.attributes.stock || '0'}" disabled></td>
                                        <td>${dgmPrice !== '-' ? '€' + dgmPrice : '-'}</td>
                                        <td>${bolNlPrice !== '-' ? '€' + bolNlPrice : '-'}</td>
                                        <td>${bolBePrice !== '-' ? '€' + bolBePrice : '-'}</td>
                                        <td>
                                            <button class="btn btn-primary update-stock-btn" data-product-id="${product.id}" data-product-ean="${product.attributes.ean}">{{ __('product.update_product') }}</button>
                                            <button type="button" class="btn btn-outline-danger btn-sm variant-delete-btn mt-1" data-product-id="${product.id}" ${deleteDisabledAttr}>{{ __('product.delete') }}</button>
                                            ${conditieRelinkHtml}
                                        </td>
                                        </tr>
                                        `;
                                    $('#productTable-update tbody').append(productRow);
                                });
                            }
                            $('#full-page-preloader').hide();
                            // steps 3 show end

                            $('#bolSection').hide();
                            $('#backBolBtn').hide();
                            $('#nextBolBtn').hide();
                        }
                        if (response.product.custom_fields) {
                            customFieldData = response.product.custom_fields;
                            setCustomFieldData(response.product.custom_fields);
                        }
                    },
                    error: function(xhr) {
                        $('#step2').show();
                        $('#productDetails, #step3productDetails').html(
                            '<p class="text-danger">{{ __('product.error_notfound') }}</p><p class="text-success">{{ __('product.create_product_message') }}</p><a href="{{ route('product.create') }}" class="btn btn-xs btn-success">{{ __('product.create_product') }}</a>'
                        );
                        if (xhr.responseJSON && xhr.responseJSON.custom_fields) {
                            setCustomFieldData(xhr.responseJSON.custom_fields);
                        }
                        // $('#nextBtn').hide();
                        // $('#backBtn').show();
                        $('#full-page-preloader').hide();
                    }
                });
            });

            // Handle grade selection
            $('#differentGrade').on('change', function() {
                selectedGrade = $(this).val();
                if (selectedGrade === "no") {
                    $('#newStockSectionnewStockSection').show(); // Show new stock input
                    $('#updateDataBtn').show(); // Show update button
                } else if (selectedGrade === "yes") {} else {
                    $('#newStockSection').hide(); // Hide new stock input
                    $('#updateDataBtn').hide(); // Hide update button
                }
            });

            // Handle Next button (Step 2 -> Step 3)
            $('#nextBtn').on('click', function() {
                $('#full-page-preloader').show();
                if (selectedGrade === "no") {
                    // Transition to Step 3

                    $('#step2').hide();
                    $('#step3').show();
                    $('#productTable tbody').empty();

                    if (Array.isArray(allProductData.productData)) {
                        allProductData.productData.forEach(product => {
                            let propertyGroupNames = '';

                            // Handling product attributes like options (property group)
                            if (product.attributes?.optionIds?.length) {
                                product.attributes.optionIds.forEach(optionId => {

                                    // Find matching property group options from the included data
                                    const matchingOption = allProductData.included.find(
                                        data => {
                                            return data.id === optionId && data.type ===
                                                "property_group_option";
                                        });

                                    if (matchingOption && matchingOption.attributes?.name) {
                                        propertyGroupNames +=
                                            `${matchingOption.attributes.name}<br>`;
                                    } else {
                                        propertyGroupNames += 'N/A<br>';
                                    }
                                });
                            }

                            // Create a new row for the table
                            const productRow = `
                                <tr data-product-id="${product.id}">
                                <td>${(product.attributes.translated?.name || product.attributes.name || (typeof response !== 'undefined' && response.product ? response.product.name : (typeof allProductData !== 'undefined' ? allProductData.name : '')) || '-') + (propertyGroupNames ? ' (' + propertyGroupNames + ')' : '')}</td>
                                <td class="d-none">${product.attributes.ean || '-'}</td>
                                <td>${product.attributes.productNumber || '-'}</td>
                                <td><input type="number" class="form-control" value="${product.attributes.stock || '0'}" disabled></td>
                                <td><input type="number" class="form-control new-stock" placeholder="{{ __('product.enter_new_stock') }}" min="0"></td>
                                <td><button class="btn btn-primary update-stock-btn" data-product-id="${product.id}" data-product-ean="${product.attributes.ean}">{{ __('product.update_stock') }}</button></td>
                                </tr>`;

                            // Append the new row to the table
                            $('#productTable tbody').append(productRow);
                        });
                    }

                    $('#full-page-preloader').hide();
                } else if (selectedGrade === "yes") {
                    $('#step2').hide();
                    $('#yesStepDetails').show();
                    $('#productTable-update tbody').empty();
                    const productLength = allProductData.productData.length;

                    if (Array.isArray(allProductData.productData)) {
                        allProductData.productData.forEach(product => {
                            let propertyGroupNames = '';
                            if (productLength == 1 && product.attributes.parentId) {
                                $('#newVariantButton').hide();
                            } else {
                                $('#newVariantButton').show();
                            }
                            // Handling product attributes like options (property group)
                            if (product.attributes?.optionIds?.length) {
                                product.attributes.optionIds.forEach(optionId => {

                                    // Find matching property group options from the included data
                                    const matchingOption = allProductData.included.find(
                                        data => {
                                            return data.id === optionId && data.type ===
                                                "property_group_option";
                                        });

                                    if (matchingOption && matchingOption.attributes?.name) {
                                        propertyGroupNames +=
                                            `${matchingOption.attributes.name}<br>`;
                                    } else {
                                        propertyGroupNames += 'N/A<br>';
                                    }
                                });
                            }

                            if (propertyGroupNames == '') {
                                propertyGroupNames = 'N/A';
                            }

                            // Get price data
                            const dgmPrice = product.attributes.price?.[0]?.gross ? parseFloat(product.attributes.price[0].gross).toFixed(2).replace('.', ',') : '-';

                            // Get BOL prices from variant or fallback to parent
                            let bolNlPrice = product.attributes.customFields?.migration_DMG_product_bol_price_nl;
                            let bolBePrice = product.attributes.customFields?.migration_DMG_product_bol_price_be;

                            // If variant prices are null and parentData exists, get parent prices
                            if ((!bolNlPrice || !bolBePrice) && allProductData.parentData) {
                                bolNlPrice = bolNlPrice || allProductData.parentData.attributes?.customFields?.migration_DMG_product_bol_price_nl;
                                bolBePrice = bolBePrice || allProductData.parentData.attributes?.customFields?.migration_DMG_product_bol_price_be;
                            }

                            bolNlPrice = bolNlPrice ? parseFloat(bolNlPrice).toFixed(2).replace('.', ',') : '-';
                            bolBePrice = bolBePrice ? parseFloat(bolBePrice).toFixed(2).replace('.', ',') : '-';

                            // Ghost-variant cleanup: gated delete (stock must be 0; the server
                            // re-checks stock and orders regardless of this client-side hint)
                            // and an inline relink for variants showing N/A.
                            const rowStock = parseInt(product.attributes.stock || 0);
                            const deleteDisabledAttr = rowStock > 0 ? 'disabled title="{{ __('product.variant_delete_blocked_stock') }}"' : '';
                            // Only actual variants that are genuinely missing a real Conditie
                            // option get the control — checked directly (hasConditieOption),
                            // not via the N/A label text, since a variant can be missing its
                            // Condition entirely while still showing a label for some other
                            // property (color, size, ...). The parent's own row is excluded
                            // since relinking a parent isn't a real action.
                            const conditieRelinkHtml = (!hasConditieOption(product) && product.attributes.parentId) ? `
                                <div class="input-group input-group-sm mt-1" style="min-width:200px;">
                                    <select class="form-control conditie-relink-select">${buildConditieOptionsHtml()}</select>
                                    <button type="button" class="btn btn-outline-success conditie-relink-btn" data-product-id="${product.id}">{{ __('product.link_conditie') }}</button>
                                </div>` : '';

                            // Create a new row for the table
                            const productRow = `
                                <tr data-product-id="${product.id}">
                                <td>${(product.attributes.translated?.name || product.attributes.name || (typeof response !== 'undefined' && response.product ? response.product.name : (typeof allProductData !== 'undefined' ? allProductData.name : '')) || '-') + (propertyGroupNames ? ' (' + propertyGroupNames + ')' : '')}</td>
                                <td class="d-none">${product.attributes.ean || '-'}</td>
                                <td>${product.attributes.productNumber || '-'}</td>
                                <td><input type="number" class="form-control" value="${product.attributes.stock || '0'}" disabled></td>
                                <td>${dgmPrice !== '-' ? '€' + dgmPrice : '-'}</td>
                                <td>${bolNlPrice !== '-' ? '€' + bolNlPrice : '-'}</td>
                                <td>${bolBePrice !== '-' ? '€' + bolBePrice : '-'}</td>
                                <td>
                                    <button type="button" class="btn btn-primary update-stock-btn" data-product-id="${product.id}" data-product-ean="${product.attributes.ean}">{{ __('product.update_product') }}</button>
                                    <button type="button" class="btn btn-outline-danger btn-sm variant-delete-btn mt-1" data-product-id="${product.id}" ${deleteDisabledAttr}>{{ __('product.delete') }}</button>
                                    ${conditieRelinkHtml}
                                </td>
                                `;
                            $('#productTable-update tbody').append(productRow);
                        });
                    }
                    $('#full-page-preloader').hide();
                } else {
                    $('#full-page-preloader').hide();
                    alert('{{ __('product.select_grade_alert') }}');
                }
            });

            // Handle Back button (Step 2 -> Step 1)
            $('#backBtn').on('click', function() {
                $('#full-page-preloader').show();
                $('#step2').hide();
                $('#step1').show();
                $('#step_1_title').show();
                $('#gradeSection').hide(); // Hide grade selection section when going back
                $('#bolSection').hide(); // Hide grade selection section when going back
                $('#nextBtn').hide(); // Hide next button when going back
                $('#full-page-preloader').hide();
            });

            // Handle Back button (Step 2 -> Step 1)
            $('#backBolBtn').on('click', function() {
                $('#full-page-preloader').show();
                $('#step2').hide();
                $('#step1').show();
                $('#step_1_title').show();
                $('#gradeSection').hide(); // Hide grade selection section when going back
                $('#bolSection').hide(); // Hide grade selection section when going back
                $('#nextBtn').hide(); // Hide next button when going back
                $('#full-page-preloader').hide();
            });

            $('#backBolBtnsetp3').on('click', function() {
                $('#full-page-preloader').show();
                $('#stepBol3').hide();
                $('#step2').show();
                $('#gradeSection').hide(); // Hide grade selection section when going back
                $('#bolSection').show(); // Hide grade selection section when going back
                $('#nextBtn').hide(); // Hide next button when going back
                $('#full-page-preloader').hide();
            });

            // Handle Back button (Step 3 -> Step 2)
            $('#backStep2Btn').on('click', function() {
                $('#full-page-preloader').show();
                $('#step3').hide();
                $('#step2').show();
                $('#nextBtn').show(); // Show next button again
                $('#full-page-preloader').hide();
            });

            $('#back3YesStep').on('click', function() {
                $('#full-page-preloader').show();
                clearPropertyGroupSelections(); // clear step3 all select elements
                $("#propertyGroupSection").hide();
                $('#yesStepDetails').hide(); // Hide Step 3 (Yes Step Details)
                $('#step1').show(); // Show Step 1
                $('#step_1_title').show();
                $('#full-page-preloader').hide();
            });

            // Handle Update Data button (Update stock)

            // Ghost-variant cleanup: delete a single variant. The button is only
            // enabled client-side when stock is 0; the server independently
            // re-checks stock and any attached orders before deleting anything.
            $(document).on('click', '.variant-delete-btn', function() {
                if ($(this).is('[disabled]')) {
                    return;
                }
                const productId = $(this).data('product-id');
                if (!confirm('{{ __('product.confirm_variant_delete') }}')) {
                    return;
                }
                const $btn = $(this);
                const $row = $btn.closest('tr');
                $btn.prop('disabled', true);
                $.ajax({
                    url: "{{ route('product.deleteVariant') }}",
                    method: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        product_id: productId
                    },
                    success: function(response) {
                        $row.remove();
                        alert(response.message || '{{ __('product.variant_deleted_successfully') }}');
                    },
                    error: function(xhr) {
                        $btn.prop('disabled', false);
                        let errorMessage = '{{ __('product.failed_to_update_product') }}';
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            errorMessage = xhr.responseJSON.errors;
                        }
                        alert(errorMessage);
                    }
                });
            });

            // DGM-309 hotfix — detaches the handler above and attaches a new one, rather
            // than editing its body, per Kartik's instruction. Identical except it posts to
            // deleteVariantSafe (rejects deleting a parent product outright) instead of the
            // old deleteVariant, which had no protection against being called on a parent
            // and would cascade-delete every variant under it.
            $(document).off('click', '.variant-delete-btn').on('click', '.variant-delete-btn', function() {
                if ($(this).is('[disabled]')) {
                    return;
                }
                const productId = $(this).data('product-id');
                if (!confirm('{{ __('product.confirm_variant_delete') }}')) {
                    return;
                }
                const $btn = $(this);
                const $row = $btn.closest('tr');
                $btn.prop('disabled', true);
                $.ajax({
                    url: "{{ route('product.deleteVariantSafe') }}",
                    method: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        product_id: productId
                    },
                    success: function(response) {
                        $row.remove();
                        alert(response.message || '{{ __('product.variant_deleted_successfully') }}');
                    },
                    error: function(xhr) {
                        $btn.prop('disabled', false);
                        let errorMessage = '{{ __('product.failed_to_update_product') }}';
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            errorMessage = xhr.responseJSON.errors;
                        }
                        alert(errorMessage);
                    }
                });
            });

            // DGM-323 — detaches the handler above and attaches a new one, rather than
            // editing its body, per Kartik's instruction. Identical except it posts to
            // deleteVariantAndClearConfigurator (same guarded delete, plus clears the
            // parent's stale "Generate variants" checkbox for any option no other live
            // sibling still uses) instead of deleteVariantSafe directly.
            $(document).off('click', '.variant-delete-btn').on('click', '.variant-delete-btn', function() {
                if ($(this).is('[disabled]')) {
                    return;
                }
                const productId = $(this).data('product-id');
                if (!confirm('{{ __('product.confirm_variant_delete') }}')) {
                    return;
                }
                const $btn = $(this);
                const $row = $btn.closest('tr');
                $btn.prop('disabled', true);
                $.ajax({
                    url: "{{ route('product.deleteVariantAndClearConfigurator') }}",
                    method: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        product_id: productId
                    },
                    success: function(response) {
                        $row.remove();
                        alert(response.message || '{{ __('product.variant_deleted_successfully') }}');
                    },
                    error: function(xhr) {
                        $btn.prop('disabled', false);
                        let errorMessage = '{{ __('product.failed_to_update_product') }}';
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            errorMessage = xhr.responseJSON.errors;
                        }
                        alert(errorMessage);
                    }
                });
            });

            // Ghost-variant cleanup: link the real Conditie option on a variant
            // currently showing as N/A, without needing Shopware admin.
            $(document).on('click', '.conditie-relink-btn', function() {
                const $btn = $(this);
                const $row = $btn.closest('tr');
                const optionId = $row.find('.conditie-relink-select').val();
                if (!optionId) {
                    alert('{{ __('product.select_option_first') }}');
                    return;
                }
                const productId = $btn.data('product-id');
                $btn.prop('disabled', true);
                $.ajax({
                    url: "{{ route('product.relinkConditie') }}",
                    method: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        product_id: productId,
                        option_id: optionId
                    },
                    success: function(response) {
                        alert(response.message || '{{ __('product.product_updated_successfully') }}');
                        location.reload();
                    },
                    error: function(xhr) {
                        $btn.prop('disabled', false);
                        let errorMessage = '{{ __('product.failed_to_update_product') }}';
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            errorMessage = xhr.responseJSON.errors;
                        }
                        alert(errorMessage);
                    }
                });
            });

            $(document).on('click', '.update-stock-btn', function() {
                const row = $(this).closest('tr');
                const productId = $(this).data('product-id');

                // Find product data
                const productData = allProductData.productData.find(product => product.id === productId);

                if (productData) {
                    // Get parent data for fallbacks
                    const parentData = allProductData.parentData;

                    // Populate the Step 3 modal with product data and parent fallbacks
                    $('#updateProductId').val(productId);

                    // Name with parent fallback
                    let name = productData.attributes.translated?.name || '';
                    if (!name && parentData) {
                        name = parentData.attributes?.translated?.name || parentData.attributes?.name || '';
                    }
                    $('#updateName').val(name);

                    $('#updateCurrentStock').val(productData.attributes.stock || 0);

                    // EAN with parent fallback
                    let ean = productData.attributes.ean || '';
                    if (!ean && parentData) {
                        ean = parentData.attributes?.ean || '';
                    }
                    $('#updateEanNumber').val(ean);

                    // Product number with parent fallback
                    let productNumber = productData.attributes.productNumber || '';
                    if (!productNumber && parentData) {
                        productNumber = parentData.attributes?.productNumber || '';
                    }
                    $('#updateProductNumber').val(productNumber);

                    // Description with parent fallback
                    let description = productData.attributes.translated?.description || productData.attributes.description || '';
                    if (!description && parentData) {
                        description = parentData.attributes?.translated?.description || parentData.attributes?.description || '';
                    }

                    if (window.ckEditors['updateDescription']) {
                        window.ckEditors['updateDescription'].summernote('code', description);
                    } else {
                        $('#updateDescription').val(description);
                    }

                    // Prices - no parent fallback (not inherited in Shopware 6)
                    let priceGross = '', priceNet = '';
                    if (productData.attributes.price && productData.attributes.price.length > 0) {
                        priceGross = productData.attributes.price[0].gross || '';
                        priceNet = productData.attributes.price[0].net || '';
                    }
                    $('#updatePriceGross').val(priceGross);
                    $('#updatePriceNet').val(priceNet);

                    // Purchase prices - no parent fallback (not inherited in Shopware 6)
                    let purchasePriceGross = '', purchasePriceNet = '';
                    if (productData.attributes.purchasePrices && productData.attributes.purchasePrices.length > 0) {
                        purchasePriceGross = productData.attributes.purchasePrices[0].gross || '';
                        purchasePriceNet = productData.attributes.purchasePrices[0].net || '';
                    }
                    $('#updatePurchasePrice').val(purchasePriceNet);
                    $('#updatePurchasePriceGross').val(purchasePriceGross);

                    // List prices with parent fallback
                    let listPriceGross = '', listPriceNet = '';
                    if (productData.attributes.price && productData.attributes.price[0]?.listPrice) {
                        listPriceGross = productData.attributes.price[0].listPrice.gross || '';
                        listPriceNet = productData.attributes.price[0].listPrice.net || '';
                    } else if (parentData && parentData.attributes?.price && parentData.attributes.price[0]?.listPrice) {
                        listPriceGross = parentData.attributes.price[0].listPrice.gross || '';
                        listPriceNet = parentData.attributes.price[0].listPrice.net || '';
                    }
                    $('#updateListPrice').val(listPriceGross);
                    $('#updateListPriceNet').val(listPriceNet);

                    // BOL prices and settings with parent fallback
                    let bolNlPrice = '', bolBePrice = '', bolNlActive = false, bolBeActive = false, bolProductShortDescription = '', hasSerialNumber = false;
                    if (productData.attributes.customFields) {
                        bolNlPrice = productData.attributes.customFields.migration_DMG_product_bol_price_nl || '';
                        bolBePrice = productData.attributes.customFields.migration_DMG_product_bol_price_be || '';
                        bolNlActive = productData.attributes.customFields.migration_DMG_product_bol_nl_active || false;
                        bolBeActive = productData.attributes.customFields.migration_DMG_product_bol_be_active || false;
                        bolProductShortDescription = typeof productData.attributes.customFields.custom_product_message_ === 'string'
                            ? productData.attributes.customFields.custom_product_message_
                            : '';
                        hasSerialNumber = productData.attributes.customFields.has_serial_number || false;
                    }

                    // Fallback to parent BOL data if variant data is empty
                    if ((!bolNlPrice || !bolBePrice) && parentData && parentData.attributes?.customFields) {
                        bolNlPrice = bolNlPrice || parentData.attributes.customFields.migration_DMG_product_bol_price_nl || '';
                        bolBePrice = bolBePrice || parentData.attributes.customFields.migration_DMG_product_bol_price_be || '';
                        bolNlActive = bolNlActive || parentData.attributes.customFields.migration_DMG_product_bol_nl_active || false;
                        bolBeActive = bolBeActive || parentData.attributes.customFields.migration_DMG_product_bol_be_active || false;
                    }
                    if (!bolProductShortDescription && parentData && parentData.attributes?.customFields) {
                        bolProductShortDescription = typeof parentData.attributes.customFields.custom_product_message_ === 'string'
                            ? parentData.attributes.customFields.custom_product_message_
                            : '';
                    }
                    if (!hasSerialNumber && parentData && parentData.attributes?.customFields) {
                        hasSerialNumber = parentData.attributes.customFields.has_serial_number || false;
                    }

                    $('#updateBolNlPrice').val(bolNlPrice);
                    $('#updateBolBePrice').val(bolBePrice);
                    $('#updateBolNlActive').prop('checked', bolNlActive);
                    $('#updateBolBeActive').prop('checked', bolBeActive);
                    $('#updateShortDescription').val(bolProductShortDescription);
                    $('#updateHasSerialNumber').prop('checked', hasSerialNumber);
                    $('#updateSerialNumberGroup').toggle(hasSerialNumber);
                    window.dgm307ClearSerialInputs('#updateSerialNumberInputs');

                    // Set shipping information fields with parent fallback
                    let bolNLDeliveryTime = '', bolBEDeliveryTime = '', bolCondition = '', bolConditionDescription = '';
                    let bolOrderBeforeTomorrow = false, bolOrderBefore = false, bolLetterboxPackage = false;
                    let bolLetterboxPackageUp = false, bolPickUpOnly = false;

                    if (productData.attributes.customFields) {
                        bolNLDeliveryTime = productData.attributes.customFields.migration_DMG_product_bol_nl_delivery_code || '';
                        bolBEDeliveryTime = productData.attributes.customFields.migration_DMG_product_bol_be_delivery_code || '';
                        bolCondition = productData.attributes.customFields.migration_DMG_product_bol_condition || '';
                        bolConditionDescription = productData.attributes.customFields.migration_DMG_product_bol_condition_desc || '';
                        bolOrderBeforeTomorrow = productData.attributes.customFields.migration_DMG_product_proposition_1 || false;
                        bolOrderBefore = productData.attributes.customFields.migration_DMG_product_proposition_2 || false;
                        bolLetterboxPackage = productData.attributes.customFields.migration_DMG_product_proposition_3 || false;
                        bolLetterboxPackageUp = productData.attributes.customFields.migration_DMG_product_proposition_4 || false;
                        bolPickUpOnly = productData.attributes.customFields.migration_DMG_product_proposition_5 || false;
                    }

                    // Fallback to parent shipping data if variant data is empty
                    if (parentData && parentData.attributes?.customFields) {
                        bolNLDeliveryTime = bolNLDeliveryTime || parentData.attributes.customFields.migration_DMG_product_bol_nl_delivery_code || '';
                        bolBEDeliveryTime = bolBEDeliveryTime || parentData.attributes.customFields.migration_DMG_product_bol_be_delivery_code || '';
                        bolCondition = bolCondition || parentData.attributes.customFields.migration_DMG_product_bol_condition || '';
                        bolConditionDescription = bolConditionDescription || parentData.attributes.customFields.migration_DMG_product_bol_condition_desc || '';
                        bolOrderBeforeTomorrow = bolOrderBeforeTomorrow || parentData.attributes.customFields.migration_DMG_product_proposition_1 || false;
                        bolOrderBefore = bolOrderBefore || parentData.attributes.customFields.migration_DMG_product_proposition_2 || false;
                        bolLetterboxPackage = bolLetterboxPackage || parentData.attributes.customFields.migration_DMG_product_proposition_3 || false;
                        bolLetterboxPackageUp = bolLetterboxPackageUp || parentData.attributes.customFields.migration_DMG_product_proposition_4 || false;
                        bolPickUpOnly = bolPickUpOnly || parentData.attributes.customFields.migration_DMG_product_proposition_5 || false;
                    }

                    // Set shipping fields
                    $('#updateBolConditionDescription').val(bolConditionDescription);
                    $('#updateBolOrderBeforeTomorrow').prop('checked', bolOrderBeforeTomorrow);
                    $('#updateBolOrderBefore').prop('checked', bolOrderBefore);
                    $('#updateBolLetterboxPackage').prop('checked', bolLetterboxPackage);
                    $('#updateBolLetterboxPackageUp').prop('checked', bolLetterboxPackageUp);
                    $('#updateBolPickUpOnly').prop('checked', bolPickUpOnly);

                    // Store values for dropdown initialization
                    $('#updateBolNLDeliveryTime').data('preselect-value', bolNLDeliveryTime);
                    $('#updateBolBEDeliveryTime').data('preselect-value', bolBEDeliveryTime);
                    $('#updateBolCondition').data('preselect-value', bolCondition);

                    // Show the Step 3 modal
                    $('#productUpdateModal').modal('show');
                } else {
                    alert('Product data not found.');
                }
            });

            // Add price calculation for Step 3 modal (same as Step 4)
            $(document).on('input', '#updatePriceGross', function() {
                const priceGross = parseFloat($(this).val()) || 0;
                const taxRate = parseFloat($(this).data('taxRate')) || 21;
                const priceNet = priceGross / (1 + taxRate / 100);
                $('#updatePriceNet').val(priceNet.toFixed(2));
            });

            $(document).on('input', '#updatePurchasePrice', function() {
                const purchasePriceGross = parseFloat($(this).val()) || 0;
                const taxRate = parseFloat($(this).data('taxRate')) || 21;
                const purchasePriceNet = purchasePriceGross / (1 + taxRate / 100);
                $('#updatePurchasePriceGross').val(purchasePriceNet.toFixed(2));
            });

            $(document).on('input', '#updateListPrice', function() {
                const listPriceGross = parseFloat($(this).val()) || 0;
                const taxRate = parseFloat($(this).data('taxRate')) || 21;
                const listPriceNet = listPriceGross / (1 + taxRate / 100);
                $('#updateListPriceNet').val(listPriceNet.toFixed(2));
            });

            // Initialize select2 for the new Step 3 modal bin location select and CKEditor
            $('#productUpdateModal').on('shown.bs.modal', function() {
                if (!$('.bin-location-select-update').hasClass('select2-hidden-accessible')) {
                    $('.bin-location-select-update').select2({
                        placeholder: "locaties van bakken",
                        minimumInputLength: 0,
                        allowClear: true,
                        multiple: false,
                        dropdownParent: $('#productUpdateModal'),
                        language: {
                            searching: function() {
                                return "Zoeken, even geduld...";
                            },
                            loadingMore: function() {
                                return "Meer resultaten laden...";
                            },
                            noResults: function() {
                                return "Geen resultaten gevonden.";
                            }
                        }
                    });
                }

                // Initialize Summernote for description field if not already initialized
                if (!window.ckEditors['updateDescription']) {
                    $('#updateDescription').summernote({
                        height: 200,
                        toolbar: [
                            ['style', ['style']],
                            ['font', [
                                'fontname',
                                'fontsize',
                                'forecolor',
                                'backcolor',
                                'bold',
                                'italic',
                                'underline',
                                'clear'
                            ]],
                            ['para', ['ul', 'ol', 'paragraph']],
                            ['table', ['table']],
                            ['insert', ['picture']],
                            ['view', ['undo', 'redo', 'codeview']]
                        ],
                        fontSizes: ['10', '12', '14', '16', '18', '20', '24', '28', '32']
                    });
                    window.ckEditors['updateDescription'] = $('#updateDescription');
                }

                // Set tax rate data attributes for price calculations (default 21%)
                const defaultTaxRate = 21;
                $('#updatePriceGross').data('taxRate', defaultTaxRate);
                $('#updatePurchasePrice').data('taxRate', defaultTaxRate);
                $('#updateListPrice').data('taxRate', defaultTaxRate);

                // Initialize custom field dropdowns for Step 3 modal
                if (customFieldData && customFieldData.length > 0) {
                    setCustomFieldData(customFieldData);

                    // Set selected values for BOL delivery time and condition dropdowns after initialization
                    setTimeout(() => {
                        const nlDeliveryValue = $('#updateBolNLDeliveryTime').data('preselect-value');
                        const beDeliveryValue = $('#updateBolBEDeliveryTime').data('preselect-value');
                        const conditionValue = $('#updateBolCondition').data('preselect-value');

                        if (nlDeliveryValue) {
                            $('#updateBolNLDeliveryTime').val(nlDeliveryValue).trigger('change');
                        }
                        if (beDeliveryValue) {
                            $('#updateBolBEDeliveryTime').val(beDeliveryValue).trigger('change');
                        }
                        if (conditionValue) {
                            $('#updateBolCondition').val(conditionValue).trigger('change');
                        }
                    }, 500);
                }

                // Trigger initial calculations if values exist
                if ($('#updatePriceGross').val()) $('#updatePriceGross').trigger('input');
                if ($('#updatePurchasePrice').val()) $('#updatePurchasePrice').trigger('input');
                if ($('#updateListPrice').val()) $('#updateListPrice').trigger('input');
            });

            // DGM-307 feedback: keep the inline serial number field in sync if the user
            // manually flips "Vereist serienummer" while this modal is open.
            $(document).on('change', '#updateHasSerialNumber', function() {
                $('#updateSerialNumberGroup').toggle($(this).is(':checked'));
            });

            // DGM-307 fix: same manual sync for the "create new variant" modal's own
            // toggle — lets the user override the parent-derived default.
            $(document).on('change', '#newVariantHasSerialNumber', function() {
                const checked = $(this).is(':checked');
                $('#serialNumberGroup').toggle(checked);
                if (checked) {
                    window.dgm307RegenerateSerialInputs('#serialNumberInputs', $('#stock').val());
                } else {
                    window.dgm307ClearSerialInputs('#serialNumberInputs');
                }
            });

            // DGM-307 follow-up #2 — regenerate one serial-number input per unit
            // whenever the new-stock quantity changes.
            $(document).on('input change', '#updateNewStock', function() {
                window.dgm307RegenerateSerialInputs('#updateSerialNumberInputs', $(this).val());
            });

            // Handle Step 3 product update form submission
            $(document).on('submit', '#product-update-form', function(e) {
                e.preventDefault();
                $('#full-page-preloader').show();

                const formData = new FormData(this);

                $.ajax({
                    url: "{{ route('product.updateProduct') }}",
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        $('#productUpdateModal').modal('hide');
                        $('#full-page-preloader').hide();
                        alert('{{ __('product.product_updated_successfully') }}');
                        location.reload();
                    },
                    error: function(xhr) {
                        $('#full-page-preloader').hide();
                        let errorMessage = '{{ __('product.failed_to_update_product') }}';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        alert(errorMessage);
                    }
                });
            });

            // Old bin location update code removed - now using Step 3 modal

            // Handle the Yes Flow
            $(document).on('click', '.edit-details-btn', function() {
                $('#full-page-preloader').show();
                const productId = $(this).data('product-id');

                // Find the product details from allProductData

                const productData = allProductData.productData.find(product => product.id === productId);

                const manufacturerId = productData.attributes.manufacturerId;
                const categoryselectIds = productData.attributes.categoryIds;


                const categoriesId = allProductData.included.find(
                    item => item.id === manufacturerId && item.type === "category"
                );

                const manufacturerData = allProductData.included.find(
                    item => item.id === manufacturerId && item.type === "product_manufacturer"
                );

                if (manufacturerData) {
                    const manufacturerName = manufacturerData.attributes.translated.name;
                    const newOption = new Option(manufacturerName, manufacturerId, true, true);

                    $('#manufacturer-select').append(newOption).trigger('change');
                }

                function findIncludedData(id, type) {
                    return allProductData.included.find(
                        item => item.id === id && item.type === type
                    );
                }

                const taxId = productData.attributes.taxId;
                const taxData = findIncludedData(taxId, "tax");
                if (taxData) {
                    const taxName = taxData.attributes.translated.name;
                    const newTaxOption = new Option(taxName, taxId, true, true);
                    $('#tax-select').append(newTaxOption).trigger('change');
                }

                function findIncludedData(id, type) {
                    return allProductData.included.find(
                        item => item.id === id && item.type === type
                    );
                }

                // Handle Category
                const categoryId = productData.attributes.categoryId;
                const categoryData = findIncludedData(categoryId, "category");
                if (categoryData) {
                    const categoryName = categoryData.attributes.translated.name;
                    const newCategoryOption = new Option(categoryName, categoryId, true, true);
                    $('#category-select').append(newCategoryOption).trigger('change');
                }

                // Handle Sales Channel
                const salesChannelId = productData.attributes.salesChannelId;
                const salesChannelData = findIncludedData(salesChannelId, "sales_channel");

                if (salesChannelData) {
                    const salesChannelName = salesChannelData.attributes.translated.name;
                    const newSalesChannelOption = new Option(salesChannelName, salesChannelId, true, true);
                    $('#sales-channel-select').append(newSalesChannelOption).trigger('change');
                }


                if (productData) {
                    // Populate the modal form with product data
                    $('#name').val(productData.attributes.translated.name || '');
                    $('#eanForm').val(productData.attributes.ean || '');
                    $('#stock').val(productData.attributes.stock || 1);
                    $('#description').val(productData.attributes.description || '');

                    // DGM-307 fix (Rory, 2026-10-26): this modal had no manual way to turn
                    // "Vereist serienummer" off, so any variant under a parent that happened
                    // to require it could never be saved. Default the checkbox from the
                    // parent for convenience, but let the user override it — see
                    // dgm310NewVariantRequiresSerialNumber() above and the
                    // #newVariantHasSerialNumber change handler below.
                    const parentRequiresSerialNumber = dgm310NewVariantRequiresSerialNumber(productData);
                    $('#newVariantHasSerialNumber').prop('checked', parentRequiresSerialNumber);
                    $('#serialNumberGroup').toggle(parentRequiresSerialNumber);
                    window.dgm307ClearSerialInputs('#serialNumberInputs');
                    if (parentRequiresSerialNumber) {
                        window.dgm307RegenerateSerialInputs('#serialNumberInputs', $('#stock').val());
                    }

                    // For the `productNumber` field, if there's a `productNumber` field in your data:
                    $('#productNumber').val(productData.attributes.productNumber || '');

                    // For the `priceGross` and `priceNet` fields, if they are part of the `price` array:
                    if (productData.attributes.price && productData.attributes.price.length > 0) {
                        $('#priceGross').val(productData.attributes.price[0].gross ||
                            ''); // Assuming gross is the first value in the price object
                        $('#priceNet').val(productData.attributes.price[0].net ||
                            ''); // Assuming net is the first value in the price object
                    }

                    // For the tax provider, if you have the taxId:
                    $('#tax-provider-select').val(productData.attributes.taxId || '').trigger('change');
                    $('#taxRate, #swTaxRate').val(productData.attributes.taxRate || '21');
                    // For the salesChannel, assuming it’s an array:
                    $('#sales-channel-select').val(productData.attributes.sales || []).trigger('change');

                    // For the category, assuming it’s an array of categoryIds:
                    $('#category-select').val(productData.attributes.categoryIds || []).trigger('change');

                    // For the `active_for_all` checkbox, if `available` is true, set it to checked:
                    $('#active_for_all').prop('checked', productData.attributes.available || false);

                    // Show the modal
                    $('#productEditModal').modal('show');
                    $('#full-page-preloader').hide();
                } else {
                    $('#full-page-preloader').hide();
                    alert("Product details not found.");
                }
            });
            // clear step3 all selection:
            function clearPropertyGroupSelections() {
                $('#propertyGroupSection select').each(function() {
                    $(this).val(null).trigger('change'); // trigger change for Select2 or other JS listeners
                });
            }

            // Function to set label text
            function setCustomFieldLabels(customData, fieldMapping) {
                customData.forEach(item => {
                    const className = fieldMapping[item.name];
                    if (className) {
                        $('.' + className).text(item.label);
                    }
                });
            }

            // Function to set select options and initialize select2
            function setCustomFieldSelects(customData, fieldMapping) {
                customData.forEach(item => {
                    const className = fieldMapping[item.name];
                    if (className && item.is_select_type && Array.isArray(item.options)) {
                        const selectClass = '.' + className + 'Select';
                        const $select = $(selectClass);

                        if ($select.length) {
                            $select.each(function() {
                                const $currentSelect = $(this);
                                $currentSelect.empty();

                                item.options.forEach(opt => {
                                    $currentSelect.append(
                                        `<option value="${opt.value}">${opt.label}</option>`
                                    );
                                });

                                $currentSelect.select2({
                                    placeholder: item.label,
                                    minimumInputLength: 0,
                                    allowClear: true,
                                    multiple: false,
                                    language: {
                                        searching: function() {
                                            return "Zoeken, even geduld...";
                                        },
                                        loadingMore: function() {
                                            return "Meer resultaten laden...";
                                        },
                                        noResults: function() {
                                            return "Geen resultaten gevonden.";
                                        }
                                    }
                                });

                                $currentSelect.val('').trigger('change');
                                $currentSelect.trigger("select2:close");
                            });
                        }
                    }
                });
            }

            function setCustomFieldData(customData) {
                setCustomFieldLabels(customData, fieldMapping);
                setCustomFieldSelects(customData, fieldMapping);
            }
            $('#productEditModal').on('shown.bs.modal', function() {
                setCustomFieldData(customFieldData);

                // Initialize select2 for bin location selects inside modal only
                $('#productEditModal .bin-location-select').each(function() {
                    if ($(this).hasClass('select2-hidden-accessible')) {
                        $(this).select2('destroy');
                    }
                    $(this).select2({
                        placeholder: "{{ __('Select Bin Location') }}",
                        allowClear: true,
                        width: '100%',
                        dropdownParent: $('#productEditModal')
                    });
                });

                // Prefill all fields from stored product data
                const product = $(this).data('product-data');
                if (product) {
                    // Prefill prices
                    if (product.attributes?.price && product.attributes.price.length > 0) {
                        $('#priceGross').val(product.attributes.price[0].gross || '');
                        $('#priceNet').val(product.attributes.price[0].net || '');
                        if (product.attributes.price[0].listPrice) {
                            $('#listPriceGross').val(product.attributes.price[0].listPrice.gross || '');
                            $('#listPriceNet').val(product.attributes.price[0].listPrice.net || '');
                        }
                    }
                    if (product.attributes?.purchasePrices && product.attributes.purchasePrices.length > 0) {
                        $('#swPurchasePriceNet').val(product.attributes.purchasePrices[0].net || '');
                        $('#swPurchasePrice').val(product.attributes.purchasePrices[0].gross || '');
                    }

                    // Prefill custom fields
                    if (product.attributes?.customFields) {
                        const productFields = product.attributes.customFields;

                        // Marketplace fields
                        $('#bolNlActive').prop('checked', !!productFields.migration_DMG_product_bol_nl_active);
                        $('#bolBeActive').prop('checked', !!productFields.migration_DMG_product_bol_be_active);
                        $('#bolNlPrice').val(productFields.migration_DMG_product_bol_price_nl || '');
                        $('#bolBePrice').val(productFields.migration_DMG_product_bol_price_be || '');
                        $('#shortDescription').val(typeof productFields.custom_product_message_ === 'string' ? productFields.custom_product_message_ : '');

                        // Shipping information fields
                        $('#bolConditionDescription').val(productFields.migration_DMG_product_bol_condition_desc || '');
                        $('#bolOrderBeforeTomorrow').prop('checked', !!productFields.migration_DMG_product_proposition_1);
                        $('#bolOrderBefore').prop('checked', !!productFields.migration_DMG_product_proposition_2);
                        $('#bolLetterboxPackage').prop('checked', !!productFields.migration_DMG_product_proposition_3);
                        $('#bolLetterboxPackageUp').prop('checked', !!productFields.migration_DMG_product_proposition_4);
                        $('#bolPickUpOnly').prop('checked', !!productFields.migration_DMG_product_proposition_5);

                        // Set dropdown values after custom fields are initialized
                        setTimeout(() => {
                            if (productFields.migration_DMG_product_bol_nl_delivery_code) {
                                $('#bolNLDeliveryTime').val(productFields.migration_DMG_product_bol_nl_delivery_code).trigger('change');
                            }
                            if (productFields.migration_DMG_product_bol_be_delivery_code) {
                                $('#bolBEDeliveryTime').val(productFields.migration_DMG_product_bol_be_delivery_code).trigger('change');
                            }
                            if (productFields.migration_DMG_product_bol_condition) {
                                $('#bolCondition').val(productFields.migration_DMG_product_bol_condition).trigger('change');
                            }
                        }, 500);
                    }
                }
            });

            // Initialize select2 for bin location selects outside modals
            $(document).ready(function() {
                $('.bin-location-select').not('#productEditModal .bin-location-select').select2({
                    placeholder: "{{ __('Select Bin Location') }}",
                    allowClear: true,
                    width: '100%'
                });
            });
        });
    </script>
    <script src="{{ asset('backend/assets/js/common-select2.js') }}"></script>
    <script src="{{ asset('backend/assets/js/common-bol.js') }}"></script>
    <script>
        // DGM-309 follow-up — greys out the delete button for variants with order history
        // too, not just current stock, matching what deleteVariantSafe already enforces
        // server-side. Fully decoupled from the rendering code above (listens for the
        // product-search AJAX completing rather than editing any existing function), per
        // Kartik's instruction.
        $(document).ajaxComplete(function(event, xhr, settings) {
            if (settings.url !== "{{ route('product.search') }}") {
                return;
            }

            const productIds = $('.variant-delete-btn:not([disabled])').map(function() {
                return $(this).data('product-id');
            }).get();

            if (productIds.length === 0) {
                return;
            }

            $.ajax({
                url: "{{ route('product.checkVariantsHaveOrders') }}",
                method: 'POST',
                data: {
                    _token: "{{ csrf_token() }}",
                    product_ids: productIds
                },
                success: function(res) {
                    (res.productIdsWithOrders || []).forEach(function(id) {
                        $('.variant-delete-btn[data-product-id="' + id + '"]')
                            .prop('disabled', true)
                            .attr('title', '{{ __('product.variant_delete_blocked_orders') }}');
                    });
                }
            });
        });
    </script>
@endsection
