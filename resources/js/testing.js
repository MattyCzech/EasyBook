

$ajax = $.ajax({    
    url: '/api/data',    
    method: 'GET',    
    dataType: 'json',    
    success: function(response) {        
        console.log('Data received:', response);    
    },    
    error: function(xhr, status, error) {        
        console.error('Error fetching data:', error);    
    }
});

$.ajax({
    url: '/api/other-data',
    data: { name: 'value' },
    method: 'POST',
    success: function(response) {
        console.log('Other data received:', response);
    },
    error: function(xhr, status, error) {
        console.error('Error fetching other data:', error);
    }
});

alert('Testing complete');