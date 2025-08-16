@props(['data'])

<div class="flex flex-auto md:flex-nowrap flex-wrap gap-4 w-full">
    @foreach($data as $item)
        <div class="rounded-lg w-full bg-white p-4 shadow">
            <h3 class="text-sm font-medium text-gray-500">{{ $item['label'] }}</h3>
            <p class="text-2xl font-bold capitalize {{ $item['color'] }}">
                {{ $item['value'] }}
            </p>
        </div>
    @endforeach
</div>
