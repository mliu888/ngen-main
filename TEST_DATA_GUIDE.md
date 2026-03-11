# Test Data Guide - Russell Tire Android App API

This guide provides comprehensive information about the test data seeded into your database for API testing.

---

## Running the Seeders

To populate your database with test data:

```bash
# Fresh migration with seeding (clears all data)
php artisan migrate:fresh --seed

# Or just seed (if migrations are already run)
php artisan db:seed
```

---

## 1. EMPLOYEE/TECHNICIAN TEST ACCOUNTS

### Admin Account
- **Email:** `admin@russell.tires`
- **Password:** `password`
- **Role:** `admin`
- **Phone:** 901-357-2348
- **Use for:** Full system access, management features

### Manager Account
- **Email:** `manager@russell.tires`
- **Password:** `password`
- **Role:** `manager`
- **Phone:** 901-357-2349
- **Hourly Rate:** $35.00
- **Use for:** Viewing all work orders, assigning technicians

### Technicians

**John Technician**
- **Email:** `john@russell.tires`
- **Password:** `password`
- **Role:** `technician`
- **Phone:** 901-123-4567
- **Hourly Rate:** $25.00
- **Assigned Work Orders:** 2 active

**Mike Mechanic**
- **Email:** `mike@russell.tires`
- **Password:** `password`
- **Role:** `technician`
- **Phone:** 901-123-4568
- **Hourly Rate:** $28.00
- **Assigned Work Orders:** 2 active

**Tom Tire Specialist**
- **Email:** `tom@russell.tires`
- **Password:** `password`
- **Role:** `technician`
- **Phone:** 901-123-4570
- **Hourly Rate:** $26.00
- **Specialization:** Tires

**Sarah Service Advisor**
- **Email:** `sarah@russell.tires`
- **Password:** `password`
- **Role:** `service_advisor`
- **Phone:** 901-123-4569
- **Hourly Rate:** $22.00
- **Use for:** Check-in operations

---

## 2. CUSTOMER TEST ACCOUNTS

### VIP Customers

**Jane Doe** (Customer ID: 1)
- **Email:** `jane.doe@example.com`
- **Password:** `password`
- **Phone:** 901-234-5678
- **Mobile:** 901-234-5679
- **Level:** VIP (10% discount)
- **Vehicles:** 1 (2021 Honda Accord)
- **Total Spent:** ~$116
- **Upcoming Appointments:** 1

**Jennifer Taylor** (Customer ID: 8)
- **Email:** `jennifer.taylor@example.com`
- **Password:** `password`
- **Phone:** 901-901-2345
- **Level:** VIP
- **Vehicles:** 2 (BMW 328i, Chevy Cruze)

### Preferred Customers

**Robert Smith** (Customer ID: 2)
- **Email:** `robert.smith@example.com`
- **Password:** `password`
- **Phone:** 901-345-6789
- **Level:** Preferred (5% discount)
- **Vehicles:** 1 (2019 Ford F-150)

**David Johnson** (Customer ID: 4)
- **Email:** `david.johnson@example.com`
- **Password:** `password`
- **Phone:** 901-567-8901
- **Level:** Preferred
- **Vehicles:** 2 (Jeep Grand Cherokee, Tesla Model S)

### Regular Customers

**Maria Garcia** (Customer ID: 3)
- **Email:** `maria.garcia@example.com`
- **Password:** `password`
- **Phone:** 901-456-7890
- **Vehicles:** 1 (2018 Toyota Corolla)
- **Has Overdue Invoice:** Yes ($81.94)

**Sarah Williams** (Customer ID: 5)
- **Email:** `sarah.williams@example.com`
- **Password:** `password`
- **Phone:** 901-678-9012`
- **Vehicles:** 1 (2017 VW Jetta)

**Michael Brown** (Customer ID: 7)
- **Email:** `michael.brown@example.com`
- **Password:** `password`
- **Phone:** 901-890-1234
- **Vehicles:** 1 (2018 Hyundai Elantra)

### Fleet/Commercial Account

**ABC Delivery Services** (Customer ID: 6)
- **Email:** `fleet@abcdelivery.com`
- **Password:** `password`
- **Phone:** 901-789-0123
- **Type:** Business
- **Level:** Commercial (15% discount)
- **Vehicles:** 3 fleet vehicles (2 Ford E-350, 1 Ford Transit)
- **Notes:** Fleet account with special pricing

---

## 3. VEHICLE TEST DATA

### Total Vehicles: 12

| ID | Customer | Vehicle | VIN (Last 6) | License | Mileage |
|----|----------|---------|--------------|---------|---------|
| 1 | Jane Doe | 2021 Honda Accord | 109186 | TN-ABC123 | 45,000 |
| 2 | Robert Smith | 2019 Ford F-150 | 10312 | TN-XYZ789 | 62,000 |
| 3 | Maria Garcia | 2018 Toyota Corolla | 123456 | TN-DEF456 | 78,000 |
| 4 | David Johnson | 2020 Jeep Grand Cherokee | 123789 | TN-GHI789 | 38,000 |
| 5 | David Johnson | 2017 Tesla Model S | 123456 | TN-TESLA1 | 55,000 |
| 6 | Sarah Williams | 2017 VW Jetta | 123456 | TN-JKL012 | 92,000 |
| 7 | ABC Delivery | 2017 Ford E-350 | 12345 | TN-FLT001 | 145,000 |
| 8 | ABC Delivery | 2018 Ford E-350 | 12346 | TN-FLT002 | 132,000 |
| 9 | ABC Delivery | 2019 Ford Transit | 12347 | TN-FLT003 | 98,000 |
| 10 | Michael Brown | 2018 Hyundai Elantra | 123456 | TN-MNO345 | 67,000 |
| 11 | Jennifer Taylor | 2018 BMW 328i | 123456 | TN-BMW328 | 42,000 |
| 12 | Jennifer Taylor | 2017 Chevy Cruze | 123456 | TN-PQR678 | 71,000 |

**Testing Tips:**
- Use Vehicle ID 1-3 for basic testing
- Use Vehicle ID 7-9 for fleet/commercial testing
- Use Vehicle ID 11 (BMW) for premium service testing

---

## 4. WORK ORDERS / SERVICE REQUESTS

### Pending (Just Checked In)
1. **Vehicle:** Honda Accord (Jane Doe)
   - **Service:** Oil change (synthetic)
   - **Checked in:** 2 hours ago
   - **Notes:** Customer prefers synthetic

2. **Vehicle:** Toyota Corolla (Maria Garcia)
   - **Service:** Tire rotation
   - **Checked in:** 1 hour ago
   - **Notes:** Vibration at highway speeds

### Assigned (Waiting for Technician to Start)
3. **Vehicle:** Ford F-150 (Robert Smith)
   - **Service:** Brake pad replacement
   - **Assigned to:** John Technician
   - **Notes:** Squeaking noise when braking

### In Progress
4. **Vehicle:** Jeep Grand Cherokee (David Johnson)
   - **Service:** Four-wheel alignment
   - **Assigned to:** Mike Mechanic
   - **Notes:** Car pulls to the right

5. **Vehicle:** Ford E-350 Fleet #1
   - **Service:** Tire replacement (all 4)
   - **Assigned to:** Tom Tire Specialist

### Completed Today
6. **Vehicle:** Hyundai Elantra
   - **Service:** Oil change
   - **Completed by:** John Technician

---

## 5. APPOINTMENTS

### Today's Appointments
- **9:00 AM** - Jane Doe (Honda Accord) - Oil change - CONFIRMED
- **2:00 PM** - Sarah Williams (VW Jetta) - Tire rotation - CONFIRMED

### Tomorrow's Appointments
- **10:00 AM** - Robert Smith (F-150) - Alignment - SCHEDULED
- **1:00 PM** - Maria Garcia (Corolla) - Brake inspection - SCHEDULED

### This Week
- **+3 Days, 11:00 AM** - David Johnson (Tesla) - Tire replacement
- **+5 Days, 9:00 AM** - Michael Brown (Elantra) - Oil change

### Next Week
- **+7 Days, 10:00 AM** - Jennifer Taylor (BMW) - Tire rotation
- **+10 Days, 8:00 AM** - ABC Delivery (Fleet) - Brake pads

### Past Completed
- **-30 Days** - Jane Doe - Oil change - COMPLETED
- **-45 Days** - Robert Smith - Tire rotation - COMPLETED

---

## 6. INVOICES

### Paid Invoices (5)

| Invoice # | Customer | Amount | Paid | Date | Service |
|-----------|----------|--------|------|------|---------|
| INV-2026-001 | Jane Doe | $72.09 | ✓ Credit | -30 days | Oil change |
| INV-2026-002 | Robert Smith | $355.06 | ✓ Cash | -120 days | Brake pads |
| INV-2026-003 | Maria Garcia | $50.24 | ✓ Debit | -60 days | Oil change |
| INV-2026-004 | David Johnson | $203.29 | ✓ Credit | -15 days | Brake pads |
| INV-2026-005 | Jennifer Taylor | $124.06 | ✓ Credit | -20 days | BMW oil |

### Unpaid Invoices (3)

| Invoice # | Customer | Amount | Due Date | Service |
|-----------|----------|--------|----------|---------|
| INV-2026-006 | Sarah Williams | $98.31 | +25 days | Alignment |
| INV-2026-007 | Michael Brown | $50.24 | +28 days | Oil change |
| **INV-2026-009** | **Maria Garcia** | **$81.94** | **OVERDUE** | **Tire rotation** |

### Partial Payment (1)
- **INV-2026-008** - ABC Delivery Fleet - Total: $645.13, Paid: $300.00, Balance: $345.13

---

## 7. INVENTORY ITEMS (16 Items)

### Tires (4 types)
- **TIRE-225-50R17** - Michelin All-Season - Qty: 16 - $165.00
- **TIRE-205-55R16** - Goodyear All-Season - Qty: 24 - $130.00
- **TIRE-275-65R18** - BFGoodrich All-Terrain - Qty: 12 - $250.00
- **TIRE-245-75R16** - Bridgestone Commercial - Qty: 8 - $210.00

### Oil & Filters
- **OIL-5W30-SYN** - Mobil 1 Synthetic 5W-30 - Qty: 48 - $45.99
- **OIL-10W30-CONV** - Valvoline Conventional - Qty: 32 - $29.99
- **FILTER-OIL-STD** - Fram Oil Filter - Qty: 125 - $12.99

### Brake Parts
- **BRAKE-PAD-FRONT** - Wagner Ceramic Front - Qty: 35 - $65.00
- **BRAKE-PAD-REAR** - Wagner Ceramic Rear - Qty: 28 - $55.00
- **BRAKE-ROTOR-FRONT** - AC Delco Front Rotor - Qty: 18 - $85.00

### Batteries
- **BATT-12V-STD** - Interstate 650 CCA - Qty: 12 - $149.99
- **BATT-12V-TRUCK** - Interstate 850 CCA - Qty: 8 - $199.99

### Fluids
- **FLUID-COOLANT** - Prestone Antifreeze - Qty: 45 - $16.99
- **FLUID-BRAKE** - Valvoline DOT 3 - Qty: 38 - $11.99

### Low Stock Items (for testing alerts)
- **WIPER-BLADE-22** - Bosch 22" - Qty: **5** (Reorder: 10) - LOW STOCK
- **FILTER-AIR-CABIN** - Fram Cabin Filter - Qty: **3** (Reorder: 12) - LOW STOCK

---

## 8. MAINTENANCE RECORDS (12 Historical Records)

Service history for vehicles showing various work performed over time:
- Oil changes
- Tire rotations
- Brake replacements
- Alignments
- Fleet maintenance

**Sample Records:**
- Honda Accord: 2 records (oil change, tire rotation)
- F-150: 2 records (tire rotation, brakes)
- Corolla: 2 records (oil, alignment)
- Fleet vehicles: 3 records (oil, rotation, inspection)
- BMW 328i: 2 records (premium oil, rotation)

---

## 9. API TESTING SCENARIOS

### Scenario 1: Employee Login & Check-in
```bash
# 1. Login as employee
POST /api/auth/employee/login
{
  "email": "sarah@russell.tires",
  "password": "password",
  "device_name": "Android Test Device"
}

# 2. Search for customer
POST /api/employee/checkin/search-customer
{
  "query": "901-234-5678"
}
# Returns Jane Doe

# 3. Get customer vehicles
GET /api/employee/checkin/customer/1/vehicles
# Returns Honda Accord

# 4. Check-in vehicle
POST /api/employee/checkin/checkin
{
  "vehicle_id": 1,
  "current_mileage": 45500,
  "service_type": "oil_change",
  "description": "Customer wants synthetic oil",
  "customer_notes": "Customer mentioned engine light"
}

# 5. Upload photo
POST /api/employee/checkin/upload-photo
{
  "vehicle_id": 1,
  "photo": [file],
  "photo_type": "odometer",
  "notes": "Current mileage reading"
}
```

### Scenario 2: Mechanic Work Order Management
```bash
# 1. Login as technician
POST /api/auth/employee/login
{
  "email": "john@russell.tires",
  "password": "password",
  "device_name": "Android Test"
}

# 2. Get today's work orders
GET /api/employee/work-orders/today

# 3. Get specific work order details
GET /api/employee/work-orders/1

# 4. Update status to in progress
PATCH /api/employee/work-orders/1/status
{
  "status": "in_progress"
}

# 5. Add maintenance record
POST /api/employee/work-orders/1/maintenance
{
  "service_type": "oil_change",
  "description": "Changed oil and filter - 5W-30 synthetic",
  "cost": 65.99,
  "notes": "Used Mobil 1 synthetic oil"
}

# 6. Complete work order
PATCH /api/employee/work-orders/1/status
{
  "status": "completed"
}
```

### Scenario 3: Customer Portal
```bash
# 1. Customer login
POST /api/auth/customer/login
{
  "email": "jane.doe@example.com",
  "password": "password",
  "device_name": "Android Phone"
}

# 2. Get profile with stats
GET /api/customer/profile

# 3. Get vehicles
GET /api/customer/vehicles

# 4. Get service history (invoices)
GET /api/customer/invoices

# 5. Check available appointment slots
GET /api/customer/appointments/slots/available?date=2026-02-05

# 6. Book appointment
POST /api/customer/appointments
{
  "vehicle_id": 1,
  "appointment_date": "2026-02-05",
  "appointment_time": "10:00",
  "service_type": "tire_rotation",
  "description": "Regular tire rotation"
}
```

### Scenario 4: VIN Decoder Test
```bash
POST /api/employee/checkin/decode-vin
{
  "vin": "1HGBH41JXMN109186"
}
# Returns Honda Accord details
```

### Scenario 5: Find Vehicle by License Plate
```bash
POST /api/employee/checkin/find-vehicle
{
  "identifier": "TN-ABC123",
  "type": "license_plate"
}
# Returns Honda Accord with customer info
```

---

## 10. DATA STATISTICS

- **Total Employees:** 6 (1 admin, 1 manager, 3 technicians, 1 service advisor)
- **Total Customers:** 8 (6 individual, 1 business, 1 commercial)
- **Total Vehicles:** 12
- **Total Appointments:** 11 (2 today, 2 tomorrow, 4 upcoming, 2 completed, 1 cancelled)
- **Total Work Orders:** 8 (2 pending, 1 assigned, 2 in progress, 3 completed)
- **Total Invoices:** 10 (5 paid, 3 unpaid, 1 partial, 1 overdue)
- **Total Inventory Items:** 16 (2 low stock alerts)
- **Total Maintenance Records:** 12

---

## 11. TESTING CHECKLIST

### Authentication Testing
- [ ] Employee login (all roles)
- [ ] Customer login
- [ ] Customer registration
- [ ] Logout
- [ ] Invalid credentials
- [ ] Token refresh

### Check-in Workflow
- [ ] Customer search (by phone, email, name)
- [ ] Vehicle lookup (by VIN, license plate)
- [ ] VIN decoder
- [ ] Create check-in
- [ ] Upload photos (all 14 types)
- [ ] Update vehicle mileage

### Work Order Management
- [ ] View all work orders
- [ ] View today's work orders
- [ ] Filter by status
- [ ] View work order details
- [ ] Update status
- [ ] Assign to technician
- [ ] Add maintenance record

### Customer Portal
- [ ] View profile and stats
- [ ] Update profile
- [ ] Change password
- [ ] View vehicles
- [ ] View service history
- [ ] View invoices
- [ ] Book appointment
- [ ] Check availability
- [ ] Cancel appointment

### Edge Cases
- [ ] Overdue invoice handling
- [ ] Low stock inventory alerts
- [ ] Fleet/commercial customer discounts
- [ ] VIP customer perks
- [ ] Multiple vehicles per customer
- [ ] Partial payments

---

## 12. QUICK REFERENCE

### Most Common Test Accounts
```
Employee: john@russell.tires / password
Customer: jane.doe@example.com / password
```

### Most Common Test Vehicle
```
VIN: 1HGBH41JXMN109186
License: TN-ABC123
Customer: Jane Doe (ID: 1)
Vehicle: 2021 Honda Accord (ID: 1)
```

### Most Common Test Scenarios
1. Check-in Jane Doe's Honda
2. John works on pending oil change
3. Jane books an appointment
4. Upload vehicle photos
5. Search for customer by phone: 901-234-5678

---

## Need to Reset Data?

```bash
# Clear and reseed everything
php artisan migrate:fresh --seed

# Just reseed (keeps structure)
php artisan db:seed --class=DatabaseSeeder
```

---

**Happy Testing! 🚗🔧**
