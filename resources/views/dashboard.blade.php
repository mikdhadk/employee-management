@extends ('layout.layout')

@section('title', 'Dashboard')

@section('content')
    <div class="flex flex-col   min-h-screen bg-zinc-200">
        <div class="flex items-center justify-between w-full p-8 ">
            <form action="{{ route('dashboard') }}" method="GET"
                class="flex border rounded-2xl w-[70%] p-2 bg-amber-50 border-gray-300 ">
                <input class="w-full px-3 py-2  rounded focus:outline-none" type="text" placeholder="Search employees..."
                    name="search" value="{{ request('search') }}">

                <button type="submit"
                    class="px-4 py-2 text-white bg-blue-500 rounded hover:bg-blue-600 focus:outline-none focus:ring focus:border-blue-300">
                    Search
                </button>

            </form>
            <a href="{{ route('employee.create') }}">
                <button
                    class="px-4 py-2 text-white bg-blue-500 rounded hover:bg-blue-600 focus:outline-none focus:ring focus:border-blue-300">
                    Create Employee
                </button>
            </a>
            <a href="{{ route('department') }}">
                <button
                    class="px-4 py-2 text-white bg-blue-500 rounded hover:bg-blue-600 focus:outline-none focus:ring focus:border-blue-300">
                    Create Department
                </button>
            </a>
        </div>

        <div class="flex flex-col items-center justify-center w-full p-2">
            <table class="w-full border-collapse border border-gray-300">
                <thead class="bg-gray-800 text-xs uppercase text-gray-400">
                    <th class="px-2 py-3">Employee ID</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Phone</th>
                    <th class="px-4 py-3">Age</th>
                    <th class="px-4 py-3">DOB</th>
                    <th class="px-4 py-3">Department</th>
                    <th class="px-4 py-3">Actions</th>
                </thead>
                @foreach ($employees as $employee)
                    <tr class=" even:bg-gray-100">
                        <td class="px-4 py-2">{{ $employee->id }}</td>
                        <td class="px-4 py-2">{{ $employee->name }}</td>
                        <td class="px-4 py-2">{{ $employee->phone ? $employee->phone : 'N/A' }}</td>
                        <td class="px-4 py-2">{{ $employee->age }}</td>
                        <td class="px-4 py-2">{{ $employee->date_of_birth }}</td>
                        <td class="px-4 py-2">{{ $employee->department->name }}</td>
                        <td class="px-4 py-2">
                            <a href="{{ route('employee.edit', $employee->id) }}"
                                class="px-4 py-2 text-white bg-blue-500 rounded hover:bg-blue-600 focus:outline-none focus:ring focus:border-blue-300">Edit</a>
                            <form action="{{ route('employee.destroy', $employee->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="px-4 py-2 text-white bg-red-500 rounded hover:bg-red-600 focus:outline-none focus:ring focus:border-red-300">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </table>

        </div>
        <div class="mt-4 px-3">
            {{ $employees->links() }}
        </div>
    </div>
@endsection
