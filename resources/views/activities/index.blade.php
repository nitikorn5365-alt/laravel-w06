@extends('layouts.app')

@section('tag','EBD-W06 | Activities')

@section('header')
<div class="flex items-center justify-between gap-4">
    <h1 class="text-2xl md:text-3xl font-bold text-red-600">Activities</h1>
      <a href="{{ url('/activities/create') }}"
       class="px-4 py-2 rounded bg-green-600 text-white hover:bg-green-700 transition">
        + เพิ่มกิจกรรม
    </a>
</div>  
@endsection

@section('content')
@if (session('success'))
    <div class="mb-4 p-3 rounded bg-green-100 text-green-800 border border-green-200">
        {{ session('success') }}
    </div>
@endif


@section('content')
<x-table :headers="[
    ['label' => 'ID', 'class' => 'w-24'],
    ['label' => 'ชื่อกิจกรรม'],
    ['label' => 'วันที่'],
    ['label' => 'จัดการ', 'class' => 'w-56'],
]">
    @forelse ($activities as $item)
        <tr class="hover:bg-gray-100">
            <td class="border border-gray-400 px-4 py-2 text-center">{{ $item->id }}</td>
            <td class="border border-gray-400 px-4 py-2 text-left">{{ $item->name ?? '-' }}</td>
            <td class="border border-gray-400 px-4 py-2 text-left">{{ $item->date ?? '-' }}</td>
            <td class="border border-gray-400 px-4 py-2">
                <div class="flex items-center justify-center gap-2">
                    <a href="{{ url('/activities/'.$item->id.'/edit') }}"
                       class="px-3 py-1 rounded bg-yellow-500 text-white hover:bg-yellow-600 transition">
                        แก้ไข
                    </a>

                    <form action="{{ url('/activities/'.$item->id) }}" method="POST"
                          onsubmit="return confirm('ยืนยันลบรายการนี้?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="px-3 py-1 rounded bg-red-600 text-white hover:bg-red-700 transition">
                            ลบ
                        </button>
                    </form>
                </div>  
        </tr>
    @empty
        <tr>
            <td colspan="4" class="border border-gray-400 px-4 py-6 text-center text-gray-600">
                ไม่มีข้อมูล
            </td>
        </tr>
    @endforelse
</x-table>
@endsection