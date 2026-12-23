@extends ('layout.layout')

@section('title', 'Create Department')

@section('content')
    <div class="flex flex-col items-center justify-center w-full p-2">
        <h1 class="text-2xl font-bold mb-4">Create Department</h1>
        <form action="{{ route('department.store') }}" method="POST" class="w-full max-w-md">
            @csrf
            <div class="mb-4">
                <label for="name" class="block text-gray-700 font-bold mb-2">Name</label>
                <input type="text" name="name" id="name"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring focus:border-blue-300">
            </div>
            <button type="submit"
                class="px-4 py-2 text-white bg-blue-500 rounded hover:bg-blue-600 focus:outline-none focus:ring focus:border-blue-300">
                Create Department
            </button>
        </form>
    </div>

@endsection
