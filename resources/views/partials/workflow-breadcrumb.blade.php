<!-- Workflow Breadcrumb -->
<div class="mb-4">
    <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <div class="card-body py-3">
            <div class="d-flex align-items-center justify-content-between">
                <!-- Step 1: Customers -->
                <div class="text-center flex-fill">
                    <a href="{{ route('customers.index') }}" class="text-decoration-none text-white">
                        <div class="workflow-step {{ $currentStep >= 1 ? 'active' : '' }}">
                            <div class="step-icon {{ $currentStep >= 1 ? 'bg-white text-primary' : 'bg-light bg-opacity-25 text-white' }} rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                                <i class="bi bi-people-fill fs-5"></i>
                            </div>
                            <small class="fw-bold d-block">Customers</small>
                        </div>
                    </a>
                </div>

                <div class="text-white px-2"><i class="bi bi-arrow-right"></i></div>

                <!-- Step 2: Appointments -->
                <div class="text-center flex-fill">
                    <a href="{{ route('appointments.index') }}" class="text-decoration-none text-white">
                        <div class="workflow-step {{ $currentStep >= 2 ? 'active' : '' }}">
                            <div class="step-icon {{ $currentStep >= 2 ? 'bg-white text-primary' : 'bg-light bg-opacity-25 text-white' }} rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                                <i class="bi bi-calendar-check-fill fs-5"></i>
                            </div>
                            <small class="fw-bold d-block">Appointments</small>
                        </div>
                    </a>
                </div>

                <div class="text-white px-2"><i class="bi bi-arrow-right"></i></div>

                <!-- Step 3: Vehicles -->
                <div class="text-center flex-fill">
                    <a href="{{ route('vehicles.index') }}" class="text-decoration-none text-white">
                        <div class="workflow-step {{ $currentStep >= 3 ? 'active' : '' }}">
                            <div class="step-icon {{ $currentStep >= 3 ? 'bg-white text-primary' : 'bg-light bg-opacity-25 text-white' }} rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                                <i class="bi bi-car-front-fill fs-5"></i>
                            </div>
                            <small class="fw-bold d-block">Vehicles</small>
                        </div>
                    </a>
                </div>

                <div class="text-white px-2"><i class="bi bi-arrow-right"></i></div>

                <!-- Step 4: Work Orders -->
                <div class="text-center flex-fill">
                    <a href="{{ route('work-orders.index') }}" class="text-decoration-none text-white">
                        <div class="workflow-step {{ $currentStep >= 4 ? 'active' : '' }}">
                            <div class="step-icon {{ $currentStep >= 4 ? 'bg-white text-primary' : 'bg-light bg-opacity-25 text-white' }} rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                                <i class="bi bi-tools fs-5"></i>
                            </div>
                            <small class="fw-bold d-block">Work Orders</small>
                        </div>
                    </a>
                </div>

                <div class="text-white px-2"><i class="bi bi-arrow-right"></i></div>

                <!-- Step 5: Invoices -->
                <div class="text-center flex-fill">
                    <a href="{{ route('invoices.index') }}" class="text-decoration-none text-white">
                        <div class="workflow-step {{ $currentStep >= 5 ? 'active' : '' }}">
                            <div class="step-icon {{ $currentStep >= 5 ? 'bg-white text-primary' : 'bg-light bg-opacity-25 text-white' }} rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                                <i class="bi bi-receipt-cutoff fs-5"></i>
                            </div>
                            <small class="fw-bold d-block">Invoices</small>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.workflow-step {
    transition: all 0.3s ease;
}

.workflow-step:hover .step-icon {
    transform: scale(1.1);
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}

.step-icon {
    transition: all 0.3s ease;
}
</style>
