<!-- AI Tools Widget -->
<div class="card border-primary shadow-sm mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">
            <i class="bi bi-robot me-2"></i>AI Diagnostic & Repair Assistant
            <span class="badge bg-light text-primary ms-2">POWERED BY GEMINI</span>
        </h5>
    </div>
    <div class="card-body">
        <!-- Tabs Navigation -->
        <ul class="nav nav-tabs mb-3" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#aiDiagnostics" type="button">
                    <i class="bi bi-bug-fill"></i> DTC Diagnosis
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#aiLabor" type="button">
                    <i class="bi bi-tools"></i> Labor & Parts
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#aiVideos" type="button">
                    <i class="bi bi-play-circle"></i> Repair Videos
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#aiSchematic" type="button">
                    <i class="bi bi-diagram-3"></i> Schematic
                </button>
            </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content">
            <!-- DTC Diagnosis Tab -->
            <div class="tab-pane fade show active" id="aiDiagnostics" role="tabpanel">
                <form id="aiDiagnosticsForm">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">DTC Code <span class="text-danger">*</span></label>
                            <select class="form-select" id="dtcCode" required>
                                <option value="">Select or type code...</option>
                                <optgroup label="Common Powertrain Codes">
                                    <option value="P0300">P0300 - Random/Multiple Cylinder Misfire</option>
                                    <option value="P0301">P0301 - Cylinder 1 Misfire</option>
                                    <option value="P0420">P0420 - Catalyst Efficiency Below Threshold</option>
                                    <option value="P0171">P0171 - System Too Lean (Bank 1)</option>
                                    <option value="P0455">P0455 - EVAP System Large Leak</option>
                                    <option value="P0101">P0101 - MAF Sensor Circuit Range/Performance</option>
                                    <option value="P0128">P0128 - Coolant Temperature Below Thermostat</option>
                                    <option value="P0442">P0442 - EVAP System Small Leak</option>
                                    <option value="P0440">P0440 - EVAP System Malfunction</option>
                                    <option value="P0172">P0172 - System Too Rich (Bank 1)</option>
                                </optgroup>
                                <optgroup label="Transmission Codes">
                                    <option value="P0700">P0700 - Transmission Control System Malfunction</option>
                                    <option value="P0730">P0730 - Incorrect Gear Ratio</option>
                                </optgroup>
                                <optgroup label="Sensor Codes">
                                    <option value="P0135">P0135 - O2 Sensor Heater Circuit (Bank 1)</option>
                                    <option value="P0420">P0420 - Catalyst System Efficiency</option>
                                </optgroup>
                            </select>
                            <small class="text-muted">Select common code or type custom</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Vehicle (Optional)</label>
                            <input type="text" class="form-control" id="dtcVehicle" placeholder="e.g., 2020 Honda Accord">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Diagnose Code
                    </button>
                </form>
                <div id="aiDiagnosticsResult" class="mt-3"></div>
            </div>

            <!-- Labor & Parts Tab -->
            <div class="tab-pane fade" id="aiLabor" role="tabpanel">
                <form id="aiLaborForm">
                    <div class="row mb-3">
                        <div class="col-md-2">
                            <label class="form-label">Year <span class="text-danger">*</span></label>
                            <select class="form-select" id="laborYear" required>
                                <option value="">Year</option>
                                @for($y = date('Y'); $y >= 1990; $y--)
                                    <option value="{{ $y }}">{{ $y }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Make <span class="text-danger">*</span></label>
                            <select class="form-select" id="laborMake" required>
                                <option value="">Select Make</option>
                                <option value="Ford">Ford</option>
                                <option value="Chevrolet">Chevrolet</option>
                                <option value="Toyota">Toyota</option>
                                <option value="Honda">Honda</option>
                                <option value="Nissan">Nissan</option>
                                <option value="Jeep">Jeep</option>
                                <option value="RAM">RAM</option>
                                <option value="GMC">GMC</option>
                                <option value="Dodge">Dodge</option>
                                <option value="Chrysler">Chrysler</option>
                                <option value="Hyundai">Hyundai</option>
                                <option value="Kia">Kia</option>
                                <option value="Subaru">Subaru</option>
                                <option value="Mazda">Mazda</option>
                                <option value="Volkswagen">Volkswagen</option>
                                <option value="BMW">BMW</option>
                                <option value="Mercedes-Benz">Mercedes-Benz</option>
                                <option value="Audi">Audi</option>
                                <option value="Lexus">Lexus</option>
                                <option value="Acura">Acura</option>
                                <option value="Infiniti">Infiniti</option>
                                <option value="Cadillac">Cadillac</option>
                                <option value="Buick">Buick</option>
                                <option value="Tesla">Tesla</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Model <span class="text-danger">*</span></label>
                            <select class="form-select" id="laborModel" required>
                                <option value="">Select Model</option>
                                <optgroup label="Ford">
                                    <option value="F-150">F-150</option>
                                    <option value="Mustang">Mustang</option>
                                    <option value="Explorer">Explorer</option>
                                    <option value="Escape">Escape</option>
                                    <option value="Edge">Edge</option>
                                </optgroup>
                                <optgroup label="Chevrolet">
                                    <option value="Silverado">Silverado</option>
                                    <option value="Equinox">Equinox</option>
                                    <option value="Malibu">Malibu</option>
                                    <option value="Tahoe">Tahoe</option>
                                    <option value="Camaro">Camaro</option>
                                </optgroup>
                                <optgroup label="Toyota">
                                    <option value="Camry">Camry</option>
                                    <option value="Corolla">Corolla</option>
                                    <option value="RAV4">RAV4</option>
                                    <option value="Highlander">Highlander</option>
                                    <option value="Tacoma">Tacoma</option>
                                    <option value="Tundra">Tundra</option>
                                </optgroup>
                                <optgroup label="Honda">
                                    <option value="Accord">Accord</option>
                                    <option value="Civic">Civic</option>
                                    <option value="CR-V">CR-V</option>
                                    <option value="Pilot">Pilot</option>
                                    <option value="Odyssey">Odyssey</option>
                                </optgroup>
                                <optgroup label="Nissan">
                                    <option value="Altima">Altima</option>
                                    <option value="Sentra">Sentra</option>
                                    <option value="Rogue">Rogue</option>
                                    <option value="Pathfinder">Pathfinder</option>
                                    <option value="Maxima">Maxima</option>
                                </optgroup>
                                <optgroup label="Jeep">
                                    <option value="Wrangler">Wrangler</option>
                                    <option value="Grand Cherokee">Grand Cherokee</option>
                                    <option value="Cherokee">Cherokee</option>
                                    <option value="Compass">Compass</option>
                                </optgroup>
                                <optgroup label="RAM">
                                    <option value="1500">1500</option>
                                    <option value="2500">2500</option>
                                    <option value="3500">3500</option>
                                </optgroup>
                                <optgroup label="GMC">
                                    <option value="Sierra">Sierra</option>
                                    <option value="Terrain">Terrain</option>
                                    <option value="Acadia">Acadia</option>
                                    <option value="Yukon">Yukon</option>
                                </optgroup>
                                <optgroup label="Dodge">
                                    <option value="Charger">Charger</option>
                                    <option value="Challenger">Challenger</option>
                                    <option value="Durango">Durango</option>
                                </optgroup>
                                <optgroup label="Hyundai">
                                    <option value="Elantra">Elantra</option>
                                    <option value="Sonata">Sonata</option>
                                    <option value="Tucson">Tucson</option>
                                    <option value="Santa Fe">Santa Fe</option>
                                </optgroup>
                                <optgroup label="Kia">
                                    <option value="Forte">Forte</option>
                                    <option value="Optima">Optima</option>
                                    <option value="Sportage">Sportage</option>
                                    <option value="Sorento">Sorento</option>
                                </optgroup>
                                <optgroup label="Subaru">
                                    <option value="Outback">Outback</option>
                                    <option value="Forester">Forester</option>
                                    <option value="Impreza">Impreza</option>
                                    <option value="Crosstrek">Crosstrek</option>
                                </optgroup>
                                <optgroup label="Mazda">
                                    <option value="Mazda3">Mazda3</option>
                                    <option value="Mazda6">Mazda6</option>
                                    <option value="CX-5">CX-5</option>
                                    <option value="CX-9">CX-9</option>
                                </optgroup>
                                <optgroup label="BMW">
                                    <option value="3 Series">3 Series</option>
                                    <option value="5 Series">5 Series</option>
                                    <option value="X3">X3</option>
                                    <option value="X5">X5</option>
                                </optgroup>
                                <optgroup label="Mercedes-Benz">
                                    <option value="C-Class">C-Class</option>
                                    <option value="E-Class">E-Class</option>
                                    <option value="GLE">GLE</option>
                                    <option value="GLC">GLC</option>
                                </optgroup>
                                <optgroup label="Audi">
                                    <option value="A4">A4</option>
                                    <option value="A6">A6</option>
                                    <option value="Q5">Q5</option>
                                    <option value="Q7">Q7</option>
                                </optgroup>
                                <optgroup label="Lexus">
                                    <option value="ES">ES</option>
                                    <option value="RX">RX</option>
                                    <option value="NX">NX</option>
                                    <option value="IS">IS</option>
                                </optgroup>
                                <optgroup label="Tesla">
                                    <option value="Model 3">Model 3</option>
                                    <option value="Model Y">Model Y</option>
                                    <option value="Model S">Model S</option>
                                    <option value="Model X">Model X</option>
                                </optgroup>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Repair Task <span class="text-danger">*</span></label>
                            <select class="form-select" id="laborTask" required>
                                <option value="">Select Task</option>
                                <optgroup label="Oil & Fluids">
                                    <option value="Oil Change">Oil Change</option>
                                    <option value="Transmission Fluid Change">Transmission Fluid Change</option>
                                    <option value="Coolant Flush">Coolant Flush</option>
                                    <option value="Power Steering Fluid">Power Steering Fluid</option>
                                    <option value="Differential Fluid">Differential Fluid</option>
                                </optgroup>
                                <optgroup label="Brakes">
                                    <option value="Front Brake Pads">Front Brake Pads</option>
                                    <option value="Rear Brake Pads">Rear Brake Pads</option>
                                    <option value="Front Brake Pads & Rotors">Front Brake Pads & Rotors</option>
                                    <option value="Rear Brake Pads & Rotors">Rear Brake Pads & Rotors</option>
                                    <option value="Brake Fluid Flush">Brake Fluid Flush</option>
                                </optgroup>
                                <optgroup label="Tires & Alignment">
                                    <option value="Tire Rotation">Tire Rotation</option>
                                    <option value="Tire Replacement">Tire Replacement (4 tires)</option>
                                    <option value="Wheel Alignment">Wheel Alignment</option>
                                    <option value="Tire Balance">Tire Balance</option>
                                </optgroup>
                                <optgroup label="Engine">
                                    <option value="Spark Plugs">Spark Plugs Replacement</option>
                                    <option value="Air Filter">Air Filter Replacement</option>
                                    <option value="Cabin Filter">Cabin Air Filter</option>
                                    <option value="Timing Belt">Timing Belt Replacement</option>
                                    <option value="Water Pump">Water Pump Replacement</option>
                                    <option value="Alternator">Alternator Replacement</option>
                                    <option value="Starter">Starter Replacement</option>
                                </optgroup>
                                <optgroup label="Battery & Electrical">
                                    <option value="Battery Replacement">Battery Replacement</option>
                                    <option value="Headlight Bulb">Headlight Bulb Replacement</option>
                                    <option value="Wiper Blades">Wiper Blade Replacement</option>
                                </optgroup>
                                <optgroup label="Suspension & Steering">
                                    <option value="Shock Absorbers">Shock Absorber Replacement</option>
                                    <option value="Struts">Strut Replacement</option>
                                    <option value="Control Arms">Control Arm Replacement</option>
                                    <option value="Ball Joints">Ball Joint Replacement</option>
                                </optgroup>
                                <optgroup label="Major Services">
                                    <option value="Transmission Rebuild">Transmission Rebuild</option>
                                    <option value="Engine Replacement">Engine Replacement</option>
                                    <option value="Clutch Replacement">Clutch Replacement</option>
                                    <option value="Head Gasket">Head Gasket Replacement</option>
                                </optgroup>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Get Labor & Parts Info
                    </button>
                </form>
                <div id="aiLaborResult" class="mt-3"></div>
            </div>

            <!-- Repair Videos Tab -->
            <div class="tab-pane fade" id="aiVideos" role="tabpanel">
                <form id="aiVideosForm">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Vehicle <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="videoVehicle" placeholder="e.g., 2020 Honda Accord" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Repair Task <span class="text-danger">*</span></label>
                            <select class="form-select" id="videoTask" required>
                                <option value="">Select Task</option>
                                <option value="Oil Change">Oil Change</option>
                                <option value="Brake Pad Replacement">Brake Pad Replacement</option>
                                <option value="Air Filter Replacement">Air Filter Replacement</option>
                                <option value="Spark Plug Replacement">Spark Plug Replacement</option>
                                <option value="Battery Replacement">Battery Replacement</option>
                                <option value="Alternator Replacement">Alternator Replacement</option>
                                <option value="Starter Replacement">Starter Replacement</option>
                                <option value="Timing Belt Replacement">Timing Belt Replacement</option>
                                <option value="Water Pump Replacement">Water Pump Replacement</option>
                                <option value="Headlight Bulb Replacement">Headlight Bulb Replacement</option>
                                <option value="Transmission Service">Transmission Service</option>
                                <option value="Coolant Flush">Coolant Flush</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Find Videos
                    </button>
                </form>
                <div id="aiVideosResult" class="mt-3"></div>
            </div>

            <!-- Schematic Tab -->
            <div class="tab-pane fade" id="aiSchematic" role="tabpanel">
                <form id="aiSchematicForm">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Vehicle <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="schematicVehicle" placeholder="e.g., 2020 Honda Accord" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Component/Assembly <span class="text-danger">*</span></label>
                            <select class="form-select" id="schematicTask" required>
                                <option value="">Select Component</option>
                                <optgroup label="Engine Components">
                                    <option value="Engine Block Assembly">Engine Block Assembly</option>
                                    <option value="Cylinder Head">Cylinder Head</option>
                                    <option value="Timing Belt System">Timing Belt System</option>
                                    <option value="Alternator">Alternator</option>
                                    <option value="Starter Motor">Starter Motor</option>
                                </optgroup>
                                <optgroup label="Brake System">
                                    <option value="Front Brake Assembly">Front Brake Assembly</option>
                                    <option value="Rear Brake Assembly">Rear Brake Assembly</option>
                                    <option value="Brake Caliper">Brake Caliper</option>
                                </optgroup>
                                <optgroup label="Suspension">
                                    <option value="Front Suspension">Front Suspension</option>
                                    <option value="Rear Suspension">Rear Suspension</option>
                                    <option value="Shock Absorber">Shock Absorber</option>
                                    <option value="Strut Assembly">Strut Assembly</option>
                                </optgroup>
                                <optgroup label="Transmission">
                                    <option value="Transmission Assembly">Transmission Assembly</option>
                                    <option value="Clutch Assembly">Clutch Assembly</option>
                                </optgroup>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-image"></i> Generate Schematic
                    </button>
                    <p class="text-muted small mt-2">
                        <i class="bi bi-info-circle"></i> AI will generate a technical exploded-view diagram (may take 30-60 seconds)
                    </p>
                </form>
                <div id="aiSchematicResult" class="mt-3"></div>
            </div>
        </div>
    </div>
</div>

<!-- AI Tools JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-populate vehicle information from service details
    function populateVehicleFields() {
        const vehicleSelect = document.getElementById('vehicle_id');
        const laborYear = document.getElementById('laborYear');
        const laborMake = document.getElementById('laborMake');
        const laborModel = document.getElementById('laborModel');

        if (vehicleSelect) {
            const selectedOption = vehicleSelect.options[vehicleSelect.selectedIndex];
            if (selectedOption && selectedOption.value) {
                const vehicleText = selectedOption.text;

                // Extract year, make, model from the text format: "YEAR MAKE MODEL - VIN"
                const match = vehicleText.match(/(\d{4})\s+([A-Za-z-]+)\s+([A-Za-z0-9-]+)/);

                if (match) {
                    const year = match[1];
                    const make = match[2];
                    const model = match[3];
                    const fullVehicle = `${year} ${make} ${model}`;

                    // Populate DTC Diagnosis vehicle field
                    const dtcVehicle = document.getElementById('dtcVehicle');
                    if (dtcVehicle) dtcVehicle.value = fullVehicle;

                    // Populate Labor & Parts fields and make them read-only
                    if (laborYear) {
                        laborYear.value = year;
                        laborYear.disabled = true;
                        laborYear.style.backgroundColor = '#e9ecef';
                    }

                    if (laborMake) {
                        // Try to find matching make option (case-insensitive)
                        const makeOptions = laborMake.options;
                        let makeFound = false;
                        for (let i = 0; i < makeOptions.length; i++) {
                            if (makeOptions[i].value.toLowerCase() === make.toLowerCase()) {
                                laborMake.value = makeOptions[i].value;
                                makeFound = true;
                                break;
                            }
                        }
                        // If exact match not found, try partial match
                        if (!makeFound) {
                            for (let i = 0; i < makeOptions.length; i++) {
                                if (makeOptions[i].value.toLowerCase().includes(make.toLowerCase()) ||
                                    make.toLowerCase().includes(makeOptions[i].value.toLowerCase())) {
                                    laborMake.value = makeOptions[i].value;
                                    break;
                                }
                            }
                        }
                        laborMake.disabled = true;
                        laborMake.style.backgroundColor = '#e9ecef';
                    }

                    if (laborModel) {
                        // Try to find matching model in dropdown
                        const modelOptions = laborModel.options;
                        for (let i = 0; i < modelOptions.length; i++) {
                            if (modelOptions[i].value.toLowerCase() === model.toLowerCase()) {
                                laborModel.value = modelOptions[i].value;
                                break;
                            }
                        }
                        laborModel.disabled = true;
                        laborModel.style.backgroundColor = '#e9ecef';
                    }

                    // Populate Video fields
                    const videoVehicle = document.getElementById('videoVehicle');
                    if (videoVehicle) videoVehicle.value = fullVehicle;

                    // Populate Schematic fields
                    const schematicVehicle = document.getElementById('schematicVehicle');
                    if (schematicVehicle) schematicVehicle.value = fullVehicle;
                }
            } else {
                // No vehicle selected - enable the fields
                if (laborYear) {
                    laborYear.disabled = false;
                    laborYear.style.backgroundColor = '';
                    laborYear.value = '';
                }
                if (laborMake) {
                    laborMake.disabled = false;
                    laborMake.style.backgroundColor = '';
                    laborMake.value = '';
                }
                if (laborModel) {
                    laborModel.disabled = false;
                    laborModel.style.backgroundColor = '';
                    laborModel.value = '';
                }
            }
        }
    }

    // Populate on page load
    populateVehicleFields();

    // Listen for vehicle selection changes
    const vehicleSelect = document.getElementById('vehicle_id');
    if (vehicleSelect) {
        vehicleSelect.addEventListener('change', populateVehicleFields);
    }

    // Sync service type with AI labor task selection
    const laborTaskSelect = document.getElementById('laborTask');
    const serviceTypeSelect = document.getElementById('service_type');

    if (laborTaskSelect && serviceTypeSelect) {
        laborTaskSelect.addEventListener('change', function() {
            if (this.value) {
                serviceTypeSelect.value = this.value;
            }
        });

        serviceTypeSelect.addEventListener('change', function() {
            if (this.value && laborTaskSelect) {
                // Try to match the value in labor task dropdown
                const options = laborTaskSelect.options;
                for (let i = 0; i < options.length; i++) {
                    if (options[i].value === this.value) {
                        laborTaskSelect.value = this.value;
                        break;
                    }
                }
            }
        });
    }

    // Make DTC code select editable
    const dtcCodeSelect = document.getElementById('dtcCode');
    dtcCodeSelect.addEventListener('change', function() {
        if (this.value === '') {
            const customCode = prompt('Enter custom DTC code:');
            if (customCode) {
                const option = document.createElement('option');
                option.value = customCode;
                option.text = customCode;
                option.selected = true;
                this.add(option);
            }
        }
    });

    // DTC Diagnostics
    document.getElementById('aiDiagnosticsForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const resultDiv = document.getElementById('aiDiagnosticsResult');
        resultDiv.innerHTML = '<div class="alert alert-info"><i class="bi bi-hourglass-split"></i> Analyzing code with AI...</div>';

        try {
            const response = await fetch('{{ route("api.ai-tools.diagnose-code") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    code: document.getElementById('dtcCode').value,
                    vehicle: document.getElementById('dtcVehicle').value
                })
            });

            const data = await response.json();

            if (data.explanation) {
                let html = `
                    <div class="alert alert-success border-0">
                        <h5 class="alert-heading"><i class="bi bi-check-circle"></i> Code: ${data.code}</h5>
                        <div class="mt-3" id="diagnosticText">${formatText(data.explanation)}</div>
                `;

                if (data.sources && data.sources.length > 0) {
                    html += '<hr><h6>Sources:</h6><ul class="mb-0">';
                    data.sources.forEach(source => {
                        html += `<li><a href="${source.uri}" target="_blank">${source.title}</a></li>`;
                    });
                    html += '</ul>';
                }

                html += '<hr><button type="button" class="btn btn-success btn-sm" onclick="addDiagnosticToJob(\'' + data.code + '\')"><i class="bi bi-plus-circle"></i> Add to Job Notes</button>';
                html += '</div>';
                resultDiv.innerHTML = html;
            }
        } catch (error) {
            resultDiv.innerHTML = '<div class="alert alert-danger">Error: ' + error.message + '</div>';
        }
    });

    // Labor & Parts
    document.getElementById('aiLaborForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const resultDiv = document.getElementById('aiLaborResult');
        resultDiv.innerHTML = '<div class="alert alert-info"><i class="bi bi-hourglass-split"></i> Searching for labor and parts information...</div>';

        try {
            const response = await fetch('{{ route("api.ai-tools.labor-parts") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    year: document.getElementById('laborYear').value,
                    make: document.getElementById('laborMake').value,
                    model: document.getElementById('laborModel').value,
                    task: document.getElementById('laborTask').value
                })
            });

            const data = await response.json();

            if (data.text) {
                let html = `
                    <div class="alert alert-success border-0">
                        <div id="laborPartsText">${formatText(data.text)}</div>
                `;

                if (data.sources && data.sources.length > 0) {
                    html += '<hr><h6>Sources:</h6><ul class="mb-0">';
                    data.sources.forEach(source => {
                        html += `<li><a href="${source.uri}" target="_blank">${source.title}</a></li>`;
                    });
                    html += '</ul>';
                }

                html += '<hr><div class="d-flex gap-2">';
                html += '<button type="button" class="btn btn-success btn-sm" onclick="addLaborPartsToJob()"><i class="bi bi-plus-circle"></i> Add to Job Description</button>';
                html += '<button type="button" class="btn btn-primary btn-sm" onclick="addLaborPartsToEstimate()"><i class="bi bi-cart-plus-fill"></i> Add to Estimate</button>';
                html += '</div></div>';
                resultDiv.innerHTML = html;
            }
        } catch (error) {
            resultDiv.innerHTML = '<div class="alert alert-danger">Error: ' + error.message + '</div>';
        }
    });

    // Repair Videos
    document.getElementById('aiVideosForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const resultDiv = document.getElementById('aiVideosResult');
        resultDiv.innerHTML = '<div class="alert alert-info"><i class="bi bi-hourglass-split"></i> Finding repair videos...</div>';

        try {
            const response = await fetch('{{ route("api.ai-tools.repair-videos") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    vehicle: document.getElementById('videoVehicle').value,
                    task: document.getElementById('videoTask').value
                })
            });

            const data = await response.json();

            if (data.videos && data.videos.length > 0) {
                let html = '<div class="alert alert-success border-0"><h6>Found Repair Videos:</h6><ul class="mb-0">';
                data.videos.forEach(video => {
                    html += `<li><a href="${video.uri}" target="_blank"><i class="bi bi-youtube"></i> ${video.title}</a></li>`;
                });
                html += '</ul><hr><button type="button" class="btn btn-success btn-sm" onclick="addVideosToJob()"><i class="bi bi-plus-circle"></i> Add Video Links to Job Notes</button></div>';
                resultDiv.innerHTML = html;
            } else {
                resultDiv.innerHTML = '<div class="alert alert-warning">No videos found. Try different search terms.</div>';
            }
        } catch (error) {
            resultDiv.innerHTML = '<div class="alert alert-danger">Error: ' + error.message + '</div>';
        }
    });

    // Schematic Generation
    document.getElementById('aiSchematicForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const resultDiv = document.getElementById('aiSchematicResult');
        resultDiv.innerHTML = '<div class="alert alert-info"><i class="bi bi-hourglass-split"></i> Generating technical schematic... This may take 30-60 seconds...</div>';

        try {
            const response = await fetch('{{ route("api.ai-tools.generate-schematic") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    vehicle: document.getElementById('schematicVehicle').value,
                    task: document.getElementById('schematicTask').value
                })
            });

            const data = await response.json();

            if (data.image) {
                if (data.image.startsWith('text:')) {
                    // Text description instead of image
                    const description = data.image.substring(5);
                    resultDiv.innerHTML = `
                        <div class="alert alert-success border-0">
                            <h6>Component Description:</h6>
                            <div id="schematicText">${formatText(description)}</div>
                            <hr>
                            <button type="button" class="btn btn-success btn-sm" onclick="addSchematicToJob()">
                                <i class="bi bi-plus-circle"></i> Add to Job Notes
                            </button>
                        </div>
                    `;
                } else {
                    // Actual image
                    resultDiv.innerHTML = `
                        <div class="alert alert-success border-0">
                            <h6>Generated Schematic:</h6>
                            <img src="${data.image}" class="img-fluid border rounded mt-2" alt="Technical Schematic">
                        </div>
                    `;
                }
            } else {
                resultDiv.innerHTML = '<div class="alert alert-warning">Failed to generate schematic. Try again.</div>';
            }
        } catch (error) {
            resultDiv.innerHTML = '<div class="alert alert-danger">Error: ' + error.message + '</div>';
        }
    });

    // Helper function to format text with line breaks
    function formatText(text) {
        return text.replace(/\n/g, '<br>');
    }
});

// Function to add diagnostic info to job notes
function addDiagnosticToJob(code) {
    const diagnosticText = document.getElementById('diagnosticText');
    const notesField = document.getElementById('notes');

    if (diagnosticText && notesField) {
        const text = diagnosticText.innerText || diagnosticText.textContent;
        const summary = `DTC Code: ${code}\n\n${text}`;

        // Append to existing notes or set new
        if (notesField.value.trim()) {
            notesField.value += '\n\n---\n\n' + summary;
        } else {
            notesField.value = summary;
        }

        // Scroll to notes field
        notesField.scrollIntoView({ behavior: 'smooth', block: 'center' });
        notesField.focus();

        alert('Diagnostic information added to job notes!');
    }
}

// Function to add labor/parts info to job description
function addLaborPartsToJob() {
    const laborPartsText = document.getElementById('laborPartsText');
    const descriptionField = document.getElementById('description');
    const notesField = document.getElementById('notes');

    if (laborPartsText && (descriptionField || notesField)) {
        const text = laborPartsText.innerText || laborPartsText.textContent;

        // Try to extract key information
        const laborMatch = text.match(/labor time.*?(\d+\.?\d*\s*to\s*\d+\.?\d*\s*hours?)/i);
        const partsMatch = text.match(/MANIFEST:.*?(?=TOOLS:|CALLOUTS:|REPAIR_NOTES:|$)/is);

        // Add to description if available
        if (descriptionField && laborMatch) {
            const taskField = document.getElementById('service_type');
            const currentTask = taskField ? taskField.value : '';
            if (currentTask && !descriptionField.value.includes(currentTask)) {
                descriptionField.value = `${currentTask} - Estimated ${laborMatch[1]}`;
            }
        }

        // Add full details to notes
        if (notesField) {
            if (notesField.value.trim()) {
                notesField.value += '\n\n---\n\nREPAIR INFORMATION:\n\n' + text;
            } else {
                notesField.value = 'REPAIR INFORMATION:\n\n' + text;
            }

            // Scroll to notes field
            notesField.scrollIntoView({ behavior: 'smooth', block: 'center' });
            notesField.focus();
        }

        alert('Labor and parts information added to job!');
    }
}

// Function to add video links to job notes
function addVideosToJob() {
    const notesField = document.getElementById('notes');
    const videosList = document.querySelectorAll('#aiVideosResult a');

    if (notesField && videosList.length > 0) {
        let videoText = 'REPAIR VIDEOS:\n\n';
        videosList.forEach((link, index) => {
            videoText += `${index + 1}. ${link.textContent}: ${link.href}\n`;
        });

        if (notesField.value.trim()) {
            notesField.value += '\n\n---\n\n' + videoText;
        } else {
            notesField.value = videoText;
        }

        notesField.scrollIntoView({ behavior: 'smooth', block: 'center' });
        notesField.focus();

        alert('Video links added to job notes!');
    }
}

// Function to add schematic description to job notes
function addSchematicToJob() {
    const schematicText = document.getElementById('schematicText');
    const notesField = document.getElementById('notes');

    if (schematicText && notesField) {
        const text = schematicText.innerText || schematicText.textContent;

        if (notesField.value.trim()) {
            notesField.value += '\n\n---\n\nCOMPONENT SCHEMATIC:\n\n' + text;
        } else {
            notesField.value = 'COMPONENT SCHEMATIC:\n\n' + text;
        }

        notesField.scrollIntoView({ behavior: 'smooth', block: 'center' });
        notesField.focus();

        alert('Schematic description added to job notes!');
    }
}

// Function to add labor/parts info to estimate as line items
async function addLaborPartsToEstimate() {
    const laborPartsText = document.getElementById('laborPartsText');

    if (!laborPartsText) {
        alert('No labor/parts information to add!');
        return;
    }

    const text = laborPartsText.innerText || laborPartsText.textContent;
    const workOrderId = {{ optional(request()->route('work_order'))->id ?? 'null' }};

    if (!workOrderId) {
        alert('Please save the work order first before adding estimate items!');
        return;
    }

    try {
        // Parse the AI response to extract labor and parts
        const laborMatch = text.match(/labor[:\s]*(\d+\.?\d*)\s*(?:to\s*(\d+\.?\d*))?\s*hours?/i);
        const taskField = document.getElementById('service_type');
        const currentTask = taskField ? taskField.value : 'Service';

        // Add labor item if found
        if (laborMatch) {
            const laborHours = parseFloat(laborMatch[1]);
            const laborRate = 100; // Default shop rate

            await fetch(`/work-orders/${workOrderId}/items`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    type: 'labor',
                    description: `${currentTask} - Labor`,
                    quantity: laborHours,
                    unit_price: laborRate,
                    notes: 'Estimated labor time from AI'
                })
            });
        }

        // Try to extract parts from the MANIFEST section
        const manifestMatch = text.match(/MANIFEST:(.+?)(?=TOOLS:|CALLOUTS:|REPAIR_NOTES:|$)/is);
        if (manifestMatch) {
            const manifestText = manifestMatch[1];
            // Split by common delimiters
            const parts = manifestText.split(/\n|,|\d+\./g).filter(p => p.trim().length > 10);

            for (const part of parts.slice(0, 5)) { // Limit to first 5 parts
                const cleanPart = part.trim();
                if (cleanPart && !cleanPart.toLowerCase().includes('specialist') && !cleanPart.toLowerCase().includes('tools:')) {
                    await fetch(`/work-orders/${workOrderId}/items`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            type: 'part',
                            description: cleanPart.substring(0, 100),
                            quantity: 1,
                            unit_price: 0,
                            notes: 'From AI suggestion - please update price'
                        })
                    });
                }
            }
        }

        alert('Labor and parts added to estimate! Please review and update prices as needed.');
        location.reload();
    } catch (error) {
        alert('Error adding items to estimate: ' + error.message);
    }
}
</script>
