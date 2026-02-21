@extends('layouts.app')

@section('tag','EBD-W06 | Tag')

@section('header')
<div class="flex items-center justify-between gap-4">
    <h1 class="text-2xl md:text-3xl font-bold text-red-600">รายการแท็ก (Tag)</h1>
    <a href="{{ url('/tag/create') }}"
       class="px-4 py-2 rounded bg-green-600 text-white hover:bg-green-700 transition">
        + เพิ่มแท็ก
    </a>
</div>
@endsection

@section('content')
@if (session('success'))
    <div class="mb-4 p-3 rounded bg-green-100 text-green-800 border border-green-200">
        {{ session('success') }}
    </div>
@endif

<x-table :headers="[
    ['label' => 'ID', 'class' => 'w-24'],
    ['label' => 'คำอธิบายแท็ก'],
    ['label' => 'จัดการ', 'class' => 'w-56'],
]">
    @forelse ($tags as $item)
        <tr class="hover:bg-gray-100">
            <td class="border border-gray-400 px-4 py-2 text-center">
                {{ $item->id }}
            </td>

            <td class="border border-gray-400 px-4 py-2 text-left">
                {{ $item->tag_name }}
            </td>

            <td class="border border-gray-400 px-4 py-2">
                <div class="flex items-center justify-center gap-2">
                    <a href="{{ url('/tag/'.$item->id.'/edit') }}"
                       class="px-3 py-1 rounded bg-yellow-500 text-white hover:bg-yellow-600 transition">
                        แก้ไข
                    </a>

                    <form action="{{ url('/tag/'.$item->id) }}" method="POST"
                          onsubmit="return confirm('ยืนยันลบรายการนี้?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="px-3 py-1 rounded bg-red-600 text-white hover:bg-red-700 transition">
                            ลบ
                        </button>
                    </form>
                </div>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="3" class="border border-gray-400 px-4 py-6 text-center text-gray-600">
                ไม่มีข้อมูลแท็ก
            </td>
        </tr>
    @endforelse
</x-table>
@endsection