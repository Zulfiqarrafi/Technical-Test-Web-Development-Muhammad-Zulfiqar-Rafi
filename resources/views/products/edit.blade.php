@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white shadow-lg rounded-lg overflow-hidden">
    
    <div class="px-6 py-5 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
        <h2 class="text-xl font-semibold text-gray-800">Edit Data Produk</h2>
        <a href="{{ route('products.index') }}" class="text-gray-600 hover:text-gray-900 text-sm font-medium">
            &larr; Batal
        </a>
    </div>

    <form action="{{ route('products.update', $product->id) }}" method="POST" class="p-6 space-y-6">
        @csrf 
        @method('PUT') 
        
        @include('products._form')

        <div class="pt-4 border-t border-gray-200 flex justify-end space-x-3">
            <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2 px-5 rounded-md shadow transition duration-200">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection