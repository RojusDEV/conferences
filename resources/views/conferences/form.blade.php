@php($disabled = $disabled ?? false)

<div class="space-y-4">
    <div>
        <label for="title" class="mb-1 block font-medium">{{ __('conferences.fields.title') }}</label>
        <input type="text" id="title" name="title" value="{{ old('title', $conference->title ?? '') }}"
               class="form-input @error('title') form-input-error @enderror" @disabled($disabled)>
        @error('title') <div class="mt-1 text-sm text-red-600">{{ $message }}</div> @enderror
    </div>

    <div>
        <label for="description" class="mb-1 block font-medium">{{ __('conferences.fields.description') }}</label>
        <textarea id="description" name="description" rows="5"
                  class="form-input @error('description') form-input-error @enderror"
                  @disabled($disabled)>{{ old('description', $conference->description ?? '') }}</textarea>
        @error('description') <div class="mt-1 text-sm text-red-600">{{ $message }}</div> @enderror
    </div>

    <div>
        <label for="date" class="mb-1 block font-medium">{{ __('conferences.fields.date') }}</label>
        <input type="text" id="date" name="date"
               value="{{ old('date', isset($conference) ? $conference->date->format('Y-m-d') : '') }}"
               class="form-input js-datepicker @error('date') form-input-error @enderror" @disabled($disabled)>
        @error('date') <div class="mt-1 text-sm text-red-600">{{ $message }}</div> @enderror
    </div>

    <div>
        <label for="address" class="mb-1 block font-medium">{{ __('conferences.fields.address') }}</label>
        <input type="text" id="address" name="address" value="{{ old('address', $conference->address ?? '') }}"
               class="form-input @error('address') form-input-error @enderror" @disabled($disabled)>
        @error('address') <div class="mt-1 text-sm text-red-600">{{ $message }}</div> @enderror
    </div>

    <div>
        <label for="participants_count" class="mb-1 block font-medium">{{ __('conferences.fields.participants_count') }}</label>
        <input type="number" id="participants_count" name="participants_count" min="1"
               value="{{ old('participants_count', $conference->participants_count ?? '') }}"
               class="form-input @error('participants_count') form-input-error @enderror" @disabled($disabled)>
        @error('participants_count') <div class="mt-1 text-sm text-red-600">{{ $message }}</div> @enderror
    </div>
</div>
