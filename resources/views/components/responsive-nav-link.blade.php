@props(['href'])

<a
    href="{{ $href }}"
    {{ $attributes->merge([
        'class' => 'block w-full pl-3 pr-4 py-2 border-l-4 text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:text-gray-800 focus:bg-gray-50 focus:border-gray-300',

        // Accesibilidad
        'tabindex' => $attributes->get('tabindex') ?? '0',
        'onkeydown' => $attributes->get('onkeydown') ?? 'if(event.key === "Enter" || event.key === " "){ event.preventDefault(); this.click(); }',
        'role' => 'link',
    ]) }}
>
    {{ $slot }}
</a>
