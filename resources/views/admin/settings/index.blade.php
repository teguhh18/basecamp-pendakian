<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white transition-colors">Pengaturan Website</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400 transition-colors">Kelola pengaturan aplikasi secara dinamis</p>
            </div>
        </div>
    </x-slot>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="mb-6 bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 rounded-xl p-4">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-red-600 dark:text-red-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div class="flex-1">
                    <h3 class="text-sm font-semibold text-red-800 dark:text-red-400 mb-1">Terdapat {{ $errors->count() }} kesalahan:</h3>
                    <ul class="list-disc list-inside text-sm text-red-700 dark:text-red-400 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            @foreach($settingGroups as $groupKey => $groupSettings)
                <x-card>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-5 transition-colors">
                        {{ $groups[$groupKey] }}
                    </h3>

                    <div class="space-y-5">
                        @foreach($groupSettings as $setting)
                            <div>
                                <label class="form-label">{{ $setting->label }}</label>

                                @if($setting->type === 'textarea')
                                    <textarea name="{{ $setting->key }}" rows="3" class="form-input">{{ old($setting->key, $setting->value) }}</textarea>

                                @elseif($setting->type === 'file')
                                    <div class="space-y-2">
                                        @if($setting->value && Storage::disk('public')->exists($setting->value))
                                            <div class="flex items-center gap-3">
                                                <img src="{{ Storage::disk('public')->url($setting->value) }}" alt="{{ $setting->label }}" class="h-16 w-16 object-contain rounded-lg border border-gray-200 dark:border-gray-700">
                                                <span class="text-xs text-gray-500 dark:text-gray-400">{{ basename($setting->value) }}</span>
                                            </div>
                                        @endif
                                        <input type="file" name="{{ $setting->key }}" accept="image/*" class="form-input">
                                        <p class="text-xs text-gray-500 dark:text-gray-400">Format: JPG, PNG, GIF, SVG. Maksimal 2MB.</p>
                                    </div>

                                @elseif($setting->type === 'select')
                                    <select name="{{ $setting->key }}" class="form-select">
                                        @foreach($setting->options ?? [] as $option)
                                            <option value="{{ $option }}" {{ old($setting->key, $setting->value) == $option ? 'selected' : '' }}>
                                                {{ $option }}
                                            </option>
                                        @endforeach
                                    </select>

                                @else
                                    <input type="{{ $setting->type }}" name="{{ $setting->key }}" value="{{ old($setting->key, $setting->value) }}" class="form-input">
                                @endif

                                @error($setting->key)
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        @endforeach
                    </div>
                </x-card>
            @endforeach
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-end gap-3 mt-8 pt-5 border-t border-gray-200 dark:border-gray-800/50 transition-colors">
            <button type="submit" class="btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Simpan Pengaturan
            </button>
        </div>
    </form>
</x-app-layout>
