<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>



<span><a href="{{ route('create') }}">Add Doctor</a></span>

    <div>
        <table>
        <th>ID</th>
        <th>Name</th>
        <th>Specialization</th>

        <tbody>
      @foreach($doctors as $doctor)
        <tr>
        <td>{{ $doctor->id }}</td>
        <td>{{ $doctor->name }}</td>
        <td>{{ $doctor->specialization }}</td>
        <td><a href="{{ route('dashboard.edit', $doctor->id) }}">Edit</a></td>

        
        <td><form action="{{ route('dashboard.destroy', $doctor->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button>Delete</button></form>
        </td>

        <td><a href="{{ route('schedules.create') }}">Create Schedule</a></td>
        </tr>

        @endforeach
        </tbody>
        </table>
    
    </div>
</x-app-layout>
