@extends('layouts.shop')

@section('content')
<div class="min-h-screen bg-[#FAFAFA] py-20">
    <div class="max-w-3xl mx-auto px-6">
        
        <a href="{{ url('/') }}" class="inline-flex items-center text-sm font-bold text-gray-400 hover:text-indigo-600 mb-10 transition-colors">
            ← BATAL & KEMBALI
        </a>

        <div class="bg-white rounded-[3rem] shadow-2xl shadow-indigo-100/50 p-12 border border-gray-50">
            <h2 class="text-4xl font-black text-gray-900 mb-2 tracking-tighter">Tambah Produk</h2>
            <p class="text-gray-400 mb-10 font-medium">Masukkan detail instrumen musik baru ke katalog.</p>

            <form action="{{ route('product.store') }}" method="POST" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2 ml-2">Nama Produk</label>
                        <input type="text" name="name" required class="w-full bg-gray-50 border-none rounded-2xl p-4 focus:ring-2 focus:ring-indigo-600 outline-none transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2 ml-2">Brand</label>
                        <input type="text" name="brand" required class="w-full bg-gray-50 border-none rounded-2xl p-4 focus:ring-2 focus:ring-indigo-600 outline-none transition-all">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2 ml-2">Harga (Angka Saja)</label>
                        <input type="number" name="price" required class="w-full bg-gray-50 border-none rounded-2xl p-4 focus:ring-2 focus:ring-indigo-600 outline-none transition-all" placeholder="Contoh: 15000000">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2 ml-2">Kategori</label>
                        <select name="category" class="w-full bg-gray-50 border-none rounded-2xl p-4 focus:ring-2 focus:ring-indigo-600 outline-none transition-all">
                            <option value="Wind">Wind Instrument</option>
                            <option value="Guitar">Guitar</option>
                            <option value="Keyboard">Keyboard</option>
                            <option value="Percussion">Percussion</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2 ml-2">URL Gambar (Contoh: gambar1.jpg)</label>
                    <input type="text" name="image_url" required class="w-full bg-gray-50 border-none rounded-2xl p-4 focus:ring-2 focus:ring-indigo-600 outline-none transition-all">
                </div>

                <div>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2 ml-2">Deskripsi Singkat</label>
                    <textarea name="description" rows="4" required class="w-full bg-gray-50 border-none rounded-2xl p-4 focus:ring-2 focus:ring-indigo-600 outline-none transition-all"></textarea>
                </div>

                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-6 rounded-[2rem] font-bold text-lg transition-all shadow-xl shadow-indigo-100 mt-4">
                    SIMPAN PRODUK KE KATALOG
                </button>
            </form>
        </div>
    </div>
</div>
@endsection