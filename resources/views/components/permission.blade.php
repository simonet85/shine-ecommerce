@props(['permission'])

@if(hasPermission($permission))
    {{ $slot }}
@endif
