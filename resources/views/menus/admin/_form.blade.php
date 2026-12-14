<div class="grid">
    <div>
        <label for="name">Nama Menu</label>
        <input id="name" name="name" value="{{ old('name', $menu->name ?? '') }}" placeholder="Kopi Susu Gula Aren">
        @error('name') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div>
        <label for="category">Kategori</label>
        <select id="category" name="category">
            <option value="">-- Pilih Kategori --</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat }}" @selected(old('category', $menu->category ?? '') === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        @error('category') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div>
        <label for="price">Harga (Rp)</label>
        <input id="price" type="number" min="1" step="0.01" name="price" value="{{ old('price', $menu->price ?? '') }}" placeholder="18000">
        @error('price') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div>
        <label for="image">Foto Menu (JPG, PNG, WEBP, maks 2MB)</label>
        <input id="image" type="file" name="image" accept="image/*">
        @error('image') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div>
        <label for="temp_option">Opsi Iced / Hot</label>
        <select id="temp_option" name="temp_option">
            <option value="">-- Opsional --</option>
            @foreach ($tempOptions as $temp)
                <option value="{{ $temp }}" @selected(old('temp_option', $menu->temp_option ?? '') === $temp)>{{ $temp }}</option>
            @endforeach
        </select>
        @error('temp_option') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div>
        <label for="size_option">Ukuran</label>
        <select id="size_option" name="size_option">
            <option value="">-- Opsional --</option>
            @foreach ($sizeOptions as $size)
                <option value="{{ $size }}" @selected(old('size_option', $menu->size_option ?? '') === $size)>{{ $size }}</option>
            @endforeach
        </select>
        @error('size_option') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div>
        <label for="spice_level">Tingkat Kepedasan</label>
        <select id="spice_level" name="spice_level">
            <option value="">-- Opsional --</option>
            @foreach ($spiceLevels as $spice)
                <option value="{{ $spice }}" @selected(old('spice_level', $menu->spice_level ?? '') === $spice)>{{ $spice }}</option>
            @endforeach
        </select>
        @error('spice_level') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div>
        <label for="is_active">Status Menu</label>
        <select id="is_active" name="is_active">
            <option value="1" @selected((int) old('is_active', isset($menu) ? (int) $menu->is_active : 1) === 1)>Aktif</option>
            <option value="0" @selected((int) old('is_active', isset($menu) ? (int) $menu->is_active : 1) === 0)>Nonaktif</option>
        </select>
        @error('is_active') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="full">
        <label for="description">Deskripsi Menu</label>
        <textarea id="description" name="description" placeholder="Tulis deskripsi menu...">{{ old('description', $menu->description ?? '') }}</textarea>
        @error('description') <div class="error">{{ $message }}</div> @enderror
    </div>
</div>