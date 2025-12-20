@extends('layouts.asesor')
@section('content')
<div class="w-full max-w-7xl -ml-2">
  <div class="flex items-center justify-between mb-6">
    <div>
      <h1 class="text-2xl font-semibold text-gray-900">Daftar Pertanyaan</h1>
      <div class="mt-2 text-sm text-gray-700 space-y-1">
        <div>Nama Program : {{ $program->nama_program }}</div>
        <div>Unit Kerja : {{ $program->unit_kerja }}</div>
      </div>
    </div>
    @if($program->status !== 'aktif' && $program->status !== 'selesai')
    <button id="btnOpenPertanyaanModal" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Tambah</button>
    @endif
  </div>

  <div class="bg-white rounded-2xl shadow p-6">
    <input type="hidden" id="pertanyaanProgramId" value="{{ $program->id }}">
    <div class="flex justify-end mb-4">
      <input id="searchInputPertanyaan" type="text" placeholder="Search" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
    </div>
    <div class="overflow-hidden border rounded-lg">
      <table class="w-full">
        <thead class="bg-green-100">
          <tr>
            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-800">Pertanyaan</th>
            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-800 w-24">Target</th>
            @if($program->status !== 'aktif' && $program->status !== 'selesai')
            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-800 w-32">Aksi</th>
            @endif
          </tr>
        </thead>
        <tbody id="pertanyaanTableBody" class="divide-y divide-gray-200"></tbody>
      </table>
    </div>
  </div>

  <div class="mt-6 flex justify-end gap-3">
    <a href="{{ route('program-audit.index') }}" class="px-6 py-3 bg-gray-500 text-white rounded-lg hover:bg-gray-600">Kembali</a>
    @if($program->status !== 'aktif' && $program->status !== 'selesai')
      <button type="button" onclick="publishProgram()" class="px-6 py-3 bg-green-500 text-white rounded-lg hover:bg-green-600">Simpan</button>
    @endif
  </div>
</div>

<div class="hidden w-[1280px] h-[832px] relative bg-white overflow-hidden">
    <div class="w-[945px] h-[670px] left-[310px] top-[132px] absolute bg-white rounded-2xl shadow-[0px_4px_4px_0px_rgba(0,0,0,0.25)] shadow-[inset_0px_4px_4px_0px_rgba(0,0,0,0.25)]"></div>
    <div class="w-[945px] h-[670px] left-[310px] top-[132px] absolute bg-white rounded-2xl shadow-[0px_4px_4px_0px_rgba(0,0,0,0.25)] shadow-[inset_0px_4px_4px_0px_rgba(0,0,0,0.25)]"></div>
    <img class="w-[692.18px] h-[470px] left-[446px] top-[254px] absolute" src="https://placehold.co/692x470" />
    <div class="w-36 h-9 left-[1083px] top-[736px] absolute bg-green-500 rounded-md shadow-[0px_4px_15.199999809265137px_0px_rgba(0,0,0,0.18)] border-[0.70px] border-emerald-600"></div>
    <div class="left-[1136px] top-[743px] absolute justify-start text-white text-sm font-semibold font-['Poppins']">Simpan</div>
    <div class="w-5 h-5 left-[1094px] top-[743px] absolute overflow-hidden">
        <div class="w-4 h-4 left-[2.25px] top-[2.25px] absolute bg-white"></div>
    </div>
    <div class="w-52 h-5 left-[1019px] top-[296px] absolute bg-white rounded-[10px] border border-zinc-400"></div>
    <div class="w-11 h-4 left-[1108px] top-[298.87px] absolute text-center justify-start text-stone-400 text-xs font-normal font-['Poppins']">Search</div>
    <div class="w-3 h-3 left-[1028.14px] top-[300.64px] absolute opacity-95 overflow-hidden">
        <div class="w-4 h-4 left-[-3px] top-[-3px] absolute overflow-hidden">
            <div class="w-2 h-2 left-[4.12px] top-[4.12px] absolute outline outline-1 outline-offset-[-0.50px] outline-neutral-500"></div>
            <div class="w-[3px] h-[3px] left-[11.25px] top-[11.25px] absolute outline outline-1 outline-offset-[-0.50px] outline-neutral-500"></div>
        </div>
    </div>
    <div class="w-96 h-9 left-[331px] top-[232px] absolute justify-start"><span class="text-black text-sm font-normal font-['Poppins']">Nama  Program                   </span><span class="text-black text-sm font-light font-['Poppins']"> : Tata Kelola Keamanan Informasi</span></div>
    <div class="w-96 h-9 left-[331px] top-[263px] absolute justify-start"><span class="text-black text-sm font-normal font-['Poppins']">Unit Kerja</span><span class="text-black text-sm font-light font-['Poppins']">                               : Kantor Pusat</span></div>
    <div class="w-[889px] h-0 left-[331px] top-[207px] absolute opacity-50 outline outline-1 outline-offset-[-0.50px] outline-black"></div>
    <div class="w-72 h-6 left-[377px] top-[167px] absolute justify-start text-black text-xl font-semibold font-['Poppins']">Daftar Pertanyaan</div>
    <div class="w-[1286px] h-9 left-[-6px] top-0 absolute bg-green-500"></div>
    <img class="w-16 h-12 left-[-28px] top-[-26px] absolute opacity-95 mix-blend-screen" src="https://placehold.co/67x51" />
    <img class="w-16 h-12 left-[25px] top-[8px] absolute opacity-95 mix-blend-screen" src="https://placehold.co/67x51" />
    <img class="w-16 h-12 left-[81px] top-[-26px] absolute opacity-95 mix-blend-screen" src="https://placehold.co/67x51" />
    <img class="w-16 h-12 left-[312.88px] top-[59.37px] absolute origin-top-left -rotate-180 opacity-95 mix-blend-screen" src="https://placehold.co/67x51" />
    <img class="w-16 h-12 left-[260.11px] top-[25.01px] absolute origin-top-left -rotate-180 opacity-95 mix-blend-screen" src="https://placehold.co/67x51" />
    <img class="w-16 h-12 left-[203.89px] top-[58.63px] absolute origin-top-left -rotate-180 opacity-95 mix-blend-screen" src="https://placehold.co/67x51" />
    <img class="w-16 h-12 left-[302px] top-[-22px] absolute opacity-95 mix-blend-screen" src="https://placehold.co/67x51" />
    <img class="w-16 h-12 left-[355px] top-[12px] absolute opacity-95 mix-blend-screen" src="https://placehold.co/67x51" />
    <img class="w-16 h-12 left-[411px] top-[-22px] absolute opacity-95 mix-blend-screen" src="https://placehold.co/67x51" />
    <img class="w-16 h-12 left-[643px] top-[60px] absolute origin-top-left rotate-180 opacity-95 mix-blend-screen" src="https://placehold.co/67x51" />
    <img class="w-16 h-12 left-[590px] top-[26px] absolute origin-top-left rotate-180 opacity-95 mix-blend-screen" src="https://placehold.co/67x51" />
    <img class="w-16 h-12 left-[534px] top-[60px] absolute origin-top-left rotate-180 opacity-95 mix-blend-screen" src="https://placehold.co/67x51" />
    <img class="w-16 h-12 left-[629px] top-[-24px] absolute opacity-95 mix-blend-screen" src="https://placehold.co/67x51" />
    <img class="w-16 h-12 left-[682px] top-[10px] absolute opacity-95 mix-blend-screen" src="https://placehold.co/67x51" />
    <img class="w-16 h-12 left-[738px] top-[-24px] absolute opacity-95 mix-blend-screen" src="https://placehold.co/67x51" />
    <img class="w-16 h-12 left-[969.88px] top-[61.37px] absolute origin-top-left -rotate-180 opacity-95 mix-blend-screen" src="https://placehold.co/67x51" />
    <img class="w-16 h-12 left-[917.11px] top-[27.01px] absolute origin-top-left -rotate-180 opacity-95 mix-blend-screen" src="https://placehold.co/67x51" />
    <img class="w-16 h-12 left-[860.89px] top-[60.63px] absolute origin-top-left -rotate-180 opacity-95 mix-blend-screen" src="https://placehold.co/67x51" />
    <img class="w-16 h-12 left-[959px] top-[-20px] absolute opacity-95 mix-blend-screen" src="https://placehold.co/67x51" />
    <img class="w-16 h-12 left-[1012px] top-[14px] absolute opacity-95 mix-blend-screen" src="https://placehold.co/67x51" />
    <img class="w-16 h-12 left-[1068px] top-[-20px] absolute opacity-95 mix-blend-screen" src="https://placehold.co/67x51" />
    <img class="w-16 h-12 left-[1300px] top-[62px] absolute origin-top-left rotate-180 opacity-95 mix-blend-screen" src="https://placehold.co/67x51" />
    <img class="w-16 h-12 left-[1247px] top-[28px] absolute origin-top-left rotate-180 opacity-95 mix-blend-screen" src="https://placehold.co/67x51" />
    <img class="w-16 h-12 left-[1191px] top-[62px] absolute origin-top-left rotate-180 opacity-95 mix-blend-screen" src="https://placehold.co/67x51" />
    <div class="w-[1280px] h-14 left-0 top-[35px] absolute overflow-hidden">
        <div class="w-[1280px] h-14 left-0 top-[2px] absolute bg-indigo-700"></div>
        <div class="w-8 h-8 left-[20px] top-[15px] absolute overflow-hidden">
            <div class="w-6 h-6 left-[4px] top-[4px] absolute bg-lime-50 border-[0.50px] border-indigo-800"></div>
        </div>
        <div class="w-80 h-5 left-[88px] top-[19px] absolute text-center justify-start text-white text-xl font-semibold font-['Inter']">Self Assesment - BPJS Kesehatan</div>
    </div>
    <div class="w-6 h-6 left-[324px] top-[163px] absolute shadow-[0px_4px_4px_0px_rgba(0,0,0,0.25)] overflow-hidden">
        <div class="w-4 h-[1.62px] left-[4.88px] top-[12.19px] absolute bg-black"></div>
        <div class="w-2 h-4 left-[4.06px] top-[4.87px] absolute bg-black"></div>
    </div>
    <button id="btnOpenPertanyaanModal" class="w-36 h-9 left-[1071px] top-[226px] absolute bg-indigo-500 rounded-md shadow-[0px_4px_15.199999809265137px_0px_rgba(0,0,0,0.18)] border-[0.70px] border-indigo-700 text-white text-sm font-semibold">Tambah</button>
    <div class="w-3.5 h-3.5 left-[1082px] top-[236px] absolute outline outline-1 outline-offset-[-0.50px] outline-white"></div>
    <div class="w-96 h-[832px] left-[-128px] top-[95px] absolute bg-green-500 overflow-hidden">
        <div class="w-64 h-8 left-[142px] top-[213px] absolute bg-zinc-300/50 rounded-[10px]"></div>
        <div class="w-52 h-8 left-[180px] top-[253px] absolute bg-zinc-300/50 rounded-[10px]"></div>
        <div class="left-[156px] top-[682px] absolute inline-flex justify-start items-center">
            <div class="w-6 h-6 relative overflow-hidden">
                <div class="w-5 h-5 left-[3.12px] top-[3.12px] absolute bg-white border-[0.50px] border-green-500"></div>
            </div>
            <div class="w-16 h-10 relative">
                <div class="left-[10px] top-[10px] absolute justify-start text-white text-sm font-medium font-['Poppins']">Keluar</div>
            </div>
        </div>
        <div class="w-60 h-0 left-[142px] top-[674px] absolute opacity-50 outline outline-1 outline-offset-[-0.50px] outline-neutral-200"></div>
        <div class="w-8 h-60 left-[151px] top-[166px] absolute">
            <div class="left-[3.50px] top-0 absolute inline-flex justify-center items-center gap-2">
                <div class="w-6 h-6 relative overflow-hidden">
                    <div class="w-5 h-5 left-[1.67px] top-[1.67px] absolute bg-white border-[0.30px] border-green-500"></div>
                </div>
                <div class="w-32 h-6 justify-center text-white text-sm font-medium font-['Poppins']">Dashboard</div>
            </div>
            <div class="left-[0.50px] top-[168px] absolute inline-flex justify-center items-center gap-1.5">
                <div class="w-8 h-8 relative overflow-hidden">
                    <div class="w-5 h-7 left-[6px] top-[3px] absolute bg-WHITE border-[0.30px] border-green-300"></div>
                </div>
                <div class="w-64 h-6 justify-center text-WHITE text-sm font-medium font-['Poppins']">Verifikasi Self Assesment</div>
            </div>
            <div class="left-0 top-[223px] absolute inline-flex justify-center items-center gap-[5px]">
                <div class="w-8 h-7 flex justify-center items-center gap-2.5">
                    <div class="w-7 h-7 relative overflow-hidden">
                        <div class="w-5 h-7 left-[5.62px] top-[1.88px] absolute bg-WHITE border-[0.30px] border-green-500"></div>
                        <div class="w-3 h-2 left-[9.38px] top-[15px] absolute bg-WHITE border-[0.30px] border-green-500"></div>
                    </div>
                </div>
                <div class="w-64 h-6 justify-center text-WHITE text-sm font-medium font-['Poppins']">Laporan Self Assesment</div>
            </div>
        </div>
        <div class="w-64 left-[189px] top-[259px] absolute inline-flex flex-col justify-start items-start gap-4">
            <div class="self-stretch h-5 justify-center text-green-700 text-sm font-medium font-['Poppins']">Program Audit</div>
            <div class="self-stretch h-5 justify-center text-white text-sm font-normal font-['Poppins']">Jadwal Audit</div>
        </div>
        <div class="left-[153.50px] top-[216px] absolute inline-flex justify-start items-center gap-3">
            <div class="flex justify-center items-center gap-2">
                <div class="w-7 h-7 relative overflow-hidden">
                    <div class="w-5 h-5 left-[2.75px] top-[3.74px] absolute bg-green-700 border-green-300"></div>
                    <div class="w-3 h-2 left-[7.30px] top-[10.54px] absolute bg-green-700 border-green-300"></div>
                    <div class="w-3 h-1.5 left-[6.50px] top-[1.49px] absolute bg-green-700 border-green-300"></div>
                    <div class="w-7 h-7 left-0 top-0 absolute"></div>
                </div>
                <div class="justify-center text-green-700 text-sm font-medium font-['Poppins']">Perencanaan program</div>
            </div>
            <div class="w-2.5 h-6 relative origin-top-left rotate-90 overflow-hidden">
                <div class="w-3 h-2 left-[18.48px] top-[9.59px] absolute origin-top-left -rotate-180 bg-green-700"></div>
            </div>
        </div>
        <div class="w-20 left-[231px] top-[36px] absolute inline-flex flex-col justify-start items-center gap-2">
            <div class="w-12 h-12 p-1.5 bg-white rounded-3xl inline-flex justify-start items-center gap-2.5">
                <div class="w-9 h-9 relative overflow-hidden">
                    <div class="w-7 h-7 left-[4.38px] top-[4.38px] absolute bg-black"></div>
                </div>
            </div>
            <div class="self-stretch h-3.5 justify-start text-white text-sm font-semibold font-['Poppins']">Pengguna</div>
            <div class="self-stretch h-2.5 text-center justify-start text-green-700 text-[10px] font-semibold font-['Poppins'] underline tracking-wide">Lihat Profil</div>
        </div>
    </div>
    <div class="w-[914px] h-96 left-[325px] top-[319px] absolute overflow-hidden">
        <div class="w-[902px] h-14 left-[5px] top-[12px] absolute bg-green-100 rounded-tl-2xl rounded-tr-2xl border-b border-neutral-500/30"></div>
        <div class="w-[903px] h-96 left-[4px] top-[12px] absolute bg-white/0 rounded-2xl shadow-[0px_4px_4px_0px_rgba(0,0,0,0.25)] border border-black/50"></div>
        <div class="w-[819px] h-6 left-[27px] top-[32px] absolute">
            <div class="w-36 left-[-1px] top-0 absolute justify-start text-black text-base font-medium font-['Poppins']">Pertanyaan</div>
            <div class="w-14 left-[653px] top-0 absolute justify-start text-black text-base font-medium font-['Poppins']">Target</div>
            <div class="w-24 left-[789px] top-0 absolute justify-start text-black text-base font-medium font-['Poppins']">Aksi</div>
        </div>
        <div class="w-[884px] h-0 left-[13px] top-[136px] absolute opacity-50 outline outline-1 outline-offset-[-0.50px] outline-black"></div>
        <div class="w-[884px] h-0 left-[13px] top-[193px] absolute opacity-50 outline outline-1 outline-offset-[-0.50px] outline-black"></div>
        <div class="w-[884px] h-0 left-[13px] top-[250px] absolute opacity-50 outline outline-1 outline-offset-[-0.50px] outline-black"></div>
        <div class="w-[884px] h-0 left-[13px] top-[311px] absolute opacity-50 outline outline-1 outline-offset-[-0.50px] outline-black"></div>
        <div class="w-[884px] h-0 left-[13px] top-[371px] absolute opacity-50 outline outline-1 outline-offset-[-0.50px] outline-black"></div>
        <div class="w-7 h-0 left-[647px] top-[58px] absolute origin-top-left -rotate-90 outline outline-[0.50px] outline-offset-[-0.25px] outline-black/50"></div>
        <div class="w-7 h-0 left-[767px] top-[58px] absolute origin-top-left -rotate-90 outline outline-[0.50px] outline-offset-[-0.25px] outline-black/50"></div>
        <div class="w-80 h-0 left-[647px] top-[81px] absolute origin-top-left rotate-90 outline outline-[0.50px] outline-offset-[-0.25px] outline-stone-500/50"></div>
        <div class="w-80 h-0 left-[767px] top-[81px] absolute origin-top-left rotate-90 outline outline-[0.50px] outline-offset-[-0.25px] outline-stone-500/50"></div>
        <div class="w-20 h-8 left-[791px] top-[149px] absolute bg-teal-500 rounded-[5px] shadow-[0px_0px_15.199999809265137px_0px_rgba(0,0,0,0.18)] border-[0.70px] border-green-700"></div>
        <div class="w-6 h-6 left-[830px] top-[154.37px] absolute justify-start text-white text-sm font-medium font-['Poppins']">Edit</div>
        {{-- Ketika klik Edit, tombol berubah jadi tombol simpan dan hapus --}}
        {{-- yang ini simpan --}}
        {{-- <div class="w-10 h-8 p-1 bg-indigo-500 rounded-[5px] shadow-[0px_0px_15.199999809265137px_0px_rgba(0,0,0,0.18)] outline outline-[0.70px] outline-offset-[-0.70px] outline-indigo-800 inline-flex justify-center items-center gap-2.5">
            <div class="w-5 h-5 relative overflow-hidden">
        <div class="w-3.5 h-2.5 left-[3.35px] top-[5.26px] absolute bg-white border-[0.30px] border-indigo-500"></div>
            </div>
        </div> --}}
        {{-- yang ini hapus --}}
        {{-- <div class="w-10 h-8 px-1.5 py-[3px] bg-red-500 rounded-[5px] shadow-[0px_0px_15.199999809265137px_0px_rgba(0,0,0,0.18)] outline outline-[0.70px] outline-offset-[-0.70px] outline-pink-950 inline-flex justify-center items-center gap-2.5">
    <div class="w-6 h-6 relative overflow-hidden">
        <div class="w-4 h-5 left-[5.42px] top-[3.25px] absolute bg-white border-[0.50px] border-red-500"></div>
    </div>
</div> --}}

        <div class="w-2.5 h-3 left-[806.09px] top-[158.67px] absolute outline outline-1 outline-offset-[-0.50px] outline-white"></div>
        <div class="w-20 h-8 left-[791px] top-[88px] absolute bg-teal-500 rounded-[5px] shadow-[0px_0px_15.199999809265137px_0px_rgba(0,0,0,0.18)] border-[0.70px] border-green-700"></div>
        <div class="w-6 h-6 left-[830px] top-[93.37px] absolute justify-start text-white text-sm font-medium font-['Poppins']">Edit</div>
        <div class="w-2.5 h-3 left-[806.09px] top-[97.67px] absolute outline outline-1 outline-offset-[-0.50px] outline-white"></div>
        <div class="w-20 h-8 left-[791px] top-[206px] absolute bg-teal-500 rounded-[5px] shadow-[0px_0px_15.199999809265137px_0px_rgba(0,0,0,0.18)] border-[0.70px] border-green-700"></div>
        <div class="w-6 h-6 left-[830px] top-[211.37px] absolute justify-start text-white text-sm font-medium font-['Poppins']">Edit</div>
        <div class="w-2.5 h-3 left-[806.09px] top-[215.67px] absolute outline outline-1 outline-offset-[-0.50px] outline-white"></div>
        <div class="w-20 h-8 left-[791px] top-[263.43px] absolute bg-teal-500 rounded-[5px] shadow-[0px_0px_15.199999809265137px_0px_rgba(0,0,0,0.18)] border-[0.70px] border-green-700"></div>
        <div class="w-6 h-6 left-[830px] top-[268.80px] absolute justify-start text-white text-sm font-medium font-['Poppins']">Edit</div>
        <div class="w-2.5 h-3 left-[806.09px] top-[273.10px] absolute outline outline-1 outline-offset-[-0.50px] outline-white"></div>
        <div class="w-20 h-8 left-[791px] top-[324px] absolute bg-teal-500 rounded-[5px] shadow-[0px_0px_15.199999809265137px_0px_rgba(0,0,0,0.18)] border-[0.70px] border-green-700"></div>
        <div class="w-6 h-6 left-[830px] top-[329.37px] absolute justify-start text-white text-sm font-medium font-['Poppins']">Edit</div>
        <div class="w-2.5 h-3 left-[806.09px] top-[333.67px] absolute outline outline-1 outline-offset-[-0.50px] outline-white"></div>
        <div class="w-[800px] left-[26px] top-[93px] absolute inline-flex flex-col justify-start items-start gap-9">
            <div id="dynamicPertanyaanList" class="w-full space-y-4"></div>
        </div>
    </div>
</div>

<div id="modalPertanyaan" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50">
  <div class="bg-white rounded-lg shadow-xl w-full max-w-3xl mx-4 max-h-[90vh] overflow-y-auto">
    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-600 to-blue-700 text-white sticky top-0">
      <h2 id="pertanyaanModalTitle" class="text-xl font-bold">Tambah Pertanyaan</h2>
      <button type="button" onclick="closePertanyaanModal()" class="text-white hover:bg-white/20 p-2 rounded-lg transition">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
      </button>
    </div>
    <div class="p-6 space-y-6">
      <form id="formPertanyaan" class="space-y-4">
        @csrf
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">Pertanyaan</label>
          <textarea id="pertanyaanInput" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent resize-none" rows="3" required></textarea>
          <p class="text-xs text-red-500 mt-1 hidden" id="errorPertanyaanText"></p>
        </div>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Target</label>
            <input type="text" id="targetInput" placeholder="Contoh: 100% / Ada" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent" required />
            <p class="text-xs text-red-500 mt-1 hidden" id="errorTarget"></p>
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
            <select id="statusInput" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
              <option value="aktif">Aktif</option>
              <option value="nonaktif">Nonaktif</option>
            </select>
            <p class="text-xs text-red-500 mt-1 hidden" id="errorStatusPertanyaan"></p>
          </div>
        </div>
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">Catatan</label>
          <textarea id="catatanInput" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent resize-none"></textarea>
          <p class="text-xs text-red-500 mt-1 hidden" id="errorCatatan"></p>
        </div>
        <div class="flex gap-3 justify-end pt-4 border-t border-gray-200">
          <button type="button" onclick="closePertanyaanModal()" class="px-6 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 font-semibold transition">Batal</button>
          <button type="submit" class="px-6 py-2 bg-gradient-to-r from-indigo-500 to-indigo-600 text-white rounded-lg hover:from-indigo-600 hover:to-indigo-700 font-semibold transition">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div id="modalEditPertanyaan" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50">
  <div class="bg-white rounded-lg shadow-xl w-full max-w-3xl mx-4 max-h-[90vh] overflow-y-auto">
    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-green-600 to-green-700 text-white sticky top-0">
      <h2 class="text-xl font-bold">Edit Pertanyaan</h2>
      <button type="button" onclick="closeEditPertanyaanModal()" class="text-white hover:bg-white/20 p-2 rounded-lg transition">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
      </button>
    </div>
    <div class="p-6 space-y-6">
      <form id="formEditPertanyaan" class="space-y-4">
        @csrf
        <input type="hidden" id="editPertanyaanId" />
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">Pertanyaan</label>
          <textarea id="editPertanyaanInput" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent resize-none" rows="3" required></textarea>
        </div>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Target</label>
            <input type="text" id="editTargetInput" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent" required />
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
            <select id="editStatusInput" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
              <option value="aktif">Aktif</option>
              <option value="nonaktif">Nonaktif</option>
            </select>
          </div>
        </div>
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">Catatan</label>
          <textarea id="editCatatanInput" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent resize-none"></textarea>
        </div>
        <div class="flex gap-3 justify-end pt-4 border-t border-gray-200">
          <button type="button" onclick="closeEditPertanyaanModal()" class="px-6 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 font-semibold transition">Batal</button>
          <button type="submit" class="px-6 py-2 bg-gradient-to-r from-indigo-500 to-indigo-600 text-white rounded-lg hover:from-indigo-600 hover:to-indigo-700 font-semibold transition">Simpan</button>
        </div>
      </form>
    </div>
  </div>
 </div>

<script>
  const btnOpenPertanyaanModal = document.getElementById('btnOpenPertanyaanModal');
  const pertanyaanModal = document.getElementById('modalPertanyaan');
  const formPertanyaan = document.getElementById('formPertanyaan');
  const dynamicPertanyaanList = document.getElementById('dynamicPertanyaanList');
  const programIdInputEl = document.getElementById('pertanyaanProgramId');
  const programId = programIdInputEl ? programIdInputEl.value : '';
  const tableBody = document.getElementById('pertanyaanTableBody');
  const searchInput = document.getElementById('searchInputPertanyaan');
  const baseIndexUrl = '{{ route("pertanyaan-audit.index", $program->id) }}';
  const storeUrl = '{{ route("pertanyaan-audit.store", $program->id) }}';
  const currentProgram = @json($program);
  const updateProgramUrl = '{{ route("program-audit.update", $program->id) }}';

  function publishProgram() {
    if (!confirm('Apakah Anda yakin ingin menyimpan dan mengaktifkan program ini?')) return;

    const payload = {
        nama_program: currentProgram.nama_program,
        unit_kerja: currentProgram.unit_kerja,
        tahun: currentProgram.tahun,
        deskripsi: currentProgram.deskripsi,
        status: 'aktif'
    };

    fetch(updateProgramUrl, {
        method: 'PUT',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(payload)
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            alert('Program berhasil diaktifkan');
            window.location.href = '{{ route("program-audit.index") }}';
        } else {
            alert('Gagal mengaktifkan program: ' + (data.message || 'Error'));
        }
    })
    .catch(err => alert('Error: ' + err.message));
  }

  function closePertanyaanModal() {
    pertanyaanModal.classList.add('hidden');
    formPertanyaan.reset();
    document.querySelectorAll('#errorPertanyaanText,#errorTarget,#errorStatusPertanyaan,#errorCatatan').forEach(el => el.classList.add('hidden'));
  }

  function renderPertanyaan(items) {
    if (tableBody) {
      tableBody.innerHTML = '';
      items.forEach(item => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td class="px-4 py-3 text-gray-800">${item.pertanyaan}</td>
          <td class="px-4 py-3 text-gray-700">${item.target ?? ''}</td>
          ${currentProgram.status !== 'aktif' && currentProgram.status !== 'selesai' ? `
          <td class="px-4 py-3">
            <button type="button" data-id="${item.id}" class="btnEditPertanyaan inline-flex items-center gap-1 px-3 py-2 bg-teal-500 text-white rounded hover:bg-teal-600 text-sm font-medium">
              Edit
            </button>
          </td>` : ''}
        `;
        tableBody.appendChild(tr);
      });
      tableBody.querySelectorAll('.btnEditPertanyaan').forEach(btn => {
        btn.addEventListener('click', () => openEditPertanyaanModal(btn.getAttribute('data-id')));
      });
    } else if (dynamicPertanyaanList) {
      dynamicPertanyaanList.innerHTML = '';
      items.forEach(item => {
        const row = document.createElement('div');
        row.className = 'w-full flex items-center justify-between';
        row.innerHTML = `
          <div class="w-[593px] text-black text-sm">${item.pertanyaan}</div>
          <div class="w-20 text-center text-black text-sm">${item.target}</div>
        `;
        dynamicPertanyaanList.appendChild(row);
      });
    }
  }

  function loadPertanyaan() {
    if (!programId) return;
    fetch(baseIndexUrl, {
      headers: { 'Accept': 'application/json' }
    })
    .then(r => r.json())
    .then(data => {
      if (data.success && Array.isArray(data.data)) {
        renderPertanyaan(data.data);
      }
    });
  }

  btnOpenPertanyaanModal?.addEventListener('click', () => {
    pertanyaanModal.classList.remove('hidden');
  });

  formPertanyaan?.addEventListener('submit', (e) => {
    e.preventDefault();
    document.querySelectorAll('#errorPertanyaanText,#errorTarget,#errorStatusPertanyaan,#errorCatatan').forEach(el => el.classList.add('hidden'));
    const payload = {
      pertanyaan: document.getElementById('pertanyaanInput').value,
      target: document.getElementById('targetInput').value,
      catatan: document.getElementById('catatanInput').value,
      status: document.getElementById('statusInput').value
    };
    fetch(storeUrl, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
        'Accept': 'application/json',
        'Content-Type': 'application/json'
      },
      body: JSON.stringify(payload)
    })
    .then(r => r.json())
    .then(data => {
      if (data.success) {
        loadPertanyaan();
        closePertanyaanModal();
        alert('Pertanyaan berhasil ditambahkan');
      } else if (data.errors) {
        Object.entries(data.errors).forEach(([field, messages]) => {
          const map = {
            pertanyaan: 'errorPertanyaanText',
            target: 'errorTarget',
            status: 'errorStatusPertanyaan',
            catatan: 'errorCatatan'
          };
          const elId = map[field];
          if (elId) {
            const el = document.getElementById(elId);
            el.textContent = messages[0];
            el.classList.remove('hidden');
          }
        });
      } else {
        alert(data.message || 'Terjadi kesalahan');
      }
    })
    .catch(err => alert('Error: ' + err.message));
  });

  document.addEventListener('DOMContentLoaded', loadPertanyaan);

  searchInput?.addEventListener('input', (e) => {
    const q = e.target.value.toLowerCase();
    if (!tableBody) return;
    Array.from(tableBody.querySelectorAll('tr')).forEach(tr => {
      const text = tr.textContent.toLowerCase();
      tr.style.display = text.includes(q) ? '' : 'none';
    });
  });

  const basePertanyaanUrl = '{{ url("/program-audit/{$program->id}/pertanyaan") }}';
  const modalEditPertanyaan = document.getElementById('modalEditPertanyaan');
  const formEditPertanyaan = document.getElementById('formEditPertanyaan');
  const editPertanyaanIdInput = document.getElementById('editPertanyaanId');
  const editPertanyaanInput = document.getElementById('editPertanyaanInput');
  const editTargetInput = document.getElementById('editTargetInput');
  const editStatusInput = document.getElementById('editStatusInput');
  const editCatatanInput = document.getElementById('editCatatanInput');

  function openEditPertanyaanModal(id) {
    editPertanyaanIdInput.value = id;
    fetch(`${basePertanyaanUrl}/${id}`, { headers: { 'Accept': 'application/json' } })
      .then(r => r.json())
      .then(data => {
        if (data.success) {
          const p = data.data;
          editPertanyaanInput.value = p.pertanyaan || '';
          editTargetInput.value = p.target || '';
          editStatusInput.value = p.status || 'aktif';
          editCatatanInput.value = p.catatan || '';
          modalEditPertanyaan.classList.remove('hidden');
        }
      });
  }

  function closeEditPertanyaanModal() {
    modalEditPertanyaan.classList.add('hidden');
    formEditPertanyaan.reset();
  }

  formEditPertanyaan?.addEventListener('submit', (e) => {
    e.preventDefault();
    const id = editPertanyaanIdInput.value;
    const payload = {
      pertanyaan: editPertanyaanInput.value,
      target: editTargetInput.value,
      status: editStatusInput.value,
      catatan: editCatatanInput.value
    };
    fetch(`${basePertanyaanUrl}/${id}`, {
      method: 'PUT',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
        'Accept': 'application/json',
        'Content-Type': 'application/json'
      },
      body: JSON.stringify(payload)
    })
    .then(r => r.json())
    .then(data => {
      if (data.success) {
        closeEditPertanyaanModal();
        loadPertanyaan();
        alert('Pertanyaan berhasil diperbarui');
      } else {
        alert(data.message || 'Terjadi kesalahan');
      }
    })
    .catch(err => alert('Error: ' + err.message));
  });
</script>
@endsection
