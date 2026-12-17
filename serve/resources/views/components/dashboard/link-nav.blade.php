@props(['active' => false])

<a 
    {{ $attributes }} 
    @class([
            'hover:bg-zinc-700 link-active' => $active, 
            'link-nav', 
            'dark:text-zinc-300' => !$active,
            'hover:bg-zinc-600'
        ])

    >
    {{ $slot }}
</a>