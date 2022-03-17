@component('mail::layout')
{{-- Header --}}
@slot('header')
    @component('mail::header', ['url' => 'https://bayseco.es/'])
        <img src="{{asset('img/logo-bayseco.png')}}" alt="{{config('app.name')}}" height="90" width="270">
    @endcomponent
@endslot

{{-- Body --}}
{{ $slot }}

{{-- Subcopy --}}
@isset($subcopy)
@slot('subcopy')
@component('mail::subcopy')
{{ $subcopy }}
@endcomponent
@endslot
@endisset

{{-- Footer --}}
@slot('footer')
@component('mail::footer')
© {{ date('Y') }} {{ config('app.name') }}. @lang('All rights reserved.')
@endcomponent
@endslot
@endcomponent
