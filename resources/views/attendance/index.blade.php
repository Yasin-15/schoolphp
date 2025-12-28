<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daily Attendance') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <form action="{{ route('admin.attendance.index') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-end">
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-700">Select Class</label>
                            <select name="class_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Select a class</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}" {{ $selectedClassId == $class->id ? 'selected' : '' }}>
                                        {{ $class->full_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="w-full md:w-64">
                            <label class="block text-sm font-medium text-gray-700">Date</label>
                            <input type="date" name="date" value="{{ $date }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                            Load Students
                        </button>
                    </form>
                </div>
            </div>

            @if($selectedClassId)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <form action="{{ route('admin.attendance.mark') }}" method="POST">
                            @csrf
                            <input type="hidden" name="class_id" value="{{ $selectedClassId }}">
                            <input type="hidden" name="date" value="{{ $date }}">

                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student Name</th>
                                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Remarks</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @forelse($attendanceData as $data)
                                            <tr>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <div class="text-sm font-medium text-gray-900">{{ $data['student']->full_name }}</div>
                                                    <div class="text-xs text-gray-500">{{ $data['student']->admission_number }}</div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                                    <div class="flex justify-center gap-4">
                                                        <label class="inline-flex items-center">
                                                            <input type="radio" name="attendance[{{ $data['student']->id }}][status]" value="present" 
                                                                {{ ($data['record']?->status ?? 'present') == 'present' ? 'checked' : '' }}
                                                                class="text-green-600 focus:ring-green-500">
                                                            <span class="ml-2 text-sm text-gray-700">P</span>
                                                        </label>
                                                        <label class="inline-flex items-center">
                                                            <input type="radio" name="attendance[{{ $data['student']->id }}][status]" value="absent" 
                                                                {{ ($data['record']?->status) == 'absent' ? 'checked' : '' }}
                                                                class="text-red-600 focus:ring-red-500">
                                                            <span class="ml-2 text-sm text-gray-700">A</span>
                                                        </label>
                                                        <label class="inline-flex items-center">
                                                            <input type="radio" name="attendance[{{ $data['student']->id }}][status]" value="late" 
                                                                {{ ($data['record']?->status) == 'late' ? 'checked' : '' }}
                                                                class="text-yellow-600 focus:ring-yellow-500">
                                                            <span class="ml-2 text-sm text-gray-700">L</span>
                                                        </label>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <input type="text" name="attendance[{{ $data['student']->id }}][remarks]" 
                                                        value="{{ $data['record']?->remarks }}"
                                                        placeholder="Optional remarks" 
                                                        class="w-full text-sm rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500">No students found in this class.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            @if(count($attendanceData) > 0)
                                <div class="mt-6 flex justify-end">
                                    <button type="submit" class="px-6 py-2 bg-indigo-600 text-white font-semibold rounded-md hover:bg-indigo-700">
                                        Save Attendance
                                    </button>
                                </div>
                            @endif
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
