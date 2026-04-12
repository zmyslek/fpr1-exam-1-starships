<x-main>
    <div class="container mx-auto px-4">
        <h1 class="text-3xl font-bold mb-6">Edit Holodeck</h1>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('holodecks.update', $holodeck) }}" method="POST" class="max-w-md">
            @csrf
            @method('PUT')

            <!-- Same form fields as create, but with current values -->
            <div class="mb-4">
                <label for="name" class="block text-gray-700">Type *</label>
                <input type="text" name="type" id="type" value="{{ old('type', $holodeck->type) }}"
                       class="w-full px-3 py-2 border rounded @error('type') border-red-500 @enderror" required>
            </div>

            <div class="mb-4">
                <label for="serial_no" class="block text-gray-700">Serial number</label>
                <input type="text" name="serial_no" id="serial_no" value="{{ old('serial_no', $holodeck->serial_no) }}"
                       class="w-full px-3 py-2 border rounded @error('serial_no') border-red-500 @enderror" required>
                @error('serial_no') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label for="sw_version" class="block text-gray-700">Sofware version *</label>
                <input type="number" step="1" name="sw_version" id="sw_version"
                       value="{{ old('sw_version', $holodeck->sw_version) }}"
                       class="w-full px-3 py-2 border rounded @error('sw_version') border-red-500 @enderror" required>
            </div>
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Update Holodeck</button>
            <a href="{{ route('holodecks.show', $holodeck) }}" class="bg-gray-500 text-white px-4 py-2 rounded ml-2">Cancel</a>
        </form>
    </div>
</x-main>
