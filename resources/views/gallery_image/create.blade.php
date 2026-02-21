@extends('layouts.app')

@section('tag','EBD-W06 | Add Gallery Image')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl md:text-3xl font-bold text-red-600">Add Gallery Image</h1>

        <a class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700 transition"
           href="{{ route('gallery_image.index') }}">
            Back
        </a>
    </div>
@endsection

@section('content')
<div class="container mt-2">
    @if(session('status'))
        <div class="mb-4 p-3 rounded bg-green-100 text-green-800 border border-green-200">
            {{ session('status') }}
        </div>
    @endif

    <form action="{{ route('gallery_image.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- เลือกแกลลอรี --}}
<div>
    <label for="gallery_id" class="block mb-1 font-semibold">
        หมวดรูปภาพ:
    </label>

    <select
        name="gallery_id"
        id="gallery_id"
        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-200"
    >
        <option value="">-- เลือกประเภทแกลเลอรี --</option>

        @foreach ($galleries as $gallery)
            <option value="{{ $gallery->id }}"
                {{ old('gallery_id') == $gallery->id ? 'selected' : '' }}>
                {{ $gallery->name }}
            </option>
        @endforeach
    </select>

    @error('gallery_id')
        <div class="text-red-600 text-sm mt-1">
            {{ $message }}
        </div>
    @enderror
</div>
        <div class="mb-4">
            <label class="block mb-1 font-semibold">
                ที่อยู่ของรูปภาพ:
            </label>

            <input
                class="border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring focus:ring-blue-200"
                name="image_path"
                type="text"
                value="{{ old('image_path') }}"
                placeholder="ที่อยู่ของรูปภาพ"
            >

            @error('image_path')
                <div class="mt-2 p-2 rounded bg-red-100 text-red-700 border border-red-200">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="mb-4">
            <label class="block mb-1 font-semibold">
                คำอธิบายรูปภาพ:
            </label>

            <input
                class="border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring focus:ring-blue-200"
                name="description"
                type="text"
                value="{{ old('description') }}"
                placeholder="คำอธิบายรูปภาพ"
            >

            @error('description ')
                <div class="mt-2 p-2 rounded bg-red-100 text-red-700 border border-red-200">
                    {{ $message }}
                </div>
            @enderror
        </div>


        <button type="submit"
                class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700 transition">
            Submit
        </button>
    </form>
</div>
@endsection