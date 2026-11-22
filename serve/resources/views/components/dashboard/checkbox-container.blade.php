<div {{ $attributes->merge(['class' => 'my-5 w-[100%]']) }} >
    <h2 class="text-3xl font-bold  mb-5">{{ $title }}</h2>
    <div {{ $attributes->merge([
        'class' => 'lg:grid lg:grid-cols-3  flex gap-2 flex-wrap lg:justify-evenly'
    ]) }}
    >
        {{ $checkBox }}
    </div>
</div>