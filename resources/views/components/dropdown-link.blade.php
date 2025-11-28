@props(['href' => null])

<a
    @if($href) href="{{ $href }}" @endif
    {{ $attributes->merge([
        'class' => 'block px-4 py-2 text-sm leading-5 text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100',
        // Si el consumidor del componente no pasa tabindex, le ponemos 0 para que sea navegable por teclado
        'tabindex' => $attributes->get('tabindex') ?? '0',
        // Manejador por teclado: Enter o Space ejecutan el click del elemento
        // Si el usuario pasa su propio onkeydown, lo reemplaza (merge respeta atributos pasados)
        'onkeydown' => $attributes->get('onkeydown') ?? 'if(event.key === \"Enter\" || event.key === \" \"){ event.preventDefault(); this.click(); }',
        // role explícito no siempre es necesario en <a>, pero si se usa sin href puede ayudar:
        'role' => $attributes->get('role') ?? ($href ? 'link' : 'button'),
    ]) }}
>
    {{ $slot }}
</a>
