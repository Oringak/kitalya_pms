<x-guest-layout>
    <div class="flex flex-col md:flex-row w-full h-screen">

        <!-- Left blue panel -->
        <div class="md:w-1/2 w-full bg-gradient-to-b from-blue-700 to-blue-800 flex flex-col items-center justify-center p-12 text-white">
            <img src="{{ asset('images/uganda_prisons_logo.png') }}" alt="Uganda Prisons Service Logo" class="w-48 mb-8">
            <h1 class="text-5xl font-bold text-center leading-tight tracking-wide">
                UG PRISON FARM KITALYA<br>MANAGEMENT SYSTEM
            </h1>
        </div>

        <!-- Right dull yellow panel -->
        <div class="md:w-1/2 w-full bg-yellow-200 p-10 md:p-20 flex flex-col justify-center overflow-y-auto">
            <form method="POST" action="{{ route('register') }}">
                @csrf

               <!-- Step 1: Personal Information -->
<div id="step1" class="step">
    <h2 class="text-4xl font-bold text-blue-700 mb-8">Personal Information</h2>

    <label class="block text-2xl font-bold text-blue-700 mb-2">Surname</label>
    <input type="text" name="surname" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-2xl text-black mb-4" required>

    <label class="block text-2xl font-bold text-blue-700 mb-2">First Name</label>
    <input type="text" name="first_name" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-2xl text-black mb-4" required>

    <label class="block text-2xl font-bold text-blue-700 mb-2">Full Name</label>
    <input type="text" name="full_name" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-2xl text-black mb-4" required>

    <label class="block text-2xl font-bold text-blue-700 mb-2">Date of Birth</label>
    <input type="date" name="dob" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-2xl text-black mb-4" required>

    <label class="block text-2xl font-bold text-blue-700 mb-2">Age</label>
    <input type="number" name="age" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-2xl text-black mb-4" required>

    <label class="block text-2xl font-bold text-blue-700 mb-2">Email</label>
    <input type="email" name="email" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-2xl text-black mb-4" required>

    <label class="block text-2xl font-bold text-blue-700 mb-2">Sex</label>
    <select name="sex" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-2xl text-black mb-4" required>
        <option value="">Select Sex</option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
    </select>

    <label class="block text-2xl font-bold text-blue-700 mb-2">Country</label>
    <input type="text" name="country" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-2xl text-black mb-4">

    <label class="block text-2xl font-bold text-blue-700 mb-2">Nationality</label>
    <input type="text" name="nationality" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-2xl text-black mb-4">

    <label class="block text-2xl font-bold text-blue-700 mb-2">Contact Number</label>
    <input type="number" name="contact_number" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-2xl text-black mb-4" required>

    <div class="flex justify-end mt-8">
        <button type="button" onclick="nextStep(2)" class="bg-blue-600 hover:bg-blue-800 text-white font-bold py-3 px-8 rounded-md text-lg">Next</button>
    </div>
</div>

<!-- Step 2: Location Information -->
<div id="step2" class="step hidden">
    <h2 class="text-4xl font-bold text-blue-700 mb-8">Location Information</h2>

    <label class="block text-2xl font-bold text-blue-700 mb-2">District of Origin</label>
    <input type="text" name="district_origin" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-2xl text-black mb-4">

    <label class="block text-2xl font-bold text-blue-700 mb-2">County</label>
    <input type="text" name="county" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-2xl text-black mb-4">

    <label class="block text-2xl font-bold text-blue-700 mb-2">Sub-County</label>
    <input type="text" name="sub_county" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-2xl text-black mb-4">

    <label class="block text-2xl font-bold text-blue-700 mb-2">Parish</label>
    <input type="text" name="parish" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-2xl text-black mb-4">

    <label class="block text-2xl font-bold text-blue-700 mb-2">Village</label>
    <input type="text" name="village" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-2xl text-black mb-4">

    <label class="block text-2xl font-bold text-blue-700 mb-2">Religion</label>
    <input type="text" name="religion" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-2xl text-black mb-4">

    <div class="flex justify-between mt-8">
        <button type="button" onclick="prevStep(1)" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-3 px-8 rounded-md text-lg">Back</button>
        <button type="button" onclick="nextStep(3)" class="bg-blue-600 hover:bg-blue-800 text-white font-bold py-3 px-8 rounded-md text-lg">Next</button>
    </div>
</div>


                <!-- Step 3: Family Information -->
<div id="step3" class="step hidden">
    <h2 class="text-4xl font-bold text-blue-700 mb-8">Family Information</h2>

    <label class="block text-2xl font-bold text-blue-700 mb-2">Mother's Full Name</label>
    <input type="text" name="mother_name" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-2xl text-black mb-4">

    <label class="block text-2xl font-bold text-blue-700 mb-2">Mother's Status</label>
    <div class="flex gap-6 mb-4">
        <label class="text-lg font-bold text-black"><input type="radio" name="mother_status" value="Alive"> Alive</label>
        <label class="text-lg font-bold text-black"><input type="radio" name="mother_status" value="Deceased"> Deceased</label>
    </div>

    <label class="block text-2xl font-bold text-blue-700 mb-2">Mother's Contact</label>
    <input type="number" name="mother_contact" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-2xl text-black mb-4">

    <label class="block text-2xl font-bold text-blue-700 mb-2">Father's Full Name</label>
    <input type="text" name="father_name" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-2xl text-black mb-4">

    <label class="block text-2xl font-bold text-blue-700 mb-2">Father's Status</label>
    <div class="flex gap-6 mb-4">
        <label class="text-lg font-bold text-black"><input type="radio" name="father_status" value="Alive"> Alive</label>
        <label class="text-lg font-bold text-black"><input type="radio" name="father_status" value="Deceased"> Deceased</label>
    </div>

    <label class="block text-2xl font-bold text-blue-700 mb-2">Father's Contact</label>
    <input type="number" name="father_contact" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-2xl text-black mb-4">

    <label class="block text-2xl font-bold text-blue-700 mb-2">Contact Number</label>
    <input type="number" name="contact_number" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-2xl text-black mb-4">

    <label class="block text-2xl font-bold text-blue-700 mb-2">Number of Children</label>
    <input type="number" name="children" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-2xl text-black mb-4">

    <label class="block text-2xl font-bold text-blue-700 mb-2">Next of Kin</label>
    <input type="text" name="next_of_kin" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-2xl text-black mb-4">

    <div class="flex justify-between mt-8">
        <button type="button" onclick="prevStep(2)" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-3 px-8 rounded-md text-lg">Back</button>
        <button type="button" onclick="nextStep(4)" class="bg-blue-600 hover:bg-blue-800 text-white font-bold py-3 px-8 rounded-md text-lg">Next</button>
    </div>
</div>

<!-- Step 4: Service Information -->
<div id="step4" class="step hidden">
    <h2 class="text-4xl font-bold text-blue-700 mb-8">Service Information</h2>

    <label class="block text-2xl font-bold text-blue-700 mb-2">Date of Enlistment</label>
    <input type="date" name="date_enlistment" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-2xl text-black mb-4">

    <label class="block text-2xl font-bold text-blue-700 mb-2">Nature of Deployment</label>
    <input type="text" name="nature_deployment" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-2xl text-black mb-4">

    <label class="block text-2xl font-bold text-blue-700 mb-2">Rank</label>
    <input type="text" name="rank" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-2xl text-black mb-4">

    <label class="block text-2xl font-bold text-blue-700 mb-2">Nature of Employment</label>
    <select name="nature_employment" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-2xl text-black mb-4">
        <option value="">Select Nature of Employment</option>
        <option value="Permanent">Permanent</option>
        <option value="Probation">Probation</option>
        <option value="Contract">Contract</option>
    </select>

    <label class="block text-2xl font-bold text-blue-700 mb-2">Any Offence Charged (if any, state it)</label>
    <textarea name="offence_charged" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-2xl text-black mb-4" rows="4"></textarea>

    <label class="block text-2xl font-bold text-blue-700 mb-2">Date of Last Promotion</label>
    <input type="date" name="date_last_promotion" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-2xl text-black mb-4">

    <label class="block text-2xl font-bold text-blue-700 mb-2">Level of Education</label>
    <select name="level_education" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-2xl text-black mb-4">
        <option value="">Select Level of Education</option>
        <option value="Primary">Primary</option>
        <option value="O Level">O Level</option>
        <option value="A Level">A Level</option>
        <option value="Diploma">Diploma</option>
        <option value="Bachelor's Degree">Bachelor's Degree</option>
        <option value="Master's Degree">Master's Degree</option>
        <option value="PhD">PhD</option>
    </select>

    <div class="flex justify-between mt-8">
        <button type="button" onclick="prevStep(3)" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-3 px-8 rounded-md text-lg">Back</button>
        <button type="button" onclick="nextStep(5)" class="bg-blue-600 hover:bg-blue-800 text-white font-bold py-3 px-8 rounded-md text-lg">Next</button>
    </div>
</div>


<!-- Step 5: Authentication Information -->
<div id="step5" class="step hidden">
    <h2 class="text-4xl font-bold text-blue-700 mb-8">Authentication Information</h2>

    <label class="block text-2xl font-bold text-blue-700 mb-2">Username</label>
    <input type="text" name="username" 
           class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-2xl text-black mb-4" 
           required>

    <label class="block text-2xl font-bold text-blue-700 mb-2">Password</label>
    <div class="relative mb-4">
        <input type="password" name="password" id="password" 
               class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-2xl text-black" 
               required minlength="6">
        <button type="button" onclick="togglePassword('password', this)" 
                class="absolute right-3 top-3 text-sm font-bold text-blue-700">
            Show
        </button>
    </div>

    <label class="block text-2xl font-bold text-blue-700 mb-2">Confirm Password</label>
    <!-- FIXED: must be password_confirmation for Laravel -->
    <div class="relative mb-4">
        <input type="password" name="password_confirmation" id="confirm_password" 
               class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-2xl text-black" 
               required>
        <button type="button" onclick="togglePassword('confirm_password', this)" 
                class="absolute right-3 top-3 text-sm font-bold text-blue-700">
            Show
        </button>
    </div>

    <div id="passwordError" class="text-red-600 font-semibold mb-4"></div>
    <div id="registrationError" class="text-red-600 font-semibold mb-4"></div>

    <div class="flex justify-between mt-8">
        <button type="button" onclick="prevStep(4)" 
                class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-3 px-8 rounded-md text-lg">
            Back
        </button>
        <button type="submit" onclick="validatePassword(event)" 
                class="bg-green-600 hover:bg-green-800 text-white font-bold py-3 px-8 rounded-md text-lg">
            Submit
        </button>
    </div>
</div>
</form>
</div>
</div>

<script>
    // Step navigation
    function nextStep(stepNumber) {
        document.querySelectorAll('.step').forEach(step => step.classList.add('hidden'));
        document.getElementById('step' + stepNumber).classList.remove('hidden');
    }

    function prevStep(stepNumber) {
        document.querySelectorAll('.step').forEach(step => step.classList.add('hidden'));
        document.getElementById('step' + stepNumber).classList.remove('hidden');
    }

    // Toggle password visibility
    function togglePassword(fieldId, button) {
        const input = document.getElementById(fieldId);
        if (input.type === "password") {
            input.type = "text";
            button.textContent = "Hide";
        } else {
            input.type = "password";
            button.textContent = "Show";
        }
    }

    // Validate password and handle registration
    async function validatePassword(event) {
        event.preventDefault();

        const password = document.getElementById("password").value;
        const confirmPassword = document.getElementById("confirm_password").value;
        const errorDiv = document.getElementById("passwordError");
        const registrationError = document.getElementById("registrationError");

        // Password match check
        if (password !== confirmPassword) {
            errorDiv.textContent = "Passwords do not match!";
            return;
        } else {
            errorDiv.textContent = "";
        }

        // Prepare form data
        const form = event.target.closest("form");
        const formData = new FormData(form);

        try {
            const response = await fetch(form.action, {
                method: "POST",
                body: formData,
                headers: {
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                    "Accept": "application/json"
                }
            });

            // Laravel returns JSON only if Accept header is set
            const data = await response.json();

            if (response.ok && data.success) {
                alert("Registration successful! Redirecting to login...");
                window.location.href = "{{ route('login') }}";
            } else {
                registrationError.textContent = data.message || "Registration failed. Please check your input.";
            }
        } catch (error) {
            // Handle non‑JSON or network errors gracefully
            registrationError.textContent = "An error occurred: " + error.message + 
                ". Please ensure your server returns JSON (use 'Accept: application/json').";
        }
    }
</script>
</x-guest-layout>
