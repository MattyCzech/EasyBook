<?php

use App\Services\BookingService;

describe('BookingService', function () {
    
    it('has working hours configuration', function () {
        $workingHours = BookingService::WORKING_HOURS;
        
        expect($workingHours)->toBeArray();
        expect($workingHours)->toHaveKey('monday');
        expect($workingHours)->toHaveKey('sunday');
    });
});