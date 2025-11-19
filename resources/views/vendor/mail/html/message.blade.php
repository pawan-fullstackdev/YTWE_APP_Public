@component('vendor.notifications.email')
    @slot('header')
        @component('vendor.notifications.header', ['url' => config('app.url')])
            {{ config('app.name') }}
        @endcomponent
    @endslot

    {{ $slot }}

    @isset($subcopy)
        @slot('subcopy')
            @component('vendor.notifications.subcopy')
                {{ $subcopy }}
            @endcomponent
        @endslot
    @endisset

    @slot('footer')
        @component('vendor.notifications.footer')
            © {{ date('Y') }} {{ config('app.name') }}. @lang('All rights reserved.')
        @endcomponent
    @endslot
@endcomponent
