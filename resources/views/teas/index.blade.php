<x-layout>
        <a href="/" class="bg-green-500 p-2 px-8 mb-4 rounded-xl">Home</a>
        <h1 class="text-xl bg-blue-500 p-2 mb-4 rounded-xl">Teas</h1>

        <ul>
            @foreach ($teas as $tea)
                <li class="mb-2 bg-white text-black  p-1">
                    <a href="/teas/{{ $tea['id'] }}"> {{ $tea['name'] }} </a>                   
                </li>
            @endforeach
        </ul>
</x-layout>