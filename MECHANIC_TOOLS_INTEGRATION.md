# MechanicFlow Pro Integration Guide

## Overview
The MechanicFlow Pro AI-powered tools have been fully integrated into the Russell Tire Management Laravel application as service layer components. Instead of a standalone tool, these capabilities are now available throughout the application via the `MechanicToolsService` class.

---

## Service Architecture

### MechanicToolsService
**Location**: `app/Services/MechanicToolsService.php`

This service provides comprehensive automotive diagnostic and lookup capabilities:

#### Available Methods

##### 1. VIN Decoding
```php
public function decodeVIN(string $vin): array
```
- Decodes 17-character VINs using NHTSA API
- Returns: make, model, year, trim, engine specs, plant location
- **Use Case**: Auto-populate vehicle details during vehicle creation

##### 2. Labor Hour Estimates
```php
public function getLaborEstimate(string $year, string $make, string $model, string $task): array
```
- Returns estimated labor hours for any repair task
- Includes: labor hours (min/max/typical), cost estimates, common parts, repair notes
- **Database**: Built-in library of 15+ common repairs with standard times
- **Use Case**: Generate accurate service quotes on invoices

##### 3. OBD-II Fault Code Diagnosis
```php
public function diagnoseCode(string $code): array
```
- Diagnoses fault codes (P, C, B, U codes)
- Returns: description, system, severity, causes, diagnostic steps, notes
- **Database**: 6+ most common codes pre-loaded (P0300, P0420, P0171, P0455, P0101, P0128)
- **Use Case**: Assist technicians with diagnostic procedures

##### 4. Nearby Shop Finder
```php
public function findNearbyShops(float $lat, float $lng, string $query): array
```
- Uses OpenStreetMap/Nominatim API (free)
- Returns nearby specialty shops sorted by distance
- **Use Case**: Find parts suppliers, specialty shops, machine shops

##### 5. Vehicle Makes & Models
```php
public function fetchMakes(): array
public function fetchModels(string $make): array
```
- Fetches from NHTSA database
- Normalizes common aliases (CHEVY → CHEVROLET, VW → VOLKSWAGEN)
- **Use Case**: Populate dropdowns in forms

---

## Controller Integration

### 1. VehicleController
**File**: `app/Http/Controllers/VehicleController.php`

**VIN Decoder Integration**:
```php
public function decodeVin(Request $request, MechanicToolsService $tools)
{
    $decoded = $tools->decodeVIN($request->vin);
    return response()->json($decoded);
}
```

**Usage in Forms**:
- Vehicle creation form includes VIN decoder
- AJAX call to `/api/vehicles/decode-vin`
- Auto-fills: make, model, year, trim, engine

---

### 2. InvoiceController
**File**: `app/Http/Controllers/InvoiceController.php`

**Labor Estimate Integration**:
```php
public function getLaborEstimate(Request $request, MechanicToolsService $tools)
{
    $vehicle = Vehicle::findOrFail($request->vehicle_id);
    $estimate = $tools->getLaborEstimate(
        $vehicle->year,
        $vehicle->make,
        $vehicle->model,
        $request->task
    );
    return response()->json($estimate);
}
```

**Usage in Invoicing**:
- When adding labor items to invoices
- AJAX call with vehicle ID + service description
- Returns labor hours + estimated cost
- Can adjust based on shop's labor rate

---

### 3. MechanicToolsController
**File**: `app/Http/Controllers/MechanicToolsController.php`

Dedicated API controller providing endpoints for:
- VIN decoding
- Labor estimates
- Fault code diagnosis
- Nearby shop search
- Make/model lists

---

## API Endpoints

All endpoints are under `/api/mechanic-tools/`:

### POST `/api/mechanic-tools/decode-vin`
**Request**:
```json
{
  "vin": "1HGBH41JXMN109186"
}
```
**Response**:
```json
{
  "make": "Honda",
  "model": "Civic",
  "year": "2022",
  "trim": "EX",
  "engine": "1.5L 4cyl",
  "body_class": "Sedan",
  "fuel_type": "Gasoline"
}
```

### POST `/api/mechanic-tools/labor-estimate`
**Request**:
```json
{
  "year": 2022,
  "make": "Honda",
  "model": "Civic",
  "task": "Front brake pads and rotors"
}
```
**Response**:
```json
{
  "task": "Front brake pads and rotors",
  "vehicle": "2022 Honda Civic",
  "labor_hours_min": 1.5,
  "labor_hours_max": 3.0,
  "labor_hours_typical": 2.0,
  "estimated_cost": {
    "min": 142.50,
    "max": 285.00,
    "typical": 190.00
  },
  "common_parts": [
    {"name": "Brake Pads", "qty": "1 set (4 pads)", "type": "part"},
    {"name": "Brake Rotors", "qty": "2", "type": "part"},
    {"name": "Brake Fluid", "qty": "1 bottle", "type": "fluid"}
  ],
  "notes": "Torque lug nuts to spec. Bed in brakes with 30-40 light stops."
}
```

### POST `/api/mechanic-tools/diagnose-code`
**Request**:
```json
{
  "code": "P0300"
}
```
**Response**:
```json
{
  "code": "P0300",
  "description": "Random/Multiple Cylinder Misfire Detected",
  "system": "Ignition System / Fuel System",
  "severity": "High",
  "common_causes": [
    "Faulty spark plugs or ignition coils",
    "Fuel delivery issues",
    "Vacuum leaks",
    "Low compression"
  ],
  "diagnosis_steps": [
    "Check for additional codes",
    "Inspect spark plugs and wires",
    "Test ignition coils",
    "Check fuel pressure"
  ],
  "notes": "Can cause catalytic converter damage if driven extensively"
}
```

### POST `/api/mechanic-tools/nearby-shops`
**Request**:
```json
{
  "lat": 40.7128,
  "lng": -74.0060,
  "query": "transmission specialist"
}
```

### GET `/api/mechanic-tools/makes`
Returns array of common vehicle makes

### GET `/api/mechanic-tools/models?make=Honda`
Returns array of models for specified make

---

## Frontend Integration Examples

### JavaScript - VIN Decoder
```javascript
// In vehicle create/edit form
document.getElementById('vin-input').addEventListener('blur', async function() {
    const vin = this.value;
    if (vin.length === 17) {
        const response = await fetch('/api/mechanic-tools/decode-vin', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ vin })
        });

        const data = await response.json();
        document.getElementById('make').value = data.make;
        document.getElementById('model').value = data.model;
        document.getElementById('year').value = data.year;
    }
});
```

### JavaScript - Labor Estimate
```javascript
// In invoice item form
document.getElementById('get-estimate-btn').addEventListener('click', async function() {
    const vehicleId = document.getElementById('vehicle-id').value;
    const task = document.getElementById('task-description').value;

    const response = await fetch('/api/mechanic-tools/labor-estimate', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ vehicle_id: vehicleId, task })
    });

    const estimate = await response.json();
    document.getElementById('labor-hours').value = estimate.labor_hours_typical;
    document.getElementById('estimated-cost').textContent = `$${estimate.estimated_cost.typical.toFixed(2)}`;

    // Display parts list
    const partsList = estimate.common_parts.map(p =>
        `<li>${p.name} (${p.qty})</li>`
    ).join('');
    document.getElementById('suggested-parts').innerHTML = partsList;
});
```

---

## Configuration

### Environment Variables
Add to `.env`:
```env
# Optional: Gemini AI for enhanced features
GEMINI_API_KEY=your_key_here
GEMINI_MODEL=gemini-2.0-flash-exp
```

**Note**: The service works WITHOUT Gemini API by using:
- NHTSA VIN Decoder (free)
- Built-in labor time database
- Built-in OBD-II code database
- OpenStreetMap for location services

Gemini API is **optional** for enhanced AI capabilities.

### Configuration File
**File**: `config/services.php`
```php
'gemini' => [
    'api_key' => env('GEMINI_API_KEY'),
    'model' => env('GEMINI_MODEL', 'gemini-2.0-flash-exp'),
],
```

---

## Workflow Integration Examples

### 1. Vehicle Creation Workflow
1. Customer brings vehicle → Enter VIN
2. System calls `decodeVIN()` → Auto-fills vehicle details
3. Technician verifies/adjusts details
4. Save vehicle to database

### 2. Service Estimate Workflow
1. Select customer vehicle
2. Enter service description (e.g., "oil change")
3. System calls `getLaborEstimate()` → Returns 0.5 hours @ $95/hr = $47.50
4. Add parts from suggested list
5. Generate quote for customer

### 3. Diagnostic Workflow
1. Scan vehicle → Get fault code (e.g., P0420)
2. Technician enters code into system
3. System calls `diagnoseCode()` → Returns diagnosis info
4. Technician follows diagnostic steps
5. Add repair recommendations to work order

### 4. Parts Sourcing Workflow
1. Need specialty part (e.g., "BMW differential specialist")
2. System calls `findNearbyShops()` with current location
3. Returns top 5 nearby shops sorted by distance
4. Technician contacts closest supplier

---

## Database Schema Integration

### Vehicles Table Enhancement
The service integrates with existing `vehicles` table:
- `vin` field used for decoding
- `make`, `model`, `year` auto-populated from VIN
- No schema changes required

### Invoices/Services Integration
Labor estimates can populate:
- `labor_hours` field
- `labor_cost` calculated field
- Suggested parts added as invoice items

---

## Benefits of Service Integration

### For Technicians
- ✅ Instant VIN decoding saves data entry time
- ✅ Standardized labor hour estimates ensure consistency
- ✅ Fault code lookup assists diagnostics
- ✅ Parts sourcing locator saves phone calls

### For Service Advisors
- ✅ Faster quote generation
- ✅ Accurate labor hour estimates
- ✅ Professional parts recommendations
- ✅ Consistent pricing across all jobs

### For Shop Owners
- ✅ Reduced estimation time = more throughput
- ✅ Consistent labor rates prevent undercharging
- ✅ Professional appearance increases customer trust
- ✅ Data-driven pricing decisions

### For Customers
- ✅ Faster service quotes
- ✅ Transparent pricing with detailed breakdowns
- ✅ Professional documentation
- ✅ Confidence in accurate diagnostics

---

## Extensibility

The service layer architecture allows easy expansion:

### Adding New Features
```php
// In MechanicToolsService.php
public function getTireSizeRecommendation(Vehicle $vehicle): array
{
    // Custom logic
    return ['size' => '225/50R17', 'options' => [...]];
}
```

### Adding External APIs
```php
// Integrate third-party parts pricing API
public function getPartsPricing(string $partNumber): array
{
    $response = Http::get("https://parts-api.com/price/{$partNumber}");
    return $response->json();
}
```

### Custom Business Logic
```php
// Apply shop-specific markup
public function calculateCustomerPrice(float $cost, string $category): float
{
    $markup = match($category) {
        'tires' => 1.25,
        'parts' => 1.30,
        'fluids' => 1.35,
        default => 1.28
    };
    return $cost * $markup;
}
```

---

## Testing

### Manual Testing
```bash
php artisan tinker

# Test VIN decoder
$tools = app(\App\Services\MechanicToolsService::class);
$result = $tools->decodeVIN('1HGBH41JXMN109186');
print_r($result);

# Test labor estimate
$estimate = $tools->getLaborEstimate(2022, 'Honda', 'Civic', 'oil change');
print_r($estimate);

# Test code diagnosis
$diagnosis = $tools->diagnoseCode('P0300');
print_r($diagnosis);
```

### API Testing with cURL
```bash
# Test VIN decoder
curl -X POST http://localhost:8000/api/mechanic-tools/decode-vin \
  -H "Content-Type: application/json" \
  -d '{"vin":"1HGBH41JXMN109186"}'

# Test labor estimate
curl -X POST http://localhost:8000/api/mechanic-tools/labor-estimate \
  -H "Content-Type: application/json" \
  -d '{"year":2022,"make":"Honda","model":"Civic","task":"brake pads"}'
```

---

## Future Enhancements

### Planned Features
- [ ] Image-based damage detection using AI vision
- [ ] Predictive maintenance scheduling
- [ ] Parts inventory integration with supplier APIs
- [ ] Customer notification system for service reminders
- [ ] Mobile app integration
- [ ] Real-time parts pricing from multiple suppliers
- [ ] Automated work order generation
- [ ] Fleet management features for commercial customers

### AI Enhancements (with Gemini API)
- [ ] Natural language service descriptions → automatic labor lookup
- [ ] Photo-based damage assessment
- [ ] Predictive failure analysis from historical data
- [ ] Automated technical documentation generation

---

## Troubleshooting

### VIN Decoder Not Working
- Check NHTSA API is accessible: `https://vpic.nhtsa.dot.gov/api/`
- Verify VIN is exactly 17 characters
- Check for special characters in VIN

### Labor Estimates Seem Inaccurate
- Estimates are based on industry standard times
- Adjust for your shop's labor rate in configuration
- Consider vehicle condition multiplier (rusty bolts, difficult access)
- Add custom entries to labor database for specialty work

### Nearby Shops Not Found
- Verify geolocation permissions granted
- Check OpenStreetMap API accessibility
- Try broader search terms

---

## Support & Documentation

- **Service Class**: `app/Services/MechanicToolsService.php`
- **API Controller**: `app/Http/Controllers/MechanicToolsController.php`
- **Routes**: `routes/web.php` (search for "mechanic-tools")
- **Configuration**: `config/services.php`

For questions or custom integration needs, consult the development team.

---

**Last Updated**: January 2026
**Version**: 1.0
**Integration Status**: ✅ Fully Operational
