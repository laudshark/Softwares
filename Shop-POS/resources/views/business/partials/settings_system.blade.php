<div class="pos-tab-content">
    @php
        $selected_theme_color = !empty($business->theme_color) ? $business->theme_color : 'primary';
    @endphp
     <div class="row">
        <div class="col-sm-12">
            <div class="form-group">
                {!! Form::label('theme_color', __('lang_v1.theme_color')); !!}
                <p class="help-block tw-mb-3"><i>Pick a preset scheme for the sidebar, top bar, and accent surfaces.</i></p>
                <div class="theme-scheme-grid">
                    @foreach($theme_color_presets as $scheme_key => $preset)
                        <input
                            type="radio"
                            name="theme_color"
                            id="theme_color_{{ $scheme_key }}"
                            value="{{ $scheme_key }}"
                            class="theme-scheme-input"
                            {{ $selected_theme_color === $scheme_key ? 'checked' : '' }}>
                        <label
                            for="theme_color_{{ $scheme_key }}"
                            class="theme-scheme-card"
                            style="--scheme-strong: {{ $preset['swatches'][0] }}; --scheme-accent: {{ $preset['swatches'][1] }}; --scheme-soft: {{ $preset['swatches'][2] }};">
                            <span class="theme-scheme-card__top">
                                <span class="theme-scheme-card__meta">
                                    <span class="theme-scheme-card__title">{{ $preset['label'] }}</span>
                                    <span class="theme-scheme-card__key">{{ ucfirst($scheme_key) }}</span>
                                </span>
                                <span class="theme-scheme-card__check" aria-hidden="true">
                                    <i class="fa fa-check"></i>
                                </span>
                            </span>
                            <span class="theme-scheme-card__swatches">
                                @foreach($preset['swatches'] as $swatch)
                                    <span class="theme-scheme-card__swatch" style="background-color: {{ $swatch }}"></span>
                                @endforeach
                            </span>
                            <span class="theme-scheme-card__preview theme-scheme-card__preview--{{ $scheme_key }}">
                                <span class="theme-scheme-card__preview-bar"></span>
                                <span class="theme-scheme-card__preview-chip"></span>
                                <span class="theme-scheme-card__preview-surface"></span>
                            </span>
                            <span class="theme-scheme-card__description">{{ $preset['description'] }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="form-group">
                @php
                    $page_entries = [25 => 25, 50 => 50, 100 => 100, 200 => 200, 500 => 500, 1000 => 1000, -1 => __('lang_v1.all')];
                @endphp
                {!! Form::label('default_datatable_page_entries', __('lang_v1.default_datatable_page_entries')); !!}
                {!! Form::select('common_settings[default_datatable_page_entries]', $page_entries, !empty($common_settings['default_datatable_page_entries']) ? $common_settings['default_datatable_page_entries'] : 25 , 
                    ['class' => 'form-control select2', 'style' => 'width: 100%;', 'id' => 'default_datatable_page_entries']); !!}
            </div>
        </div>
        <div class="col-sm-4">
            <div class="form-group">
                <div class="checkbox">
                  <label>
                    {!! Form::checkbox('enable_tooltip', 1, $business->enable_tooltip , 
                    [ 'class' => 'input-icheck']); !!} {{ __( 'business.show_help_text' ) }}
                  </label>
                </div>
            </div>
        </div>
    </div>
</div>
