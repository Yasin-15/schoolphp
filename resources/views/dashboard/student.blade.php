<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Student Dashboard') }} - Welcome, {{ auth()->user()->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(isset($error))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6" role="alert">
                    <span class="block sm:inline">{{ $error }}</span>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <!-- My Class Card -->
                    <div class="md:col-span-2 bg-indigo-600 rounded-lg shadow-lg p-6 text-white">
                        <h3 class="text-xl font-bold mb-2">My Class</h3>
                        <p class="text-indigo-100 text-3xl font-bold">{{ $student->currentClass->first()?->full_name ?? 'Not Assigned' }}</p>
                        <div class="mt-4 flex items-center gap-2">
                            <svg class="h-5 w-5 text-indigo-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <span class="text-indigo-100 italic">Teacher: {{ $student->currentClass->first()?->classTeacher?->full_name ?? 'N/A' }}</span>
                        </div>
                    </div>

                    <!-- Attendance -->
                    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
                        <h3 class="text-gray-500 text-sm font-medium uppercase tracking-wider">Attendance Rate</h3>
                        <p class="text-3xl font-bold text-gray-900 mt-1">95%</p>
                        <p class="text-xs text-green-600 mt-2 font-medium">Keep it up!</p>
                    </div>

                    <!-- Pending Fees -->
                    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500">
                        <h3 class="text-gray-500 text-sm font-medium uppercase tracking-wider">Balance Due</h3>
                        <p class="text-3xl font-bold text-gray-900 mt-1">${{ number_format($student->feePayments->where('status', 'pending')->sum('amount'), 2) }}</p>
                        <p class="text-xs text-red-600 mt-2 font-medium">Please pay soon</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Academic Summary -->
                    <div class="bg-white shadow rounded-lg overflow-hidden">
                        <div class="px-5 py-4 border-b border-gray-100">
                            <h3 class="text-lg font-medium text-gray-900">Academic Overview</h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                @forelse($student->currentClass->first()?->subjects ?? [] as $subject)
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm font-medium text-gray-700">{{ $subject->name }}</span>
                                        <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded text-xs">Core</span>
                                    </div>
                                @empty
                                    <p class="text-sm text-gray-500 italic text-center py-4">No subjects found for your class.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- Recent Notifications -->
                    <div class="bg-white shadow rounded-lg overflow-hidden">
                        <div class="px-5 py-4 border-b border-gray-100">
                            <h3 class="text-lg font-medium text-gray-900">School Notices</h3>
                        </div>
                        <ul class="divide-y divide-gray-100">
                            @forelse($notifications as $notification)
                                <li class="px-5 py-4 hover:bg-gray-50">
                                    <p class="text-sm font-semibold text-gray-900">{{ $notification->title }}</p>
                                    <p class="text-xs text-gray-500 mt-1">{{ Str::limit($notification->message, 100) }}</p>
                                    <p class="text-[10px] text-gray-400 mt-2">{{ $notification->created_at->diffForHumans() }}</p>
                                </li>
                            @empty
                                <li class="px-5 py-8 text-center text-gray-500 italic">No recent notices</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
