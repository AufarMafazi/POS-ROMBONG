<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Menu: {{ $menu->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form method="POST" action="{{ route('menus.update', $menu->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT') <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Kategori:</label>
                        <select name="category_id" class="shadow border rounded w-full py-2 px-3 text-gray-700">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $menu->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Nama Menu:</label>
                        <input type="text" name="name" value="{{ $menu->name }}" class="shadow border rounded w-full py-2 px-3 text-gray-700">
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Harga (Rp):</label>
                            <input type="number" name="price" value="{{ $menu->price }}" class="shadow border rounded w-full py-2 px-3 text-gray-700">
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Stok:</label>
                            <input type="number" name="stock" value="{{ $menu->stock }}" class="shadow border rounded w-full py-2 px-3 text-gray-700">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Ganti Foto (Opsional):</label>
                        <input type="file" name="image" class="shadow border rounded w-full py-2 px-3 text-gray-700 mb-2">
                        @if($menu->image)
                            <p class="text-sm text-gray-500">Foto saat ini:</p>
                            <img src="{{ asset('storage/' . $menu->image) }}" width="100" class="rounded border mt-1">
                        @endif
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Deskripsi:</label>
                        <textarea name="description" class="shadow border rounded w-full py-2 px-3 text-gray-700">{{ $menu->description }}</textarea>
                    </div>

                    <div class="flex items-center justify-between">
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Update Menu
                        </button>
                        <a href="{{ route('menus.index') }}" class="text-gray-500 hover:text-gray-700">Batal</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>