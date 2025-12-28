<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Teacher Dashboard') }} - Welcome, {{ auth()->user()->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(isset($error))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6" role="alert">
                    <span class="block sm:inline">{{ $error }}</span>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <!-- Stats -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="text-sm font-medium text-gray-500 truncate">My Classes</div>
                        <div class="mt-1 text-3xl font-semibold text-gray-900">{{ $teacher->classes_as_teacher_count }}</div>
                    </div>
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="text-sm font-medium text-gray-500 truncate">Total Students</div>
                        <div class="mt-1 text-3xl font-semibold text-gray-900">{{ $classes->sum('students_count') }}</div>
                    </div>
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="text-sm font-medium text-gray-500 truncate">Today's Schedule</div>
                        <div class="mt-1 text-3xl font-semibold text-gray-900">{{ $teacher->timetables_count }}</div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- My Classes -->
                    <div class="bg-white shadow rounded-lg">
                        <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center">
                            <h3 class="text-lg font-medium text-gray-900">My Classes</h3>
                        </div>
                        <div class="p-6">
                            @forelse($classes as $class)
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg mb-4">
                                    <div>
                                        <h4 class="font-bold text-gray-900">{{ $class->full_name }}</h4>
                                        <p class="text-sm text-gray-500">Room: {{ $class->room_number ?? 'N/A' }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-indigo-600">{{ $class->students_count }} Students</p>
                                        <a href="{{ route('admin.classes.show', $class) }}" class="text-xs text-gray-400 hover:underline">View Details</a>
                                    </div>
                                </div>
                            @empty
                                <p class="text-center text-gray-500">No classes assigned to you.</p>
                            @endforelse
                        </div>
                    </div>

                    <!-- Recent Notifications -->
                    <div class="bg-white shadow rounded-lg">
                        <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center">
                            <h3 class="text-lg font-medium text-gray-900">Recent Notifications</h3>
                        </div>
                        <ul class="divide-y divide-gray-100">
                            @forelse($notifications as $notification)
                                <li class="px-5 py-4">
                                    <p class="text-sm font-medium text-gray-900">{{ $notification->title }}</p>
                                    <p class="text-xs text-gray-500 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                                </li>
                            @empty
                                <li class="px-5 py-8 text-center text-gray-500">No recent notifications</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
