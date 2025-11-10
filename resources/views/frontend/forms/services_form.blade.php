@php
    $issues = \App\Models\Service::where('status', 'active')->get();
@endphp

<div class="form_banner">
    <form id="contactForm" class="inquiry-form bg-light p-xl-5 p-sm-4 px-2 py-3 border_radius_6 position-relative overflow-hidden"
        method="POST" action="{{ route('submit.all_services') }}" autocomplete="on">
        @csrf
        <input type="hidden" name="form_type" value="home_form">
        <input type="hidden" name="page" value="{{ $page }}">
        <input type="hidden" name="service" value="{{ $service }}">


        <h2 class="fw-semibold text text-center mb-4">Request Your Printing Service Now</h2>

        <div class="row">
            <!-- Brand -->
            <div class="col-md-6 mb-2">
                <select name="brand" class="form-control @error('brand') is-invalid @enderror" required >
                    <option value="">Brand</option>
                    <option value="hp">HP</option>
                    <option value="epson">Epson</option>
                    <option value="brother">Brother</option>
                    <option value="canon">Canon</option>
                    <option value="samsung">Samsung</option>
                    <option value="lexmark">Lexmark</option>
                    <option value="INSTALLATION PRINTER">INSTALLATION PRINTER</option>
                    <option value="other">Other</option>
                </select>
                @error('brand')
                    <small class="invalid-feedback d-block">{{ $message }}</small>
                @enderror
                <small class="text-danger invalid-feedback"></small>
            </div>

            <!-- Issues -->
            <div class="col-md-6 mb-2">
                <select name="Issues" class="form-control @error('Issues') is-invalid @enderror" required >
                    <option value="">Select Issues</option>
                    @foreach ($issues as $issue)
                        <option value="{{ $issue->service_name }}"
                            {{ old('Issues') == $issue->service_name ? 'selected' : '' }}>
                            {{ $issue->service_name }}
                        </option>
                    @endforeach
                </select>
                @error('Issues')
                    <small class="invalid-feedback d-block">{{ $message }}</small>
                @enderror
                <small class="text-danger invalid-feedback"></small>
            </div>

            <!-- Model -->
            <div class="col-md-6 mb-2">
                <input type="text" name="model" placeholder="Model Number" value="{{ old('model') }}"
                    class="form-control @error('model') is-invalid @enderror" required >
                @error('model')
                    <small class="invalid-feedback d-block">{{ $message }}</small>
                @enderror
                <small class="text-danger invalid-feedback"></small>
            </div>

            <!-- Name -->
            <div class="col-md-6 mb-2">
                <input type="text" name="name" placeholder="Your Name" value="{{ old('name') }}"
                    class="form-control @error('name') is-invalid @enderror" required >
                @error('name')
                    <small class="invalid-feedback d-block">{{ $message }}</small>
                @enderror
                <small class="text-danger invalid-feedback"></small>
            </div>

            <!-- Email -->
            <div class="col-md-6 mb-2">
                <input type="text" name="email" placeholder="Your Email" value="{{ old('email') }}"
                    class="form-control email-input @error('email') is-invalid @enderror" required >
                <div class="otp-send-status text-info small"></div>
                <small class="text-danger invalid-feedback"></small>
            </div>

            <!-- Country Code -->
            <div class="col-md-6 mb-2">
                <select name="code" class="form-control @error('code') is-invalid @enderror"  required>
                    @foreach ($codes as $code)
                        <option value="{{ $code->code }}" {{ old('code') == $code->code ? 'selected' : '' }}>
                            {{ $code->country . ' ' . $code->code }}
                        </option>
                    @endforeach
                </select>
                @error('code')
                    <small class="invalid-feedback d-block">{{ $message }}</small>
                @enderror
                <small class="text-danger invalid-feedback"></small>
            </div>

            <!-- Phone -->
            <div class="col-md-12 mb-2">
                <input type="number" name="phone" class="form-control @error('phone') is-invalid @enderror"
                    placeholder="Your Phone Number" maxlength="10" oninput="this.value = this.value.slice(0, 10);"
                    value="{{ old('phone') }}"  required>
               
                @error('phone')
                    <small class="invalid-feedback d-block">{{ $message }}</small>
                @enderror
                <small class="text-danger invalid-feedback"></small>
            </div>

            <!-- OTP Section -->
            <div class="otp-section d-none col-12 mt-3">
                <input type="text" name="otp" class="form-control otp-input mb-2" placeholder="Enter OTP"
                    required>
                <button type="button" class="btn btn-sm btn-success verify-otp-btn mb-2">Verify OTP</button>
                {{-- <div class="otp-send-status text-info small"></div> --}}
                <div class="otp-status fw-bold mt-2" style="display:none;"></div>
            </div>
        </div>

        <div class="success-box text-center mt-3"></div>

        <div class="d-flex justify-content-center mt-2">
            <button type="submit" class="common_btn text-white mt-md-3 mt-2" disabled>Enquire Now</button>
        </div>
    </form>
</div>
<style>
    button:disabled {
  background-color: #ccc; /* Light grey */
  cursor: not-allowed;
  opacity: 0.6;
}

</style>