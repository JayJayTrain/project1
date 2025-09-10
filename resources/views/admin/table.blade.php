<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Table: {{ $table }}
        </h2>
    </x-slot>

    <div class="p-6 overflow-x-auto">
        <table class="min-w-full border border-gray-300">
            <thead class="bg-gray-100">
                <tr>
                    @foreach ($records->first() ? $records->first()->toArray() : [] as $col => $val)
                        <th class="border px-4 py-2">{{ $col }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse ($records as $row)
                    <tr>
                        @foreach ($row->toArray() as $val)
                            <td class="border px-4 py-2">{{ $val }}</td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td colspan="100%" class="border px-4 py-2 text-center">No records found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
