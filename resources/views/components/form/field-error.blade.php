@props(['name'])
@error($name)
    <p class="mt-1 text-xs text-danger">{{ $message }}</p>
@enderror
