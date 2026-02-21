@extends('layouts.app')

@section('tag','EBD-W06 | Edit Tag')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl md:text-3xl font-bold text-red-600">Edit Tag</h1>

        <a class="px-4 py-2 rounded bg-green-600 text-white hover:bg-green-700 transition"
           href="{{ route('tag.index') }}">
            Back
        </a>
    </div>
@endsection

@section('content')
<div class="w-2/3 mx-auto my-6 bg-white rounded shadow p-6">

    @if ($message = Session::get('success'))
        <div class="mb-4 p-3 rounded bg-teal-100 text-teal-900 border border-teal-300">
            {{ $message }}
        </div>
    @endif

    <form action="{{ route('tag.update', $tag->id) }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                คำอธิบายแท็ก:  
            </label>

            <input
                type="text"
                name="tag_name"
                value="{{ old('tag_name', $tag->tag_name) }}"
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring focus:ring-blue-200"
                placeholder="Tag Description"
            >

            @error('tag_name')
                <div class="mt-2 p-2 rounded bg-red-100 text-red-700 border border-red-200">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="flex items-center justify-between">
            <button type="submit"
                    class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700 transition">
                Submit
            </button>
        </div>
    </form>
</div>
@endsection