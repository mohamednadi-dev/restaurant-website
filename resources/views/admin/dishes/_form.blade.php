<div class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label">Nom du plat</label>
        <input type="text" id="name" name="name"
               class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $dish->name) }}" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="category_id" class="form-label">Catégorie</label>
        <select id="category_id" name="category_id"
                class="form-select @error('category_id') is-invalid @enderror" required>
            <option value="">Choisir...</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    @selected(old('category_id', $dish->category_id) == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="price" class="form-label">Prix (DH)</label>
        <input type="number" step="0.01" min="0" id="price" name="price"
               class="form-control @error('price') is-invalid @enderror"
               value="{{ old('price', $dish->price) }}" required>
        @error('price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 d-flex align-items-end">
        <div class="form-check form-switch mb-2">
            <input type="checkbox" class="form-check-input" id="is_available" name="is_available" value="1"
                   @checked(old('is_available', $dish->exists ? $dish->is_available : true))>
            <label class="form-check-label" for="is_available">Disponible</label>
        </div>
    </div>

    <div class="col-12">
        <label for="description" class="form-label">Description</label>
        <textarea id="description" name="description" rows="3"
                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $dish->description) }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="image" class="form-label">Image (jpg, png, webp, max 2 Mo)</label>

        @if ($dish->image_url)
            <div class="mb-2">
                <img src="{{ $dish->image_url }}" alt="{{ $dish->name }}"
                     class="rounded" style="max-height: 150px;">
            </div>
            <div class="form-check mb-2">
                <input type="checkbox" class="form-check-input" id="remove_image" name="remove_image" value="1">
                <label class="form-check-label" for="remove_image">Supprimer l'image actuelle</label>
            </div>
        @endif

        <input type="file" id="image" name="image" accept="image/*"
               class="form-control @error('image') is-invalid @enderror">
        @error('image')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
