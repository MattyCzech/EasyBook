<?php

namespace App\Livewire\Booking;

use Carbon\Carbon;
use App\Models\Booking;
use App\Models\Service;
use Livewire\Component;
use App\Services\BookingService;
use Illuminate\Database\QueryException;

class BookingCalendar extends Component
{
    public ?string $selectedDate = null;
    public ?int $selectedService = null;
    public ?int $selectedHour = null;
    public int $currentMonth;
    public int $currentYear;
    /** @var array<int, array<string, mixed>> */
    public array $services = [];
    /** @var array<int, int> */
    public array $availableHours = [];
    
    protected BookingService $bookingService;

    public function boot(BookingService $bookingService): void
    {
        $this->bookingService = $bookingService;
    }

    public function mount(): void
    {
        $this->currentMonth = now()->month;
        $this->currentYear = now()->year;
        $this->services = Service::active()->get()->toArray();
        
        // Set first service as default if available
        $this->setFirstService();
    }

    public function setFirstService(): void
    {
        if (!empty($this->services)) {
            $this->selectedService = $this->services[0]['id'];
        }
    }

    public function selectDate(string $date): void
    {
        $this->selectedDate = $date;
        $this->selectedHour = null;
        $this->loadAvailableHours();
    }

    public function selectService(int $serviceId): void
    {
        $this->selectedService = $serviceId;
        $this->selectedHour = null;
        
        if ($this->selectedDate) {
            $this->loadAvailableHours();
        }
    }

    public function selectHour(int $hour): void
    {
        $this->selectedHour = $hour;
    }

    public function previousMonth(): void
    {
        if ($this->currentMonth == 1) {
            $this->currentMonth = 12;
            $this->currentYear--;
        } else {
            $this->currentMonth--;
        }
        
        // Clear selection when changing month
        $this->selectedDate = null;
        $this->selectedHour = null;
        $this->availableHours = [];
    }

    public function nextMonth(): void
    {
        if ($this->currentMonth == 12) {
            $this->currentMonth = 1;
            $this->currentYear++;
        } else {
            $this->currentMonth++;
        }
        
        // Clear selection when changing month
        $this->reset('selectedDate', 'selectedHour', 'availableHours');
    }

    public function resetSelection(): void
    {
        $this->selectedDate = null;
        $this->selectedHour = null;
        $this->availableHours = [];
        $this->setFirstService();
    }

    public function proceedToBooking(): void
    {
        if (!$this->selectedDate || !$this->selectedService || !$this->selectedHour) {
            session()->flash('error', 'Vyberte prosím datum, službu a čas.');
            return;
        }

        $service = Service::findOrFail($this->selectedService);

        $this->validate([
            'selectedDate' => 'required|date|after_or_equal:today',
            'selectedService' => 'required|exists:services,id',
            'selectedHour' => 'required|integer|min:0|max:23',
        ]);

        // Check if slot is still available (unique constraint validation)
        $existingBooking = Booking::where('service_id', $this->selectedService)
            ->where('date', $this->selectedDate)
            ->where('hour', $this->selectedHour)
            ->whereIn('status', ['pending', 'confirmed'])
            ->first();
            
        if ($existingBooking) {
            session()->flash('error', 'Tento termín už byl rezervován jiným klientem. Vyberte prosím jiný čas.');
            $this->loadAvailableHours(); // Refresh available hours
            return;
        }
        
        // Verify slot availability using BookingService
        if (!$this->bookingService->isHourAvailable($this->selectedDate, $this->selectedHour, $this->selectedService)) {
            session()->flash('error', 'Tento termín už není dostupný. Vyberte prosím jiný čas.');
            $this->loadAvailableHours(); // Refresh available hours  
            return;
        }
        
        try {
            // Save to database
            Booking::create([
                'service_id' => $this->selectedService,
                'date' => $this->selectedDate,
                'hour' => $this->selectedHour,
                'client_name' => 'Demo Klient',
                'client_email' => 'demo@klient.cz',
                'total_price' => $service->price,
            ]);
            
            // Success message and form reset
            session()->flash('success', 'Rezervace byla úspěšně vytvořena!');
            $this->resetSelection();
            $this->loadAvailableHours(); // Refresh available hours
            
        } catch (QueryException $e) {
            // Handle potential database constraint violations
            if ($e->getCode() === '23000') { // Integrity constraint violation
                session()->flash('error', 'Tento termín už byl rezervován. Zkuste to prosím znovu s jiným časem.');
                $this->loadAvailableHours(); // Refresh available hours
                return;
            }
            throw $e; // Re-throw if it's a different error
        }

        session()->flash('success', 'Rezervováno: Služba: ' . $service->name . ', dne: ' . Carbon::parse($this->selectedDate)->format('d. m. Y') . ' v ' . $this->selectedHour . ':00');
    }

    protected function loadAvailableHours(): void
    {
        if (!$this->selectedDate || !$this->selectedService) {
            $this->availableHours = [];
            return;
        }

        $this->availableHours = $this->bookingService
            ->getAvailableHours($this->selectedDate, $this->selectedService)
            ->toArray();
    }

    /**
     * @return \Illuminate\Support\Collection<int, \Illuminate\Support\Collection<int, array{date: string, day: int, isCurrentMonth: bool, isToday: bool, isPast: bool, isSelected: bool, isClickable: bool}>>
     */
    public function getCalendarDaysProperty(): \Illuminate\Support\Collection
    {
        $startOfMonth = Carbon::create($this->currentYear, $this->currentMonth, 1);
        if ($startOfMonth === null) {
            throw new \InvalidArgumentException('Invalid date parameters');
        }
        
        $endOfMonth = $startOfMonth->copy()->endOfMonth();
        
        // Get first day of calendar (might include days from previous month)
        $startOfCalendar = $startOfMonth->copy()->startOfWeek(Carbon::MONDAY);
        
        // Get last day of calendar (might include days from next month)
        $endOfCalendar = $endOfMonth->copy()->endOfWeek(Carbon::SUNDAY);
        
        $days = [];
        $current = $startOfCalendar->copy();
        
        while ($current <= $endOfCalendar) {
            $isCurrentMonth = $current->month == $this->currentMonth;
            $isToday = $current->isToday();
            $isPast = $current->isPast() && !$current->isToday();
            $isSelected = $this->selectedDate === $current->format('Y-m-d');
            
            $days[] = [
                'date' => $current->format('Y-m-d'),
                'day' => $current->day,
                'isCurrentMonth' => $isCurrentMonth,
                'isToday' => $isToday,
                'isPast' => $isPast,
                'isSelected' => $isSelected,
                'isClickable' => $isCurrentMonth && !$isPast,
            ];
            
            $current->addDay();
        }
        
        return collect($days)->chunk(7); // Group by weeks
    }

    public function getCurrentMonthNameProperty(): string
    {
        $monthNames = [
            1 => 'Leden',
            2 => 'Únor', 
            3 => 'Březen',
            4 => 'Duben',
            5 => 'Květen',
            6 => 'Červen',
            7 => 'Červenec',
            8 => 'Srpen',
            9 => 'Září',
            10 => 'Říjen',
            11 => 'Listopad',
            12 => 'Prosinec'
        ];
        
        return $monthNames[$this->currentMonth] . ' ' . $this->currentYear;
    }

    public function render(): \Illuminate\Contracts\View\View
    {
        return view('livewire.booking.booking-calendar');
    }
}
