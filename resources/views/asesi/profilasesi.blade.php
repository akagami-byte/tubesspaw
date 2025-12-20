@extends('layouts.asesi')

@section('content')
    <div class="max-w-5xl mx-auto relative z-10">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Profil Pengguna</h2>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
             <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                
                <div class="p-8 border-b border-gray-100 relative">
                    <div class="flex flex-col md:flex-row items-center md:items-start gap-8">
                        
                        <div class="relative group">
                            <div class="w-28 h-28 rounded-full p-1 border-2 border-[#00C853] shadow-lg bg-white">
                                <div class="w-full h-full rounded-full bg-white flex items-center justify-center overflow-hidden">
                                    @if(Auth::user()->avatar)
                                        <img src="{{ asset('storage/avatars/' . Auth::user()->avatar) }}" class="w-full h-full object-contain">
                                    @else
                                        <svg class="w-14 h-14 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                                    @endif
                                </div>
                            </div>
                            
                            <label for="avatar_upload" class="absolute bottom-0 right-0 bg-[#00C853] hover:bg-green-600 text-white p-2 rounded-full cursor-pointer shadow-md transition transform hover:scale-110">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            </label>
                            <input type="file" id="avatar_upload" name="avatar" class="hidden" accept="image/*">
                        </div>

                        <div class="flex-1 text-center md:text-left">
                            <h3 class="text-2xl font-bold text-gray-800">{{ Auth::user()->nama }}</h3>
                            <p class="text-gray-500 mb-1">{{ Auth::user()->username }}</p>
                            <p class="text-gray-500 mb-4">{{ Auth::user()->unit_kerja }}</p>
                            
                            <div class="flex flex-wrap justify-center md:justify-start gap-2">
                                <span class="px-4 py-1 bg-green-400 text-white text-xs font-medium rounded-full shadow-sm">
                                    Role : {{ Auth::user()->role }}
                                </span>
                                <span class="px-4 py-1 bg-green-400 text-white text-xs font-medium rounded-full shadow-sm">
                                    NPP : {{ Auth::user()->npp }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-8">
                        
                        <div class="flex gap-3">
                            <div class="pt-1"><svg class="w-5 h-5 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg></div>
                            <div class="flex-1">
                                <label class="block text-sm font-semibold text-gray-500 mb-2">Nama Pegawai</label>
                                <input type="text" value="{{ Auth::user()->nama }}" disabled 
                                    class="w-full bg-gray-100 text-gray-600 text-sm rounded-lg border-none px-4 py-2 focus:ring-2 focus:ring-green-500 cursor-not-allowed">
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <div class="pt-1"><svg class="w-5 h-5 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg></div>
                            <div class="flex-1">
                                <label class="block text-sm font-semibold text-gray-500 mb-2">Username (Email BPJS)</label>
                                <input type="email" value="{{ Auth::user()->username }}" disabled 
                                    class="w-full bg-gray-100 text-gray-600 text-sm rounded-lg border-none px-4 py-2 focus:ring-2 focus:ring-green-500 cursor-not-allowed">
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <div class="pt-1"><svg class="w-5 h-5 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path></svg></div>
                            <div class="flex-1">
                                <label class="block text-sm font-semibold text-gray-500 mb-2">NPP</label>
                                <input type="text" value="{{ Auth::user()->npp }}" disabled 
                                    class="w-full bg-gray-100 text-gray-600 text-sm rounded-lg border-none px-4 py-2 focus:ring-2 focus:ring-green-500 cursor-not-allowed">
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <div class="pt-1"><svg class="w-5 h-5 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11.536 12 10 10.536 8.536 12 7 10.536 5.464 12.079A6 6 0 1118 9a2 2 0 01-2-2z"></path></svg></div>
                            <div class="flex-1">
                                <label class="block text-sm font-semibold text-gray-500 mb-2">Password</label>
                                <div class="relative">
                                    <input type="password" name="password" placeholder="........." 
                                        class="w-full bg-green-50/50 border border-green-200 text-gray-700 text-sm rounded-lg px-4 py-2 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition shadow-sm">
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                        <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <div class="pt-1"><svg class="w-5 h-5 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg></div>
                            <div class="flex-1">
                                <label class="block text-sm font-semibold text-gray-500 mb-2">Unit Kerja</label>
                                <input type="text" value="{{ Auth::user()->unit_kerja }}" disabled 
                                    class="w-full bg-gray-100 text-gray-600 text-sm rounded-lg border-none px-4 py-2 focus:ring-2 focus:ring-green-500 cursor-not-allowed">
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <div class="pt-1"><svg class="w-5 h-5 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg></div>
                            <div class="flex-1">
                                <label class="block text-sm font-semibold text-gray-500 mb-2">Role Pengguna</label>
                                <input type="text" value="{{ Auth::user()->role }}" disabled 
                                    class="w-full bg-gray-100 text-gray-600 text-sm rounded-lg border-none px-4 py-2 focus:ring-2 focus:ring-green-500 cursor-not-allowed">
                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </form>
    </div>
@endsection