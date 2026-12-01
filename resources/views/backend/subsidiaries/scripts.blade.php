<script>
    function maxDataIndex(selector, attr) {
        var max = 0;
        $(selector).each(function () {
            var val = parseInt($(this).attr(attr), 10);
            if (!isNaN(val) && val >= max) {
                max = val + 1;
            }
        });
        return max;
    }

    var subPointIndex = 100;
    var subCounterIndex = 100;
    var subGoalIndex = 100;
    var subGoalBulletCounter = 1000;

    $(document).ready(function () {
        subPointIndex = Math.max(subPointIndex, maxDataIndex('#dynamicPointsContainer .point-item-card', 'data-point-index'));
        subCounterIndex = Math.max(subCounterIndex, maxDataIndex('#dynamicCountersContainer .counter-item-card', 'data-counter-index'));
        subGoalIndex = Math.max(subGoalIndex, maxDataIndex('#dynamicGoalsContainer .goal-item-card', 'data-goal-index'));
    });

    /* ============================================================
       2. SPECIFICATION POINTS REPEATER
    ============================================================ */
    function updatePointHeaderTitle(input) {
        var $card = $(input).closest('.point-item-card');
        var label = $card.find('.point-label-input').val().trim();
        var value = $card.find('.point-value-input').val().trim();
        var $title = $card.find('.point-display-title');

        if (label !== '' || value !== '') {
            var html = label !== '' ? $('<div>').text(label).html() : '{{ __('Specification Point') }}';
            if (value !== '') {
                html += ' <span class="text-muted font-weight-normal ml-1">— ' + $('<div>').text(value).html() + '</span>';
            }
            $title.html(html);
        } else {
            $title.text('{{ __('Specification Point') }}');
        }
    }

    function reindexPointCards() {
        $('#dynamicPointsContainer .point-item-card').each(function (idx) {
            $(this).find('.point-number-badge').text('#' + (idx + 1));
        });
    }

    function removePointItem(btn) {
        var $container = $('#dynamicPointsContainer');
        if ($container.find('.point-item-card').length <= 1) {
            alert('{{ __('At least one point row must remain. Clear fields if not needed.') }}');
            return;
        }
        $(btn).closest('.point-item-card').slideUp(200, function () {
            $(this).remove();
            reindexPointCards();
        });
    }

    function addNewPointItem() {
        var idx = subPointIndex++;
        var count = $('#dynamicPointsContainer .point-item-card').length + 1;

        var html = `
            <div class="card border mb-3 point-item-card shadow-none" data-point-index="${idx}" style="display:none;">
                <div class="card-header bg-soft-secondary py-2 px-3 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <span class="badge badge-primary mr-2 point-number-badge">#${count}</span>
                        <span class="font-weight-bold text-dark point-display-title">{{ __('Specification Point') }}</span>
                    </div>
                    <button type="button" class="btn btn-xs btn-outline-danger" onclick="removePointItem(this)" title="{{ __('Remove Point') }}">
                        <i class="las la-trash"></i> {{ __('Remove') }}
                    </button>
                </div>

                <div class="card-body p-3">
                    <div class="form-row">
                        <div class="form-group col-md-3">
                            <label class="small font-weight-medium mb-1">
                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="10" class="mr-1" alt="EN">
                                {{ __('Label (EN)') }}
                            </label>
                            <input
                                type="text"
                                name="points[${idx}][label]"
                                value=""
                                class="form-control form-control-sm point-label-input"
                                placeholder="{{ __('e.g. ESTABLISHED') }}"
                                oninput="updatePointHeaderTitle(this)"
                            >
                        </div>
                        <div class="form-group col-md-3">
                            <label class="small font-weight-medium mb-1">
                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="10" class="mr-1" alt="EN">
                                {{ __('Value (EN)') }}
                            </label>
                            <input
                                type="text"
                                name="points[${idx}][value]"
                                value=""
                                class="form-control form-control-sm point-value-input"
                                placeholder="{{ __('e.g. 2021 / Abu Dhabi, UAE') }}"
                                oninput="updatePointHeaderTitle(this)"
                            >
                        </div>
                        <div class="form-group col-md-3">
                            <label class="small font-weight-medium mb-1">
                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="10" class="mr-1" alt="AR">
                                {{ __('Label (AR)') }}
                            </label>
                            <input
                                type="text"
                                name="points[${idx}][ar_label]"
                                value=""
                                class="form-control form-control-sm text-right"
                                dir="rtl"
                                placeholder="{{ __('Arabic label') }}"
                            >
                        </div>
                        <div class="form-group col-md-3">
                            <label class="small font-weight-medium mb-1">
                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="10" class="mr-1" alt="AR">
                                {{ __('Value (AR)') }}
                            </label>
                            <input
                                type="text"
                                name="points[${idx}][ar_value]"
                                value=""
                                class="form-control form-control-sm text-right"
                                dir="rtl"
                                placeholder="{{ __('Arabic value') }}"
                            >
                        </div>
                    </div>
                    <div class="form-group mb-0">
                        <label class="small font-weight-medium mb-1">
                            <i class="las la-link mr-1 text-info"></i> {{ __('Optional Link URL (For Visit Website row)') }}
                        </label>
                        <input
                            type="text"
                            name="points[${idx}][url]"
                            value=""
                            class="form-control form-control-sm"
                            placeholder="{{ __('e.g. https://www.example.com') }}"
                        >
                    </div>
                </div>
            </div>
        `;

        var $newElem = $(html);
        $('#dynamicPointsContainer').append($newElem);
        $newElem.fadeIn(200);
        reindexPointCards();
    }

    /* ============================================================
       3. COUNTERS / STATISTICS REPEATER
    ============================================================ */
    function updateCounterHeaderTitle(input) {
        var $card = $(input).closest('.counter-item-card');
        var count = $card.find('.counter-value-input').val().trim();
        var label = $card.find('.counter-label-input').val().trim();
        var $title = $card.find('.counter-display-title');

        var html = label !== '' ? $('<div>').text(label).html() : '{{ __('Counter Item') }}';
        if (count !== '') {
            html += ' <span class="badge badge-secondary ml-1 counter-display-count">' + $('<div>').text(count).html() + '</span>';
        }
        $title.html(html);
    }

    function reindexCounterCards() {
        $('#dynamicCountersContainer .counter-item-card').each(function (idx) {
            $(this).find('.counter-number-badge').text('#' + (idx + 1));
        });
    }

    function removeCounterItem(btn) {
        var $container = $('#dynamicCountersContainer');
        if ($container.find('.counter-item-card').length <= 1) {
            alert('{{ __('At least one counter row must remain. Clear fields if not needed.') }}');
            return;
        }
        $(btn).closest('.counter-item-card').slideUp(200, function () {
            $(this).remove();
            reindexCounterCards();
        });
    }

    function addNewCounterItem() {
        var idx = subCounterIndex++;
        var count = $('#dynamicCountersContainer .counter-item-card').length + 1;

        var html = `
            <div class="card border mb-3 counter-item-card shadow-none" data-counter-index="${idx}" style="display:none;">
                <div class="card-header bg-soft-secondary py-2 px-3 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <span class="badge badge-primary mr-2 counter-number-badge">#${count}</span>
                        <span class="font-weight-bold text-dark counter-display-title">{{ __('Counter Item') }}</span>
                    </div>
                    <button type="button" class="btn btn-xs btn-outline-danger" onclick="removeCounterItem(this)" title="{{ __('Remove Counter') }}">
                        <i class="las la-trash"></i> {{ __('Remove') }}
                    </button>
                </div>

                <div class="card-body p-3">
                    <div class="row align-items-start">
                        <div class="col-lg-3 col-md-12 mb-3 mb-lg-0">
                            <label class="form-label font-weight-medium small mb-1">
                                <i class="las la-icons mr-1 text-primary"></i> {{ __('Counter Icon') }}
                            </label>
                            <div class="input-group" data-toggle="aizuploader" data-type="image">
                                <div class="input-group-prepend">
                                    <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                </div>
                                <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                <input type="hidden" name="counters[${idx}][icon]" value="" class="selected-files">
                            </div>
                            <div class="file-preview box sm"></div>
                        </div>

                        <div class="col-lg-3 col-md-4 mb-2 mb-lg-0">
                            <label class="form-label font-weight-medium small mb-1">{{ __('Count / Metric Value') }}</label>
                            <input
                                type="text"
                                name="counters[${idx}][count]"
                                value=""
                                class="form-control form-control-sm counter-value-input"
                                placeholder="{{ __('e.g. 10+, 50M') }}"
                                oninput="updateCounterHeaderTitle(this)"
                            >
                            <small class="text-muted">{{ __('Include suffix like + or M') }}</small>
                        </div>

                        <div class="col-lg-3 col-md-4 mb-2 mb-lg-0">
                            <label class="form-label font-weight-medium small mb-1">
                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="10" class="mr-1" alt="EN">
                                {{ __('Label (English)') }}
                            </label>
                            <input
                                type="text"
                                name="counters[${idx}][label]"
                                value=""
                                class="form-control form-control-sm counter-label-input"
                                placeholder="{{ __('e.g. Completed Projects') }}"
                                oninput="updateCounterHeaderTitle(this)"
                            >
                        </div>

                        <div class="col-lg-3 col-md-4 mb-0">
                            <label class="form-label font-weight-medium small mb-1">
                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="10" class="mr-1" alt="AR">
                                {{ __('Label (Arabic)') }}
                            </label>
                            <input
                                type="text"
                                name="counters[${idx}][ar_label]"
                                value=""
                                class="form-control form-control-sm text-right"
                                dir="rtl"
                                placeholder="{{ __('Arabic label') }}"
                            >
                        </div>
                    </div>
                </div>
            </div>
        `;

        var $newElem = $(html);
        $('#dynamicCountersContainer').append($newElem);
        $newElem.fadeIn(200);
        reindexCounterCards();
    }

    /* ============================================================
       6. GOALS SLIDER CARDS & BULLET POINTS REPEATER
    ============================================================ */
    function updateGoalHeaderTitle(input) {
        var $card = $(input).closest('.goal-item-card');
        var title = $card.find('.goal-title-input').val().trim();
        $card.find('.goal-display-title').text(title !== '' ? title : '{{ __('Slider Card') }}');
    }

    function reindexGoalCards() {
        $('#dynamicGoalsContainer .goal-item-card').each(function (idx) {
            $(this).find('.goal-number-badge').text('#' + (idx + 1));
        });
    }

    function removeGoalCard(btn) {
        var $container = $('#dynamicGoalsContainer');
        if ($container.find('.goal-item-card').length <= 1) {
            alert('{{ __('At least one slider card must remain. Clear fields if not needed.') }}');
            return;
        }
        $(btn).closest('.goal-item-card').slideUp(200, function () {
            $(this).remove();
            reindexGoalCards();
        });
    }

    function addGoalBulletPoint(btn) {
        var $card = $(btn).closest('.goal-item-card');
        var goalIdx = $card.data('goal-index');
        var bulletIdx = subGoalBulletCounter++;

        var rowHtml = `
            <div class="form-row align-items-start mb-2 goal-bullet-row" style="display:none;">
                <div class="col-md-5 mb-1 mb-md-0">
                    <textarea
                        name="goals[${goalIdx}][items][${bulletIdx}][text]"
                        rows="2"
                        class="form-control"
                        placeholder="{{ __('Bullet point text (English)...') }}"
                    ></textarea>
                </div>
                <div class="col-md-6 mb-1 mb-md-0">
                    <textarea
                        name="goals[${goalIdx}][items][${bulletIdx}][ar_text]"
                        rows="2"
                        class="form-control text-right"
                        dir="rtl"
                        placeholder="{{ __('Bullet point text (Arabic)...') }}"
                    ></textarea>
                </div>
                <div class="col-md-1 text-right">
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeGoalBulletPoint(this)" title="{{ __('Remove Bullet Point') }}">
                        <i class="las la-times"></i>
                    </button>
                </div>
            </div>
        `;

        var $row = $(rowHtml);
        $card.find('.goal-points-container').append($row);
        $row.fadeIn(150);
    }

    function removeGoalBulletPoint(btn) {
        var $container = $(btn).closest('.goal-points-container');
        if ($container.find('.goal-bullet-row').length <= 1) {
            alert('{{ __('Each slider card must keep at least one point row.') }}');
            return;
        }
        $(btn).closest('.goal-bullet-row').slideUp(150, function () {
            $(this).remove();
        });
    }

    function addNewGoalCard() {
        var idx = subGoalIndex++;
        var bulletIdx = subGoalBulletCounter++;
        var count = $('#dynamicGoalsContainer .goal-item-card').length + 1;

        var html = `
            <div class="card border mb-3 goal-item-card shadow-none" data-goal-index="${idx}" style="display:none;">
                <div class="card-header bg-soft-secondary py-2 px-3 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <span class="badge badge-primary mr-2 goal-number-badge">#${count}</span>
                        <span class="font-weight-bold text-dark goal-display-title">{{ __('Slider Card') }}</span>
                    </div>
                    <button type="button" class="btn btn-xs btn-outline-danger" onclick="removeGoalCard(this)" title="{{ __('Remove Slider Card') }}">
                        <i class="las la-trash"></i> {{ __('Remove Card') }}
                    </button>
                </div>

                <div class="card-body p-3">
                    <div class="row mb-3">
                        <div class="col-lg-4 mb-3 mb-lg-0">
                            <label class="form-label font-weight-medium small mb-1">
                                <i class="las la-icons mr-1 text-primary"></i> {{ __('Card Icon / Image') }}
                            </label>
                            <div class="input-group" data-toggle="aizuploader" data-type="image">
                                <div class="input-group-prepend">
                                    <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                </div>
                                <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                <input type="hidden" name="goals[${idx}][icon]" value="" class="selected-files">
                            </div>
                            <div class="file-preview box sm"></div>
                        </div>

                        <div class="col-lg-4 mb-3 mb-lg-0">
                            <label class="form-label font-weight-medium small mb-1">
                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="10" class="mr-1" alt="EN">
                                {{ __('Card Title (English)') }}
                            </label>
                            <input
                                type="text"
                                name="goals[${idx}][title]"
                                value=""
                                class="form-control form-control-sm goal-title-input"
                                placeholder="{{ __('e.g. Excellence in product quality') }}"
                                oninput="updateGoalHeaderTitle(this)"
                            >
                        </div>

                        <div class="col-lg-4">
                            <label class="form-label font-weight-medium small mb-1">
                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="10" class="mr-1" alt="AR">
                                {{ __('Card Title (Arabic)') }}
                            </label>
                            <input
                                type="text"
                                name="goals[${idx}][ar_title]"
                                value=""
                                class="form-control form-control-sm text-right"
                                dir="rtl"
                                placeholder="{{ __('Card title in Arabic') }}"
                            >
                        </div>
                    </div>

                    <div class="border-top pt-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="font-weight-bold small text-dark">
                                <i class="las la-check-circle mr-1 text-primary"></i> {{ __('Bullet Points / Description Lines') }}
                            </span>
                            <button type="button" class="btn btn-xs btn-soft-primary font-weight-bold" onclick="addGoalBulletPoint(this)">
                                <i class="las la-plus mr-1"></i> {{ __('Add Bullet Point') }}
                            </button>
                        </div>

                        <div class="goal-points-container">
                            <div class="form-row align-items-start mb-2 goal-bullet-row">
                                <div class="col-md-5 mb-1 mb-md-0">
                                    <textarea
                                        name="goals[${idx}][items][${bulletIdx}][text]"
                                        rows="2"
                                        class="form-control"
                                        placeholder="{{ __('Bullet point text (English)...') }}"
                                    ></textarea>
                                </div>
                                <div class="col-md-6 mb-1 mb-md-0">
                                    <textarea
                                        name="goals[${idx}][items][${bulletIdx}][ar_text]"
                                        rows="2"
                                        class="form-control text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Bullet point text (Arabic)...') }}"
                                    ></textarea>
                                </div>
                                <div class="col-md-1 text-right">
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeGoalBulletPoint(this)" title="{{ __('Remove Bullet Point') }}">
                                        <i class="las la-times"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;

        var $newElem = $(html);
        $('#dynamicGoalsContainer').append($newElem);
        $newElem.fadeIn(200);
        reindexGoalCards();
    }

    $(document).ready(function () {
        if (typeof AIZ !== 'undefined' && AIZ.uploader && typeof AIZ.uploader.previewGenerate === 'function') {
            AIZ.uploader.previewGenerate();
        }
    });
</script>
