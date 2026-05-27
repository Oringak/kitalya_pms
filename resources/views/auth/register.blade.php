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
                    <input type="text" name="surname" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-lg mb-4" required>

                    <label class="block text-2xl font-bold text-blue-700 mb-2">First Name</label>
                    <input type="text" name="first_name" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-lg mb-4" required>

                    <label class="block text-2xl font-bold text-blue-700 mb-2">Full Name</label>
                    <input type="text" name="full_name" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-lg mb-4" required>

                    <label class="block text-2xl font-bold text-blue-700 mb-2">Date of Birth</label>
                    <input type="date" name="dob" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-lg mb-4" required>

                    <label class="block text-2xl font-bold text-blue-700 mb-2">Age</label>
                    <input type="number" name="age" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-lg mb-4" required>

                    <label class="block text-2xl font-bold text-blue-700 mb-2">Sex</label>
                    <select name="sex" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-lg mb-4" required>
                        <option value="">Select Sex</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>

                    <label class="block text-2xl font-bold text-blue-700 mb-2">Country</label>
                    <select name="country" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-lg mb-4" required>
                        <option value="">Select Country</option>
                        <option value="Afghanistan">Afghanistan</option>
                        <option value="Albania">Albania</option>
                        <option value="Algeria">Algeria</option>
                        <option value="Andorra">Andorra</option>
                        <option value="Angola">Angola</option>
                        <option value="Argentina">Argentina</option>
                        <option value="Armenia">Armenia</option>
                        <option value="Australia">Australia</option>
                        <option value="Austria">Austria</option>
                        <option value="Azerbaijan">Azerbaijan</option>
                        <option value="Bahamas">Bahamas</option>
                        <option value="Bahrain">Bahrain</option>
                        <option value="Bangladesh">Bangladesh</option>
                        <option value="Barbados">Barbados</option>
                        <option value="Belarus">Belarus</option>
                        <option value="Belgium">Belgium</option>
                        <option value="Belize">Belize</option>
                        <option value="Benin">Benin</option>
                        <option value="Bhutan">Bhutan</option>
                        <option value="Bolivia">Bolivia</option>
                        <option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
                        <option value="Botswana">Botswana</option>
                        <option value="Brazil">Brazil</option>
                        <option value="Brunei">Brunei</option>
                        <option value="Bulgaria">Bulgaria</option>
                        <option value="Burkina Faso">Burkina Faso</option>
                        <option value="Burundi">Burundi</option>
                        <option value="Cambodia">Cambodia</option>
                        <option value="Cameroon">Cameroon</option>
                        <option value="Canada">Canada</option>
                        <option value="Cape Verde">Cape Verde</option>
                        <option value="Central African Republic">Central African Republic</option>
                        <option value="Chad">Chad</option>
                        <option value="Chile">Chile</option>
                        <option value="China">China</option>
                        <option value="Colombia">Colombia</option>
                        <option value="Comoros">Comoros</option>
                        <option value="Congo">Congo</option>
                        <option value="Costa Rica">Costa Rica</option>
                        <option value="Croatia">Croatia</option>
                        <option value="Cuba">Cuba</option>
                        <option value="Cyprus">Cyprus</option>
                        <option value="Czech Republic">Czech Republic</option>
                        <option value="Denmark">Denmark</option>
                        <option value="Djibouti">Djibouti</option>
                        <option value="Dominica">Dominica</option>
                        <option value="Dominican Republic">Dominican Republic</option>
                        <option value="East Timor">East Timor</option>
                        <option value="Ecuador">Ecuador</option>
                        <option value="Egypt">Egypt</option>
                        <option value="El Salvador">El Salvador</option>
                        <option value="Equatorial Guinea">Equatorial Guinea</option>
                        <option value="Eritrea">Eritrea</option>
                        <option value="Estonia">Estonia</option>
                        <option value="Ethiopia">Ethiopia</option>
                        <option value="Fiji">Fiji</option>
                        <option value="Finland">Finland</option>
                        <option value="France">France</option>
                        <option value="Gabon">Gabon</option>
                        <option value="Gambia">Gambia</option>
                        <option value="Georgia">Georgia</option>
                        <option value="Germany">Germany</option>
                        <option value="Ghana">Ghana</option>
                        <option value="Greece">Greece</option>
                        <option value="Grenada">Grenada</option>
                        <option value="Guatemala">Guatemala</option>
                        <option value="Guinea">Guinea</option>
                        <option value="Guinea-Bissau">Guinea-Bissau</option>
                        <option value="Guyana">Guyana</option>
                        <option value="Haiti">Haiti</option>
                        <option value="Honduras">Honduras</option>
                        <option value="Hungary">Hungary</option>
                        <option value="Iceland">Iceland</option>
                        <option value="India">India</option>
                        <option value="Indonesia">Indonesia</option>
                        <option value="Iran">Iran</option>
                        <option value="Iraq">Iraq</option>
                        <option value="Ireland">Ireland</option>
                        <option value="Israel">Israel</option>
                        <option value="Italy">Italy</option>
                        <option value="Ivory Coast">Ivory Coast</option>
                        <option value="Jamaica">Jamaica</option>
                        <option value="Japan">Japan</option>
                        <option value="Jordan">Jordan</option>
                        <option value="Kazakhstan">Kazakhstan</option>
                        <option value="Kenya">Kenya</option>
                        <option value="Kiribati">Kiribati</option>
                        <option value="Kuwait">Kuwait</option>
                        <option value="Kyrgyzstan">Kyrgyzstan</option>
                        <option value="Laos">Laos</option>
                        <option value="Latvia">Latvia</option>
                        <option value="Lebanon">Lebanon</option>
                        <option value="Lesotho">Lesotho</option>
                        <option value="Liberia">Liberia</option>
                        <option value="Libya">Libya</option>
                        <option value="Liechtenstein">Liechtenstein</option>
                        <option value="Lithuania">Lithuania</option>
                        <option value="Luxembourg">Luxembourg</option>
                        <option value="Madagascar">Madagascar</option>
                        <option value="Malawi">Malawi</option>
                        <option value="Malaysia">Malaysia</option>
                        <option value="Maldives">Maldives</option>
                        <option value="Mali">Mali</option>
                        <option value="Malta">Malta</option>
                        <option value="Marshall Islands">Marshall Islands</option>
                        <option value="Mauritania">Mauritania</option>
                        <option value="Mauritius">Mauritius</option>
                        <option value="Mexico">Mexico</option>
                        <option value="Micronesia">Micronesia</option>
                        <option value="Moldova">Moldova</option>
                        <option value="Monaco">Monaco</option>
                        <option value="Mongolia">Mongolia</option>
                        <option value="Montenegro">Montenegro</option>
                        <option value="Morocco">Morocco</option>
                        <option value="Mozambique">Mozambique</option>
                        <option value="Myanmar">Myanmar</option>
                        <option value="Namibia">Namibia</option>
                        <option value="Nauru">Nauru</option>
                        <option value="Nepal">Nepal</option>
                        <option value="Netherlands">Netherlands</option>
                        <option value="New Zealand">New Zealand</option>
                        <option value="Nicaragua">Nicaragua</option>
                        <option value="Niger">Niger</option>
                        <option value="Nigeria">Nigeria</option>
                        <option value="North Korea">North Korea</option>
                        <option value="North Macedonia">North Macedonia</option>
                        <option value="Norway">Norway</option>
                        <option value="Oman">Oman</option>
                        <option value="Pakistan">Pakistan</option>
                        <option value="Palau">Palau</option>
                        <option value="Palestine">Palestine</option>
                        <option value="Panama">Panama</option>
                        <option value="Papua New Guinea">Papua New Guinea</option>
                        <option value="Paraguay">Paraguay</option>
                        <option value="Peru">Peru</option>
                        <option value="Philippines">Philippines</option>
                        <option value="Poland">Poland</option>
                        <option value="Portugal">Portugal</option>
                        <option value="Qatar">Qatar</option>
                        <option value="Republic of the Congo">Republic of the Congo</option>
                        <option value="Romania">Romania</option>
                        <option value="Russia">Russia</option>
                        <option value="Rwanda">Rwanda</option>
                        <option value="Saint Kitts and Nevis">Saint Kitts and Nevis</option>
                        <option value="Saint Lucia">Saint Lucia</option>
                        <option value="Saint Vincent and the Grenadines">Saint Vincent and the Grenadines</option>
                        <option value="Samoa">Samoa</option>
                        <option value="San Marino">San Marino</option>
                        <option value="Sao Tome and Principe">Sao Tome and Principe</option>
                        <option value="Saudi Arabia">Saudi Arabia</option>
                        <option value="Senegal">Senegal</option>
                        <option value="Serbia">Serbia</option>
                        <option value="Seychelles">Seychelles</option>
                        <option value="Sierra Leone">Sierra Leone</option>
                        <option value="Singapore">Singapore</option>
                        <option value="Slovakia">Slovakia</option>
                        <option value="Slovenia">Slovenia</option>
                        <option value="Solomon Islands">Solomon Islands</option>
                        <option value="Somalia">Somalia</option>
                        <option value="South Africa">South Africa</option>
                        <option value="South Korea">South Korea</option>
                        <option value="South Sudan">South Sudan</option>
                        <option value="Spain">Spain</option>
                        <option value="Sri Lanka">Sri Lanka</option>
                        <option value="Sudan">Sudan</option>
                        <option value="Suriname">Suriname</option>
                        <option value="Sweden">Sweden</option>
                        <option value="Switzerland">Switzerland</option>
                        <option value="Syria">Syria</option>
                        <option value="Taiwan">Taiwan</option>
                        <option value="Tajikistan">Tajikistan</option>
                        <option value="Tanzania">Tanzania</option>
                        <option value="Thailand">Thailand</option>
                        <option value="Togo">Togo</option>
                        <option value="Tonga">Tonga</option>
                        <option value="Trinidad and Tobago">Trinidad and Tobago</option>
                        <option value="Tunisia">Tunisia</option>
                        <option value="Turkey">Turkey</option>
                        <option value="Turkmenistan">Turkmenistan</option>
                        <option value="Tuvalu">Tuvalu</option>
                        <option value="Uganda">Uganda</option>
                        <option value="Ukraine">Ukraine</option>
                        <option value="United Arab Emirates">United Arab Emirates</option>
                        <option value="United Kingdom">United Kingdom</option>
                        <option value="United States">United States</option>
                        <option value="Uruguay">Uruguay</option>
                        <option value="Uzbekistan">Uzbekistan</option>
                        <option value="Vanuatu">Vanuatu</option>
                        <option value="Vatican City">Vatican City</option>
                        <option value="Venezuela">Venezuela</option>
                        <option value="Vietnam">Vietnam</option>
                        <option value="Yemen">Yemen</option>
                        <option value="Zambia">Zambia</option>
                        <option value="Zimbabwe">Zimbabwe</option>
                    </select>

                    <label class="block text-2xl font-bold text-blue-700 mb-2">Nationality</label>
                    <input type="text" name="nationality" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-lg mb-4">

                    <div class="flex justify-end mt-8">
                        <button type="button" onclick="nextStep(2)" class="bg-blue-600 hover:bg-blue-800 text-white font-bold py-3 px-8 rounded-md text-lg">Next</button>
                    </div>
                </div>

                <!-- Step 2: Location Information -->
                <div id="step2" class="step hidden">
                    <h2 class="text-4xl font-bold text-blue-700 mb-8">Location Information</h2>

                    <label class="block text-2xl font-bold text-blue-700 mb-2">District of Origin</label>
                    <input type="text" name="district_origin" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-lg mb-4">
                    
                    <label class="block text-2xl font-bold text-blue-700 mb-2">County</label>
                  <input type="text" name="county" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-lg mb-4">  

                    <label class="block text-2xl font-bold text-blue-700 mb-2">Sub-County</label>
                    <input type="text" name="sub_county" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-lg mb-4">

                    <label class="block text-2xl font-bold text-blue-700 mb-2">Parish</label>
                    <input type="text" name="parish" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-lg mb-4">

                    <label class="block text-2xl font-bold text-blue-700 mb-2">Village</label>
                    <input type="text" name="village" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-lg mb-4">

                    <label class="block text-2xl font-bold text-blue-700 mb-2">Religion</label>
                    <input type="text" name="religion" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-lg mb-4">

                    <div class="flex justify-between mt-8">
                        <button type="button" onclick="prevStep(1)" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-3 px-8 rounded-md text-lg">Back</button>
                        <button type="button" onclick="nextStep(3)" class="bg-blue-600 hover:bg-blue-800 text-white font-bold py-3 px-8 rounded-md text-lg">Next</button>
                    </div>
                </div>

                <!-- Step 3: Family Information -->
                <div id="step3" class="step hidden">
                    <h2 class="text-4xl font-bold text-blue-700 mb-8">Family Information</h2>

                    <label class="block text-2xl font-bold text-blue-700 mb-2">Mother's Full Name</label>
                    <input type="text" name="mother_name" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-lg mb-4">

                    <label class="block text-2xl font-bold text-blue-700 mb-2">Mother's Status</label>
                    <div class="flex gap-6 mb-4">
                        <label class="text-lg"><input type="radio" name="mother_status" value="Alive"> Alive</label>
                        <label class="text-lg"><input type="radio" name="mother_status" value="Deceased"> Deceased</label>
                    </div>

                    <label class="block text-2xl font-bold text-blue-700 mb-2">Father's Full Name</label>
                    <input type="text" name="father_name" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-lg mb-4">

                    <label class="block text-2xl font-bold text-blue-700 mb-2">Father's Status</label>
                    <div class="flex gap-6 mb-4">
                        <label class="text-lg"><input type="radio" name="father_status" value="Alive"> Alive</label>
                        <label class="text-lg"><input type="radio" name="father_status" value="Deceased"> Deceased</label>
                    </div>

                    <label class="block text-2xl font-bold text-blue-700 mb-2">Number of Children</label>
                    <input type="number" name="children" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-lg mb-4">

                    <label class="block text-2xl font-bold text-blue-700 mb-2">Next of Kin</label>
                    <input type="text" name="next_of_kin" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-lg mb-4">

                    <div class="flex justify-between mt-8">
                        <button type="button" onclick="prevStep(2)" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-3 px-8 rounded-md text-lg">Back</button>
                        <button type="button" onclick="nextStep(4)" class="bg-blue-600 hover:bg-blue-800 text-white font-bold py-3 px-8 rounded-md text-lg">Next</button>
                    </div>
                </div>

                <!-- Step 4: Service Information -->
                <div id="step4" class="step hidden">
                    <h2 class="text-4xl font-bold text-blue-700 mb-8">Service Information</h2>

                    <label class="block text-2xl font-bold text-blue-700 mb-2">Date of Enlistment</label>
                    <input type="date" name="date_enlistment" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-lg mb-4">

                    <label class="block text-2xl font-bold text-blue-700 mb-2">Nature of Deployment</label>
                    <input type="text" name="nature_deployment" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-lg mb-4">

                    <label class="block text-2xl font-bold text-blue-700 mb-2">Rank</label>
                    <input type="text" name="rank" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-lg mb-4">

                    <label class="block text-2xl font-bold text-blue-700 mb-2">Nature of Employment</label>
                    <select name="nature_employment" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-lg mb-4">
                        <option value="">Select Nature of Employment</option>
                        <option value="Permanent">Permanent</option>
                        <option value="Probation">Probation</option>
                        <option value="Contract">Contract</option>
                    </select>

                    <label class="block text-2xl font-bold text-blue-700 mb-2">Any Offence Charged (if any, state it)</label>
                    <textarea name="offence_charged" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-lg mb-4" rows="4"></textarea>

                    <label class="block text-2xl font-bold text-blue-700 mb-2">Date of Last Promotion</label>
                    <input type="date" name="date_last_promotion" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-lg mb-4">

                    <label class="block text-2xl font-bold text-blue-700 mb-2">Level of Education</label>
                    <select name="level_education" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-lg mb-4">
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
                        <button type="submit" class="bg-green-600 hover:bg-green-800 text-white font-bold py-3 px-8 rounded-md text-lg">Submit</button>
                    </div>
                </div>

            </form>
        </div>
    </div>

    <script>
        function nextStep(stepNum) {
            // Hide all steps
            document.querySelectorAll('.step').forEach(step => {
                step.classList.add('hidden');
            });
            
            // Show current step
            document.getElementById('step' + stepNum).classList.remove('hidden');
        }

        function prevStep(stepNum) {
            // Hide all steps
            document.querySelectorAll('.step').forEach(step => {
                step.classList.add('hidden');
            });
            
            // Show current step
            document.getElementById('step' + stepNum).classList.remove('hidden');
        }
    </script>
</x-guest-layout>