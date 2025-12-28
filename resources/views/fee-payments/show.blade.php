<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Payment Receipt') }} - {{ $feePayment->receipt_number }}
            </h2>
            <div class="flex gap-2">
                <button onclick="window.print()" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    {{ __('Print Receipt') }}
                </button>
                <a href="{{ route('admin.fee-payments.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    {{ __('Back to List') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8 border" id="receipt">
                <!-- Receipt Header -->
                <div class="flex justify-between items-start mb-8 border-b pb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 uppercase">Fee Receipt</h1>
                        <p class="text-sm text-gray-500 mt-1">Receipt Number: <span class="font-mono font-bold">{{ $feePayment->receipt_number }}</span></p>
                        <p class="text-sm text-gray-500">Date: {{ $feePayment->payment_date->format('M d, Y') }}</p>
                    </div>
                    <div class="text-right">
                        <h2 class="text-xl font-bold text-indigo-600">{{ auth()->user()->school->name ?? 'School Management System' }}</h2>
                        <p class="text-xs text-gray-500">Official Payment Confirmation</p>
                    </div>
                </div>

                <!-- Student Info -->
                <div class="grid grid-cols-2 gap-8 mb-8">
                    <div>
                        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Student Details</h3>
                        <p class="text-lg font-bold text-gray-900">{{ $feePayment->student->full_name }}</p>
                        <p class="text-sm text-gray-600">Admission #: {{ $feePayment->student->admission_number }}</p>
                        <p class="text-sm text-gray-600">Class: {{ $feePayment->feeStructure->class->full_name }}</p>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Payment Info</h3>
                        <p class="text-sm text-gray-600">Method: <span class="capitalize">{{ str_replace('_', ' ', $feePayment->payment_method) }}</span></p>
                        <p class="text-sm text-gray-600">Collected By: {{ $feePayment->collectedBy->name ?? 'System' }}</p>
                        <p class="text-sm text-gray-600">Status: <span class="text-green-600 font-bold uppercase">{{ $feePayment->status }}</span></p>
                    </div>
                </div>

                <!-- Payment Table -->
                <table class="w-full mb-8 border-collapse">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="border px-4 py-2 text-left text-xs font-bold uppercase">Description</th>
                            <th class="border px-4 py-2 text-right text-xs font-bold uppercase">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="border px-4 py-4 text-sm">
                                <span class="font-bold">{{ $feePayment->feeStructure->fee_type }} Fee</span><br>
                                <span class="text-xs text-gray-500">{{ $feePayment->feeStructure->description ?? 'Periodical fee payment' }}</span>
                            </td>
                            <td class="border px-4 py-4 text-right text-base font-bold text-gray-900">
                                ${{ number_format($feePayment->amount, 2) }}
                            </td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr class="bg-gray-50">
                            <td class="border px-4 py-3 text-right font-bold text-sm">Total Paid</td>
                            <td class="border px-4 py-3 text-right font-black text-lg text-indigo-600">${{ number_format($feePayment->amount, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>

                <!-- Footer -->
                <div class="mt-12 pt-8 border-t flex justify-between items-end">
                    <div class="text-xs text-gray-400 italic">
                        This is a computer generated receipt and does not require a physical signature.
                    </div>
                    <div class="text-center">
                        <div class="w-48 border-b border-gray-300 mb-1"></div>
                        <p class="text-xs font-bold text-gray-500 uppercase">Authorized Signatory</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        @media print {
            body * {
                visibility: hidden;
            }
            #receipt, #receipt * {
                visibility: visible;
            }
            #receipt {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                border: none !important;
                box-shadow: none !important;
            }
        }
    </style>
</x-app-layout>
