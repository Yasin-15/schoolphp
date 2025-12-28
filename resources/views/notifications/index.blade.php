<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Notice Board') }}
            </h2>
            <a href="{{ route('admin.notifications.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                </svg>
                {{ __('New Announcement') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-6">
                @forelse($notifications as $notice)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 
                        {{ $notice->type == 'alert' ? 'border-red-500' : ($notice->type == 'holiday' ? 'border-green-500' : 'border-indigo-500') }}">
                        <div class="p-6">
                            <div class="flex justify-between items-start">
                                <div>
                                    <span class="px-2 py-0.5 text-[10px] font-bold uppercase rounded-full 
                                        {{ $notice->type == 'alert' ? 'bg-red-100 text-red-700' : ($notice->type == 'holiday' ? 'bg-green-100 text-green-700' : 'bg-indigo-100 text-indigo-700') }}">
                                        {{ $notice->type }}
                                    </span>
                                    <h3 class="text-xl font-bold text-gray-900 mt-2">{{ $notice->title }}</h3>
                                    <p class="text-sm text-gray-500">Target: <span class="capitalize">{{ $notice->target_audience }}</span> | Published: {{ $notice->created_at->format('M d, Y H:i') }}</p>
                                </div>
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.notifications.edit', $notice) }}" class="text-gray-400 hover:text-indigo-600">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                        </svg>
                                    </a>
                                    <form action="{{ route('admin.notifications.destroy', $notice) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-gray-400 hover:text-red-600" onclick="return confirm('Delete this announcement?')">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <div class="mt-4 text-gray-700 whitespace-pre-wrap">
                                {{ $notice->message }}
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white p-12 text-center rounded-lg shadow">
                        <p class="text-gray-500 italic">No announcements posted yet.</p>
                    </div>
                @endforelse

                <div class="mt-4">
                    {{ $notifications->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
