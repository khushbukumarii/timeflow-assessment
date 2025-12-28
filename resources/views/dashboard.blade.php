<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
                
                <h3 class="text-2xl font-bold mb-4">Current Status</h3>
                <div class="mb-6">
                    <x-status-badge :status="$status" />
                </div>

                <div class="mb-8">
                    @if($status === 'offline')
                        <form action="{{ route('attendance.check-in') }}" method="POST">
                            @csrf
                            <button class="bg-blue-600 text-white px-8 py-3 rounded-lg text-lg font-bold hover:bg-blue-700 shadow-lg transition">
                                ⏱ CHECK IN
                            </button>
                        </form>
                    @else
                        <form action="{{ route('attendance.check-out') }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button class="bg-red-600 text-white px-8 py-3 rounded-lg text-lg font-bold hover:bg-red-700 shadow-lg transition">
                                🛑 CHECK OUT
                            </button>
                        </form>
                    @endif
                </div>

                <div class="border-t pt-6 text-left">
                    <h3 class="font-bold text-lg mb-4 text-gray-700">Recent History</h3>
                    <table class="w-full">
                        <thead class="bg-gray-100 border-b">
                            <tr>
                                <th class="p-3">Date</th>
                                <th class="p-3">Start</th>
                                <th class="p-3">End</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($history as $record)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="p-3">{{ $record->check_in->format('M d, Y') }}</td>
                                    <td class="p-3">{{ $record->check_in->format('h:i A') }}</td>
                                    <td class="p-3">
                                        {{ $record->check_out ? $record->check_out->format('h:i A') : '...' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="p-3 text-center text-gray-500">No history yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>