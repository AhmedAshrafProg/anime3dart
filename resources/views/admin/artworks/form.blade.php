<div class="panel form-panel">
@if($errors->any())<div class="alert error">Please check the highlighted fields and try again.</div>@endif
<form method="POST" action="{{ $action }}" enctype="multipart/form-data">
    @csrf @if($method !== 'POST') @method($method) @endif
    <div class="form-grid">
        <div class="field"><label>Artwork title *</label><input name="title" value="{{ old('title',$artwork?->title) }}" placeholder="e.g. Blue-haired dreamer" required>@error('title')<small class="field-error">{{ $message }}</small>@enderror</div>
        <div class="field"><label>Category *</label><select name="category" required><option value="">Choose a category</option>@foreach($categories as $category)<option value="{{ $category }}" @selected(old('category',$artwork?->category) === $category)>{{ $category }}</option>@endforeach</select>@error('category')<small class="field-error">{{ $message }}</small>@enderror</div>
        <div class="field full-field"><label>Description</label><textarea name="description" rows="4" placeholder="Tell visitors about this artwork...">{{ old('description',$artwork?->description) }}</textarea></div>
        <div class="field full-field"><label>Artwork image {{ $artwork ? '(optional)' : '*' }}</label><input id="artwork-image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp" {{ $artwork ? '' : 'required' }}><small class="muted">JPG, PNG or WebP · Maximum 5 MB</small>@error('image')<small class="field-error">{{ $message }}</small>@enderror
            <div class="upload-preview" id="upload-preview">@if($artwork)<img src="{{ Storage::url($artwork->image_path) }}" alt="Current artwork">@else<span>Image preview will appear here</span>@endif</div>
        </div>
        <label class="remember full-field"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured',$artwork?->is_featured ?? false))> Mark as featured artwork</label>
    </div>
    <div class="form-actions"><a class="outline-btn" href="{{ route('admin.artworks.index') }}">Cancel</a><button class="primary-btn">{{ $artwork ? 'Save changes' : 'Upload artwork' }} →</button></div>
</form>
</div>
