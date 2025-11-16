<x-layout>
        <a href="/" class="bg-green-500 p-2 px-8 mb-4 rounded-xl">Home</a>
        <a href="/teas" class="bg-green-500 p-2 px-8 mb-4 rounded-xl">Teas</a>
        <h1 class="text-xl bg-blue-500 p-2 mb-4 rounded-xl">Tea Details</h1>

        <div class="">
            <h2 class="text-lg font-bold mb-2">Name - {{ $tea['name'] }}</h2>
            <p class="mb-2">Flavour - {{ $tea['flavour'] }}</p>
            <p class="font-semibold">Price: ${{ $tea['price'] }}</p>
        </div>
</x-layout>