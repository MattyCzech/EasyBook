<?php

use App\Livewire\Booking\BookingCalendar;
use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use App\Services\BookingService;
use Carbon\Carbon;
use Livewire\Livewire;

beforeEach(function () {
    // Create test services
    $this->service1 = Service::factory()->create([
        'name' => 'Konzultace 1',
        'description' => 'Test konzultace 1', 
        'price' => 1500,
        'is_active' => true
    ]);

    $this->service2 = Service::factory()->create([
        'name' => 'Konzultace 2',
        'description' => 'Test konzultace 2',
        'price' => 2000,
        'is_active' => true
    ]);

    // Create inactive service
    $this->inactiveService = Service::factory()->create([
        'name' => 'Neaktivní služba',
        'is_active' => false
    ]);
    
    // Mock current date for consistent testing
    Carbon::setTestNow('2025-01-15 10:00:00');

    // Create test user
    $this->user = User::factory()->create();
});

afterEach(function () {
    Carbon::setTestNow(); // Reset Carbon mock
});

describe('BookingCalendar Component', function () {
    
    it('mounts correctly with default values', function () {
        Livewire::test(BookingCalendar::class)
            ->assertSet('currentMonth', 1) // January
            ->assertSet('currentYear', 2025)
            ->assertSet('selectedDate', null)
            ->assertSet('selectedService', $this->service1->id) // First active service
            ->assertSet('selectedHour', null)
            ->assertSee('Rezervujte si termín')
            ->assertSee($this->service1->name)
            ->assertSee($this->service2->name)
            ->assertDontSee($this->inactiveService->name);
    });

    it('only loads active services', function () {
        $component = Livewire::test(BookingCalendar::class);
        
        expect($component->get('services'))->toHaveCount(2);
        expect(collect($component->get('services'))->pluck('id')->toArray())
            ->toContain($this->service1->id, $this->service2->id)
            ->not->toContain($this->inactiveService->id);
    });

    it('can select a service', function () {
        Livewire::test(BookingCalendar::class)
            ->call('selectService', $this->service2->id)
            ->assertSet('selectedService', $this->service2->id)
            ->assertSet('selectedHour', null); // Should reset hour
    });

    it('can select a date', function () {
        $testDate = '2025-01-20';
        
        Livewire::test(BookingCalendar::class)
            ->call('selectDate', $testDate)
            ->assertSet('selectedDate', $testDate)
            ->assertSet('selectedHour', null); // Should reset hour
    });

    it('loads available hours when date and service are selected', function () {
        $testDate = '2025-01-20';
        
        $component = Livewire::test(BookingCalendar::class)
            ->call('selectDate', $testDate);
            
        expect($component->get('availableHours'))->not->toBeEmpty();
    });

    it('can select an hour', function () {
        Livewire::test(BookingCalendar::class)
            ->call('selectHour', 10)
            ->assertSet('selectedHour', 10);
    });

    it('can navigate to previous month', function () {
        Livewire::test(BookingCalendar::class)
            ->call('previousMonth')
            ->assertSet('currentMonth', 12)
            ->assertSet('currentYear', 2024)
            ->assertSet('selectedDate', null)
            ->assertSet('selectedHour', null);
    });

    it('can navigate to next month', function () {
        Livewire::test(BookingCalendar::class)
            ->call('nextMonth')
            ->assertSet('currentMonth', 2)
            ->assertSet('currentYear', 2025);
    });

    it('wraps year correctly when navigating months', function () {
        $component = Livewire::test(BookingCalendar::class);
        
        // Test December to January wrap
        $component->set('currentMonth', 12)
                  ->set('currentYear', 2024)
                  ->call('nextMonth')
                  ->assertSet('currentMonth', 1)
                  ->assertSet('currentYear', 2025);
                  
        // Test January to December wrap
        $component->set('currentMonth', 1)
                  ->set('currentYear', 2025)
                  ->call('previousMonth')
                  ->assertSet('currentMonth', 12)
                  ->assertSet('currentYear', 2024);
    });

    it('shows correct month name in Czech', function () {
        $component = Livewire::test(BookingCalendar::class);
        
        expect($component->get('currentMonthName'))->toBe('Leden 2025');
        
        $component->set('currentMonth', 6)
                  ->set('currentYear', 2025);
                  
        expect($component->get('currentMonthName'))->toBe('Červen 2025');
    });

    it('generates calendar days correctly', function () {
        $component = Livewire::test(BookingCalendar::class);
        $calendarDays = $component->get('calendarDays');
        
        expect($calendarDays)->toBeInstanceOf(\Illuminate\Support\Collection::class);
        expect($calendarDays->count())->toBeGreaterThan(4); // At least 5 weeks
        expect($calendarDays->first()->count())->toBe(7); // 7 days per week
    });

    it('marks today correctly in calendar', function () {
        $component = Livewire::test(BookingCalendar::class);
        $calendarDays = $component->get('calendarDays');
        
        $todayFound = false;
        foreach ($calendarDays as $week) {
            foreach ($week as $day) {
                if ($day['isToday']) {
                    expect($day['day'])->toBe(15); // Our mocked today
                    $todayFound = true;
                }
            }
        }
        
        expect($todayFound)->toBeTrue();
    });


});

describe('BookingCalendar Validation', function () {
    
    it('shows error when trying to book without complete selection', function () {
        Livewire::test(BookingCalendar::class)
            ->set('selectedDate', null)
            ->set('selectedService', null)
            ->set('selectedHour', null)
            ->call('proceedToBooking')
            ->assertSee('Vyberte prosím datum, službu a čas.');
    });

    it('validates date is not in the past', function () {
        Livewire::test(BookingCalendar::class)
            ->set('selectedDate', '2025-01-10') // Past date
            ->set('selectedService', $this->service1->id)
            ->set('selectedHour', 10)
            ->call('proceedToBooking')
            ->assertHasErrors(['selectedDate']);
    });

    it('validates service exists', function () {
        expect(function () {
            Livewire::test(BookingCalendar::class)
                ->set('selectedDate', '2025-01-20')
                ->set('selectedService', 99999) // Non-existent service
                ->set('selectedHour', 10)
                ->call('proceedToBooking');
        })->toThrow(\Illuminate\Database\Eloquent\ModelNotFoundException::class);
    });

    it('validates hour is within valid range', function () {
        Livewire::test(BookingCalendar::class)
            ->set('selectedDate', '2025-01-20')
            ->set('selectedService', $this->service1->id)
            ->set('selectedHour', 25) // Invalid hour
            ->call('proceedToBooking')
            ->assertHasErrors(['selectedHour']);
    });
});

describe('BookingCalendar Booking Creation', function () {
    
    it('handles database constraint violations gracefully', function () {
        $testDate = '2025-01-20';
        $testHour = 10;
        
        // Create first booking directly in database
        Booking::create([
            'service_id' => $this->service1->id,
            'date' => $testDate,
            'hour' => $testHour,
            'client_name' => 'Existující klient',
            'client_email' => 'existujici@test.cz',
            'total_price' => $this->service1->price,
        ]);

        // Mock BookingService to simulate race condition
        $mockBookingService = Mockery::mock(BookingService::class);
        $mockBookingService->shouldReceive('isHourAvailable')
                          ->andReturn(true); // Pretend it's available
        $mockBookingService->shouldReceive('getAvailableHours')
                          ->andReturn(collect([['hour' => $testHour, 'display' => '10:00']]));
        
        $this->app->instance(BookingService::class, $mockBookingService);

        // Try to create duplicate booking (should be caught by DB constraint)
        Livewire::test(BookingCalendar::class)
            ->set('selectedDate', $testDate)
            ->set('selectedService', $this->service1->id)
            ->set('selectedHour', $testHour)
            ->call('proceedToBooking')
            ->assertSee('Tento termín už byl rezervován');
    });
});

describe('BookingCalendar Integration with BookingService', function () {
    


    it('filters out unavailable hours', function () {
        $testDate = '2025-01-20';
        
        // Create booking to make an hour unavailable
        Booking::create([
            'service_id' => $this->service1->id,
            'date' => $testDate,
            'hour' => 10,
            'client_name' => 'Test klient',
            'client_email' => 'test@test.cz',
            'total_price' => $this->service1->price,
        ]);

        $component = Livewire::test(BookingCalendar::class)
            ->set('selectedDate', $testDate)
            ->set('selectedService', $this->service1->id);

        $availableHours = $component->get('availableHours');
        $hours = collect($availableHours)->pluck('hour')->toArray();
        
        expect($hours)->not->toContain(10); // Hour 10 should not be available
    });

    it('shows no available hours outside working hours', function () {
        // Test Sunday (should have no working hours based on BookingService)
        $sundayDate = '2025-01-19'; // Sunday
        
        $component = Livewire::test(BookingCalendar::class)
            ->set('selectedDate', $sundayDate)
            ->set('selectedService', $this->service1->id);

        $availableHours = $component->get('availableHours');
        
        expect($availableHours)->toBeArray();
        expect($availableHours)->toBeEmpty();
    });
});
