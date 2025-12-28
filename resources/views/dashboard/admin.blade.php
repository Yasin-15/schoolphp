<x-app-layout>
    <x-slot name="header">
        {{ auth()->user()->isSuperAdmin() ? 'Super Admin Dashboard' : 'Admin Dashboard' }} - {{ auth()->user()->school?->name ?? 'System' }} 
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <!-- Stats Card 1 -->
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-indigo-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Students</dt>
                            <dd class="text-3xl font-semibold text-gray-900">{{ \App\Models\Student::count() }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-3">
                <div class="text-sm">
                    <a href="{{ route('admin.students.index') }}" class="font-medium text-indigo-700 hover:text-indigo-900">View all students</a>
                </div>
            </div>
        </div>

        <!-- Stats Card 2 -->
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Teachers</dt>
                            <dd class="text-3xl font-semibold text-gray-900">{{ \App\Models\Teacher::count() }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-3">
                <div class="text-sm">
                    <a href="{{ route('admin.teachers.index') }}" class="font-medium text-green-700 hover:text-green-900">Manage teachers</a>
                </div>
            </div>
        </div>

        <!-- Stats Card 3 -->
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-yellow-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Classes</dt>
                            <dd class="text-3xl font-semibold text-gray-900">{{ \App\Models\ClassModel::count() }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-3">
                <div class="text-sm">
                    <a href="{{ route('admin.classes.index') }}" class="font-medium text-yellow-700 hover:text-yellow-900">View classes</a>
                </div>
            </div>
        </div>

        <!-- Stats Card 4 -->
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-red-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Pending Fees</dt>
                            <dd class="text-3xl font-semibold text-gray-900">{{ \App\Models\FeePayment::where('status', 'pending')->count() }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-3">
                <div class="text-sm">
                    <a href="#" class="font-medium text-red-700 hover:text-red-900">Check payments</a>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Students -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center">
                <h3 class="text-lg font-medium text-gray-900">Recent Admissions</h3>
                <a href="{{ route('admin.students.index') }}" class="text-sm text-indigo-600 hover:text-indigo-900">View All</a>
            </div>
            <ul class="divide-y divide-gray-100">
                @foreach(\App\Models\Student::with('currentClass')->latest()->take(5)->get() as $student)
                <li class="px-5 py-4 hover:bg-gray-50 transition ease-in-out duration-150 cursor-pointer" onclick="window.location='{{ route('admin.students.show', $student) }}'">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold">
                                {{ strtoupper(substr($student->first_name, 0, 1) . substr($student->last_name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $student->first_name }} {{ $student->last_name }}</p>
                                <p class="text-xs text-gray-500">{{ $student->admission_number }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-900">{{ $student->currentClass->first()?->full_name ?? 'Not Assigned' }}</p>
                            <p class="text-xs text-gray-500">Admitted: {{ $student->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                </li>
                @endforeach
            </ul>
        </div>

        <!-- Recent Activities / Notifications -->
        <div class="bg-white shadow rounded-lg">
             <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center">
                <h3 class="text-lg font-medium text-gray-900">Recent Notifications</h3>
                <a href="#" class="text-sm text-indigo-600 hover:text-indigo-900">View All</a>
            </div>
            <ul class="divide-y divide-gray-100">
                @forelse(\App\Models\Notification::latest()->take(5)->get() as $notification)
                <li class="px-5 py-4">
                     <div class="flex items-start gap-3">
                        <div class="flex-shrink-0 mt-1">
                             @if($notification->type == 'exam')
                                <span class="h-2 w-2 rounded-full bg-red-500 block"></span>
                             @elseif($notification->type == 'fee')
                                <span class="h-2 w-2 rounded-full bg-green-500 block"></span>
                             @else
                                <span class="h-2 w-2 rounded-full bg-blue-500 block"></span>
                             @endif
                        </div>
                         <div>
                            <p class="text-sm font-medium text-gray-900">{{ $notification->title }}</p>
                            <p class="text-sm text-gray-600 mt-1">{{ Str::limit($notification->message, 80) }}</p>
                            <p class="text-xs text-gray-400 mt-2">{{ $notification->created_at->diffForHumans() }}</p>
                        </div>
                     </div>
                </li>
                @empty
                <li class="px-5 py-8 text-center text-gray-500">
                    No recent notifications
                </li>
                @endforelse
            </ul>
        </div>
    </div>
</x-app-layout>
