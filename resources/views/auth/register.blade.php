<x-guest-layout>
    <div class="flex flex-col md:flex-row w-full h-screen">

        <!-- Left blue panel -->
        <div class="md:w-1/2 w-full bg-gradient-to-b from-blue-700 to-blue-800 flex flex-col items-center justify-center p-12 text-white">
            <img src="{{ asset('images/uganda_prisons_logo.png') }}" alt="Uganda Prisons Service Logo" class="w-48 mb-8">
            <h1 class="text-5xl font-bold text-center leading-tight tracking-wide">
                UG PRISON FARM KITALYA<br>MANAGEMENT SYSTEM
            </h1>
        </div>

        <!-- Right yellow panel -->
        <div class="md:w-1/2 w-full bg-yellow-200 p-10 md:p-20 flex flex-col justify-center overflow-y-auto">
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Step 1: Personal Information -->
                <div id="step1" class="step">
                    <h2 class="text-4xl font-bold text-blue-700 mb-8">Personal Information</h2>

                    <label>Surname</label>
                    <input type="text" name="surname" required class="w-full p-3 rounded-md bg-gray-100 border mb-4">

                    <label>First Name</label>
                    <input type="text" name="first_name" required class="w-full p-3 rounded-md bg-gray-100 border mb-4">

                    <label>Full Name</label>
                    <input type="text" name="full_name" required class="w-full p-3 rounded-md bg-gray-100 border mb-4">

                    <label>Date of Birth</label>
                    <input type="date" name="dob" required class="w-full p-3 rounded-md bg-gray-100 border mb-4">

                    <label>Age</label>
                    <input type="number" name="age" required class="w-full p-3 rounded-md bg-gray-100 border mb-4">

                    <label>Email</label>
                    <input type="email" name="email" required class="w-full p-3 rounded-md bg-gray-100 border mb-4">

                    <label>Sex</label>
                    <select name="sex" required class="w-full p-3 rounded-md bg-gray-100 border mb-4">
                        <option value="">Select Sex</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>

                    <label>Country</label>
                    <input type="text" name="country" class="w-full p-3 rounded-md bg-gray-100 border mb-4">

                    <label>Nationality</label>
                    <input type="text" name="nationality" class="w-full p-3 rounded-md bg-gray-100 border mb-4">

                    <label>Contact Number</label>
                    <input type="text" name="contact_number" required class="w-full p-3 rounded-md bg-gray-100 border mb-4">

                    <div class="flex justify-end mt-8">
                        <button type="button" onclick="nextStep(2)" class="bg-blue-600 text-white py-3 px-8 rounded-md">Next</button>
                    </div>
                </div>

                <!-- Step 2: Location Information -->
                <div id="step2" class="step hidden">
                    <h2 class="text-4xl font-bold text-blue-700 mb-8">Location Information</h2>

                    <label>District of Origin</label>
                    <input type="text" name="district_origin" class="w-full p-3 rounded-md bg-gray-100 border mb-4">

                    <label>County</label>
                    <input type="text" name="county" class="w-full p-3 rounded-md bg-gray-100 border mb-4">

                    <label>Sub-County</label>
                    <input type="text" name="sub_county" class="w-full p-3 rounded-md bg-gray-100 border mb-4">

                    <label>Parish</label>
                    <input type="text" name="parish" class="w-full p-3 rounded-md bg-gray-100 border mb-4">

                    <label>Village</label>
                    <input type="text" name="village" class="w-full p-3 rounded-md bg-gray-100 border mb-4">

                    <label>Religion</label>
                    <input type="text" name="religion" class="w-full p-3 rounded-md bg-gray-100 border mb-4">

                    <div class="flex justify-between mt-8">
                        <button type="button" onclick="prevStep(1)" class="bg-gray-500 text-white py-3 px-8 rounded-md">Back</button>
                        <button type="button" onclick="nextStep(3)" class="bg-blue-600 text-white py-3 px-8 rounded-md">Next</button>
                    </div>
                </div>

                <!-- Step 3: Family Information -->
                <div id="step3" class="step hidden">
                    <h2 class="text-4xl font-bold text-blue-700 mb-8">Family Information</h2>

                    <label>Mother's Full Name</label>
                    <input type="text" name="mother_name" class="w-full p-3 rounded-md bg-gray-100 border mb-4">

                    <label>Mother's Status</label>
                    <div class="flex gap-6 mb-4">
                        <label><input type="radio" name="mother_status" value="Alive"> Alive</label>
                        <label><input type="radio" name="mother_status" value="Deceased"> Deceased</label>
                    </div>

                    <label>Mother's Contact</label>
                    <input type="text" name="mother_contact" class="w-full p-3 rounded-md bg-gray-100 border mb-4">

                    <label>Father's Full Name</label>
                    <input type="text" name="father_name" class="w-full p-3 rounded-md bg-gray-100 border mb-4">

                    <label>Father's Status</label>
                    <div class="flex gap-6 mb-4">
                        <label><input type="radio" name="father_status" value="Alive"> Alive</label>
                        <label><input type="radio" name="father_status" value="Deceased"> Deceased</label>
                    </div>

                    <label>Father's Contact</label>
                    <input type="text" name="father_contact" class="w-full p-3 rounded-md bg-gray-100 border mb-4">

                    <label>Number of Children</label>
                    <input type="number" name="children" class="w-full p-3 rounded-md bg-gray-100 border mb-4">

                    <label>Next of Kin</label>
                    <input type="text" name="next_of_kin" class="w-full p-3 rounded-md bg-gray-100 border mb-4">

                    <div class="flex justify-between mt-8">
                        <button type="button" onclick="prevStep(2)" class="bg-gray-500 text-white py-3 px-8 rounded-md">Back</button>
                        <button type="button" onclick="nextStep(4)" class="bg-blue-600 text-white py-3 px-8 rounded-md">Next</button>
                    </div>
                </div>

                <!-- Step 4: Service Information -->
                <div id="step4" class="step hidden">
                    <h2 class="text-4xl font-bold text-blue-700 mb-8">Service Information</h2>

                    <label>Date of Enlistment</label>
                    <input type="date" name="date_enlistment" class="w-full p-3 rounded-md bg-gray-100 border mb-4">

                    <label>Nature of Deployment</label>
                    <input type="text" name="nature_deployment" class="w-full p-3 rounded-md bg-gray-100 border mb-4">

                    <label>Rank</label>
                    <input type="text" name="rank" class="w-full p-3 rounded-md bg-gray-100 border mb-4">

                    <label>Nature of Employment</label>
                    <select name="nature_employment" class="w-full p-3 rounded-md bg-gray-100 border mb-4">
                        <option value="">Select Nature of Employment</option>
                        <option value="Permanent">Permanent</option>
                        <option value="Probation">Probation</option>
                        <option value="Contract">Contract</option>
                    </select>

                    <label>Any Offence Charged</label>
                    <textarea name="offence_charged" rows="4" class="w-full p-3 rounded-md bg-gray-100 border mb-4"></textarea>

                    <label>Date of Last Promotion</label>
                    <input type="date" name="date_last_promotion" class="w-full p-3 rounded-md bg-gray-100 border mb-4">

                    <label class="block text-2xl font-bold text-blue-700 mb-2">Level of Education</label>
<select name="level_education" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-lg mb-4" required>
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
    <button type="button" onclick="prevStep(3)" 
        class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-3 px-8 rounded-md text-lg">
        Back
    </button>
    <button type="button" onclick="nextStep(5)" 
        class="bg-blue-600 hover:bg-blue-800 text-white font-bold py-3 px-8 rounded-md text-lg">
        Next
    </button>
</div>
</div>

<!-- Step 5: Authentication Information -->
<div id="step5" class="step hidden">
    <h2 class="text-4xl font-bold text-blue-700 mb-8">Authentication Information</h2>

    <label class="block text-2xl font-bold text-blue-700 mb-2">Username</label>
    <input type="text" name="username" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-lg mb-4" required>

    <label class="block text-2xl font-bold text-blue-700 mb-2">Password</label>
    <input type="password" name="password" id="password" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-lg mb-4" required minlength="6">

    <label class="block text-2xl font-bold text-blue-700 mb-2">Confirm Password</label>
    <!-- FIXED: must be password_confirmation for Laravel -->
    <input type="password" name="password_confirmation" id="confirm_password" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-lg mb-4" required>

    <div id="passwordError" class="text-red-600 font-semibold mb-4"></div>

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
    function nextStep(stepNumber) {
        // Hide all steps
        const steps = document.querySelectorAll('.step');
        steps.forEach(step => step.classList.add('hidden'));

        // Show the requested step
        document.getElementById('step' + stepNumber).classList.remove('hidden');
    }

    function prevStep(stepNumber) {
        // Hide all steps
        const steps = document.querySelectorAll('.step');
        steps.forEach(step => step.classList.add('hidden'));

        // Show the requested step
        document.getElementById('step' + stepNumber).classList.remove('hidden');
    }

    function validatePassword(event) {
        const password = document.getElementById("password").value;
        const confirmPassword = document.getElementById("confirm_password").value;
        const errorDiv = document.getElementById("passwordError");

        if (password !== confirmPassword) {
            errorDiv.textContent = "Passwords do not match!";
            event.preventDefault(); // stop submission if mismatch
        } else {
            errorDiv.textContent = "";
            // allow normal Laravel form submission
        }
    }
</script>
</x-guest-layout>
