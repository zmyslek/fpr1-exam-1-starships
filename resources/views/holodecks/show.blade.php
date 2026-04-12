<x-main>
    <div class="container mx-auto px-4">
        <h1 class="text-3xl font-bold mb-6">Holodeck Details</h1>

        <div class="bg-white p-6 rounded shadow @if($holodeck->sw_version > 0) bg-green-100 @endif">
            <p><strong>Type:</strong> {{ $holodeck->type }}</p>
            <p><strong>Serial number:</strong> {{ $holodeck->serial_no ?? 'NULL' }}</p>
            <p><strong>Sw version:</strong> {{ $holodeck->sw_version }}</p>
        </div>

        <div class="mt-4">
            <a href="{{ route('holodecks.edit', $holodeck) }}" class="bg-yellow-500 text-white px-4 py-2 rounded">Edit</a>
            <form action="{{ route('holodecks.destroy', $holodeck) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded ml-2" onclick="return confirm('Are you sure?')">Delete</button>
            </form>
            <a href="{{ route('holodecks.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded ml-2">Back to List</a>
        </div>
    </div>
</x-main>
