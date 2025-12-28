<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Student Profile') }}: {{ $student->full_name }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('admin.students.edit', $student) }}" class="inline-flex items-center px-4 py-2 bg-yellow-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-700 active:bg-yellow-900 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    {{ __('Edit') }}
                </a>
                <a href="{{ route('admin.students.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    {{ __('Back to List') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Left Column: Profile Card -->
                <div class="md:col-span-1">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-center">
                            <div class="inline-flex h-32 w-32 rounded-full bg-indigo-100 items-center justify-center text-indigo-700 text-4xl font-bold mb-4">
                                {{ strtoupper(substr($student->first_name, 0, 1) . substr($student->last_name, 0, 1)) }}
                            </div>
                            <h3 class="text-xl font-bold text-gray-900">{{ $student->full_name }}</h3>
                            <p class="text-sm text-gray-500">{{ $student->admission_number }}</p>
                            <div class="mt-4">
                                <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full {{ $student->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ ucfirst($student->status) }}
                                </span>
                            </div>
                        </div>
                        <div class="border-t border-gray-100 px-6 py-4">
                            <div class="space-y-3">
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-500 font-medium">Class:</span>
                                    <span class="text-gray-900">{{ $student->currentClass->first()?->full_name ?? 'N/A' }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-500 font-medium">Gender:</span>
                                    <span class="text-gray-900 capitalize">{{ $student->gender }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-500 font-medium">Date of Birth:</span>
                                    <span class="text-gray-900">{{ $student->date_of_birth->format('M d, Y') }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-500 font-medium">Admission Date:</span>
                                    <span class="text-gray-900">{{ $student->admission_date->format('M d, Y') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Details & Stats -->
                <div class="md:col-span-2 space-y-6">
                    <!-- Contact Info -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Information</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">Email Address</p>
                                    <p class="text-sm text-gray-900">{{ $student->email }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">Login Password</p>
                                    <p class="text-sm font-mono text-indigo-600 bg-indigo-50 px-2 py-1 rounded inline-block">{{ $student->temp_password ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">Parent/Guardian Name</p>
                                    <p class="text-sm text-gray-900">{{ $student->parent_name }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">Parent/Guardian Phone</p>
                                    <p class="text-sm text-gray-900">{{ $student->parent_phone }}</p>
                                </div>
                                @if($student->parent_email)
                                <div>
                                    <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">Parent Login Password</p>
                                    <p class="text-sm font-mono text-indigo-600 bg-indigo-50 px-2 py-1 rounded inline-block">{{ $student->parent_temp_password ?? 'N/A' }}</p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Attendance Summary (Placeholder) -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Academic Performance</h3>
                            <div class="py-4 text-center text-gray-500 text-sm italic">
                                Academic records and attendance details will appear here.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
