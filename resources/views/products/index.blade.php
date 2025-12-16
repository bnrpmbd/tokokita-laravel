<x-app-layout>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 px-2">
        @if(session()->has('success'))
            <x-alert :message="session('success')"></x-alert>
        @endif
        
        <div class="mt-6 flex item-center justify-between">
            <h2 class="font-semibold text-xl">List Products</h2>
            <a href="{{ route('products.create') }}">
                <button class="bg-gray-100 px-10 py-2 rounded-md font-semibold">Add</button>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 mt-4 gap-6">
            @foreach ($products as $product)
                <div>
                    <img src="{{ url('storage/'.$product->foto) }}" class="h-96 w-full object-cover">
                    <div class="my-2">
                        <p class="text-xl font-light">{{ $product->nama }}</p>
                        <p class="font-semibold text-gray-400">Rp. {{ number_format($product->harga) }}</p>
                    </div>
                    <a href="{{ route('products.edit', $product) }}">
                        <button class="bg-gray-100 px-10 py-2 rounded-md font-semibold w-full">Edit</button>
                    </a>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $products->links() }}
        </div>
    </div>
</x-app-layout>
