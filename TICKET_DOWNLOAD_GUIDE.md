# E-Ticket Download Feature - Installation & Usage Guide

## 📋 Overview
This feature allows users to download professional, realistic airline tickets in PDF format after their booking is approved.

## ✨ Features
- ✅ Professional airline ticket design
- ✅ Only available for APPROVED tickets
- ✅ Unique barcode and booking reference
- ✅ Complete flight details (route, times, duration)
- ✅ Passenger information
- ✅ Flight type indicator (Domestic/International)
- ✅ Check-in instructions and baggage allowance
- ✅ Responsive print-ready layout

## 🚀 Installation Steps

### Step 1: Install PDF Package
```bash
composer require barryvdh/laravel-dompdf
```

### Step 2: Publish Configuration (Optional)
```bash
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"
```

### Step 3: Add Service Provider (Laravel < 11)
If auto-discovery doesn't work, add to `config/app.php`:

```php
'providers' => [
    // ...
    Barryvdh\DomPDF\ServiceProvider::class,
],

'aliases' => [
    // ...
    'PDF' => Barryvdh\DomPDF\Facade\Pdf::class,
],
```

### Step 4: Clear Caches
```bash
php artisan config:clear
php artisan cache:clear
```

## 📁 Files Added/Modified

### 1. **Route** (`routes/web.php`)
```php
Route::get('tickets/download/{ticket}', [TicketController::class, 'downloadTicket'])->name('tickets.download');
```

### 2. **Controller Method** (`app/Http/Controllers/Admin/TicketController.php`)
- Added `downloadTicket()` method
- Security checks: ownership verification and approval status
- Updated `userTickets()` to show download button for approved tickets

### 3. **PDF View** (`resources/views/admin/tickets/ticket-pdf.blade.php`)
Professional ticket design with:
- Header with airline branding
- Flight route visualization
- Time and duration display
- Passenger details
- Barcode and booking reference
- Check-in instructions
- Baggage information
- Important notices

## 🎨 Ticket Design Features

### Visual Elements
1. **Header Section**
   - Gradient blue background
   - Airline name and logo
   - Flight type badge (Domestic/International)
   - Confirmed status indicator

2. **Passenger Section**
   - Name, email, booking ID, seat number
   - Clean, organized layout

3. **Flight Route**
   - Large airport codes
   - City names
   - Visual arrow with plane icon
   - Gradient background

4. **Time Display**
   - Departure and arrival times
   - Dates
   - Flight duration calculation

5. **Flight Details Grid**
   - Flight number
   - Airline name and code
   - Aircraft type

6. **Barcode Section**
   - Stylized barcode representation
   - Unique booking reference code

7. **Footer**
   - Check-in instructions
   - Baggage allowance
   - Important notices
   - Contact information

## 💻 Usage

### For Users
1. Go to "My Bookings" / "My Trips"
2. Find an **APPROVED** ticket
3. Click the green **"Download"** button
4. PDF will download automatically

### Ticket States
| Status | Download Button |
|--------|----------------|
| **Pending** | Not Available |
| **Approved** | ✅ Available (Green button) |
| **Cancelled** | Not Available |

## 🔒 Security Features
1. **Ownership Verification**: Users can only download their own tickets
2. **Status Check**: Only approved tickets can be downloaded
3. **Route Protection**: Download route requires authentication
4. **403 Error**: Unauthorized access attempts are blocked

## 🎯 Customization Options

### Change Colors
Edit `resources/views/admin/tickets/ticket-pdf.blade.php`:

```css
/* Primary color - Header gradient */
background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);

/* Accent color - Flight type badge */
background: rgba(245, 158, 11, 0.9);

/* Airport codes */
color: #1e40af;
```

### Change Airline Name
Update in the PDF view:
```blade
<div class="airline-name">{{ config('app.name') }}</div>
```

### Modify Footer Text
Edit the footer section in `ticket-pdf.blade.php`:
```blade
<p style="font-size: 10px; color: #9ca3af; margin-top: 5px;">
    For support, contact: support@neflyr.com | +977-XXXXXXXXX
</p>
```

### Add Logo Image
Replace the emoji logo with an actual image:
```blade
<!-- Replace -->
<div class="airline-logo">✈</div>

<!-- With -->
<img src="{{ public_path('images/airline-logo.png') }}" alt="Logo" style="height: 60px;">
```

## 🐛 Troubleshooting

### Issue 1: "Class 'PDF' not found"
**Solution:**
```bash
composer require barryvdh/laravel-dompdf
php artisan config:clear
```

### Issue 2: Download button not showing
**Check:**
1. Ticket status is "approved" (status = 1)
2. Clear browser cache
3. Check DataTables rendering

### Issue 3: PDF shows blank page
**Check:**
1. All relationships are loaded correctly
2. No PHP errors in log files
3. View file path is correct

### Issue 4: "403 Unauthorized"
**Reason:** User trying to download someone else's ticket
**Solution:** Users can only download their own tickets

### Issue 5: Fonts not rendering
**Solution:** Install font packages or use web-safe fonts

## 📊 Database Requirements

The ticket must have these relationships loaded:
- `flight.airline`
- `flight.plane`
- `flight.origin.city`
- `flight.destination.city`
- `user`

## 🎨 Print Styling

The ticket is optimized for:
- A4 paper size
- Portrait orientation
- Print-friendly design
- Digital viewing

Users can:
- Download and save the PDF
- Print the ticket
- View on mobile devices
- Email the ticket

## 🚀 Future Enhancements

Consider adding:
1. **QR Code**: Instead of stylized barcode
2. **Multi-language Support**: Ticket in different languages
3. **Email Ticket**: Auto-send PDF to user's email
4. **Ticket Preview**: View before download
5. **Boarding Pass**: Separate boarding pass format
6. **Multiple Tickets**: Download all tickets as ZIP
7. **Wallet Integration**: Apple Wallet / Google Pay

## 📝 Example Usage in Code

### Get Approved Tickets
```php
$approvedTickets = Ticket::where('user_id', auth()->id())
    ->where('status', 1) // approved
    ->with(['flight.airline', 'flight.origin', 'flight.destination'])
    ->get();
```

### Check if Downloadable
```php
@if($ticket->status === 'approved')
    <a href="{{ route('tickets.download', $ticket->id) }}" class="btn btn-success">
        <i class="bx bx-download"></i> Download
    </a>
@endif
```

### Manual PDF Generation
```php
use Barryvdh\DomPDF\Facade\Pdf;

$pdf = PDF::loadView('admin.tickets.ticket-pdf', compact('ticket'));
return $pdf->download('ticket.pdf');
```

## 📧 Support

For issues or questions:
- Check Laravel logs: `storage/logs/laravel.log`
- Verify package installation: `composer show barryvdh/laravel-dompdf`
- Test with: `php artisan tinker` → `PDF::loadHTML('<h1>Test</h1>')->download('test.pdf')`

---

**Made with ❤️ for Neflyr - Sky Routes Nepal**
