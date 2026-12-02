@if(session('success'))
    <div class="mb-4 p-3 rounded-md bg-green-50 border border-green-200 text-sm text-green-800">
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="mb-4 p-3 rounded-md bg-red-50 border border-red-200 text-sm text-red-800">
        {{ session('error') }}
    </div>
@endif
@if($errors->any())
    <div class="mb-4 p-3 rounded-md bg-red-50 border border-red-200 text-sm text-red-800">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif
