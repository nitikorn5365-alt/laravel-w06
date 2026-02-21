@extends('layouts.app')

@section('tag','EBD-W04 | Edit Gallery Image')

@section('header')
    <div class="flex items-center justify-between gap-4">
        <h1 class="text-2xl md:text-3xl font-bold text-red-600">แก้ไข Gallery Image</h1>

        <a href="{{ route('gallery_image.index') }}"
           class="px-4 py-2 rounded bg-gray-200 hover:bg-gray-300 transition">
            ย้อนกลับ
        </a>
    </div>
@endsection

@section('content')
<div class="max-w-2xl mx-auto">

    @if ($errors->any())
        <div class="mb-4 p-4 rounded bg-red-100 text-red-800 border border-red-200">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('gallery_image.update', $gallery_image->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        {{-- Dropdown เลือก Gallery --}}
        <div>
            <label for="gallery_id" class="block mb-1 font-semibold">แกลเลอรี</label>

            <select name="gallery_id" id="gallery_id"
                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-200">
                <option value="">-- เลือกประเภทแกลเลอรี --</option>

                @foreach ($galleries as $gallery)
                    <option value="{{ $gallery->id }}"
                        {{ old('gallery_id', $gallery_image->gallery_id) == $gallery->id ? 'selected' : '' }}>
                        {{ $gallery->name }}
                    </option>
                @endforeach
            </select>

            @error('gallery_id')
                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- image_path --}}
        <div>
            <label for="image_path" class="block mb-1 font-semibold">image_path</label>
            <input type="text" id="image_path" name="image_path"
                   value="{{ old('image_path', $gallery_image->image_path) }}"
                   class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-200"
                   placeholder="เช่น images/01.jpg หรือ https://...">

            @error('image_path')
                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- description --}}
        <div>
            <label for="description" class="block mb-1 font-semibold">description</label>
            <textarea id="description" name="description" rows="4"
                      class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-200"
                      placeholder="ใส่คำอธิบาย">{{ old('description', $gallery_image->description) }}</textarea>

            @error('description')
                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="flex items-center gap-2 pt-2">
            <button type="submit"
                    class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700 transition">
                บันทึกการแก้ไข
            </button>

            <a href="{{ route('gallery_image.index') }}"
               class="px-4 py-2 rounded bg-gray-200 hover:bg-gray-300 transition">
                ยกเลิก
            </a>
        </div>
    </form>
</div>
@endsection