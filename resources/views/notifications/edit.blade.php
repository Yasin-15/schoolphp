<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Announcement') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.notifications.update', $notification) }}">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 gap-6">
                            <!-- Title -->
                            <div>
                                <x-input-label for="title" :value="__('Title')" />
                                <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title', $notification->title)" required autofocus />
                                <x-input-error :messages="$errors->get('title')" class="mt-2" />
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Type -->
                                <div>
                                    <x-input-label for="type" :value="__('Notice Type')" />
                                    <select id="type" name="type" required class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                        <option value="notice" {{ old('type', $notification->type) == 'notice' ? 'selected' : '' }}>General Notice</option>
                                        <option value="event" {{ old('type', $notification->type) == 'event' ? 'selected' : '' }}>Event</option>
                                        <option value="holiday" {{ old('type', $notification->type) == 'holiday' ? 'selected' : '' }}>Holiday</option>
                                        <option value="alert" {{ old('type', $notification->type) == 'alert' ? 'selected' : '' }}>Emergency Alert</option>
                                    </select>
                                    <x-input-error :messages="$errors->get('type')" class="mt-2" />
                                </div>

                                <!-- Target -->
                                <div>
                                    <x-input-label for="target_audience" :value="__('Send To')" />
                                    <select id="target_audience" name="target_audience" required class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                        <option value="all" {{ old('target_audience', $notification->target_audience) == 'all' ? 'selected' : '' }}>Everyone</option>
                                        <option value="teachers" {{ old('target_audience', $notification->target_audience) == 'teachers' ? 'selected' : '' }}>Staff Only</option>
                                        <option value="students" {{ old('target_audience', $notification->target_audience) == 'students' ? 'selected' : '' }}>Students/Parents Only</option>
                                    </select>
                                    <x-input-error :messages="$errors->get('target_audience')" class="mt-2" />
                                </div>
                            </div>

                            <!-- Message -->
                            <div>
                                <x-input-label for="message" :value="__('Message')" />
                                <textarea id="message" name="message" rows="6" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>{{ old('message', $notification->message) }}</textarea>
                                <x-input-error :messages="$errors->get('message')" class="mt-2" />
                            </div>
                        </div>

                        <div class="mt-6 flex items-center justify-end">
                            <a href="{{ route('admin.notifications.index') }}" class="text-sm text-gray-600 hover:text-gray-900 underline mr-4">
                                {{ __('Cancel') }}
                            </a>
                            <x-primary-button>
                                {{ __('Update Announcement') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
