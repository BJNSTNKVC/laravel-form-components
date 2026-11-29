<form
    {{ $attributes }}
    method="{{ $method === 'GET' ? 'GET' : 'POST' }}"
>
    @if($method !== 'GET')
        @csrf
    @endif

    @if(! in_array($method, ['GET', 'POST']))
        @method($method)
    @endif

    {{ $slot }}
</form>
