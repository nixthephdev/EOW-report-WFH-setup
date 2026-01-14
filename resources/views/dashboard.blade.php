<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Weekly Tracker') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('message'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                    <strong class="font-bold">Success!</strong>
                    <span class="block sm:inline">{{ session('message') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                    <strong class="font-bold">Error!</strong>
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <div class="mb-6">
                    <h3 class="text-lg font-bold mb-2">What did you do just now?</h3>
                    <form action="{{ route('log.store', $report->id) }}" method="POST" class="flex gap-4">
                        @csrf
                        <input type="text" name="content" required
                               class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" 
                               placeholder="Ex: Fixed the navigation bar bug...">
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">
                            Add Log
                        </button>
                    </form>
                </div>

                <hr class="my-6 border-gray-200">

                <div class="mb-8">
                    <h3 class="text-lg font-bold mb-4">This Week's Logs:</h3>
                    @if($report->logs->count() > 0)
                        <ul class="list-disc pl-5 space-y-2">
                            @foreach($report->logs as $log)
                                <li class="text-gray-700">
                                    <span class="font-medium text-black">{{ $log->content }}</span>
                                    <span class="text-sm text-gray-500 ml-2">- {{ $log->created_at->format('D g:i A') }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-gray-400 italic">No logs yet. Add one above!</p>
                    @endif
                </div>

                <hr class="my-6 border-gray-200">

                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-gray-800">Weekly Report Summary</h3>
                    
                    <form action="{{ route('report.generate', $report->id) }}" method="POST">
                        @csrf
                        <button class="bg-green-600 text-white px-4 py-2 rounded shadow hover:bg-green-700 transition">
                            {{ $report->summary ? 'Regenerate with AI' : 'Generate with AI' }}
                        </button>
                    </form>
                </div>

                @if($report->summary)
                    <div class="bg-gray-50 p-6 rounded border border-gray-200 prose max-w-none">
                        {!! $report->summary !!}
                    </div>
                    
                    <div class="mt-4 text-right">
                        <a href="{{ route('report.pdf', $report->id) }}" class="inline-block bg-red-600 text-white px-4 py-2 rounded shadow hover:bg-red-700">
                            Download PDF
                        </a>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>