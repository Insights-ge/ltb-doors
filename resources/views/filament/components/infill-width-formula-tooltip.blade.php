<span
    class="inline-flex cursor-default text-gray-500 dark:text-gray-400"
    x-on:click.stop
    x-tooltip="{
        content: $el.querySelector('template').innerHTML,
        theme: $store.theme,
        allowHTML: true,
        trigger: 'mouseenter',
    }"
>
    <x-filament::icon
        :icon="\Filament\Support\Icons\Heroicon::OutlinedQuestionMarkCircle"
        class="h-5 w-5"
    />
    <template>
        <div class="space-y-2 text-start">
            <p class="font-semibold">{{ __('components.form.infill_width_formula_label') }}</p>

            <p class="rounded bg-white/10 px-2 py-1.5 text-center font-mono text-sm"
                aria-label="{{ __('components.form.infill_width_formula_accessible') }}">
                <var>WF</var> = <var>W</var> − 2 × <strong style="color: #86efac"><var>L</var></strong> − 2
            </p>

            <dl class="space-y-1">
                <div>
                    <dt class="inline"><strong><var>L</var></strong></dt>
                    <dd class="inline"><strong>– {{ __('components.form.infill_width_formula_l') }}</strong></dd>
                </div>
                <div>
                    <dt class="inline"><var>WF</var></dt>
                    <dd class="inline">– {{ __('components.form.infill_width_formula_wf') }}</dd>
                </div>
                <div>
                    <dt class="inline"><var>W</var></dt>
                    <dd class="inline">– {{ __('components.form.infill_width_formula_w') }}</dd>
                </div>
            </dl>
        </div>
    </template>
</span>
