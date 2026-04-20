@extends('layouts.product')

@section('title', 'Product Catalog')

@section('content')
    <div class="grid grid-cols-3 gap-5">
        @foreach($products as $p)
            <div class="max-w-sm rounded overflow-hidden shadow-lg bg-white mb-4">
                <img class="w-full h-48 object-cover" src="{{ asset('storage/' . $p->image) }}" alt="{{ $p->name }}">
                <div class="px-6 py-4">
                    <div class="font-bold text-xl mb-2">{{ $p->name }}</div>
                    <p class="text-gray-700 text-base mb-3">
                        Rp{{ number_format($p->price, 0, ',', '.') }}
                    </p>
                    <a href="{{ route('products.edit', $p->id) }}" 
                       class="flex-1 text-center text-amber-700 py-2 rounded-lg font-semibold transition-colors duration-200">
                       Edit
                    </a>

                    <form action="{{ route('products.destroy', $p->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                onclick="return confirm('Are you sure want to delete this product?')"
                                class="p-2 text-red-600 rounded-lg transition-colors cursor-pointer">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endsection