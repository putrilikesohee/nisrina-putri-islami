@extends('layouts.shop')

@section('content')
<div class="min-h-screen bg-[#FAFAFA] py-20 flex items-center justify-center">
    <div class="max-w-xl w-full px-6 text-center">
        <h1 class="text-5xl font-black text-gray-900 mb-6">Hubungi Kami</h1>
        <p class="text-gray-500 mb-10">Punya pertanyaan seputar instrumen Melodic? Kami siap membantu Anda.</p>
        
        <div class="bg-white p-8 rounded-[3rem] shadow-xl shadow-indigo-100 border border-gray-50">
            <div class="space-y-6 text-left">
                <div>
                    <h4 class="text-[10px] font-black uppercase tracking-widest text-indigo-600 mb-2">WhatsApp</h4>
                    <p class="font-bold text-gray-900">+62 823 1632 1119</p>
                </div>
                <div>
                    <h4 class="text-[10px] font-black uppercase tracking-widest text-indigo-600 mb-2">Email</h4>
                    <p class="font-bold text-gray-900">support@melodic.com</p>
                </div>
                <div>
                    <h4 class="text-[10px] font-black uppercase tracking-widest text-indigo-600 mb-2">Lokasi Toko</h4>
                    <p class="font-bold text-gray-900">Jl. Surga  No. 12, Pusat</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection