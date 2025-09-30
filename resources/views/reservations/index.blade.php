<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Reservations
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                @if(session('success'))
                    <div class="mb-4 p-2 bg-green-200 text-green-800 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                @if(auth()->user()->role->name === 'Cliente')
                    <a href="{{ route('reservations.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">New Reservation</a>
                @endif

                <table class="w-full mt-4 border-collapse border border-gray-300">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border p-2">ID</th>
                            <th class="border p-2">User</th>
                            <th class="border p-2">Event</th>
                            <th class="border p-2">Date</th>
                            <th class="border p-2">Status</th>
                            <th class="border p-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($reservations as $reservation)
                            <tr>
                                <td class="border p-2">{{ $reservation->id }}</td>
                                <td class="border p-2">{{ $reservation->user->name }}</td>
                                <td class="border p-2">{{ $reservation->event->title }}</td>
                                <td class="border p-2">{{ $reservation->reservation_date }}</td>
                                <td class="border p-2">{{ $reservation->status }}</td>
                                <td class="border p-2 flex gap-2">
                                    @if(auth()->user()->role->name !== 'Cliente')
                                        <a href="{{ route('reservations.edit', $reservation) }}" class="bg-yellow-500 text-white px-3 py-1 rounded">Edit</a>
                                        <form action="{{ route('reservations.destroy', $reservation) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded">Delete</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $reservations->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
