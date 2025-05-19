@if($shouldShowFilters)
    <x-filament::section class="relative z-20 mb-5" icon="heroicon-o-funnel" collapsible collapsed>
        <x-slot name="heading">
            @lang('filament-kanban::filament-kanban.filters.title')
        </x-slot>

        <form class="w-full">
            {{ $this->filters }}

            <div class="w-full flex flex-row justify-end items-center gap-2 mt-5">
                <button type="reset" class="text-danger-500 hover:cursor-pointer hover:underline text-sm font-semibold">
                    @lang('filament-kanban::filament-kanban.filters.buttons.reset')
                </button>
            </div>
        </form>
    </x-filament::section>
@endif
