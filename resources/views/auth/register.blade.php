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
                    <select name="district" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-lg mb-4" required>
                        <option value="">Select District</option>
                        <option value="Abim">Abim</option>
                        <option value="Adjumani">Adjumani</option>
                        <option value="Agago">Agago</option>
                        <option value="Alebtong">Alebtong</option>
                        <option value="Amolatar">Amolatar</option>
                        <option value="Amudat">Amudat</option>
                        <option value="Amuria">Amuria</option>
                        <option value="Amusk">Amusk</option>
                        <option value="Ankole">Ankole</option>
                        <option value="Arua">Arua</option>
                        <option value="Budaca">Budaca</option>
                        <option value="Bududa">Bududa</option>
                        <option value="Bugiri">Bugiri</option>
                        <option value="Buhweju">Buhweju</option>
                        <option value="Bukedi">Bukedi</option>
                        <option value="Bukedea">Bukedea</option>
                        <option value="Bukiata">Bukiata</option>
                        <option value="Bukobwa">Bukobwa</option>
                        <option value="Bukonzo">Bukonzo</option>
                        <option value="Bulambuli">Bulambuli</option>
                        <option value="Buliisa">Buliisa</option>
                        <option value="Bundibugyo">Bundibugyo</option>
                        <option value="Bunyangabu">Bunyangabu</option>
                        <option value="Busia">Busia</option>
                        <option value="Busibambul">Busibambul</option>
                        <option value="Busoga">Busoga</option>
                        <option value="Butambala">Butambala</option>
                        <option value="Butesa">Butesa</option>
                        <option value="Buyende">Buyende</option>
                        <option value="Buyenzi">Buyenzi</option>
                        <option value="Dokolo">Dokolo</option>
                        <option value="Drifu">Drifu</option>
                        <option value="Elgon">Elgon</option>
                        <option value="Emolot">Emolot</option>
                        <option value="Entebbe">Entebbe</option>
                        <option value="Entumbane">Entumbane</option>
                        <option value="Erute">Erute</option>
                        <option value="Fort Portal">Fort Portal</option>
                        <option value="Gulu">Gulu</option>
                        <option value="Hoima">Hoima</option>
                        <option value="Ibanda">Ibanda</option>
                        <option value="Iganga">Iganga</option>
                        <option value="Igembe">Igembe</option>
                        <option value="Ikaato">Ikaato</option>
                        <option value="Ikaato North">Ikaato North</option>
                        <option value="Ikaato South">Ikaato South</option>
                        <option value="Ikoba">Ikoba</option>
                        <option value="Ikotos">Ikotos</option>
                        <option value="Ilubiro">Ilubiro</option>
                        <option value="Ilubiro North">Ilubiro North</option>
                        <option value="Ilubiro South">Ilubiro South</option>
                        <option value="Iluffe">Iluffe</option>
                        <option value="Iluliu">Iluliu</option>
                        <option value="Ilulu">Ilulu</option>
                        <option value="Iluta">Iluta</option>
                        <option value="Iluve">Iluve</option>
                        <option value="Ilyaga">Ilyaga</option>
                        <option value="Ilyan">Ilyan</option>
                        <option value="Ilyase">Ilyase</option>
                        <option value="Ilyashi">Ilyashi</option>
                        <option value="Ilyat">Ilyat</option>
                        <option value="Ilziga">Ilziga</option>
                        <option value="Ilzzi">Ilzzi</option>
                        <option value="Imakalu">Imakalu</option>
                        <option value="Imanyiro">Imanyiro</option>
                        <option value="Imanyiro North">Imanyiro North</option>
                        <option value="Imanyiro South">Imanyiro South</option>
                        <option value="Imasaba">Imasaba</option>
                        <option value="Imata">Imata</option>
                        <option value="Imati">Imati</option>
                        <option value="Imbalangi">Imbalangi</option>
                        <option value="Imbilanyufu">Imbilanyufu</option>
                        <option value="Imbilanyufu East">Imbilanyufu East</option>
                        <option value="Imbilanyufu West">Imbilanyufu West</option>
                        <option value="Imbu">Imbu</option>
                        <option value="Imbuko">Imbuko</option>
                        <option value="Imbuvi">Imbuvi</option>
                        <option value="Imbuzio">Imbuzio</option>
                        <option value="Imbuzio East">Imbuzio East</option>
                        <option value="Imbuzio West">Imbuzio West</option>
                        <option value="Imbuzi">Imbuzi</option>
                        <option value="Imbuzo">Imbuzo</option>
                        <option value="Imbuzu">Imbuzu</option>
                        <option value="Imbuzu North">Imbuzu North</option>
                        <option value="Imbuzu South">Imbuzu South</option>
                        <option value="Imbuzui">Imbuzui</option>
                        <option value="Imbuziwo">Imbuziwo</option>
                        <option value="Imbuziwong">Imbuziwong</option>
                        <option value="Imbuziwongo">Imbuziwongo</option>
                        <option value="Imbuziyang">Imbuziyang</option>
                        <option value="Imbuziyango">Imbuziyango</option>
                        <option value="Imbuzuzi">Imbuzuzi</option>
                        <option value="Imbuzuzo">Imbuzuzo</option>
                        <option value="Imuai">Imuai</option>
                        <option value="Imuai East">Imuai East</option>
                        <option value="Imuai West">Imuai West</option>
                        <option value="Imuango">Imuango</option>
                        <option value="Imuanya">Imuanya</option>
                        <option value="Imuanya North">Imuanya North</option>
                        <option value="Imuanya South">Imuanya South</option>
                        <option value="Imuanyoro">Imuanyoro</option>
                        <option value="Imubasi">Imubasi</option>
                        <option value="Imubasi East">Imubasi East</option>
                        <option value="Imubasi West">Imubasi West</option>
                        <option value="Imubata">Imubata</option>
                        <option value="Imubata North">Imubata North</option>
                        <option value="Imubata South">Imubata South</option>
                        <option value="Imubatako">Imubatako</option>
                        <option value="Imubawe">Imubawe</option>
                        <option value="Imubaya">Imubaya</option>
                        <option value="Imubazya">Imubazya</option>
                        <option value="Imubemu">Imubemu</option>
                        <option value="Imubi">Imubi</option>
                        <option value="Imubidde">Imubidde</option>
                        <option value="Imubilanyufu">Imubilanyufu</option>
                        <option value="Imubini">Imubini</option>
                        <option value="Imubio">Imubio</option>
                        <option value="Imubisa">Imubisa</option>
                        <option value="Imubita">Imubita</option>
                        <option value="Imubize">Imubize</option>
                        <option value="Imubizo">Imubizo</option>
                        <option value="Imubizi">Imubizi</option>
                        <option value="Imubo">Imubo</option>
                        <option value="Imuboge">Imuboge</option>
                        <option value="Imuboro">Imuboro</option>
                        <option value="Imuboso">Imuboso</option>
                        <option value="Imubraza">Imubraza</option>
                        <option value="Imubudo">Imubudo</option>
                        <option value="Imubugo">Imubugo</option>
                        <option value="Imubukiro">Imubukiro</option>
                        <option value="Imubula">Imubula</option>
                        <option value="Imubule">Imubule</option>
                        <option value="Imubuli">Imubuli</option>
                        <option value="Imubulu">Imubulu</option>
                        <option value="Imubulu East">Imubulu East</option>
                        <option value="Imubulu West">Imubulu West</option>
                        <option value="Imubulwu">Imubulwu</option>
                        <option value="Imubunga">Imubunga</option>
                        <option value="Imubunge">Imubunge</option>
                        <option value="Imubunja">Imubunja</option>
                        <option value="Imubunza">Imubunza</option>
                        <option value="Imubunzya">Imubunzya</option>
                        <option value="Imubupo">Imubupo</option>
                        <option value="Imubupu">Imubupu</option>
                        <option value="Imubura">Imubura</option>
                        <option value="Imuburi">Imuburi</option>
                        <option value="Imuburo">Imuburo</option>
                        <option value="Imuburyo">Imuburyo</option>
                        <option value="Imubusa">Imubusa</option>
                        <option value="Imubusari">Imubusari</option>
                        <option value="Imubuse">Imubuse</option>
                        <option value="Imubusi">Imubusi</option>
                        <option value="Imubuso">Imubuso</option>
                        <option value="Imubusu">Imubusu</option>
                        <option value="Imubuta">Imubuta</option>
                        <option value="Imubutale">Imubutale</option>
                        <option value="Imubutambi">Imubutambi</option>
                        <option value="Imubutambira">Imubutambira</option>
                        <option value="Imubutambire">Imubutambire</option>
                        <option value="Imubutambisho">Imubutambisho</option>
                        <option value="Imubutambisho East">Imubutambisho East</option>
                        <option value="Imubutambisho West">Imubutambisho West</option>
                        <option value="Imubutambishu">Imubutambishu</option>
                        <option value="Imubutami">Imubutami</option>
                        <option value="Imubutamire">Imubutamire</option>
                        <option value="Imubutamizi">Imubutamizi</option>
                        <option value="Imubutamizi East">Imubutamizi East</option>
                        <option value="Imubutamizi West">Imubutamizi West</option>
                        <option value="Imubutamu">Imubutamu</option>
                        <option value="Imubutamu East">Imubutamu East</option>
                        <option value="Imubutamu West">Imubutamu West</option>
                        <option value="Imubutamu North">Imubutamu North</option>
                        <option value="Imubutamu South">Imubutamu South</option>
                        <option value="Imubutamu Northeast">Imubutamu Northeast</option>
                        <option value="Imubutamu Northwest">Imubutamu Northwest</option>
                        <option value="Imubutamu Southeast">Imubutamu Southeast</option>
                        <option value="Imubutamu Southwest">Imubutamu Southwest</option>
                        <option value="Imubutamu Central">Imubutamu Central</option>
                        <option value="Imubutagusi">Imubutagusi</option>
                        <option value="Jinja">Jinja</option>
                        <option value="Kabale">Kabale</option>
                        <option value="Kabarole">Kabarole</option>
                        <option value="Kaberamaido">Kaberamaido</option>
                        <option value="Kabibil">Kabibil</option>
                        <option value="Kabine">Kabine</option>
                        <option value="Kabingo">Kabingo</option>
                        <option value="Kabirango">Kabirango</option>
                        <option value="Kabirondo">Kabirondo</option>
                        <option value="Kabisaza">Kabisaza</option>
                        <option value="Kabismo">Kabismo</option>
                        <option value="Kabiyiri">Kabiyiri</option>
                        <option value="Kabiyiri East">Kabiyiri East</option>
                        <option value="Kabiyiri West">Kabiyiri West</option>
                        <option value="Kabiyiri North">Kabiyiri North</option>
                        <option value="Kabiyiri South">Kabiyiri South</option>
                        <option value="Kabiyiri Northeast">Kabiyiri Northeast</option>
                        <option value="Kabiyiri Northwest">Kabiyiri Northwest</option>
                        <option value="Kabiyiri Southeast">Kabiyiri Southeast</option>
                        <option value="Kabiyiri Southwest">Kabiyiri Southwest</option>
                        <option value="Kabiyiri Central">Kabiyiri Central</option>
                        <option value="Kabulasoke">Kabulasoke</option>
                        <option value="Kabungire">Kabungire</option>
                        <option value="Kabushwere">Kabushwere</option>
                        <option value="Kabushwere East">Kabushwere East</option>
                        <option value="Kabushwere West">Kabushwere West</option>
                        <option value="Kabushwere North">Kabushwere North</option>
                        <option value="Kabushwere South">Kabushwere South</option>
                        <option value="Kabushwere Northeast">Kabushwere Northeast</option>
                        <option value="Kabushwere Northwest">Kabushwere Northwest</option>
                        <option value="Kabushwere Southeast">Kabushwere Southeast</option>
                        <option value="Kabushwere Southwest">Kabushwere Southwest</option>
                        <option value="Kabushwere Central">Kabushwere Central</option>
                        <option value="Kabwe">Kabwe</option>
                        <option value="Kabyuma">Kabyuma</option>
                        <option value="Kabziba">Kabziba</option>
                        <option value="Kacgeme">Kacgeme</option>
                        <option value="Kachegere">Kachegere</option>
                        <option value="Kachegere East">Kachegere East</option>
                        <option value="Kachegere West">Kachegere West</option>
                        <option value="Kachegere North">Kachegere North</option>
                        <option value="Kachegere South">Kachegere South</option>
                        <option value="Kachegere Northeast">Kachegere Northeast</option>
                        <option value="Kachegere Northwest">Kachegere Northwest</option>
                        <option value="Kachegere Southeast">Kachegere Southeast</option>
                        <option value="Kachegere Southwest">Kachegere Southwest</option>
                        <option value="Kachegere Central">Kachegere Central</option>
                        <option value="Kacheri">Kacheri</option>
                        <option value="Kachilo">Kachilo</option>
                        <option value="Kachini">Kachini</option>
                        <option value="Kachini East">Kachini East</option>
                        <option value="Kachini West">Kachini West</option>
                        <option value="Kachini North">Kachini North</option>
                        <option value="Kachini South">Kachini South</option>
                        <option value="Kachini Northeast">Kachini Northeast</option>
                        <option value="Kachini Northwest">Kachini Northwest</option>
                        <option value="Kachini Southeast">Kachini Southeast</option>
                        <option value="Kachini Southwest">Kachini Southwest</option>
                        <option value="Kachini Central">Kachini Central</option>
                        <option value="Kachire">Kachire</option>
                        <option value="Kachiyi">Kachiyi</option>
                        <option value="Kachobero">Kachobero</option>
                        <option value="Kachodoke">Kachodoke</option>
                        <option value="Kachojo">Kachojo</option>
                        <option value="Kachoke">Kachoke</option>
                        <option value="Kachokero">Kachokero</option>
                        <option value="Kachokero East">Kachokero East</option>
                        <option value="Kachokero West">Kachokero West</option>
                        <option value="Kachokero North">Kachokero North</option>
                        <option value="Kachokero South">Kachokero South</option>
                        <option value="Kachokero Northeast">Kachokero Northeast</option>
                        <option value="Kachokero Northwest">Kachokero Northwest</option>
                        <option value="Kachokero Southeast">Kachokero Southeast</option>
                        <option value="Kachokero Southwest">Kachokero Southwest</option>
                        <option value="Kachokero Central">Kachokero Central</option>
                        <option value="Kachomi">Kachomi</option>
                        <option value="Kachona">Kachona</option>
                        <option value="Kachona East">Kachona East</option>
                        <option value="Kachona West">Kachona West</option>
                        <option value="Kachona North">Kachona North</option>
                        <option value="Kachona South">Kachona South</option>
                        <option value="Kachona Northeast">Kachona Northeast</option>
                        <option value="Kachona Northwest">Kachona Northwest</option>
                        <option value="Kachona Southeast">Kachona Southeast</option>
                        <option value="Kachona Southwest">Kachona Southwest</option>
                        <option value="Kachona Central">Kachona Central</option>
                        <option value="Kachondo">Kachondo</option>
                        <option value="Kachondo East">Kachondo East</option>
                        <option value="Kachondo West">Kachondo West</option>
                        <option value="Kachondo North">Kachondo North</option>
                        <option value="Kachondo South">Kachondo South</option>
                        <option value="Kachondo Northeast">Kachondo Northeast</option>
                        <option value="Kachondo Northwest">Kachondo Northwest</option>
                        <option value="Kachondo Southeast">Kachondo Southeast</option>
                        <option value="Kachondo Southwest">Kachondo Southwest</option>
                        <option value="Kachondo Central">Kachondo Central</option>
                        <option value="Kachor">Kachor</option>
                        <option value="Kachor East">Kachor East</option>
                        <option value="Kachor West">Kachor West</option>
                        <option value="Kachor North">Kachor North</option>
                        <option value="Kachor South">Kachor South</option>
                        <option value="Kachor Northeast">Kachor Northeast</option>
                        <option value="Kachor Northwest">Kachor Northwest</option>
                        <option value="Kachor Southeast">Kachor Southeast</option>
                        <option value="Kachor Southwest">Kachor Southwest</option>
                        <option value="Kachor Central">Kachor Central</option>
                        <option value="Kachoro">Kachoro</option>
                        <option value="Kachorot">Kachorot</option>
                        <option value="Kachorot East">Kachorot East</option>
                        <option value="Kachorot West">Kachorot West</option>
                        <option value="Kachorot North">Kachorot North</option>
                        <option value="Kachorot South">Kachorot South</option>
                        <option value="Kachwamba">Kachwamba</option>
                        <option value="Kachwamba East">Kachwamba East</option>
                        <option value="Kachwamba West">Kachwamba West</option>
                        <option value="Kachwamba North">Kachwamba North</option>
                        <option value="Kachwamba South">Kachwamba South</option>
                        <option value="Kachwamba Northeast">Kachwamba Northeast</option>
                        <option value="Kachwamba Northwest">Kachwamba Northwest</option>
                        <option value="Kachwamba Southeast">Kachwamba Southeast</option>
                        <option value="Kachwamba Southwest">Kachwamba Southwest</option>
                        <option value="Kachwamba Central">Kachwamba Central</option>
                        <option value="Kachwambyi">Kachwambyi</option>
                        <option value="Kachwanya">Kachwanya</option>
                        <option value="Kachwanya East">Kachwanya East</option>
                        <option value="Kachwanya West">Kachwanya West</option>
                        <option value="Kachwanya North">Kachwanya North</option>
                        <option value="Kachwanya South">Kachwanya South</option>
                        <option value="Kachwanya Northeast">Kachwanya Northeast</option>
                        <option value="Kachwanya Northwest">Kachwanya Northwest</option>
                        <option value="Kachwanya Southeast">Kachwanya Southeast</option>
                        <option value="Kachwanya Southwest">Kachwanya Southwest</option>
                        <option value="Kachwanya Central">Kachwanya Central</option>
                        <option value="Kachwanyiro">Kachwanyiro</option>
                        <option value="Kachwanyiro East">Kachwanyiro East</option>
                        <option value="Kachwanyiro West">Kachwanyiro West</option>
                        <option value="Kachwanyiro North">Kachwanyiro North</option>
                        <option value="Kachwanyiro South">Kachwanyiro South</option>
                        <option value="Kachwanyiro Northeast">Kachwanyiro Northeast</option>
                        <option value="Kachwanyiro Northwest">Kachwanyiro Northwest</option>
                        <option value="Kachwanyiro Southeast">Kachwanyiro Southeast</option>
                        <option value="Kachwanyiro Southwest">Kachwanyiro Southwest</option>
                        <option value="Kachwanyiro Central">Kachwanyiro Central</option>
                        <option value="Kachwanyir">Kachwanyir</option>
                        <option value="Kachwe">Kachwe</option>
                        <option value="Kachwere">Kachwere</option>
                        <option value="Kachweri">Kachweri</option>
                        <option value="Kachwero">Kachwero</option>
                        <option value="Kachweryo">Kachweryo</option>
                        <option value="Kachweshe">Kachweshe</option>
                        <option value="Kachwesthe">Kachwesthe</option>
                        <option value="Kachwete">Kachwete</option>
                        <option value="Kachwete East">Kachwete East</option>
                        <option value="Kachwete West">Kachwete West</option>
                        <option value="Kachwete North">Kachwete North</option>
                        <option value="Kachwete South">Kachwete South</option>
                        <option value="Kachwete Northeast">Kachwete Northeast</option>
                        <option value="Kachwete Northwest">Kachwete Northwest</option>
                        <option value="Kachwete Southeast">Kachwete Southeast</option>
                        <option value="Kachwete Southwest">Kachwete Southwest</option>
                        <option value="Kachwete Central">Kachwete Central</option>
                        <option value="Kachwete East Central">Kachwete East Central</option>
                        <option value="Kachwete West Central">Kachwete West Central</option>
                        <option value="Kachwete North Central">Kachwete North Central</option>
                        <option value="Kachwete South Central">Kachwete South Central</option>
                        <option value="Kachwete Northeast Central">Kachwete Northeast Central</option>
                        <option value="Kachwete Northwest Central">Kachwete Northwest Central</option>
                        <option value="Kachwete Southeast Central">Kachwete Southeast Central</option>
                        <option value="Kachwete Southwest Central">Kachwete Southwest Central</option>
                        <option value="Kachwete Central East">Kachwete Central East</option>
                        <option value="Kachwete Central West">Kachwete Central West</option>
                        <option value="Kachwete Central North">Kachwete Central North</option>
                        <option value="Kachwete Central South">Kachwete Central South</option>
                        <option value="Kachwete Central Northeast">Kachwete Central Northeast</option>
                        <option value="Kachwete Central Northwest">Kachwete Central Northwest</option>
                        <option value="Kachwete Central Southeast">Kachwete Central Southeast</option>
                        <option value="Kachwete Central Southwest">Kachwete Central Southwest</option>
                        <option value="Kachwete Central Central">Kachwete Central Central</option>
                        <option value="Kachwetete">Kachwetete</option>
                        <option value="Kachwetete East">Kachwetete East</option>
                        <option value="Kachwetete West">Kachwetete West</option>
                        <option value="Kachwetete North">Kachwetete North</option>
                        <option value="Kachwetete South">Kachwetete South</option>
                        <option value="Kachwetete Northeast">Kachwetete Northeast</option>
                        <option value="Kachwetete Northwest">Kachwetete Northwest</option>
                        <option value="Kachwetete Southeast">Kachwetete Southeast</option>
                        <option value="Kachwetete Southwest">Kachwetete Southwest</option>
                        <option value="Kachwetete Central">Kachwetete Central</option>
                        <option value="Kachwey">Kachwey</option>
                        <option value="Kachwey East">Kachwey East</option>
                        <option value="Kachwey West">Kachwey West</option>
                        <option value="Kachwey North">Kachwey North</option>
                        <option value="Kachwey South">Kachwey South</option>
                        <option value="Kachwey Northeast">Kachwey Northeast</option>
                        <option value="Kachwey Northwest">Kachwey Northwest</option>
                        <option value="Kachwey Southeast">Kachwey Southeast</option>
                        <option value="Kachwey Southwest">Kachwey Southwest</option>
                        <option value="Kachwey Central">Kachwey Central</option>
                        <option value="Kachweyero">Kachweyero</option>
                        <option value="Kachweyero East">Kachweyero East</option>
                        <option value="Kachweyero West">Kachweyero West</option>
                        <option value="Kachweyero North">Kachweyero North</option>
                        <option value="Kachweyero South">Kachweyero South</option>
                        <option value="Kachweyero Northeast">Kachweyero Northeast</option>
                        <option value="Kachweyero Northwest">Kachweyero Northwest</option>
                        <option value="Kachweyero Southeast">Kachweyero Southeast</option>
                        <option value="Kachweyero Southwest">Kachweyero Southwest</option>
                        <option value="Kachweyero Central">Kachweyero Central</option>
                        <option value="Kachwi">Kachwi</option>
                        <option value="Kachwi East">Kachwi East</option>
                        <option value="Kachwi West">Kachwi West</option>
                        <option value="Kachwi North">Kachwi North</option>
                        <option value="Kachwi South">Kachwi South</option>
                        <option value="Kachwi Northeast">Kachwi Northeast</option>
                        <option value="Kachwi Northwest">Kachwi Northwest</option>
                        <option value="Kachwi Southeast">Kachwi Southeast</option>
                        <option value="Kachwi Southwest">Kachwi Southwest</option>
                        <option value="Kachwi Central">Kachwi Central</option>
                        <option value="Kachwire">Kachwire</option>
                        <option value="Kachwire East">Kachwire East</option>
                        <option value="Kachwire West">Kachwire West</option>
                        <option value="Kachwire North">Kachwire North</option>
                        <option value="Kachwire South">Kachwire South</option>
                        <option value="Kachwire Northeast">Kachwire Northeast</option>
                        <option value="Kachwire Northwest">Kachwire Northwest</option>
                        <option value="Kachwire Southeast">Kachwire Southeast</option>
                        <option value="Kachwire Southwest">Kachwire Southwest</option>
                        <option value="Kachwire Central">Kachwire Central</option>
                        <option value="Kachwiro">Kachwiro</option>
                        <option value="Kachwiro East">Kachwiro East</option>
                        <option value="Kachwiro West">Kachwiro West</option>
                        <option value="Kachwiro North">Kachwiro North</option>
                        <option value="Kachwiro South">Kachwiro South</option>
                        <option value="Kachwiro Northeast">Kachwiro Northeast</option>
                        <option value="Kachwiro Northwest">Kachwiro Northwest</option>
                        <option value="Kachwiro Southeast">Kachwiro Southeast</option>
                        <option value="Kachwiro Southwest">Kachwiro Southwest</option>
                        <option value="Kachwiro Central">Kachwiro Central</option>
                        <option value="Kachwiza">Kachwiza</option>
                        <option value="Kachwiza East">Kachwiza East</option>
                        <option value="Kachwiza West">Kachwiza West</option>
                        <option value="Kachwiza North">Kachwiza North</option>
                        <option value="Kachwiza South">Kachwiza South</option>
                        <option value="Kachwiza Northeast">Kachwiza Northeast</option>
                        <option value="Kachwiza Northwest">Kachwiza Northwest</option>
                        <option value="Kachwiza Southeast">Kachwiza Southeast</option>
                        <option value="Kachwiza Southwest">Kachwiza Southwest</option>
                        <option value="Kachwiza Central">Kachwiza Central</option>
                        <option value="Kachwizo">Kachwizo</option>
                        <option value="Kachwizo East">Kachwizo East</option>
                        <option value="Kachwizo West">Kachwizo West</option>
                        <option value="Kachwizo North">Kachwizo North</option>
                        <option value="Kachwizo South">Kachwizo South</option>
                        <option value="Kachwizo Northeast">Kachwizo Northeast</option>
                        <option value="Kachwizo Northwest">Kachwizo Northwest</option>
                        <option value="Kachwizo Southeast">Kachwizo Southeast</option>
                        <option value="Kachwizo Southwest">Kachwizo Southwest</option>
                        <option value="Kachwizo Central">Kachwizo Central</option>
                        <option value="Kachwizyo">Kachwizyo</option>
                        <option value="Kachwizyo East">Kachwizyo East</option>
                        <option value="Kachwizyo West">Kachwizyo West</option>
                        <option value="Kachwizyo North">Kachwizyo North</option>
                        <option value="Kachwizyo South">Kachwizyo South</option>
                        <option value="Kachwizyo Northeast">Kachwizyo Northeast</option>
                        <option value="Kachwizyo Northwest">Kachwizyo Northwest</option>
                        <option value="Kachwizyo Southeast">Kachwizyo Southeast</option>
                        <option value="Kachwizyo Southwest">Kachwizyo Southwest</option>
                        <option value="Kachwizyo Central">Kachwizyo Central</option>
                        <option value="Kachwizyoro">Kachwizyoro</option>
                        <option value="Kachwjo">Kachwjo</option>
                        <option value="Kachymbi">Kachymbi</option>
                        <option value="Kachyro">Kachyro</option>
                        <option value="Kachysho">Kachysho</option>
                        <option value="Kachzin">Kachzin</option>
                        <option value="Kachzira">Kachzira</option>
                        <option value="Kachzira East">Kachzira East</option>
                        <option value="Kachzira West">Kachzira West</option>
                        <option value="Kachzira North">Kachzira North</option>
                        <option value="Kachzira South">Kachzira South</option>
                        <option value="Kachzira Northeast">Kachzira Northeast</option>
                        <option value="Kachzira Northwest">Kachzira Northwest</option>
                        <option value="Kachzira Southeast">Kachzira Southeast</option>
                        <option value="Kachzira Southwest">Kachzira Southwest</option>
                        <option value="Kachzira Central">Kachzira Central</option>
                        <option value="Kachziro">Kachziro</option>
                        <option value="Kachworo">Kachworo</option>
                        <option value="Kachzoro East">Kachzoro East</option>
                        <option value="Kachzoro West">Kachzoro West</option>
                        <option value="Kachzoro North">Kachzoro North</option>
                        <option value="Kachzoro South">Kachzoro South</option>
                        <option value="Kachzoro Northeast">Kachzoro Northeast</option>
                        <option value="Kachzoro Northwest">Kachzoro Northwest</option>
                        <option value="Kachzoro Southeast">Kachzoro Southeast</option>
                        <option value="Kachzoro Southwest">Kachzoro Southwest</option>
                        <option value="Kachzoro Central">Kachzoro Central</option>
                        <option value="Kachzowa">Kachzowa</option>
                        <option value="Kachzowa East">Kachzowa East</option>
                        <option value="Kachzowa West">Kachzowa West</option>
                        <option value="Kachzowa North">Kachzowa North</option>
                        <option value="Kachzowa South">Kachzowa South</option>
                        <option value="Kachzowa Northeast">Kachzowa Northeast</option>
                        <option value="Kachzowa Northwest">Kachzowa Northwest</option>
                        <option value="Kachzowa Southeast">Kachzowa Southeast</option>
                        <option value="Kachzowa Southwest">Kachzowa Southwest</option>
                        <option value="Kachzowa Central">Kachzowa Central</option>
                        <option value="Kachuchu">Kachuchu</option>
                        <option value="Kachuchui">Kachuchui</option>
                        <option value="Kachuchuo">Kachuchuo</option>
                        <option value="Kachuggo">Kachuggo</option>
                        <option value="Kachuggo East">Kachuggo East</option>
                        <option value="Kachuggo West">Kachuggo West</option>
                        <option value="Kachuggo North">Kachuggo North</option>
                        <option value="Kachuggo South">Kachuggo South</option>
                        <option value="Kachuggo Northeast">Kachuggo Northeast</option>
                        <option value="Kachuggo Northwest">Kachuggo Northwest</option>
                        <option value="Kachuggo Southeast">Kachuggo Southeast</option>
                        <option value="Kachuggo Southwest">Kachuggo Southwest</option>
                        <option value="Kachuggo Central">Kachuggo Central</option>
                        <option value="Kachuhi">Kachuhi</option>
                        <option value="Kachuhuiro">Kachuhuiro</option>
                        <option value="Kachujje">Kachujje</option>
                        <option value="Kachujji">Kachujji</option>
                        <option value="Kachullo">Kachullo</option>
                        <option value="Kachullo East">Kachullo East</option>
                        <option value="Kachullo West">Kachullo West</option>
                        <option value="Kachullo North">Kachullo North</option>
                        <option value="Kachullo South">Kachullo South</option>
                        <option value="Kachullo Northeast">Kachullo Northeast</option>
                        <option value="Kachullo Northwest">Kachullo Northwest</option>
                        <option value="Kachullo Southeast">Kachullo Southeast</option>
                        <option value="Kachullo Southwest">Kachullo Southwest</option>
                        <option value="Kachullo Central">Kachullo Central</option>
                        <option value="Kachummira">Kachummira</option>
                        <option value="Kachummirako">Kachummirako</option>
                        <option value="Kachummire">Kachummire</option>
                        <option value="Kachummiye">Kachummiye</option>
                        <option value="Kachummizyo">Kachummizyo</option>
                        <option value="Kachummizyo East">Kachummizyo East</option>
                        <option value="Kachummizyo West">Kachummizyo West</option>
                        <option value="Kachummizyo North">Kachummizyo North</option>
                        <option value="Kachummizyo South">Kachummizyo South</option>
                        <option value="Kachummizyo Northeast">Kachummizyo Northeast</option>
                        <option value="Kachummizyo Northwest">Kachummizyo Northwest</option>
                        <option value="Kachummizyo Southeast">Kachummizyo Southeast</option>
                        <option value="Kachummizyo Southwest">Kachummizyo Southwest</option>
                        <option value="Kachummizyo Central">Kachummizyo Central</option>
                        <option value="Kachummizo">Kachummizo</option>
                        <option value="Kachummizo East">Kachummizo East</option>
                        <option value="Kachummizo West">Kachummizo West</option>
                        <option value="Kachummizo North">Kachummizo North</option>
                        <option value="Kachummizo South">Kachummizo South</option>
                        <option value="Kachummizo Northeast">Kachummizo Northeast</option>
                        <option value="Kachummizo Northwest">Kachummizo Northwest</option>
                        <option value="Kachummizo Southeast">Kachummizo Southeast</option>
                        <option value="Kachummizo Southwest">Kachummizo Southwest</option>
                        <option value="Kachummizo Central">Kachummizo Central</option>
                        <option value="Kachummizya">Kachummizya</option>
                        <option value="Kachummizya East">Kachummizya East</option>
                        <option value="Kachummizya West">Kachummizya West</option>
                        <option value="Kachummizya North">Kachummizya North</option>
                        <option value="Kachummizya South">Kachummizya South</option>
                        <option value="Kachummizya Northeast">Kachummizya Northeast</option>
                        <option value="Kachummizya Northwest">Kachummizya Northwest</option>
                        <option value="Kachummizya Southeast">Kachummizya Southeast</option>
                        <option value="Kachummizya Southwest">Kachummizya Southwest</option>
                        <option value="Kachummizya Central">Kachummizya Central</option>
                    </select>

                    <label class="block text-2xl font-bold text-blue-700 mb-2">County</label>
                    <select name="county" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-lg mb-4" required>
                        <option value="">Select County</option>
                        <option value="Abeshe">Abeshe</option>
                        <option value="Abim">Abim</option>
                        <option value="Adjumani">Adjumani</option>
                        <option value="Agago">Agago</option>
                        <option value="Agaje">Agaje</option>
                        <option value="Aida">Aida</option>
                        <option value="Aileu">Aileu</option>
                        <option value="Akokoro">Akokoro</option>
                        <option value="Akumel">Akumel</option>
                        <option value="Alaikere">Alaikere</option>
                        <option value="Alamein">Alamein</option>
                        <option value="Alango">Alango</option>
                        <option value="Alaro">Alaro</option>
                        <option value="Alashe">Alashe</option>
                        <option value="Alawa">Alawa</option>
                        <option value="Alawanda">Alawanda</option>
                        <option value="Alberu">Alberu</option>
                        <option value="Alema">Alema</option>
                        <option value="Aleminata">Aleminata</option>
                        <option value="Alerite">Alerite</option>
                        <option value="Aleso">Aleso</option>
                        <option value="Aleyo">Aleyo</option>
                        <option value="Alfajiri">Alfajiri</option>
                        <option value="Aliarini">Aliarini</option>
                        <option value="Alietim">Alietim</option>
                        <option value="Alikundo">Alikundo</option>
                        <option value="Alilima">Alilima</option>
                        <option value="Alimwang">Alimwang</option>
                        <option value="Alinyang">Alinyang</option>
                        <option value="Alinyilak">Alinyilak</option>
                        <option value="Aligari">Aligari</option>
                        <option value="Alirabutaba">Alirabutaba</option>
                        <option value="Alire">Alire</option>
                        <option value="Alirungo">Alirungo</option>
                        <option value="Alisimu">Alisimu</option>
                        <option value="Alisitabek">Alisitabek</option>
                        <option value="Alitio">Alitio</option>
                        <option value="Aliwilai">Aliwilai</option>
                        <option value="Aliwire">Aliwire</option>
                        <option value="Aliziro">Aliziro</option>
                        <option value="Alizi">Alizi</option>
                        <option value="Aljimali">Aljimali</option>
                        <option value="Aljofe">Aljofe</option>
                        <option value="Alkabbar">Alkabbar</option>
                        <option value="Alkara">Alkara</option>
                        <option value="Alkarim">Alkarim</option>
                        <option value="Alkasim">Alkasim</option>
                        <option value="Alkassem">Alkassem</option>
                        <option value="Alkateen">Alkateen</option>
                        <option value="Alkatireh">Alkatireh</option>
                        <option value="Alkatush">Alkatush</option>
                        <option value="Alkaulah">Alkaulah</option>
                        <option value="Alkauthum">Alkauthum</option>
                        <option value="Alkauther">Alkauther</option>
                        <option value="Alkawah">Alkawah</option>
                        <option value="Alkawasan">Alkawasan</option>
                        <option value="Alkawy">Alkawy</option>
                        <option value="Alkbat">Alkbat</option>
                        <option value="Alkdeem">Alkdeem</option>
                        <option value="Alke">Alke</option>
                        <option value="Alkee">Alkee</option>
                        <option value="Alkena">Alkena</option>
                        <option value="Alkenah">Alkenah</option>
                        <option value="Alkene">Alkene</option>
                        <option value="Alkenetah">Alkenetah</option>
                        <option value="Alkenis">Alkenis</option>
                        <option value="Alkenite">Alkenite</option>
                        <option value="Alkenna">Alkenna</option>
                        <option value="Alkensia">Alkensia</option>
                        <option value="Alkera">Alkera</option>
                        <option value="Alkerah">Alkerah</option>
                        <option value="Alkeran">Alkeran</option>
                        <option value="Alkerath">Alkerath</option>
                        <option value="Alkeray">Alkeray</option>
                        <option value="Alkerde">Alkerde</option>
                        <option value="Alkerecio">Alkerecio</option>
                        <option value="Alkeree">Alkeree</option>
                        <option value="Alkeren">Alkerenme</option>
                        <option value="Alkeresa">Alkeresa</option>
                        <option value="Alkeresah">Alkeresah</option>
                        <option value="Alkeress">Alkeress</option>
                        <option value="Alkerit">Alkerit</option>
                        <option value="Alkerkado">Alkerkado</option>
                        <option value="Alkerkah">Alkerkah</option>
                        <option value="Alkerka">Alkerka</option>
                        <option value="Alkerkah East">Alkerkah East</option>
                        <option value="Alkerkah West">Alkerkah West</option>
                        <option value="Alkerkah North">Alkerkah North</option>
                        <option value="Alkerkah South">Alkerkah South</option>
                        <option value="Alkerkah Northeast">Alkerkah Northeast</option>
                        <option value="Alkerkah Northwest">Alkerkah Northwest</option>
                        <option value="Alkerkah Southeast">Alkerkah Southeast</option>
                        <option value="Alkerkah Southwest">Alkerkah Southwest</option>
                        <option value="Alkerkah Central">Alkerkah Central</option>
                        <option value="Alkerkin">Alkerkin</option>
                        <option value="Alkerkio">Alkerkio</option>
                        <option value="Alkerkio East">Alkerkio East</option>
                        <option value="Alkerkio West">Alkerkio West</option>
                        <option value="Alkerkio North">Alkerkio North</option>
                        <option value="Alkerkio South">Alkerkio South</option>
                        <option value="Alkerkio Northeast">Alkerkio Northeast</option>
                        <option value="Alkerkio Northwest">Alkerkio Northwest</option>
                        <option value="Alkerkio Southeast">Alkerkio Southeast</option>
                        <option value="Alkerkio Southwest">Alkerkio Southwest</option>
                        <option value="Alkerkio Central">Alkerkio Central</option>
                        <option value="Alkerkire">Alkerkire</option>
                        <option value="Alkerkire East">Alkerkire East</option>
                        <option value="Alkerkire West">Alkerkire West</option>
                        <option value="Alkerkire North">Alkerkire North</option>
                        <option value="Alkerkire South">Alkerkire South</option>
                        <option value="Alkerkire Northeast">Alkerkire Northeast</option>
                        <option value="Alkerkire Northwest">Alkerkire Northwest</option>
                        <option value="Alkerkire Southeast">Alkerkire Southeast</option>
                        <option value="Alkerkire Southwest">Alkerkire Southwest</option>
                        <option value="Alkerkire Central">Alkerkire Central</option>
                        <option value="Alkerkiro">Alkerkiro</option>
                        <option value="Alkerkiro East">Alkerkiro East</option>
                        <option value="Alkerkiro West">Alkerkiro West</option>
                        <option value="Alkerkiro North">Alkerkiro North</option>
                        <option value="Alkerkiro South">Alkerkiro South</option>
                        <option value="Alkerkiro Northeast">Alkerkiro Northeast</option>
                        <option value="Alkerkiro Northwest">Alkerkiro Northwest</option>
                        <option value="Alkerkiro Southeast">Alkerkiro Southeast</option>
                        <option value="Alkerkiro Southwest">Alkerkiro Southwest</option>
                        <option value="Alkerkiro Central">Alkerkiro Central</option>
                        <option value="Alkerkoi">Alkerkoi</option>
                        <option value="Alkerkoira">Alkerkoira</option>
                        <option value="Alkerkoko">Alkerkoko</option>
                        <option value="Alkerkoro">Alkerkoro</option>
                        <option value="Alkerkoro East">Alkerkoro East</option>
                        <option value="Alkerkoro West">Alkerkoro West</option>
                        <option value="Alkerkoro North">Alkerkoro North</option>
                        <option value="Alkerkoro South">Alkerkoro South</option>
                        <option value="Alkerkoro Northeast">Alkerkoro Northeast</option>
                        <option value="Alkerkoro Northwest">Alkerkoro Northwest</option>
                        <option value="Alkerkoro Southeast">Alkerkoro Southeast</option>
                        <option value="Alkerkoro Southwest">Alkerkoro Southwest</option>
                        <option value="Alkerkoro Central">Alkerkoro Central</option>
                        <option value="Alkerkoro East Central">Alkerkoro East Central</option>
                        <option value="Alkerkoro West Central">Alkerkoro West Central</option>
                        <option value="Alkerkoro North Central">Alkerkoro North Central</option>
                        <option value="Alkerkoro South Central">Alkerkoro South Central</option>
                        <option value="Alkerkoro Northeast Central">Alkerkoro Northeast Central</option>
                        <option value="Alkerkoro Northwest Central">Alkerkoro Northwest Central</option>
                        <option value="Alkerkoro Southeast Central">Alkerkoro Southeast Central</option>
                        <option value="Alkerkoro Southwest Central">Alkerkoro Southwest Central</option>
                        <option value="Alkerkoro Central East">Alkerkoro Central East</option>
                        <option value="Alkerkoro Central West">Alkerkoro Central West</option>
                        <option value="Alkerkoro Central North">Alkerkoro Central North</option>
                        <option value="Alkerkoro Central South">Alkerkoro Central South</option>
                        <option value="Alkerkoro Central Northeast">Alkerkoro Central Northeast</option>
                        <option value="Alkerkoro Central Northwest">Alkerkoro Central Northwest</option>
                        <option value="Alkerkoro Central Southeast">Alkerkoro Central Southeast</option>
                        <option value="Alkerkoro Central Southwest">Alkerkoro Central Southwest</option>
                        <option value="Alkerkoro Central Central">Alkerkoro Central Central</option>
                    </select>

                    <label class="block text-2xl font-bold text-blue-700 mb-2">Sub-County</label>
                    <select name="sub_county" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-lg mb-4" required>
                        <option value="">Select Sub-County</option>
                        <option value="Alero">Alero</option>
                        <option value="Alero North">Alero North</option>
                        <option value="Alero South">Alero South</option>
                        <option value="Alero East">Alero East</option>
                        <option value="Alero West">Alero West</option>
                        <option value="Alero Northeast">Alero Northeast</option>
                        <option value="Alero Northwest">Alero Northwest</option>
                        <option value="Alero Southeast">Alero Southeast</option>
                        <option value="Alero Southwest">Alero Southwest</option>
                        <option value="Alero Central">Alero Central</option>
                        <option value="Aleroma">Aleroma</option>
                        <option value="Aleroma North">Aleroma North</option>
                        <option value="Aleroma South">Aleroma South</option>
                        <option value="Aleroma East">Aleroma East</option>
                        <option value="Aleroma West">Aleroma West</option>
                        <option value="Aleroma Northeast">Aleroma Northeast</option>
                        <option value="Aleroma Northwest">Aleroma Northwest</option>
                        <option value="Aleroma Southeast">Aleroma Southeast</option>
                        <option value="Aleroma Southwest">Aleroma Southwest</option>
                        <option value="Aleroma Central">Aleroma Central</option>
                    </select>

                    <label class="block text-2xl font-bold text-blue-700 mb-2">Parish</label>
                    <select name="parish" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-lg mb-4" required>
                        <option value="">Select Parish</option>
                        <option value="Achol">Achol</option>
                        <option value="Achol North">Achol North</option>
                        <option value="Achol South">Achol South</option>
                        <option value="Acholi">Acholi</option>
                        <option value="Acholi East">Acholi East</option>
                        <option value="Acholi West">Acholi West</option>
                        <option value="Achowa">Achowa</option>
                        <option value="Achowa North">Achowa North</option>
                        <option value="Achowa South">Achowa South</option>
                        <option value="Achowa East">Achowa East</option>
                        <option value="Achowa West">Achowa West</option>
                        <option value="Achowa Northeast">Achowa Northeast</option>
                        <option value="Achowa Northwest">Achowa Northwest</option>
                        <option value="Achowa Southeast">Achowa Southeast</option>
                        <option value="Achowa Southwest">Achowa Southwest</option>
                        <option value="Achowa Central">Achowa Central</option>
                    </select>

                    <label class="block text-2xl font-bold text-blue-700 mb-2">Village</label>
                    <select name="village" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-lg mb-4" required>
                        <option value="">Select Village</option>
                        <option value="Acholi Village">Acholi Village</option>
                        <option value="Acholi Village North">Acholi Village North</option>
                        <option value="Acholi Village South">Acholi Village South</option>
                        <option value="Acholi Village East">Acholi Village East</option>
                        <option value="Acholi Village West">Acholi Village West</option>
                        <option value="Acholi Village Northeast">Acholi Village Northeast</option>
                        <option value="Acholi Village Northwest">Acholi Village Northwest</option>
                        <option value="Acholi Village Southeast">Acholi Village Southeast</option>
                        <option value="Acholi Village Southwest">Acholi Village Southwest</option>
                        <option value="Acholi Village Central">Acholi Village Central</option>
                        <option value="Adarit">Adarit</option>
                        <option value="Adarit North">Adarit North</option>
                        <option value="Adarit South">Adarit South</option>
                        <option value="Adarit East">Adarit East</option>
                        <option value="Adarit West">Adarit West</option>
                        <option value="Adarit Northeast">Adarit Northeast</option>
                        <option value="Adarit Northwest">Adarit Northwest</option>
                        <option value="Adarit Southeast">Adarit Southeast</option>
                        <option value="Adarit Southwest">Adarit Southwest</option>
                        <option value="Adarit Central">Adarit Central</option>
                    </select>

                    <label class="block text-2xl font-bold text-blue-700 mb-2">Marital Status</label>
                    <select name="marital_status" class="w-full p-3 rounded-md bg-gray-100 border border-gray-400 text-lg mb-4">
                        <option value="">Select Marital Status</option>
                        <option value="Single">Single</option>
                        <option value="Married">Married</option>
                        <option value="Divorced">Divorced</option>
                        <option value="Widowed">Widowed</option>
                        <option value="Separated">Separated</option>
                    </select>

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
                        <option value="Secondary">Secondary</option>
                        <option value="Tertiary">Tertiary</option>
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