<?php

return [
    'success'                   => 'Data has been saved successfully',
    'update'                    => 'Data has been Updated successfully',
    'delete'                    => 'Data has been Deleted successfully',
    'error'                     => "Oops! Something went wrong!",
    "error_title"               => "Error!",
    'are_you_sure'              => 'Are you sure?',
    'warning_message'           => "You won't be able to revert this!",
    'exists'                    => 'This field already exists',
    'upload_csv'                => 'Please upload CSV/Excel file',
    'invalid_table'             => 'Invalid Table Name',
    'import'                    => 'Data has been imported successfully',
    "max_files"                 => "You can upload only one file at a time",
    "not_found"                 => "Oops! No Data Found !",
    "internal_server_error"     => "Oops! Something went wrong!",
    "booking_success"           => "Booking has been done successfully",
    "cancel_success"            => "Booking has been canceled successfully",
    "order" => [
        'accepted'              => 'Order has been accepted successfully',
        'canceled'              => 'Order has been canceled successfully',
        'assigned'              => 'Order has been assigned successfully',
        'pickedup'              => 'Order has been picked up successfully',
        'delivered'             => 'Order has been delivered successfully',
    ],
    "safe" => [
        'has_transactions'              => 'You cant delete this Safe Because it has Transactions.',
        'withdraw_failed_no_money'       => "You Cant withdraw from this Safe it doesnt have Enough Money"
    ],
    "payment" => [
        "has_been_collected" => "Payment has already been collected !",
    ],
    "origin_destination_same"                => "Origin and Destination can't be the same",
    "price_out_of_range" => "The price you entered is too large for system limits. Please enter a smaller amount.",
    "pdf_not_installed_short" => "Download not available",
    "pdf_not_installed_help" => "PDF download requires the `barryvdh/laravel-dompdf` package. Run `composer require barryvdh/laravel-dompdf`.",
    
    // Ticket Cancellation Messages
    "flight_already_departed" => "This flight has already departed. Cancellation is not allowed.",
    "cancellation_too_late" => "Tickets cannot be cancelled within :hours hours of departure.",
    "cancellation_deadline_passed" => "The cancellation deadline has passed for this flight.",

];
