<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add Teacher Payroll Entry') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.payroll.store') }}">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Teacher -->
                            <div>
                                <x-input-label for="teacher_id" :value="__('Teacher')" />
                                <select id="teacher_id" name="teacher_id" required class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="">Select Teacher</option>
                                    @foreach($teachers as $teacher)
                                        <option value="{{ $teacher->id }}" {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}>{{ $teacher->full_name }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('teacher_id')" class="mt-2" />
                            </div>

                            <div class="flex gap-4">
                                <!-- Month -->
                                <div class="flex-1">
                                    <x-input-label for="month" :value="__('Salary Month')" />
                                    <select id="month" name="month" required class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                        @foreach(['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'] as $m)
                                            <option value="{{ $m }}" {{ old('month', date('F')) == $m ? 'selected' : '' }}>{{ $m }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <!-- Year -->
                                <div class="w-24">
                                    <x-input-label for="year" :value="__('Year')" />
                                    <x-text-input id="year" class="block mt-1 w-full" type="text" name="year" :value="old('year', date('Y'))" required />
                                </div>
                            </div>

                            <!-- Basic Salary -->
                            <div>
                                <x-input-label for="basic_salary" :value="__('Basic Salary')" />
                                <x-text-input id="basic_salary" class="block mt-1 w-full" type="number" step="0.01" name="basic_salary" :value="old('basic_salary')" required />
                                <x-input-error :messages="$errors->get('basic_salary')" class="mt-2" />
                            </div>

                            <!-- Allowances -->
                            <div>
                                <x-input-label for="allowances" :value="__('Allowances')" />
                                <x-text-input id="allowances" class="block mt-1 w-full" type="number" step="0.01" name="allowances" :value="old('allowances', 0)" />
                            </div>

                            <!-- Deductions -->
                            <div>
                                <x-input-label for="deductions" :value="__('Deductions')" />
                                <x-text-input id="deductions" class="block mt-1 w-full" type="number" step="0.01" name="deductions" :value="old('deductions', 0)" />
                            </div>

                            <!-- Bonus -->
                            <div>
                                <x-input-label for="bonus" :value="__('Bonus')" />
                                <x-text-input id="bonus" class="block mt-1 w-full" type="number" step="0.01" name="bonus" :value="old('bonus', 0)" />
                            </div>

                            <!-- Payment Method -->
                            <div>
                                <x-input-label for="payment_method" :value="__('Preferred Method')" />
                                <select id="payment_method" name="payment_method" required class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="bank_transfer">Bank Transfer</option>
                                    <option value="cash">Cash</option>
                                    <option value="cheque">Cheque</option>
                                </select>
                                <x-input-error :messages="$errors->get('payment_method')" class="mt-2" />
                            </div>

                            <!-- Remarks -->
                            <div>
                                <x-input-label for="remarks" :value="__('Remarks')" />
                                <x-text-input id="remarks" class="block mt-1 w-full" type="text" name="remarks" :value="old('remarks')" />
                            </div>
                        </div>

                        <div class="mt-6 flex items-center justify-end">
                            <a href="{{ route('admin.payroll.index') }}" class="text-sm text-gray-600 hover:text-gray-900 underline mr-4">
                                {{ __('Cancel') }}
                            </a>
                            <x-primary-button>
                                {{ __('Create Record') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
