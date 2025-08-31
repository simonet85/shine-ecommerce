@props(['role'])

@if(hasRole($role))
    {{ $slot }}
@endif
