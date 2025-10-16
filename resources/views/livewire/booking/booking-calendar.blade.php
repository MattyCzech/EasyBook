<div class="max-w-4xl mx-auto p-6">
    {{-- Header with service selection --}}
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Rezervujte si termín</h2>
        
        @if (session()->has('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if (session()->has('error'))
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                {{ session('error') }}
            </div>
        @endif

        {{-- Service Selection --}}
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Vyberte službu
            </label>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($services as $service)
                    <button 
                        wire:click="selectService({{ $service['id'] }})"
                        class="p-4 border rounded-lg text-left transition-colors
                            {{ $selectedService == $service['id'] 
                                ? 'border-blue-500 bg-blue-50 dark:bg-blue-900 text-blue-700 dark:text-blue-300' 
                                : 'border-gray-300 dark:border-gray-600 hover:border-gray-400 dark:hover:border-gray-500' 
                            }}"
                    >
                        <h3 class="font-medium">{{ $service['name'] }}</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ $service['description'] }}</p>
                        <p class="text-lg font-bold mt-2">{{ number_format($service['price'], 2) }} Kč</p>
                    </button>
                @endforeach
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        {{-- Calendar --}}
        <div class="relative bg-white dark:bg-gray-800 rounded-lg shadow p-6 overflow-hidden">

            <div wire:loading.delay>
                <div class="absolute inset-0 flex items-center justify-center bg-white/75 backdrop-blur-xs">
                    <div class="">Načítání...</div>
                </div>
            </div>

            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                    {{ $this->currentMonthName }}
                </h3>
                <div class="flex space-x-2">
                    <button 
                        wire:click="previousMonth"
                        class="p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                    </button>
                    <button 
                        wire:click="nextMonth"
                        class="p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Day headers --}}
            <div class="grid grid-cols-7 gap-1 mb-2">
                @foreach(['Po', 'Út', 'St', 'Čt', 'Pá', 'So', 'Ne'] as $day)
                    <div class="p-2 text-center text-sm font-medium text-gray-500 dark:text-gray-400">
                        {{ $day }}
                    </div>
                @endforeach
            </div>

            {{-- Calendar days --}}
            @foreach($this->calendarDays as $week)
                <div class="grid grid-cols-7 gap-1 mb-1">
                    @foreach($week as $day)
                        <button 
                            @if($day['isClickable'])
                                wire:click="selectDate('{{ $day['date'] }}')"
                            @endif
                            class="p-2 text-center text-sm rounded transition-colors
                                @if($day['isSelected'])
                                    bg-blue-500 text-white
                                @elseif($day['isToday'])
                                    bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200
                                @elseif($day['isPast'])
                                    text-gray-400 cursor-not-allowed
                                @elseif(!$day['isCurrentMonth'])
                                    text-gray-300 dark:text-gray-600
                                @elseif($day['isClickable'])
                                    hover:bg-gray-100 dark:hover:bg-gray-700 cursor-pointer
                                @else
                                    text-gray-500
                                @endif
                            "
                            @if(!$day['isClickable']) disabled @endif
                        >
                            {{ $day['day'] }}
                        </button>
                    @endforeach
                </div>
            @endforeach
        </div>

        {{-- Time selection --}}
        <div class="relative bg-white dark:bg-gray-800 rounded-lg shadow p-6 overflow-hidden">

            <div wire:loading.delay>
                <div class="absolute inset-0 flex items-center justify-center bg-white/75 backdrop-blur-xs">
                    <div class="">Načítání...</div>
                </div>
            </div>

            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Dostupné časy</h3>
            
            @if($selectedDate)
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                    {{ \Carbon\Carbon::parse($selectedDate)->format('l, F j, Y') }}
                </p>
                
                @if(empty($availableHours))
                    <p class="text-gray-500 dark:text-gray-400">Pro toto datum nejsou dostupné žádné časy.</p>
                @else
                    <div class="grid grid-cols-2 gap-3">
                        @foreach($availableHours as $hourData)
                            <button 
                                wire:click="selectHour({{ $hourData['hour'] }})"
                                class="p-3 border rounded text-center transition-colors
                                    {{ $selectedHour == $hourData['hour'] 
                                        ? 'border-blue-500 bg-blue-50 dark:bg-blue-900 text-blue-700 dark:text-blue-300' 
                                        : 'border-gray-300 dark:border-gray-600 hover:border-gray-400 dark:hover:border-gray-500' 
                                    }}"
                            >
                                {{ $hourData['display'] }}
                            </button>
                        @endforeach
                    </div>
                @endif
            @else
                <p class="text-gray-500 dark:text-gray-400">Vyberte prosím nejprve datum.</p>
            @endif

            {{-- Booking button --}}
            @if($selectedDate && $selectedService && $selectedHour)
                <div class="mt-6">
                    <button 
                        wire:click="proceedToBooking"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-4 rounded-lg transition-colors"
                    >
                        Rezervovat termín
                    </button>
                </div>
            @endif
        </div>
    </div>
</div>
