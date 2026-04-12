<x-main>
    <div class="container mx-auto px-4">
        <h1 class="text-3xl font-bold mb-6">Holodecks Overview</h1>

        <a href="{{ route('holodecks.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded mb-4 inline-block">
            Add New Holodeck
        </a>

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white">
                <thead>
                <tr>
                    <th class="py-2 px-4 border-b">Type</th>
                    <th class="py-2 px-4 border-b">Serial number</th>
                    <th class="py-2 px-4 border-b">Software Version</th>
                    <th class="py-2 px-4 border-b">Config</th>
                </tr>
                </thead>
                <tbody>
                @foreach($holodecks as $holodeck)
                    <tr class="@if($holodeck->sw_version > 0) bg-green-100 @endif">
                        <td class="py-2 px-4 border-b">{{ $holodeck->type }}</td>
                        <td class="py-2 px-4 border-b">{{ $holodeck->serial_no ?? 'NULL' }}</td>
                        <td class="py-2 px-4 border-b">{{ $holodeck->sw_version }}</td>
                        <td class="py-2 px-4 border-b">{{ $holodeck->starships_count }}</td>
                        <td class="py-2 px-4 border-b">{{ $holodeck->config }}</td>
                        <td class="py-2 px-4 border-b">
                            <a href="{{ route('holodecks.show', $holodeck) }}" class="text-blue-500">View</a>
                            <a href="{{ route('holodecks.edit', $holodeck) }}" class="text-yellow-500 ml-2">Edit</a>
                            <form action="{{ route('holodecks.destroy', $holodeck) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 ml-2" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $holodecks->links() }}
        </div>
    </div>
</x-main>
