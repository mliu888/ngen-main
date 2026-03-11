# Russell Tire Android App - API Documentation

## Base URL
```
http://your-domain.com/api
```

## Authentication
All protected endpoints require a Bearer token in the Authorization header:
```
Authorization: Bearer {token}
```

---

## 1. AUTHENTICATION ENDPOINTS

### 1.1 Employee/Technician Login
**POST** `/auth/employee/login`

**Request Body:**
```json
{
  "email": "technician@russell.tires",
  "password": "password123",
  "device_name": "Samsung Galaxy S21"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "user": {
      "id": 1,
      "name": "John Technician",
      "email": "john@russell.tires",
      "role": "technician",
      "phone": "901-123-4567",
      "is_active": true
    },
    "token": "1|abc123token..."
  }
}
```

---

### 1.2 Customer Login
**POST** `/auth/customer/login`

**Request Body:**
```json
{
  "email": "customer@example.com",
  "password": "password123",
  "device_name": "Samsung Galaxy S21"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "customer": {
      "id": 1,
      "first_name": "Jane",
      "last_name": "Doe",
      "email": "jane@example.com",
      "phone": "901-234-5678"
    },
    "token": "2|xyz789token..."
  }
}
```

---

### 1.3 Customer Registration
**POST** `/auth/customer/register`

**Request Body:**
```json
{
  "first_name": "Jane",
  "last_name": "Doe",
  "email": "jane@example.com",
  "phone": "901-234-5678",
  "password": "password123",
  "password_confirmation": "password123",
  "device_name": "Samsung Galaxy S21",
  "address": "123 Main St",
  "city": "Memphis",
  "state": "TN",
  "zip_code": "38127"
}
```

---

### 1.4 Logout
**POST** `/auth/employee/logout` or `/auth/customer/logout`

**Headers:** `Authorization: Bearer {token}`

**Response:**
```json
{
  "success": true,
  "message": "Logged out successfully"
}
```

---

## 2. EMPLOYEE CHECK-IN WORKFLOW

### 2.1 Search Customer
**POST** `/employee/checkin/search-customer`

**Headers:** `Authorization: Bearer {employee_token}`

**Request Body:**
```json
{
  "query": "901-234-5678"
}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "customers": [
      {
        "id": 1,
        "first_name": "Jane",
        "last_name": "Doe",
        "full_name": "Jane Doe",
        "email": "jane@example.com",
        "phone": "901-234-5678"
      }
    ]
  }
}
```

---

### 2.2 Get Customer Vehicles
**GET** `/employee/checkin/customer/{customerId}/vehicles`

**Headers:** `Authorization: Bearer {employee_token}`

**Response:**
```json
{
  "success": true,
  "data": {
    "vehicles": [
      {
        "id": 1,
        "vin": "1HGBH41JXMN109186",
        "year": 2021,
        "make": "Honda",
        "model": "Accord",
        "license_plate": "ABC123",
        "mileage": 45000,
        "full_description": "2021 Honda Accord",
        "photos": []
      }
    ]
  }
}
```

---

### 2.3 Find Vehicle by VIN or License Plate
**POST** `/employee/checkin/find-vehicle`

**Headers:** `Authorization: Bearer {employee_token}`

**Request Body:**
```json
{
  "identifier": "1HGBH41JXMN109186",
  "type": "vin"
}
```
OR
```json
{
  "identifier": "ABC123",
  "type": "license_plate"
}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "vehicle": {
      "id": 1,
      "customer_id": 1,
      "vin": "1HGBH41JXMN109186",
      "year": 2021,
      "make": "Honda",
      "model": "Accord",
      "customer": {
        "id": 1,
        "first_name": "Jane",
        "last_name": "Doe"
      }
    }
  }
}
```

---

### 2.4 Decode VIN
**POST** `/employee/checkin/decode-vin`

**Headers:** `Authorization: Bearer {employee_token}`

**Request Body:**
```json
{
  "vin": "1HGBH41JXMN109186"
}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "year": 2021,
    "make": "Honda",
    "model": "Accord"
  }
}
```

---

### 2.5 Check-In Vehicle
**POST** `/employee/checkin/checkin`

**Headers:** `Authorization: Bearer {employee_token}`

**Request Body:**
```json
{
  "vehicle_id": 1,
  "current_mileage": 45500,
  "service_type": "oil_change",
  "description": "Customer requests oil change and tire rotation",
  "customer_notes": "Customer mentioned squeaking noise from brakes"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Vehicle checked in successfully",
  "data": {
    "service_request": {
      "id": 1,
      "vehicle_id": 1,
      "customer_id": 1,
      "service_type": "oil_change",
      "status": "pending",
      "checked_in_at": "2026-02-01T21:30:00Z"
    },
    "vehicle": {
      "id": 1,
      "mileage": 45500
    }
  }
}
```

---

### 2.6 Upload Vehicle Photo
**POST** `/employee/checkin/upload-photo`

**Headers:**
- `Authorization: Bearer {employee_token}`
- `Content-Type: multipart/form-data`

**Request Body (Form Data):**
```
vehicle_id: 1
photo: [binary file]
photo_type: exterior_front
notes: Front view - minor scratch on bumper
```

**Photo Types:**
- `exterior_front`
- `exterior_rear`
- `exterior_driver`
- `exterior_passenger`
- `tire_front_left`
- `tire_front_right`
- `tire_rear_left`
- `tire_rear_right`
- `damage`
- `odometer`
- `vin_plate`
- `under_hood`
- `inspection`
- `other`

**Response:**
```json
{
  "success": true,
  "message": "Photo uploaded successfully",
  "data": {
    "photo": {
      "id": 1,
      "vehicle_id": 1,
      "photo_type": "exterior_front",
      "file_url": "http://your-domain.com/storage/vehicle_photos/1738445856_1_exterior_front.jpg",
      "file_name": "1738445856_1_exterior_front.jpg",
      "notes": "Front view - minor scratch on bumper"
    }
  }
}
```

---

## 3. WORK ORDER MANAGEMENT (For Mechanics)

### 3.1 Get All Work Orders
**GET** `/employee/work-orders?status=pending`

**Headers:** `Authorization: Bearer {employee_token}`

**Query Parameters:**
- `status` (optional): `pending`, `assigned`, `in_progress`, `completed`, `cancelled`

**Response:**
```json
{
  "success": true,
  "data": {
    "work_orders": [
      {
        "id": 1,
        "vehicle_id": 1,
        "customer_id": 1,
        "service_type": "oil_change",
        "description": "Oil change and tire rotation",
        "status": "pending",
        "checked_in_at": "2026-02-01T21:30:00Z",
        "assigned_technician_id": null,
        "vehicle": {
          "year": 2021,
          "make": "Honda",
          "model": "Accord"
        },
        "customer": {
          "first_name": "Jane",
          "last_name": "Doe",
          "phone": "901-234-5678"
        }
      }
    ]
  }
}
```

---

### 3.2 Get Today's Work Orders
**GET** `/employee/work-orders/today`

**Headers:** `Authorization: Bearer {employee_token}`

**Response:**
```json
{
  "success": true,
  "data": {
    "work_orders": [],
    "count": 5
  }
}
```

---

### 3.3 Get Work Order Details
**GET** `/employee/work-orders/{id}`

**Headers:** `Authorization: Bearer {employee_token}`

**Response:**
```json
{
  "success": true,
  "data": {
    "work_order": {
      "id": 1,
      "vehicle_id": 1,
      "service_type": "oil_change",
      "description": "Oil change and tire rotation",
      "status": "in_progress",
      "vehicle": {
        "id": 1,
        "vin": "1HGBH41JXMN109186",
        "year": 2021,
        "make": "Honda",
        "model": "Accord",
        "mileage": 45500,
        "photos": [],
        "maintenance_records": []
      }
    }
  }
}
```

---

### 3.4 Update Work Order Status
**PATCH** `/employee/work-orders/{id}/status`

**Headers:** `Authorization: Bearer {employee_token}`

**Request Body:**
```json
{
  "status": "in_progress"
}
```

**Status Values:**
- `pending`
- `assigned`
- `in_progress`
- `completed`
- `cancelled`

**Response:**
```json
{
  "success": true,
  "message": "Work order status updated",
  "data": {
    "work_order": {
      "id": 1,
      "status": "in_progress"
    }
  }
}
```

---

### 3.5 Assign Work Order to Technician
**POST** `/employee/work-orders/{id}/assign`

**Headers:** `Authorization: Bearer {employee_token}`

**Request Body:**
```json
{
  "technician_id": 2
}
```

**Response:**
```json
{
  "success": true,
  "message": "Work order assigned successfully"
}
```

---

### 3.6 Add Maintenance Record
**POST** `/employee/work-orders/{id}/maintenance`

**Headers:** `Authorization: Bearer {employee_token}`

**Request Body:**
```json
{
  "service_type": "oil_change",
  "description": "Replaced oil filter and 5W-30 synthetic oil",
  "cost": 45.99,
  "notes": "Used premium synthetic oil as requested"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Maintenance record added successfully",
  "data": {
    "maintenance_record": {
      "id": 1,
      "vehicle_id": 1,
      "service_date": "2026-02-01",
      "service_type": "oil_change",
      "cost": 45.99
    }
  }
}
```

---

## 4. VEHICLE MANAGEMENT

### 4.1 Get All Vehicles
**GET** `/employee/vehicles?customer_id=1`

**Headers:** `Authorization: Bearer {employee_token}`

**Query Parameters:**
- `customer_id` (optional): Filter by customer

---

### 4.2 Create New Vehicle
**POST** `/employee/vehicles`

**Headers:** `Authorization: Bearer {employee_token}`

**Request Body:**
```json
{
  "customer_id": 1,
  "vin": "1HGBH41JXMN109186",
  "year": 2021,
  "make": "Honda",
  "model": "Accord",
  "trim": "EX-L",
  "color": "Silver",
  "license_plate": "ABC123",
  "mileage": 45000,
  "tire_size_front": "225/50R17",
  "tire_size_rear": "225/50R17"
}
```

---

### 4.3 Get Vehicle Details
**GET** `/employee/vehicles/{id}`

**Headers:** `Authorization: Bearer {employee_token}`

**Response:**
```json
{
  "success": true,
  "data": {
    "vehicle": {
      "id": 1,
      "year": 2021,
      "make": "Honda",
      "model": "Accord"
    },
    "maintenance_schedule": []
  }
}
```

---

### 4.4 Get Vehicle Photos
**GET** `/employee/vehicles/{id}/photos`

**Headers:** `Authorization: Bearer {employee_token}`

---

## 5. CUSTOMER ENDPOINTS

### 5.1 Get Customer Profile
**GET** `/customer/profile`

**Headers:** `Authorization: Bearer {customer_token}`

**Response:**
```json
{
  "success": true,
  "data": {
    "customer": {
      "id": 1,
      "first_name": "Jane",
      "last_name": "Doe",
      "email": "jane@example.com",
      "phone": "901-234-5678"
    },
    "stats": {
      "total_spent": 1250.50,
      "visit_count": 12,
      "last_visit": "2026-01-15T10:00:00Z"
    }
  }
}
```

---

### 5.2 Update Customer Profile
**PUT** `/customer/profile`

**Headers:** `Authorization: Bearer {customer_token}`

**Request Body:**
```json
{
  "phone": "901-234-5678",
  "address": "123 New Address St",
  "city": "Memphis",
  "state": "TN",
  "zip_code": "38127"
}
```

---

### 5.3 Change Password
**POST** `/customer/change-password`

**Headers:** `Authorization: Bearer {customer_token}`

**Request Body:**
```json
{
  "current_password": "oldpassword",
  "new_password": "newpassword123",
  "new_password_confirmation": "newpassword123"
}
```

---

### 5.4 Get Customer Vehicles
**GET** `/customer/vehicles`

**Headers:** `Authorization: Bearer {customer_token}`

---

### 5.5 Get Customer Invoices
**GET** `/customer/invoices`

**Headers:** `Authorization: Bearer {customer_token}`

---

## 6. APPOINTMENTS

### 6.1 Get Available Time Slots
**GET** `/customer/appointments/slots/available?date=2026-02-05`

**Headers:** `Authorization: Bearer {customer_token}`

**Response:**
```json
{
  "success": true,
  "data": {
    "available_slots": [
      "08:00",
      "09:00",
      "10:00",
      "11:00",
      "13:00",
      "14:00",
      "15:00",
      "16:00"
    ]
  }
}
```

---

### 6.2 Create Appointment
**POST** `/customer/appointments`

**Headers:** `Authorization: Bearer {customer_token}`

**Request Body:**
```json
{
  "vehicle_id": 1,
  "appointment_date": "2026-02-05",
  "appointment_time": "10:00",
  "service_type": "tire_rotation",
  "description": "Need tire rotation and alignment check"
}
```

---

### 6.3 Get Customer Appointments
**GET** `/customer/appointments`

**Headers:** `Authorization: Bearer {customer_token}`

---

### 6.4 Cancel Appointment
**DELETE** `/customer/appointments/{id}`

**Headers:** `Authorization: Bearer {customer_token}`

---

## Error Responses

All error responses follow this format:

```json
{
  "success": false,
  "message": "Error message here",
  "errors": {
    "field_name": [
      "Validation error message"
    ]
  }
}
```

**Common HTTP Status Codes:**
- `200` - Success
- `201` - Created
- `400` - Bad Request / Validation Error
- `401` - Unauthorized (invalid or missing token)
- `403` - Forbidden (no permission)
- `404` - Not Found
- `422` - Unprocessable Entity (validation failed)
- `500` - Server Error

---

## Testing the API

### Using cURL

**Employee Login:**
```bash
curl -X POST http://your-domain.com/api/auth/employee/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "tech@russell.tires",
    "password": "password",
    "device_name": "Test Device"
  }'
```

**Upload Photo:**
```bash
curl -X POST http://your-domain.com/api/employee/checkin/upload-photo \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -F "vehicle_id=1" \
  -F "photo=@/path/to/photo.jpg" \
  -F "photo_type=exterior_front" \
  -F "notes=Front view"
```

---

## Database Schema Updates

### New Tables:
1. **vehicle_photos** - Stores vehicle check-in photos
2. **service_requests** (updated) - Now includes check-in workflow fields

### New Fields in service_requests:
- `vehicle_id` - Foreign key to vehicles
- `customer_id` - Foreign key to customers
- `description` - Service description
- `customer_notes` - Notes from customer
- `checked_in_at` - Timestamp of check-in
- `checked_in_by` - Employee who checked in the vehicle
- `assigned_technician_id` - Technician assigned to work order

---

## Next Steps for Android Development

1. **Authentication Flow:**
   - Implement login screen for employees and customers
   - Store token securely (EncryptedSharedPreferences)
   - Add token to all API requests

2. **Employee Features:**
   - Customer search interface
   - Vehicle check-in wizard
   - Photo capture and upload
   - Work order management screen

3. **Customer Features:**
   - Vehicle list
   - Service history
   - Appointment booking
   - Invoice viewing

4. **Shared Features:**
   - VIN scanner using CameraX
   - Photo gallery for vehicle images
   - Push notifications for status updates
   - Offline mode with local database

---

## Support

For issues or questions, contact the development team.
