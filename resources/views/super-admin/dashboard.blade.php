<x-app-layout>
    <x-slot name="header">
        Super Admin Dashboard - System Overview
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Schools Statutory -->
        <div class="bg-white overflow-hidden shadow rounded-lg border-l-4 border-indigo-500">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-indigo-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Schools</dt>
                            <dd class="text-3xl font-semibold text-gray-900">{{ $stats['total_schools'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-2">
                <div class="text-xs text-gray-500">
                    {{ $stats['active_schools'] }} Active schools
                </div>
            </div>
        </div>

        <!-- Students Count -->
        <div class="bg-white overflow-hidden shadow rounded-lg border-l-4 border-green-500">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Students</dt>
                            <dd class="text-3xl font-semibold text-gray-900">{{ $stats['total_students'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
             <div class="bg-gray-50 px-5 py-2">
                <div class="text-xs text-gray-500">
                    Across all schools
                </div>
            </div>
        </div>

        <!-- Teachers Count -->
        <div class="bg-white overflow-hidden shadow rounded-lg border-l-4 border-yellow-500">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-yellow-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Teachers</dt>
                            <dd class="text-3xl font-semibold text-gray-900">{{ $stats['total_teachers'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
             <div class="bg-gray-50 px-5 py-2">
                <div class="text-xs text-gray-500">
                    Professional staff
                </div>
            </div>
        </div>

        <!-- Subscriptions -->
        <div class="bg-white overflow-hidden shadow rounded-lg border-l-4 border-red-500">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-red-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Active Subs</dt>
                            <dd class="text-3xl font-semibold text-gray-900">{{ $subscription_overview['active'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
             <div class="bg-gray-50 px-5 py-2">
                <div class="text-xs text-red-600 font-medium">
                    {{ $subscription_overview['expired'] }} Expired / {{ $subscription_overview['trial'] }} Trials
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Schools -->
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                <h3 class="text-lg font-medium text-gray-900">Recently Registered Schools</h3>
                <a href="{{ route('super-admin.schools.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-900 transition-colors">View All Schools</a>
            </div>
            <ul class="divide-y divide-gray-100">
                @foreach($recent_schools as $school)
                <li class="px-5 py-4 hover:bg-gray-50 transition-colors">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="h-10 w-10 rounded-lg bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold border border-indigo-200">
                                {{ substr($school->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-900">{{ $school->name }}</p>
                                <p class="text-xs text-gray-500">{{ $school->code }} • {{ $school->email }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $school->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $school->is_active ? 'Active' : 'Inactive' }}
                            </span>
                            <p class="text-xs text-gray-400 mt-1">Joined {{ $school->created_at->format('M d, Y') }}</p>
                        </div>
                    </div>
                </li>
                @endforeach
            </ul>
        </div>

        <!-- Expiring Soon -->
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center bg-red-50">
                <h3 class="text-lg font-medium text-red-900">Subscriptions Expiring Soon</h3>
                <span class="bg-red-200 text-red-800 text-xs font-bold px-2 py-1 rounded-full">Next 30 Days</span>
            </div>
            <ul class="divide-y divide-gray-100">
                @forelse($expiring_soon as $school)
                <li class="px-5 py-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold text-gray-900">{{ $school->name }}</p>
                            <p class="text-xs text-red-600 font-medium">Expires on {{ $school->subscription_end->format('M d, Y') }}</p>
                        </div>
                        <div class="text-right">
                             <div class="text-xs font-bold text-red-700 bg-red-50 px-2 py-1 rounded">
                                {{ now()->diffInDays($school->subscription_end) }} days left
                             </div>
                        </div>
                    </div>
                </li>
                @empty
                <li class="px-5 py-8 text-center text-gray-500 text-sm italic">
                    No subscriptions expiring in the next 30 days.
                </li>
                @endforelse
            </ul>
        </div>

        <!-- Subscription Overview Chart Placeholder / Info -->
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-6">Subscription Distribution</h3>
            <div class="space-y-4">
                @foreach($subscription_overview as $status => $count)
                <div>
                    <div class="flex justify-between text-sm font-medium mb-1">
                        <span class="capitalize text-gray-700">{{ $status }}</span>
                        <span class="text-gray-900">{{ $count }} schools</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2.5">
                        @php 
                            $percentage = $stats['total_schools'] > 0 ? ($count / $stats['total_schools']) * 100 : 0;
                            $color = match($status) {
                                'active' => 'bg-green-500',
                                'expired' => 'bg-red-500',
                                'trial' => 'bg-blue-500',
                                'inactive' => 'bg-gray-400',
                                default => 'bg-indigo-500'
                            };
                        @endphp
                        <div class="{{ $color }} h-2.5 rounded-full transition-all duration-500" style="width: {{ $percentage }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="mt-8 p-4 bg-indigo-50 rounded-lg border border-indigo-100">
                <h4 class="text-sm font-semibold text-indigo-800 mb-1">System Health Note</h4>
                <p class="text-xs text-indigo-600 leading-relaxed">
                    All school databases are shared in this multi-tenant architecture. Current system load is normal. Monitoring {{ $stats['total_students'] }} active student profiles.
                </p>
            </div>
        </div>
    </div>
</x-app-layout>
