# ✈️ Nepal Airlines Reservation System - User Manual

> **Version:** 1.0  
> **Last Updated:** December 24, 2025

---

## Table of Contents

1. [Introduction](#introduction)
2. [Getting Started](#getting-started)
3. [User Guide (Passengers)](#user-guide-passengers)
   - [Registration & Login](#registration--login)
   - [Searching for Flights](#searching-for-flights)
   - [Booking a Flight](#booking-a-flight)
   - [Seat Selection](#seat-selection)
   - [Payment Process](#payment-process)
   - [Managing Bookings](#managing-bookings)
   - [Downloading Tickets](#downloading-tickets)
   - [Cancellation & Refunds](#cancellation--refunds)
4. [Admin Guide](#admin-guide)
   - [Dashboard Overview](#dashboard-overview)
   - [Managing Flights](#managing-flights)
   - [Managing Bookings](#managing-bookings-admin)
   - [Managing Airlines & Airports](#managing-airlines--airports)
   - [Dynamic Pricing System](#dynamic-pricing-system)
   - [Refund Management](#refund-management)
   - [User Management](#user-management)
   - [Reports & Analytics](#reports--analytics)
5. [Troubleshooting](#troubleshooting)
6. [FAQs](#faqs)

---

## Introduction

The Nepal Airlines Reservation System is a comprehensive online platform for booking domestic flights within Nepal. The system features:

- ✅ Real-time flight search and booking
- ✅ Interactive seat selection (Economy & Business class)
- ✅ Dynamic pricing based on demand
- ✅ Multiple payment options (Khalti, eSewa)
- ✅ Digital ticket download with QR codes
- ✅ Flexible cancellation with tiered refunds
- ✅ Multi-language support (English, Nepali, Kurdish)

---

## Getting Started

### System Requirements

- **Browser:** Chrome, Firefox, Safari, or Edge (latest versions)
- **Internet:** Stable internet connection
- **Device:** Desktop, laptop, tablet, or smartphone

### Accessing the System

- **User Portal:** `http://your-domain.com`
- **Admin Panel:** `http://your-domain.com/admin`

---

## User Guide (Passengers)

### Registration & Login

#### Creating a New Account

1. Click **"Register"** on the homepage
2. Fill in your details:
   - Full Name
   - Email Address
   - Phone Number
   - Password (minimum 8 characters)
3. Click **"Create Account"**
4. Verify your email (if enabled)
5. Log in with your credentials

#### Logging In

1. Click **"Login"** on the homepage
2. Enter your email and password
3. Click **"Sign In"**
4. You'll be redirected to your dashboard

#### Forgot Password

1. Click **"Forgot Password?"** on the login page
2. Enter your registered email
3. Check your email for a reset link
4. Click the link and set a new password

---

### Searching for Flights

#### Basic Search

1. On the homepage, locate the **Flight Search** form
2. Select:
   - **From:** Departure city/airport
   - **To:** Destination city/airport
   - **Date:** Travel date
   - **Passengers:** Number of travelers
3. Click **"Search Flights"**

#### Search Results

The results page displays:
- Flight number and airline
- Departure and arrival times
- Flight duration
- Available seats
- Price (dynamically calculated)

#### Filters

Refine your search using:
- **Price Range:** Set minimum/maximum budget
- **Departure Time:** Morning, afternoon, evening
- **Airlines:** Filter by specific carriers

---

### Booking a Flight

#### Step 1: Select a Flight

1. Review available flights in search results
2. Compare prices and timings
3. Click **"Book Now"** on your preferred flight

#### Step 2: Choose Seat Class

1. A modal will appear with seat class options:
   - **Economy Class:** Standard seating, lower price
   - **Business Class:** Premium seating, extra legroom, priority boarding
2. Select your preferred class
3. Click **"Continue"**

#### Step 3: Enter Passenger Details

For each passenger, provide:
- Full Name (as per ID document)
- Date of Birth
- Gender
- ID Type (Citizenship/Passport)
- ID Number
- Contact Number
- Email Address

#### Step 4: Review Booking

1. Verify all passenger details
2. Check flight information
3. Review total price breakdown
4. Accept terms and conditions
5. Click **"Proceed to Payment"**

---

### Seat Selection

#### Interactive Seat Map

1. After entering passenger details, the seat map appears
2. Seats are color-coded:
   - 🟢 **Green:** Available
   - 🔴 **Red:** Occupied/Booked
   - 🟡 **Yellow:** Your selection
   - 👑 **Gold Border:** Business Class (front rows)

#### Selecting Seats

1. Click on an available seat
2. The seat will highlight in yellow
3. Select one seat per passenger
4. Click **"Confirm Seats"**

#### Seat Classes

| Class | Location | Features |
|-------|----------|----------|
| Business | Front 20% rows | Extra legroom, priority boarding, premium service |
| Economy | Remaining rows | Standard seating, in-flight service |

---

### Payment Process

#### Available Payment Methods

1. **Khalti** - Digital wallet payment
2. **eSewa** - Online payment gateway

#### Making Payment

1. Select your preferred payment method
2. Click **"Pay Now"**
3. You'll be redirected to the payment gateway
4. Complete the payment:

**For Khalti:**
- Enter Khalti ID or mobile number
- Enter PIN/OTP
- Confirm payment

**For eSewa:**
- Log in to eSewa account
- Enter eSewa PIN
- Confirm transaction

5. Wait for payment confirmation
6. You'll be redirected back to the booking confirmation page

#### Payment Security

- All payments are processed through secure, encrypted channels
- Your payment details are never stored on our servers
- Seats are temporarily locked during payment to prevent double booking

---

### Managing Bookings

#### Viewing Your Bookings

1. Log in to your account
2. Go to **"My Bookings"** or **"Dashboard"**
3. View all your bookings with status:
   - **Pending:** Awaiting payment
   - **Confirmed:** Payment successful, ticket ready
   - **Cancelled:** Booking cancelled
   - **Completed:** Flight has departed

#### Booking Details

Click on any booking to view:
- Flight details
- Passenger information
- Seat assignments
- Payment status
- Ticket download option

---

### Downloading Tickets

#### E-Ticket Features

Your digital ticket includes:
- Booking reference number
- QR code for quick check-in
- Flight details
- Passenger information
- Seat assignment
- Barcode for verification

#### Download Steps

1. Go to **"My Bookings"**
2. Find your confirmed booking
3. Click **"Download Ticket"** or **"View Ticket"**
4. The PDF ticket will download automatically
5. Save or print for airport check-in

#### Ticket Contents

```
┌─────────────────────────────────────────┐
│         NEPAL AIRLINES                  │
│         BOARDING PASS                   │
├─────────────────────────────────────────┤
│ Passenger: JOHN DOE                     │
│ Flight: NA-101                          │
│ From: Kathmandu (KTM)                   │
│ To: Pokhara (PKR)                       │
│ Date: 25 Dec 2025                       │
│ Time: 08:30 AM                          │
│ Seat: 5A (Business)                     │
│ Booking Ref: ABC123XYZ                  │
│                                         │
│ [QR CODE]           [BARCODE]           │
└─────────────────────────────────────────┘
```

---

### Cancellation & Refunds

#### Cancellation Policy

Cancellations are subject to time-based restrictions:
- **Default:** Must cancel at least 24 hours before departure
- Some flights may have different restrictions

#### How to Cancel

1. Go to **"My Bookings"**
2. Select the booking to cancel
3. Click **"Cancel Booking"**
4. Confirm your cancellation
5. Refund will be processed based on policy

#### Refund Tiers

Refund amount depends on when you cancel:

| Cancellation Time | Refund Amount |
|-------------------|---------------|
| 7+ days before departure | 90% refund |
| 3-7 days before departure | 75% refund |
| 1-3 days before departure | 50% refund |
| Less than 24 hours | No refund (or as per policy) |

#### Refund Processing

- Refunds are processed within 5-7 business days
- Amount is credited to original payment method
- You'll receive email confirmation of refund

---

## Admin Guide

### Dashboard Overview

#### Accessing Admin Panel

1. Navigate to `/admin` or `/login`
2. Enter admin credentials
3. You'll see the admin dashboard

#### Dashboard Widgets

- **Total Bookings:** Today's and overall bookings
- **Revenue:** Daily, weekly, monthly earnings
- **Active Flights:** Currently scheduled flights
- **Recent Bookings:** Latest booking activity
- **Occupancy Chart:** Seat occupancy trends
- **Quick Actions:** Common administrative tasks

---

### Managing Flights

#### Viewing All Flights

1. Navigate to **Flights** → **All Flights**
2. View list with:
   - Flight number
   - Route (Origin → Destination)
   - Date and time
   - Available seats
   - Status

#### Adding a New Flight

1. Click **"Add New Flight"**
2. Fill in details:
   - **Flight Number:** Unique identifier (e.g., NA-101)
   - **Airline:** Select from registered airlines
   - **Origin:** Departure airport
   - **Destination:** Arrival airport
   - **Departure Date/Time:** When flight departs
   - **Arrival Date/Time:** When flight arrives
   - **Aircraft Type:** Plane model
   - **Total Seats:** Capacity
   - **Base Price:** Economy class price
   - **Business Price:** (Optional) Business class price
3. Click **"Save Flight"**

#### Editing a Flight

1. Find the flight in the list
2. Click **Edit** icon
3. Modify details as needed
4. Click **"Update Flight"**

#### Cancelling a Flight

1. Find the flight
2. Click **"Cancel Flight"**
3. Confirm cancellation
4. System will notify affected passengers

---

### Managing Bookings (Admin)

#### Viewing All Bookings

1. Navigate to **Bookings** → **All Bookings**
2. Filter by:
   - Status (Pending, Confirmed, Cancelled)
   - Date range
   - Flight number
   - Passenger name

#### Booking Actions

- **View Details:** See complete booking information
- **Confirm Booking:** Manually confirm pending bookings
- **Cancel Booking:** Cancel and process refund
- **Resend Ticket:** Email ticket to passenger
- **Check-in Passenger:** Mark as checked in

#### Booking Status Workflow

```
Pending → Confirmed → Completed
    ↓         ↓
 Expired   Cancelled → Refunded
```

---

### Managing Airlines & Airports

#### Airlines Management

**Adding an Airline:**
1. Go to **Airlines** → **Add New**
2. Enter:
   - Airline Name
   - Airline Code (2-3 letters)
   - Logo (upload image)
   - Description
   - Contact Information
3. Click **"Save"**

#### Airports Management

**Adding an Airport:**
1. Go to **Airports** → **Add New**
2. Enter:
   - Airport Name
   - Airport Code (IATA code, e.g., KTM)
   - City
   - Country
3. Click **"Save"**

---

### Dynamic Pricing System

#### Overview

The dynamic pricing system automatically adjusts flight prices based on multiple factors to optimize revenue and seat occupancy.

#### Accessing Pricing Dashboard

Navigate to **Pricing** → **Dashboard**

#### Pricing Factors

| Factor | Description | Impact |
|--------|-------------|--------|
| **Occupancy** | Seats booked vs available | Higher occupancy = higher price |
| **Time to Departure** | Days until flight | Last-minute = higher price |
| **Day of Week** | Weekday vs weekend | Weekends typically higher |
| **Time of Day** | Morning, afternoon, evening | Peak hours higher |
| **Seasonal** | Festivals, holidays | Special periods higher |
| **Surge** | Booking velocity | High demand = surge pricing |

#### Managing Pricing Rules

1. Go to **Pricing** → **Rules**
2. View existing rules
3. **Add Rule:**
   - Name (e.g., "High Occupancy Premium")
   - Type (Occupancy/Time/Day/Seasonal)
   - Condition (e.g., "> 80% full")
   - Multiplier (e.g., 1.25 = +25%)
   - Priority (which rule applies first)
4. Enable/disable rules as needed

#### Seasonal Pricing

1. Go to **Pricing** → **Seasonal**
2. Add seasonal periods:
   - **Dashain Festival:** Oct 15-25, 1.3x multiplier
   - **Tihar Festival:** Nov 1-5, 1.25x multiplier
   - **New Year:** Dec 25 - Jan 1, 1.2x multiplier

#### Flight-Specific Pricing

1. Go to **Pricing** → **Flight Pricing**
2. Select a specific flight
3. Override:
   - Base prices
   - Price bounds (min/max)
   - Manual multiplier
   - Enable/disable dynamic pricing

#### Price Simulator

Test pricing scenarios:
1. Go to **Pricing** → **Simulate**
2. Select a flight
3. Set parameters:
   - Occupancy override
   - Days until departure
   - Specific date
4. Click **"Run Simulation"**
5. View calculated price and breakdown

#### Global Settings

1. Go to **Pricing** → **Settings**
2. Configure:
   - **Master Switch:** Enable/disable all dynamic pricing
   - **Surge Threshold:** Bookings/hour to trigger surge
   - **Surge Multiplier:** Price increase during surge
   - **Price Bounds:** Min/max limits for each class
   - **Business Class Multiplier:** Default business markup

---

### Refund Management

#### Refund Policies

**Managing Policies:**
1. Go to **Refunds** → **Policies**
2. View existing refund tiers
3. **Add Policy:**
   - Name (e.g., "Full Refund - 7+ Days")
   - Hours before departure (minimum)
   - Refund percentage
   - Description
4. Policies are applied automatically based on cancellation time

#### Processing Refunds

1. Go to **Refunds** → **Pending Refunds**
2. View refund requests
3. For each request:
   - Review booking details
   - Verify cancellation time
   - Check calculated refund amount
4. **Approve:** Process refund to customer
5. **Reject:** Decline with reason

#### Refund Status

- **Pending:** Awaiting admin review
- **Approved:** Refund approved, processing
- **Processed:** Money transferred to customer
- **Rejected:** Refund denied

---

### User Management

#### Viewing Users

1. Go to **Users** → **All Users**
2. View registered users with:
   - Name and email
   - Registration date
   - Total bookings
   - Status (Active/Inactive)

#### User Roles

| Role | Permissions |
|------|-------------|
| **User** | Book flights, manage own bookings |
| **Admin** | Full system access |
| **Super Admin** | All admin rights + user management |

#### Managing Users

- **View Profile:** See user details and booking history
- **Edit User:** Update user information
- **Deactivate:** Temporarily disable account
- **Delete:** Remove user (caution: irreversible)

---

### Reports & Analytics

#### Available Reports

1. **Booking Reports:**
   - Daily/weekly/monthly bookings
   - Booking by flight/route
   - Cancellation rate

2. **Revenue Reports:**
   - Total revenue by period
   - Revenue by flight/airline
   - Payment method breakdown

3. **Occupancy Reports:**
   - Average seat occupancy
   - Most/least popular routes
   - Peak booking times

#### Generating Reports

1. Navigate to **Reports**
2. Select report type
3. Set date range
4. Choose filters (airline, route, etc.)
5. Click **"Generate Report"**
6. Export as PDF or Excel

---

## Troubleshooting

### Common Issues & Solutions

#### "Payment Failed"
- **Cause:** Insufficient balance, network issue, or expired session
- **Solution:** 
  1. Check your wallet/account balance
  2. Ensure stable internet connection
  3. Try again or use a different payment method
  4. Contact support if issue persists

#### "Seats Not Available"
- **Cause:** Seats were booked by another user during your selection
- **Solution:**
  1. Refresh the seat map
  2. Select different available seats
  3. Try booking a different flight

#### "Cannot Cancel Booking"
- **Cause:** Cancellation window has passed
- **Solution:**
  1. Check flight departure time
  2. Cancellation may be restricted within 24 hours
  3. Contact customer support for assistance

#### "Ticket Download Failed"
- **Cause:** Browser blocking downloads or server issue
- **Solution:**
  1. Allow downloads in browser settings
  2. Try a different browser
  3. Clear browser cache
  4. Contact support for manual ticket

#### "Login Failed"
- **Cause:** Incorrect credentials or account issues
- **Solution:**
  1. Verify email and password
  2. Use "Forgot Password" to reset
  3. Check if account is active
  4. Contact support if locked out

---

## FAQs

### General Questions

**Q: How early should I book my flight?**
> A: We recommend booking at least 7 days in advance for better prices. Last-minute bookings may be more expensive due to dynamic pricing.

**Q: Can I book for someone else?**
> A: Yes, you can book flights for other passengers. Just enter their details accurately during booking.

**Q: How do I get a receipt for my booking?**
> A: A receipt is sent to your email after successful payment. You can also download it from "My Bookings."

### Booking & Payments

**Q: What payment methods are accepted?**
> A: We accept Khalti and eSewa digital payments. Cash payments are not available for online bookings.

**Q: Is my payment information secure?**
> A: Yes, all payments are processed through secure, encrypted payment gateways. We never store your payment details.

**Q: Can I pay in installments?**
> A: Currently, full payment is required at the time of booking.

### Cancellations & Changes

**Q: Can I change my flight date?**
> A: Date changes are treated as cancellation and rebooking. Cancel your current booking and make a new one.

**Q: When will I receive my refund?**
> A: Refunds are processed within 5-7 business days after approval.

**Q: Can I transfer my ticket to someone else?**
> A: Tickets are non-transferable. The passenger name must match the ID at check-in.

### At the Airport

**Q: Do I need to print my ticket?**
> A: You can show the digital ticket on your phone, but we recommend having a printed copy as backup.

**Q: What documents do I need for check-in?**
> A: Bring a valid government ID (Citizenship or Passport) matching the name on your ticket.

**Q: How early should I arrive at the airport?**
> A: Arrive at least 1 hour before domestic flights for check-in and security.

---

## Contact & Support

### Customer Support

- **Email:** support@nepalairlines.com
- **Phone:** +977-1-XXXXXXX
- **Hours:** 6:00 AM - 10:00 PM (Nepal Time)

### Emergency Contact

For urgent flight-related issues:
- **Hotline:** +977-1-XXXXXXX (24/7)

### Feedback

We value your feedback! Send suggestions to:
- **Email:** feedback@nepalairlines.com

---

## Version History

| Version | Date | Changes |
|---------|------|---------|
| 1.0 | Dec 24, 2025 | Initial release |

---

*© 2025 Nepal Airlines Reservation System. All rights reserved.*
