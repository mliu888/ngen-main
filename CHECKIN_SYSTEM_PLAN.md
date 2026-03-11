# Check-in & QR Code System Implementation Plan

## 🎯 Overview
Implement a comprehensive check-in system with QR code integration to streamline the customer service process and reduce lobby wait times.

## ✨ Key Features

### 1. Customer Check-in Methods
- **Self-Service QR Check-in**: Customers scan QR code at shop entrance
- **Appointment Conversion**: Automatic check-in from confirmed appointments
- **Walk-in Check-in**: Quick manual entry by service advisor
- **Online Pre-Check-in**: Customers check-in before arrival via portal

### 2. QR Code Integration
- **Customer QR Codes**: Unique QR for each customer (sent via email/SMS)
- **Vehicle QR Codes**: Sticker/tag on vehicle windshield for quick vehicle identification
- **Technician Mobile Scanner**: Mobile-friendly interface to scan vehicle QR

### 3. Lobby Queue Management
- **Real-time Queue Dashboard**: Display screen showing current queue
- **Priority Management**: VIP customers, appointments get priority
- **Status Tracking**: Checked-in → Assigned → In Service → Ready → Completed
- **SMS/Email Notifications**: Updates when vehicle is ready

---

## 🗄️ Database Schema

### Table: `check_ins`
```sql
- id (bigint, primary key)
- customer_id (bigint, foreign key → customers)
- vehicle_id (bigint, foreign key → vehicles)
- appointment_id (nullable, foreign key → appointments)
- check_in_type (enum: 'qr_scan', 'appointment', 'walk_in', 'online')
- check_in_time (timestamp)
- queue_number (string) - e.g., "A001", "B012"
- status (enum: 'waiting', 'assigned', 'in_service', 'ready', 'completed', 'cancelled')
- priority (enum: 'normal', 'high', 'vip')
- estimated_service_time (integer, minutes)
- assigned_technician_id (nullable, foreign key → users)
- service_advisor_id (nullable, foreign key → users)
- notes (text)
- reason_for_visit (text)
- completed_at (timestamp)
- created_at (timestamp)
- updated_at (timestamp)
```

### Table: `customer_qr_codes`
```sql
- id (bigint, primary key)
- customer_id (bigint, foreign key → customers)
- qr_code (string, unique) - UUID format
- qr_image_path (string) - Path to generated QR image
- is_active (boolean)
- last_used_at (timestamp)
- created_at (timestamp)
- updated_at (timestamp)
```

### Table: `vehicle_qr_codes`
```sql
- id (bigint, primary key)
- vehicle_id (bigint, foreign key → vehicles)
- qr_code (string, unique) - UUID format
- qr_image_path (string) - Path to generated QR image
- is_active (boolean)
- last_used_at (timestamp)
- created_at (timestamp)
- updated_at (timestamp)
```

### Table: `queue_settings`
```sql
- id (bigint, primary key)
- average_service_time (integer, minutes)
- max_queue_size (integer)
- queue_prefix (string) - e.g., "A" for appointments, "W" for walk-ins
- notification_enabled (boolean)
- sms_notification (boolean)
- email_notification (boolean)
- created_at (timestamp)
- updated_at (timestamp)
```

---

## 🔧 Implementation Components

### Phase 1: Database & Models (Day 1)
1. Create migrations for all tables
2. Create Eloquent models:
   - `CheckIn`
   - `CustomerQrCode`
   - `VehicleQrCode`
   - `QueueSettings`
3. Add relationships to existing models

### Phase 2: QR Code Generation (Day 2)
1. Install QR code library: `composer require simplesoftwareio/simple-qrcode`
2. Create QR generation service:
   - `app/Services/QrCodeService.php`
3. Generate QR codes for:
   - All existing customers
   - All existing vehicles
4. Create printable QR code PDF for vehicle windshield stickers

### Phase 3: Customer Check-in Interface (Day 3)
1. **Self-Service Kiosk/Mobile Page**:
   - `/check-in/{qr_code}` - Customer scans QR, confirms vehicle, submits
   - Simple, large buttons for touch screens
   - Vehicle selection if multiple vehicles
   - Reason for visit selection
   - Estimated wait time display

2. **Customer Portal Pre-Check-in**:
   - Add "Check-in Now" button to customer portal
   - Pre-check-in up to 30 minutes before arrival

3. **Walk-in Check-in Form** (Service Advisor):
   - `/check-ins/create/walk-in`
   - Quick search customer
   - Select vehicle
   - Generate queue number
   - Print ticket

### Phase 4: Lobby Queue Management (Day 4)
1. **Queue Dashboard** (`/queue/dashboard`):
   - Real-time display for lobby TV
   - Shows: Queue number, Customer name, Status, Wait time
   - Color-coded status indicators
   - Auto-refresh every 30 seconds

2. **Service Advisor Console** (`/queue/manage`):
   - View all checked-in customers
   - Assign to technician
   - Update status
   - Call next customer
   - Override priorities

3. **Manager Queue Analytics** (`/queue/analytics`):
   - Average wait time
   - Service completion time
   - Queue length trends
   - Bottleneck identification

### Phase 5: Technician Mobile Scanner (Day 5)
1. **Mobile Scanner Interface** (`/technician/scan`):
   - Camera-based QR scanner using HTML5 (QuaggaJS or Html5-QRCode)
   - Scan vehicle QR → Load vehicle info instantly
   - Create work order from scan
   - View service history
   - Add quick notes

2. **Features**:
   - Works on any mobile device (no app required)
   - Offline mode with sync
   - Voice notes capability
   - Quick photo capture

### Phase 6: Appointment Integration (Day 6)
1. **Auto Check-in from Appointments**:
   - When appointment time arrives, show "Check-in" button
   - One-click conversion to check-in
   - Retain appointment notes and service type
   - Notify technician when customer arrives

2. **Appointment Reminder with QR**:
   - Email/SMS reminder includes check-in QR code
   - Customer can check-in early by scanning QR

---

## 📱 User Flows

### Flow 1: QR Self Check-in (Customer)
1. Customer receives QR code via email/SMS or has printed card
2. Customer scans QR at shop entrance (iPad/kiosk)
3. System displays: "Welcome back, John! Which vehicle?"
4. Customer selects vehicle
5. Customer selects reason: Oil Change / Tire Service / Inspection / Other
6. System generates queue number: **A-023**
7. Display shows: "Estimated wait: 15 minutes. Please have a seat."
8. Customer receives SMS when ready

### Flow 2: Appointment Check-in
1. Customer has appointment for 2:00 PM
2. Customer arrives at 1:55 PM
3. Service advisor sees appointment in system
4. Clicks "Check-in" button next to appointment
5. System converts appointment → check-in
6. Assigns queue number
7. Customer gets notified when service bay is ready

### Flow 3: Walk-in (No QR)
1. Customer walks in (new or didn't bring QR)
2. Service advisor searches by phone/name
3. If found: Quick check-in
4. If new: Quick registration + immediate check-in
5. Generate temporary QR code for next visit

### Flow 4: Technician Vehicle Scan
1. Technician receives work order assignment
2. Walks to vehicle in lot
3. Opens mobile scanner on phone
4. Scans QR sticker on windshield
5. System loads: Vehicle details, service history, current work order
6. Technician clicks "Start Service"
7. Status updates to "In Service"

---

## 🎨 UI Components

### 1. Check-in Kiosk (Touch-Optimized)
```
┌─────────────────────────────────────┐
│  RUSSELL TIRE & AUTO SERVICE        │
│                                     │
│  👋 Welcome!                        │
│                                     │
│  ┌───────────────────────────────┐ │
│  │  📸 SCANNING QR CODE...       │ │
│  │  ████████████████             │ │
│  │  ████████████████             │ │
│  └───────────────────────────────┘ │
│                                     │
│  ✓ John Smith identified            │
│                                     │
│  Select your vehicle:               │
│  ┌─────────────────────────────┐  │
│  │ 🚗 2020 Honda Accord        │  │
│  └─────────────────────────────┘  │
│  ┌─────────────────────────────┐  │
│  │ 🚙 2018 Toyota Camry        │  │
│  └─────────────────────────────┘  │
└─────────────────────────────────────┘
```

### 2. Lobby Queue Display
```
┌──────────────────────────────────────────────┐
│  CURRENT QUEUE - Russell Tire & Auto         │
├────────┬─────────────┬────────────┬──────────┤
│ Queue# │ Customer    │ Status     │ Wait Time│
├────────┼─────────────┼────────────┼──────────┤
│ A-023  │ John S.     │ 🟢 READY  │ ---      │
│ A-024  │ Sarah J.    │ 🟡 SERVICE│ 25 min   │
│ W-015  │ Mike D.     │ ⏳ WAITING│ 15 min   │
│ A-025  │ Lisa M.     │ ⏳ WAITING│ 30 min   │
└────────┴─────────────┴────────────┴──────────┘
```

### 3. Technician Mobile Scanner
```
┌─────────────────────────────┐
│ 📷 Scan Vehicle QR Code     │
├─────────────────────────────┤
│                             │
│    ┌─────────────────┐     │
│    │                 │     │
│    │   [CAMERA]      │     │
│    │                 │     │
│    └─────────────────┘     │
│                             │
│  Or enter VIN manually:     │
│  ┌─────────────────────┐   │
│  │ 1HGCM82633A123456   │   │
│  └─────────────────────┘   │
│                             │
│  [SCAN] [MANUAL ENTRY]     │
└─────────────────────────────┘
```

---

## 🔔 Notification System

### SMS Notifications (via Twilio)
- Check-in confirmation: "You're #A-023. Est. wait: 15 min"
- Status updates: "Your vehicle is now being serviced"
- Ready notification: "Your Honda Accord is ready for pickup!"

### Email Notifications
- Check-in receipt with queue number
- Service completion summary
- Invoice link

---

## 📊 Benefits

### For Customers:
✅ Faster check-in (30 seconds vs 5+ minutes)
✅ No paperwork on every visit
✅ Real-time wait time visibility
✅ SMS updates - don't have to wait in lobby
✅ Pre-check-in before arrival

### For Service Advisors:
✅ Reduced data entry time
✅ Better queue management
✅ Customer history instantly available
✅ Less lobby congestion

### For Technicians:
✅ Instant vehicle info access
✅ No walking back to office to look up VIN
✅ Mobile-friendly workflow
✅ Faster job starts

### For Management:
✅ Queue analytics and metrics
✅ Identify bottlenecks
✅ Improve customer satisfaction
✅ Operational efficiency data

---

## 🛠️ Technology Stack

### Backend:
- Laravel 10+ with Eloquent ORM
- QR Code: `simplesoftwareio/simple-qrcode`
- UUID generation for unique codes
- Real-time updates: Laravel Echo + Pusher (or polling)

### Frontend:
- Bootstrap 5 for responsive UI
- JavaScript QR Scanner: `html5-qrcode` library
- Real-time updates: Alpine.js or Vue.js
- Touch-optimized interface for kiosks

### Mobile:
- Progressive Web App (PWA)
- Camera API for QR scanning
- Offline support with Service Workers

### Notifications:
- Twilio for SMS
- Laravel Mail for email
- Browser push notifications

---

## 📅 Implementation Timeline

| Phase | Duration | Components |
|-------|----------|------------|
| Phase 1 | 1 day | Database schema & models |
| Phase 2 | 1 day | QR code generation system |
| Phase 3 | 2 days | Customer check-in interfaces |
| Phase 4 | 2 days | Queue management dashboard |
| Phase 5 | 2 days | Technician mobile scanner |
| Phase 6 | 1 day | Appointment integration |
| Testing | 1 day | End-to-end testing |
| **Total** | **10 days** | Full implementation |

---

## 🚀 Quick Start Checklist

- [ ] Review and approve plan
- [ ] Install QR code library
- [ ] Create database migrations
- [ ] Generate QR codes for existing data
- [ ] Build customer check-in page
- [ ] Set up lobby display
- [ ] Create technician scanner
- [ ] Configure SMS/email notifications
- [ ] Print vehicle QR stickers
- [ ] Train staff on new system
- [ ] Go live!

---

## 📝 Next Steps

**Would you like me to:**
1. ✅ Proceed with implementation? (I can start now)
2. 📋 Make modifications to the plan?
3. 🎯 Focus on a specific phase first?
4. 📱 Set up SMS/email notification integration details?

**Recommendation:** Start with Phases 1-2 (Database + QR Generation) immediately, then build features incrementally while existing workflow continues.
