@extends('layouts.product')

@section('title', 'Edit Product')

@section('content')
    <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-sm p-8 border border-gray-100">
        <h2 class="text-2xl font-bold text-slate-800 mb-6">Edit Product: {{ $product->name }}</h2>

        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT') <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Product Name</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" 
                    class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Price (Rp)</label>
                <input type="number" name="price" value="{{ old('price', $product->price) }}"
                    class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Change Image (Leave blank if no need to edit)</label>
                
                <div class="mb-3">
                    <img src="{{ asset('storage/' . $product->image) }}" class="w-32 h-32 object-cover rounded-lg border">
                </div>

                <input type="file" name="image" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-blue-50">
            </div>

            <div class="flex gap-3 pt-4">
                <button type="submit" class="bg-yellow-500 text-white px-6 py-2 rounded-lg font-bold hover:bg-yellow-600 transition-colors">
                    Update
                </button>
                <a href="{{ route('products.index') }}" class="bg-gray-100 text-gray-600 px-6 py-2 rounded-lg font-bold hover:bg-gray-200">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection