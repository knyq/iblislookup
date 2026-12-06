<div>
    <h2 class="page-title">{{ __('Discord Experiments') }}</h2>
    <div class="py-12 space-y-3">
        <div class="grid grid-cols-1 md:grid-cols-4 space-x-0 md:space-x-2 space-y-2 md:space-y-0">
            <div class="col-span-1">
                <x-input-prepend-icon icon="fas fa-flask">
                    <select wire:model.live="category" class="input pl-12 pr-5 py-3 leading-6 w-full">
                        <option value="all" selected>{{ __('All Experiments') }} ({{ sizeof($this->experimentsJsonSearch) }})</option>
                        <option value="user" disabled>{{ __('User Experiments') }} ({{ sizeof(array_filter($this->experimentsJsonSearch, fn($item) => $item['type'] === 'user')) }})</option>
                        <option value="guild">{{ __('Guild Experiments') }} ({{ sizeof(array_filter($this->experimentsJsonSearch, fn($item) => $item['type'] === 'guild')) }})</option>
                    </select>
                </x-input-prepend-icon>
            </div>
            <div class="col-span-2">
                <x-input-prepend-icon icon="fas fa-search" class="col-span-2">
                    <input
                        wire:model.live="search"
                        type="text"
                        placeholder="{{ __('Search...') }}"
                        class="input pl-12 pr-5 py-3 leading-6 w-full"
                    >
                </x-input-prepend-icon>
            </div>
            <div class="col-span-1">
                <x-input-prepend-icon icon="fas fa-sort-alpha-down">
                    <select wire:model.live="sorting" class="input pl-12 pr-5 py-3 leading-6 w-full">
                        <option value="id-asc">{{ __('ID Ascending') }}</option>
                        <option value="id-desc" selected>{{ __('ID Descending') }}</option>
                        <option value="title-asc">{{ __('Title Ascending') }}</option>
                        <option value="title-desc">{{ __('Title Descending') }}</option>
                        <option value="updatedAt-asc" disabled>{{ __('Updated Ascending') }}</option>
                        <option value="updatedAt-desc" disabled>{{ __('Updated Descending') }}</option>
                        <option value="createdAt-asc" disabled>{{ __('Created Ascending') }}</option>
                        <option value="createdAt-desc" disabled>{{ __('Created Descending') }}</option>
                    </select>
                </x-input-prepend-icon>
            </div>
        </div>

        <div class="card">
            <div class="p-5 lg:p-6 grow w-full">
                <div class="flex flex-col gap-y-6 md:gap-y-4">
                    @if(empty($this->experimentsJsonSearch))
                        {{ __('No experiments found.') }}
                    @endif
                    @foreach($this->experimentsJsonSearch as $experiment)
                        <x-experiments-table-row
                            :id="$experiment['id']"
                            :type="$experiment['type']"
                            :title="$experiment['title']"
                            :updated="$experiment['updatedAt']"
                        />
                        @if(!$loop->last)
                            <hr class="opacity-10" />
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
