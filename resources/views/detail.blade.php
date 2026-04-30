@extends('layouts.shop')

@section('content')
<div class="min-h-screen bg-[#FAFAFA] py-12">
    <div class="max-w-7xl mx-auto px-6">
        
        <a href="{{ url('/') }}" class="inline-flex items-center text-sm font-bold text-gray-400 hover:text-indigo-600 mb-10 transition-colors">
            ← KEMBALI KE KATALOG
        </a>

        <div class="flex flex-col lg:flex-row gap-16 items-start">
            <div class="w-full lg:w-1/2">
                <div class="aspect-[4/5] rounded-[3rem] overflow-hidden bg-white shadow-2xl relative">
                    <img src="{{ asset($product->image_url) }}" class="w-full h-full object-cover">
                    <span class="absolute top-8 left-8 bg-indigo-600 text-white px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest">
                        {{ $product->category }}
                    </span>
                </div>
            </div>

            <div class="w-full lg:w-1/2">
                <p class="text-indigo-600 font-black uppercase tracking-widest text-xs mb-2">{{ $product->brand }}</p>
                <h1 class="text-5xl font-black text-gray-900 mb-6 tracking-tighter">{{ $product->name }}</h1>
                <p class="text-3xl font-bold text-gray-900 mb-8">Rp{{ number_format($product->price, 0, ',', '.') }}</p>
                
                <div class="border-t border-gray-100 pt-8 mb-10">
                    <h4 class="text-xs font-black uppercase text-gray-400 mb-4 tracking-widest">Deskripsi</h4>
                    <p class="text-gray-600 leading-relaxed text-lg italic">"{{ $product->description }}"</p>
                </div>

                <a href="https://wa.me/6282316321119?text={{ urlencode("Halo Melodic!\n\nSaya ingin memesan: *" . $product->name . "*\nHarga: Rp" . number_format($product->price, 0, ',', '.')) }}" 
                   target="_blank"
                   class="w-full bg-[#25D366] hover:bg-[#1fb355] text-white py-5 rounded-2xl font-bold text-lg transition-all shadow-xl shadow-green-100 flex items-center justify-center gap-3">
                   <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.588-5.946 0-6.556 5.332-11.888 11.888-11.888 3.176 0 6.161 1.237 8.404 3.48s3.481 5.228 3.481 8.405c0 6.555-5.332 11.887-11.886 11.887-2.017 0-4.004-.511-5.761-1.482l-6.225 1.707zm6.109-3.374c1.554.921 3.203 1.407 4.903 1.407 5.409 0 9.811-4.402 9.811-9.811 0-2.62-1.02-5.083-2.872-6.935s-4.316-2.872-6.936-2.872c-5.41 0-9.812 4.402-9.812 9.812 0 1.764.471 3.487 1.362 5.004l-1.008 3.682 3.77-.987z"/></svg>
                   PESAN SEKARANG (WA)
                </a>
            </div>
        </div>
    </div>
</div>
@endsection