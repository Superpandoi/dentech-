# Payment System Setup Guide

## Overview
This guide helps you set up the payment system for Dentech with PayMongo (online) and COD (Cash on Delivery) options.

## Features Implemented
- ✅ **PayMongo Integration**: GCash and Card payments
- ✅ **COD Support**: Pay at clinic option
- ✅ **Payment Tracking**: Full payment history with status
- ✅ **Admin Dashboard**: View and confirm COD payments
- ✅ **Patient Portal**: Track payment status
- ✅ **Email Notifications**: Payment confirmation receipts
- ✅ **Database Tables**: Payment records and appointment payment fields

## Step 1: Environment Setup

Add these lines to your `.env` file:

```env
# PayMongo Credentials (Get from PayMongo Dashboard)
PAYMONGO_PUBLIC_KEY=your_paymongo_public_key_here
PAYMONGO_SECRET_KEY=your_paymongo_secret_key_here
```

### Where to Get PayMongo Keys:
1. Go to [PayMongo Dashboard](https://dashboard.paymongo.com)
2. Sign up for a free account
3. Navigate to **Developers** → **Keys**
4. Copy your **Public Key** and **Secret Key**
5. Paste them into `.env`

For **testing**, use sandbox credentials. Switch to **live credentials** when ready for production.

## Step 2: Run Database Migrations

Execute the migrations to create the payments table and add payment fields to appointments:

```bash
php artisan migrate
```

This creates:
- `payments` table (stores all payment records)
- `payment_status`, `paid_at`, `payment_method` columns in `appointments` table

## Step 3: User Flow

### For Patients:
1. **Book Treatment** → Select treatment, date, and time
2. **Clinic Approval** → Wait for admin approval (status: "Approved")
3. **Payment Required** → Redirect to payment page
4. **Choose Method**:
   - **Online**: Click "PayMongo" → Scan QR for GCash/enter card → Instant confirmation
   - **COD**: Click "Pay at Clinic" → Appointment confirmed for later payment
5. **Confirmation Email**: Receive payment receipt

### For Admin:
1. **Dashboard** → View pending appointments
2. **Approve Booking** → Patient receives payment prompt
3. **View Payments** → See all payment records in appointment detail
4. **Confirm COD** → Mark cash payments as received

## Step 4: Configuration Details

All configuration is in `config/services.php`:
```php
'paymongo' => [
    'public_key' => env('PAYMONGO_PUBLIC_KEY'),
    'secret_key' => env('PAYMONGO_SECRET_KEY'),
],
```

## Step 5: Payment Flow Details

### PayMongo Flow (Online):
1. Patient selects PayMongo → Redirects to payment creation
2. System creates a PayMongo GCash/Card source
3. Patient completes payment on PayMongo page
4. System verifies payment status
5. Status updated to "Paid" → Appointment confirmed

### COD Flow (At Clinic):
1. Patient selects COD → Shows confirmation page
2. Status set to "Pending" (awaiting clinic payment)
3. Admin marks as paid on appointment day
4. Appointment status changes to "Paid"

## Step 6: Payment Status Tracking

### Payment Statuses:
- **pending**: Awaiting payment (initial state or COD waiting for clinic)
- **paid**: Payment received (PayMongo confirmed or COD marked by admin)
- **failed**: Payment attempt failed (PayMongo declined)
- **refunded**: Payment refunded (if applicable)

### Admin View:
- Go to **Admin Dashboard** → Select an appointment
- Scroll to "Payment Information" section
- See payment method, amount, status, and transaction ID
- For COD: Click "Mark COD Payment as Received" to confirm

### Patient View:
- Go to **My Appointments** → Click appointment
- See payment status badge
- If pending and approved: "Complete Payment Now" button appears
- View transaction details and payment date

## Step 7: Email Notifications

Patients receive emails:
- **After Payment** (PayMongo): Instant receipt with transaction details
- **Appointment Confirmation**: Includes payment confirmation

Emails contain:
- Receipt number
- Amount paid
- Payment method
- Transaction ID (PayMongo only)
- Appointment details

## Step 8: Testing

### Test Mode (Sandbox):
1. Use PayMongo sandbox credentials from dashboard
2. Use test card: `4345639970000576`
3. Expiry: Any future date
4. CVC: Any 3 digits

### Test COD:
1. Book appointment
2. Admin approves it
3. Choose "Pay at Clinic"
4. Admin confirms receipt on appointment day

## Step 9: Database Tables

### Payments Table (`payments`):
```
id                  → Payment ID
appointment_id      → Reference to appointment
user_id             → Patient/user ID
treatment_name      → Treatment name (for records)
amount              → Amount paid (PHP)
payment_method      → "paymongo" or "cod"
status              → pending/paid/failed/refunded
transaction_id      → PayMongo reference ID
receipt_url         → Future: link to receipt PDF
paid_at             → Timestamp when paid
failure_reason      → Error message (if failed)
created_at          → When payment record created
updated_at          → Last update timestamp
```

### Appointments Table (Added Fields):
```
payment_status      → unpaid/paid
paid_at             → When payment was received
payment_method      → paymongo/cod
```

## Step 10: Routes

### Patient Routes:
- `GET /payments/{appointment}` → Show payment method selection
- `POST /payments/{appointment}` → Process payment method choice
- `GET /payments/{payment}/cod-confirmation` → COD confirmation page
- `GET /payments/callback/{payment}` → PayMongo callback (automatic)

### Admin Routes:
- `POST /payments/{payment}/confirm-cod` → Mark COD as paid

## Step 11: Troubleshooting

### "PAYMONGO keys not found"
- Ensure `.env` file has `PAYMONGO_PUBLIC_KEY` and `PAYMONGO_SECRET_KEY`
- Restart PHP server after updating `.env`

### PayMongo payment fails
- Check sandbox/live credentials match environment
- Verify test card details (if in sandbox)
- Check error message in Laravel logs (`storage/logs/`)

### COD button not showing
- Ensure appointment is "confirmed" status
- Patient must be owner of appointment

### Emails not sending
- Check mail configuration in `config/mail.php`
- Ensure `.env` has mail driver configured
- Check `storage/logs/laravel.log` for SMTP errors

## Step 12: Production Checklist

- [ ] Update `.env` with **Production** PayMongo keys
- [ ] Test full payment flow (mock payment)
- [ ] Test COD flow (manual confirmation)
- [ ] Verify email notifications are sending
- [ ] Test appointment confirmation emails
- [ ] Brief admin on confirming COD payments
- [ ] Brief patients on payment page
- [ ] Set up payment receipt storage (optional)
- [ ] Configure error logging
- [ ] Test refund process (if applicable)

## Additional Features (Future)

- [ ] Partial payments
- [ ] Payment refunds from admin
- [ ] Automated COD reminders
- [ ] Payment receipt PDF downloads
- [ ] Failed payment retry logic
- [ ] Payment analytics dashboard
- [ ] Multiple payment methods (Paymaya, JazzyPay)

## Support

For PayMongo API issues: [PayMongo Documentation](https://developers.paymongo.com/)
For system issues: Check `storage/logs/laravel.log`

---

**Version:** 1.0  
**Last Updated:** April 3, 2026
