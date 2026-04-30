@extends('layouts.shop')

@section('content')
<section class="bg-slate-900 pt-32 pb-24 px-6 text-white text-center">
    <h1 class="text-6xl font-black tracking-tighter mb-4 uppercase">Suara Mahakarya.</h1>
    <p class="text-gray-400 max-w-xl mx-auto italic">Temukan instrumen musik premium untuk jiwa seni Anda.</p>
</section>

<div class="max-w-7xl mx-auto px-6 py-20">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
        @forelse($products as $item)
            <div class="group">
                <a href="{{ route('product.detail', $item->id) }}">
                    <div class="aspect-[3/4] rounded-[2.5rem] overflow-hidden bg-white shadow-lg mb-6 relative">
                        <img src="{{ asset($item->image_url) }}" class="w-full h-full object-cover group-hover:scale-110 transition-duration-500">
                    </div>
                    <p class="text-indigo-600 font-black text-[10px] uppercase tracking-widest">{{ $item->brand }}</p>
                    <h3 class="text-2xl font-bold text-gray-900">{{ $item->name }}</h3>
                    <p class="text-xl font-black text-gray-900">Rp{{ number_format($item->price, 0, ',', '.') }}</p>
                </a>
            </div>
        @empty
            <div class="col-span-3 text-center py-20">
                <p class="text-gray-400 font-bold uppercase tracking-widest">Database masih kosong cuk! Tambahkan produk dulu.</p>
                <a href="{{ route('product.create') }}" class="text-indigo-600 underline">Tambah Produk Sekarang</a>
            </div>
        @endforelse
    </div>
</div>
@endsection