{{-- Field form generik dari definisi $fields controller; dipakai halaman penuh & modal dashboard --}}
@foreach($fields as $name => $field)
    @php
        $type = $field['type'] ?? 'text';
        $value = old($name, $item->exists ? $item->{$name} : ($field['default'] ?? $item->{$name}));

        if ($type === 'datetime-local' && $value) {
            $value = \Illuminate\Support\Carbon::parse($value)
                ->format('Y-m-d\TH:i');
        }
    @endphp

    @if($type === 'checkbox')
        <label class="toggle-field full">
            <input
                type="checkbox"
                name="{{ $name }}"
                value="1"
                @checked($value)
            >

            <span></span>

            <div>
                <strong>
                    {{ $field['label'] }}
                </strong>

                <small>
                    {{ $field['help'] ?? 'Konten akan tampil di website publik.' }}
                </small>
            </div>
        </label>

    @elseif($type === 'textarea')
        <label class="full">
            {{ $field['label'] }}

            @if($field['required'] ?? false)
                <b>*</b>
            @endif

            <textarea
                name="{{ $name }}"
                rows="{{ $name === 'body' || $name === 'description' ? 10 : 4 }}"
                @required($field['required'] ?? false)
            >{{ $value }}</textarea>

            @if(!empty($field['help']))
                <small class="field-hint">{{ $field['help'] }}</small>
            @endif

            @error($name)
                <small class="field-error">
                    {{ $message }}
                </small>
            @enderror
        </label>

    @elseif($type === 'select')
        <label>
            {{ $field['label'] }}

            @if($field['required'] ?? false)
                <b>*</b>
            @endif

            <select name="{{ $name }}" @required($field['required'] ?? false)>
                <option value="">{{ $field['placeholder'] ?? '— Pilih —' }}</option>

                @foreach($field['options'] ?? [] as $optionValue => $optionLabel)
                    <option value="{{ $optionValue }}" @selected((string) $value === (string) $optionValue)>
                        {{ $optionLabel }}
                    </option>
                @endforeach
            </select>

            @if(!empty($field['help']))
                <small class="field-hint">{{ $field['help'] }}</small>
            @endif

            @error($name)
                <small class="field-error">
                    {{ $message }}
                </small>
            @enderror
        </label>

    @elseif($type === 'image')
        <x-image-upload
            :item="$item"
            :label="$field['label']"
            :required="$field['required'] ?? false"
            :aspect="$field['aspect'] ?? '16:9'"
        />

    @else
        <label>
            {{ $field['label'] }}

            @if($field['required'] ?? false)
                <b>*</b>
            @endif

            <input
                type="{{ $type }}"
                name="{{ $name }}"
                value="{{ $value }}"
                @required($field['required'] ?? false)
            >

            @if($type === 'datetime-local')
                <small class="field-hint">
                    Klik ikon kalender untuk memilih tanggal & jam, termasuk hari atau bulan yang akan datang.
                </small>
            @endif

            @if(!empty($field['help']))
                <small class="field-hint">{{ $field['help'] }}</small>
            @endif

            @error($name)
                <small class="field-error">
                    {{ $message }}
                </small>
            @enderror
        </label>
    @endif
@endforeach
