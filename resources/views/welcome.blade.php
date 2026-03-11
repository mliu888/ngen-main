<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Russell Tire - Auto Mechanics Software</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root { --primary-color: #FF4C1C; --secondary-color: #1A1A1A; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar { background: var(--secondary-color) !important; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .navbar-brand { color: var(--primary-color) !important; font-weight: 700; font-size: 1.5rem; }
        .btn-login { background-color: var(--primary-color); border-color: var(--primary-color); color: white; }
        .btn-login:hover { background-color: #CC3D16; color: white; }
        .btn-primary { background-color: var(--primary-color); border-color: var(--primary-color); }
        .btn-primary:hover { background-color: #CC3D16; border-color: #CC3D16; }
        .hero { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 100px 0; min-height: 600px; display: flex; align-items: center; }
        .hero h1 { font-size: 3.5rem; font-weight: 700; margin-bottom: 20px; }
        .section { padding: 80px 0; }
        .section-title { font-size: 2.5rem; font-weight: 700; margin-bottom: 20px; color: var(--secondary-color); }
        .section-subtitle { font-size: 1.2rem; color: #6c757d; margin-bottom: 50px; }

        /* Section Badges */
        .section-badge {
            display: inline-block;
            padding: 8px 24px;
            border-radius: 25px;
            font-weight: 700;
            font-size: 0.9rem;
            letter-spacing: 2px;
            margin-bottom: 20px;
            text-transform: uppercase;
        }
        .tires-badge { background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); color: white; }
        .maintenance-badge { background: linear-gradient(135deg, #FF4C1C 0%, #CC3D16 100%); color: white; }

        /* Section Titles */
        .tires-title { color: #1e3c72; }
        .maintenance-title { color: var(--primary-color); }

        /* Tool Cards */
        .tool-card { border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: transform 0.3s; }
        .tool-card:hover { transform: translateY(-5px); }
        .tool-card .card-header { color: white; font-weight: 600; padding: 0; }

        /* Tires Card Styling */
        .tires-card { border-top: 4px solid #1e3c72; }
        .tires-header { background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); }

        /* Maintenance Card Styling */
        .maintenance-card { border-top: 4px solid var(--primary-color); }
        .maintenance-header { background: linear-gradient(135deg, #FF4C1C 0%, #CC3D16 100%); padding: 15px 20px; }

        /* Tab Navigation (Tires section) */
        .tires-header .nav-tabs { border-bottom: none; margin-bottom: 0; }
        .tires-header .nav-tabs .nav-link { color: rgba(255,255,255,0.7); border: none; padding: 15px 20px; }
        .tires-header .nav-tabs .nav-link:hover { color: white; background: rgba(0,0,0,0.1); }
        .tires-header .nav-tabs .nav-link.active { color: white; background: rgba(0,0,0,0.2); border-bottom: 3px solid white; }

        /* Results */
        #tireLookupResults .tire-result { border-left: 3px solid #1e3c72; margin-bottom: 10px; padding: 15px; background: #f8f9fa; }
        footer { background: var(--secondary-color); color: white; padding: 40px 0 20px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="/"><i class="bi bi-gear-fill"></i> RUSSELL TIRE</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('portal.login') }}">Customer Portal</a></li>
                    <li class="nav-item ms-3"><a href="{{ route('login') }}" class="btn btn-login"><i class="bi bi-box-arrow-in-right"></i> Staff Login</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1>Modern Shop Management Made Simple</h1>
                    <p class="lead">Complete auto repair shop software with AI-powered diagnostics, workflow management, and customer portal.</p>
                    <div class="d-flex gap-3">
                        <a href="{{ route('login') }}" class="btn btn-light btn-lg"><i class="bi bi-box-arrow-in-right"></i> Staff Login</a>
                        <a href="{{ route('portal.login') }}" class="btn btn-outline-light btn-lg"><i class="bi bi-person"></i> Customer Portal</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- TIRES Section -->
    <section class="section bg-light">
        <div class="container">
            <!-- Section Header with Tire Branding -->
            <div class="text-center mb-5">
                <div class="section-badge tires-badge">
                    <i class="bi bi-circle-fill"></i> TIRES
                </div>
                <h2 class="section-title tires-title"><i class="bi bi-tire"></i> Tire Size Lookup & VIN Decoder</h2>
                <p class="section-subtitle">Find the perfect tire size for your vehicle - free and instant</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card tool-card tires-card">
                        <div class="card-header tires-header">
                            <ul class="nav nav-tabs card-header-tabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" data-bs-toggle="tab" href="#manualLookup">
                                        <i class="bi bi-car-front"></i> Search by Vehicle
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" href="#vinLookup">
                                        <i class="bi bi-upc-scan"></i> Decode VIN
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="card-body">
                            <div class="tab-content">
                                <!-- Manual Vehicle Lookup Tab -->
                                <div class="tab-pane fade show active" id="manualLookup">
                                    <form id="tireLookupForm">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Year <span class="text-danger">*</span></label>
                                                <select name="year" id="tireLookupYear" class="form-select" required>
                                                    <option value="">Select Year...</option>
                                                    @for ($year = date('Y') + 1; $year >= 1990; $year--)
                                                        <option value="{{ $year }}">{{ $year }}</option>
                                                    @endfor
                                                </select>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Make <span class="text-danger">*</span></label>
                                                <select name="make" id="tireLookupMake" class="form-select" required disabled>
                                                    <option value="">Select Year First...</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Model <span class="text-danger">*</span></label>
                                                <select name="model" id="tireLookupModel" class="form-select" required disabled>
                                                    <option value="">Select Make First...</option>
                                                </select>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary w-100">
                                            <i class="bi bi-search"></i> Find My Tire Size
                                        </button>
                                    </form>
                                </div>

                                <!-- VIN Decoder Tab -->
                                <div class="tab-pane fade" id="vinLookup">
                                    <form id="vinDecodeForm">
                                        @csrf
                                        <div class="mb-3">
                                            <label class="form-label">Vehicle Identification Number (VIN) <span class="text-danger">*</span></label>
                                            <input type="text" name="vin" id="vinInput" class="form-control"
                                                   placeholder="Enter 17-digit VIN" maxlength="17" required>
                                            <small class="text-muted">Enter your 17-character VIN to automatically decode vehicle information and tire sizes</small>
                                        </div>
                                        <button type="submit" class="btn btn-primary w-100">
                                            <i class="bi bi-upc-scan"></i> Decode VIN & Find Tire Sizes
                                        </button>
                                    </form>

                                    <div id="vinDecodeResults" class="mt-4" style="display: none;">
                                        <h5 class="mb-3">Vehicle Information:</h5>
                                        <div class="alert alert-success" id="vinInfoDisplay"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Shared Results Display -->
                            <div id="tireLookupResults" class="mt-4" style="display: none;">
                                <h5 class="mb-3">Recommended Tire Sizes:</h5>
                                <div id="tireSizesList"></div>
                                <div class="alert alert-info mt-3">
                                    <i class="bi bi-info-circle"></i> Load Index and Speed Rating shown for reference. Contact us for exact fitment confirmation and pricing.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- MAINTENANCE Section -->
    <section class="section">
        <div class="container">
            <!-- Section Header with Maintenance Branding -->
            <div class="text-center mb-5">
                <div class="section-badge maintenance-badge">
                    <i class="bi bi-tools"></i> MAINTENANCE
                </div>
                <h2 class="section-title maintenance-title"><i class="bi bi-wrench-adjustable"></i> Schedule Vehicle Service</h2>
                <p class="section-subtitle">Request an appointment - our expert technicians are here to help</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="card tool-card maintenance-card">
                        <div class="card-header maintenance-header">
                            <i class="bi bi-clipboard-check"></i> Service Request Form
                        </div>
                        <div class="card-body">
                            <form action="{{ route('service-request.store') }}" method="POST">
                                @csrf

                                <h6 class="mb-3 text-muted">Contact Information</h6>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Name <span class="text-danger">*</span></label>
                                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                               value="{{ old('name') }}" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Email <span class="text-danger">*</span></label>
                                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                               value="{{ old('email') }}" required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Phone <span class="text-danger">*</span></label>
                                    <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                           value="{{ old('phone') }}" required>
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <h6 class="mb-3 mt-4 text-muted">Vehicle Information (Optional)</h6>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Year</label>
                                        <select name="vehicle_year" id="serviceRequestYear" class="form-select @error('vehicle_year') is-invalid @enderror">
                                            <option value="">Select Year...</option>
                                            @for ($year = date('Y') + 1; $year >= 1990; $year--)
                                                <option value="{{ $year }}" {{ old('vehicle_year') == $year ? 'selected' : '' }}>{{ $year }}</option>
                                            @endfor
                                        </select>
                                        @error('vehicle_year')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Make</label>
                                        <select name="vehicle_make" id="serviceRequestMake" class="form-select @error('vehicle_make') is-invalid @enderror" disabled>
                                            <option value="">Select Year First...</option>
                                        </select>
                                        @error('vehicle_make')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Model</label>
                                        <select name="vehicle_model" id="serviceRequestModel" class="form-select @error('vehicle_model') is-invalid @enderror" disabled>
                                            <option value="">Select Make First...</option>
                                        </select>
                                        @error('vehicle_model')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <small class="text-muted">Vehicle information helps us prepare for your service</small>

                                <h6 class="mb-3 mt-4 text-muted">Service Details</h6>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Service Type <span class="text-danger">*</span></label>
                                        <select name="service_type" class="form-select @error('service_type') is-invalid @enderror" required>
                                            <option value="">Select Service...</option>
                                            <option value="Oil Change" {{ old('service_type') == 'Oil Change' ? 'selected' : '' }}>Oil Change</option>
                                            <option value="Tire Service" {{ old('service_type') == 'Tire Service' ? 'selected' : '' }}>Tire Service</option>
                                            <option value="Brake Service" {{ old('service_type') == 'Brake Service' ? 'selected' : '' }}>Brake Service</option>
                                            <option value="Engine Diagnostics" {{ old('service_type') == 'Engine Diagnostics' ? 'selected' : '' }}>Engine Diagnostics</option>
                                            <option value="General Inspection" {{ old('service_type') == 'General Inspection' ? 'selected' : '' }}>General Inspection</option>
                                            <option value="Other" {{ old('service_type') == 'Other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                        @error('service_type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Preferred Date</label>
                                        <input type="date" name="preferred_date" class="form-control @error('preferred_date') is-invalid @enderror"
                                               value="{{ old('preferred_date') }}" min="{{ date('Y-m-d') }}">
                                        @error('preferred_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Additional Details</label>
                                    <textarea name="message" rows="4" class="form-control @error('message') is-invalid @enderror"
                                              placeholder="Tell us more about what you need...">{{ old('message') }}</textarea>
                                    @error('message')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-primary btn-lg w-100">
                                    <i class="bi bi-send"></i> Submit Service Request
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer><div class="container text-center"><p>&copy; {{ date('Y') }} Russell Tire. All rights reserved.</p></div></footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Tire Lookup AJAX Handler (Manual Entry)
        document.getElementById('tireLookupForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const data = Object.fromEntries(formData);

            fetch('{{ route('tire-lookup') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': data._token
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    displayTireSizes(result.tire_sizes);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error looking up tire sizes. Please try again.');
            });
        });

        // VIN Decoder Handler
        document.getElementById('vinDecodeForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const data = Object.fromEntries(formData);

            // First decode the VIN
            fetch('{{ route('public.decode-vin') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': data._token
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(result => {
                if (result.success && result.data) {
                    const vinData = result.data;

                    // Display decoded vehicle info
                    const vinInfoDiv = document.getElementById('vinInfoDisplay');
                    const vinResultsDiv = document.getElementById('vinDecodeResults');

                    vinInfoDiv.innerHTML = `
                        <strong>Vehicle Decoded:</strong><br>
                        <strong>${vinData.year} ${vinData.make} ${vinData.model}</strong><br>
                        <small>
                            ${vinData.trim !== 'N/A' ? 'Trim: ' + vinData.trim + '<br>' : ''}
                            ${vinData.body_class !== 'N/A' ? 'Body: ' + vinData.body_class + '<br>' : ''}
                            ${vinData.engine !== 'N/A N/Acyl' ? 'Engine: ' + vinData.engine + '<br>' : ''}
                        </small>
                    `;
                    vinResultsDiv.style.display = 'block';

                    // Now lookup tire sizes using decoded info
                    if (vinData.year !== 'N/A' && vinData.make !== 'N/A' && vinData.model !== 'N/A') {
                        fetch('{{ route('tire-lookup') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': data._token
                            },
                            body: JSON.stringify({
                                year: vinData.year,
                                make: vinData.make,
                                model: vinData.model
                            })
                        })
                        .then(response => response.json())
                        .then(tireResult => {
                            if (tireResult.success) {
                                displayTireSizes(tireResult.tire_sizes);
                            }
                        });
                    }
                } else {
                    alert('Error decoding VIN. Please check the VIN and try again.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error decoding VIN. Please try again.');
            });
        });

        // Shared function to display tire sizes with load index and speed rating
        function displayTireSizes(tireSizes) {
            const resultsDiv = document.getElementById('tireLookupResults');
            const listDiv = document.getElementById('tireSizesList');

            listDiv.innerHTML = '';
            tireSizes.forEach(tire => {
                const tireDiv = document.createElement('div');
                tireDiv.className = 'tire-result';

                let loadSpeedInfo = '';
                if (tire.load_index && tire.speed_rating && tire.load_index !== '-') {
                    loadSpeedInfo = `<small class="text-muted ms-2">Load: ${tire.load_index} | Speed: ${tire.speed_rating}</small>`;
                }

                tireDiv.innerHTML = `
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <strong class="fs-5">${tire.size}</strong>
                            <span class="badge bg-secondary ms-2">${tire.type}</span>
                            ${loadSpeedInfo}
                        </div>
                        <i class="bi bi-check-circle text-success fs-4"></i>
                    </div>
                `;
                listDiv.appendChild(tireDiv);
            });

            resultsDiv.style.display = 'block';
            resultsDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        // Tire Lookup Form - Dynamic Vehicle Dropdowns
        const tireLookupYear = document.getElementById('tireLookupYear');
        const tireLookupMake = document.getElementById('tireLookupMake');
        const tireLookupModel = document.getElementById('tireLookupModel');

        // Load makes when year is selected (Tire Lookup)
        if (tireLookupYear) {
            tireLookupYear.addEventListener('change', function() {
                const year = this.value;

                // Reset make and model
                tireLookupMake.innerHTML = '<option value="">Loading makes...</option>';
                tireLookupMake.disabled = true;
                tireLookupModel.innerHTML = '<option value="">Select Make First...</option>';
                tireLookupModel.disabled = true;

                if (!year) {
                    tireLookupMake.innerHTML = '<option value="">Select Year First...</option>';
                    return;
                }

                // Fetch makes from NHTSA API
                fetch('{{ route('public.vehicle-makes') }}')
                .then(response => response.json())
                .then(result => {
                    if (result.success && result.makes) {
                        tireLookupMake.innerHTML = '<option value="">Select Make...</option>';
                        result.makes.forEach(make => {
                            const option = document.createElement('option');
                            option.value = make;
                            option.textContent = make;
                            tireLookupMake.appendChild(option);
                        });
                        tireLookupMake.disabled = false;
                    }
                })
                .catch(error => {
                    console.error('Error loading makes:', error);
                    tireLookupMake.innerHTML = '<option value="">Error loading makes</option>';
                });
            });
        }

        // Load models when make is selected (Tire Lookup)
        if (tireLookupMake) {
            tireLookupMake.addEventListener('change', function() {
                const make = this.value;
                const year = tireLookupYear.value;

                // Reset model
                tireLookupModel.innerHTML = '<option value="">Loading models...</option>';
                tireLookupModel.disabled = true;

                if (!make) {
                    tireLookupModel.innerHTML = '<option value="">Select Make First...</option>';
                    return;
                }

                // Fetch models from NHTSA API
                fetch(`{{ route('public.vehicle-models') }}?make=${encodeURIComponent(make)}&year=${year}`)
                .then(response => response.json())
                .then(result => {
                    if (result.success && result.models) {
                        tireLookupModel.innerHTML = '<option value="">Select Model...</option>';
                        result.models.forEach(model => {
                            const option = document.createElement('option');
                            option.value = model;
                            option.textContent = model;
                            tireLookupModel.appendChild(option);
                        });
                        tireLookupModel.disabled = false;
                    }
                })
                .catch(error => {
                    console.error('Error loading models:', error);
                    tireLookupModel.innerHTML = '<option value="">Error loading models</option>';
                });
            });
        }

        // Service Request Form - Dynamic Vehicle Dropdowns
        const serviceRequestYear = document.getElementById('serviceRequestYear');
        const serviceRequestMake = document.getElementById('serviceRequestMake');
        const serviceRequestModel = document.getElementById('serviceRequestModel');

        // Load makes when year is selected
        if (serviceRequestYear) {
            serviceRequestYear.addEventListener('change', function() {
                const year = this.value;

                // Reset make and model
                serviceRequestMake.innerHTML = '<option value="">Loading makes...</option>';
                serviceRequestMake.disabled = true;
                serviceRequestModel.innerHTML = '<option value="">Select Make First...</option>';
                serviceRequestModel.disabled = true;

                if (!year) {
                    serviceRequestMake.innerHTML = '<option value="">Select Year First...</option>';
                    return;
                }

                // Fetch makes from NHTSA API
                fetch('{{ route('public.vehicle-makes') }}')
                .then(response => response.json())
                .then(result => {
                    if (result.success && result.makes) {
                        serviceRequestMake.innerHTML = '<option value="">Select Make...</option>';
                        result.makes.forEach(make => {
                            const option = document.createElement('option');
                            option.value = make;
                            option.textContent = make;
                            serviceRequestMake.appendChild(option);
                        });
                        serviceRequestMake.disabled = false;
                    }
                })
                .catch(error => {
                    console.error('Error loading makes:', error);
                    serviceRequestMake.innerHTML = '<option value="">Error loading makes</option>';
                });
            });
        }

        // Load models when make is selected
        if (serviceRequestMake) {
            serviceRequestMake.addEventListener('change', function() {
                const make = this.value;
                const year = serviceRequestYear.value;

                // Reset model
                serviceRequestModel.innerHTML = '<option value="">Loading models...</option>';
                serviceRequestModel.disabled = true;

                if (!make) {
                    serviceRequestModel.innerHTML = '<option value="">Select Make First...</option>';
                    return;
                }

                // Fetch models from NHTSA API
                fetch(`{{ route('public.vehicle-models') }}?make=${encodeURIComponent(make)}&year=${year}`)
                .then(response => response.json())
                .then(result => {
                    if (result.success && result.models) {
                        serviceRequestModel.innerHTML = '<option value="">Select Model...</option>';
                        result.models.forEach(model => {
                            const option = document.createElement('option');
                            option.value = model;
                            option.textContent = model;
                            serviceRequestModel.appendChild(option);
                        });
                        serviceRequestModel.disabled = false;
                    }
                })
                .catch(error => {
                    console.error('Error loading models:', error);
                    serviceRequestModel.innerHTML = '<option value="">Error loading models</option>';
                });
            });
        }
    </script>
</body>
</html>
