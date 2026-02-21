@extends('layouts.app')

@section('tag','EBD-W06 | Add Communities')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-2xl md:text-3xl font-bold text-red-600">Add Communities</h1>

        <a class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700 transition"
           href="{{ route('communities.index') }}">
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

    <form action="{{ route('communities.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
@if ($errors->any())
  <div class="mb-4 p-3 border border-red-300 bg-red-100 text-red-700 rounded">
    <ul class="list-disc list-inside">
      @foreach ($errors->all() as $e)
        <li>{{ $e }}</li>
      @endforeach
    </ul>
  </div>
@endif
    
        <div class="mb-4">
            <label class="block mb-1 font-semibold">
                ชื่อชุมชน:
            </label>

            <input
                class="border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring focus:ring-blue-200"
                name="name"
                type="text"
                value="{{ old('name') }}"
                placeholder="ชื่อชุมชน"
            >

            @error('name')
                <div class="mt-2 p-2 rounded bg-red-100 text-red-700 border border-red-200">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-semibold">
                lat:
            </label>

            <input
                class="border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring focus:ring-blue-200"
                name="lat"
                type="text"
                value="{{ old('lat') }}"
                placeholder="lat"
            >

            @error('lat')
                <div class="mt-2 p-2 rounded bg-red-100 text-red-700 border border-red-200">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-semibold">
                long:
            </label>

            <input
                class="border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring focus:ring-blue-200"
                name="long"
                type="text"
                value="{{ old('long') }}"
                placeholder="long"
            >

            @error('long')
                <div class="mt-2 p-2 rounded bg-red-100 text-red-700 border border-red-200">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-semibold">
                อำเภอ:
            </label>

            <input
                class="border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring focus:ring-blue-200"
                name="district"
                type="text"
                value="{{ old('district') }}"
                placeholder="อำเภอ"
            >

            @error('district')
                <div class="mt-2 p-2 rounded bg-red-100 text-red-700 border border-red-200">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-semibold">
                จังหวัด:
            </label>

            <input
                class="border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring focus:ring-blue-200"
                name="province"
                type="text"
                value="{{ old('province') }}"
                placeholder="จังหวัด"
            >

            @error('province')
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