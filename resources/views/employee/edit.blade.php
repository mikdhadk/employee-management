@extends ('layout.layout')

@section('title', 'Dashboard')

@section('content')
    <div class="flex flex-col items-center justify-center w-full p-2">
        <h1 class="text-2xl font-bold mb-4">Edit Employee</h1>
        <form action="{{ route('employee.update', $employee->id) }}" method="POST" class="w-full max-w-md">
            @csrf
            <div class="mb-4">
                <label for="name" class="block text-gray-700 font-bold mb-2">Name</label>
                <input type="text" name="name" id="name"
                    class="shadow  border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring focus:border-blue-300"
                    value="{{ $employee->name }}">
            </div>
            <div class="mb-4">
                <label for="email" class="block text-gray-700 font-bold mb-2">Email</label>
                <input type="email" name="email" id="email"
                    class="shadow  border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring focus:border-blue-300"
                    value="{{ $employee->email }}">
            </div>
            <div class="mb-4">
                <label for="phone" class="block text-gray-700 font-bold mb-2">Phone</label>
                <input type="text" name="phone" id="phone"
                    class="shadow  border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring focus:border-blue-300"
                    value="{{ $employee->phone }}">
            </div>
            <div class="mb-4">
                <label for="date_of_birth" class="block text-gray-700 font-bold mb-2">Date of Birth</label>
                <input type="date" name="date_of_birth" id="date_of_birth"
                    class="shadow  border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring focus:border-blue-300"
                    value="{{ $employee->date_of_birth?->format('Y-m-d') }}">
            </div>
            <div class="mb-4">
                <label for="gender" class="block text-gray-700 font-bold mb-2">Gender</label>
                <select name="gender" id="gender"
                    class="shadow  border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring focus:border-blue-300">

                    <option value="male" {{ $employee->gender == 'male' ? 'selected' : '' }}>Male</option>
                    <option value="female" {{ $employee->gender == 'female' ? 'selected' : '' }}>Female</option>
                    <option value="other" {{ $employee->gender == 'other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>  

            <div class="mb-4">
                <label for="department_id" class="block text-gray-700 font-bold mb-2">Department</label>
                <select name="department_id" id="department_id"
                    class="shadow  border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring focus:border-blue-300">
                    <option value="">Select Department</option>
                    @foreach ($dep as $department)
                        <option value="{{ $department->id }}"
                            {{ $employee->department_id == $department->id ? 'selected' : '' }}>
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label for="address" class="block text-gray-700 font-bold mb-2">Address</label>
                <input type="text" name="address" id="address"
                    class="shadow  border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring focus:border-blue-300"
                    value="{{ $employee->address }}">
            </div>

            <button type="submit"
                class="px-4 py-2 text-white bg-blue-500 rounded hover:bg-blue-600 focus:outline-none focus:ring focus:border-blue-300">
                Update Employee
            </button>
        </form>
    </div>

@endsection
