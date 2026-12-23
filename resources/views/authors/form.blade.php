<div class="mb-3">
    <label for="name" class="form-label">Author name</label>
    <input id="name" name="name" value="{{ old('name', $author->name ?? '') }}" class="form-control @error('name') is-invalid @enderror">
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input id="email" name="email" type="email" value="{{ old('email', $author->email ?? '') }}" class="form-control @error('email') is-invalid @enderror">
    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="biography" class="form-label">Biography</label>
    <textarea id="biography" name="biography" rows="4" class="form-control @error('biography') is-invalid @enderror">{{ old('biography', $author->profile->biography ?? '') }}</textarea>
    @error('biography')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="website" class="form-label">Website</label>
    <input id="website" name="website" type="url" value="{{ old('website', $author->profile->website ?? '') }}" class="form-control @error('website') is-invalid @enderror">
    @error('website')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
