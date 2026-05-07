<div class="search-box">
   <form action="" class="align-items-center">
                     <!-- Destination Field -->
                     <div class="form-group ps-0">
                        <label
                           for="select-division"
                           class="form-label d-flex align-items-center"
                           >
                        <i class="fa-sharp fa-light fa-location-dot me-2"></i>
                        Destinations
                        </label>
                        <select
                           id="select-division"
                           name="division"
                           class="form-select"
                           required
                           >
                           <option value="" disabled selected hidden>
                              Select Division
                           </option>
                           <option value="Barishal">Barishal</option>
                           <option value="Chattogram">Chattogram</option>
                           <option value="Dhaka">Dhaka</option>
                           <option value="Khulna">Khulna</option>
                           <option value="Mymensingh">Mymensingh</option>
                           <option value="Rajshahi">Rajshahi</option>
                           <option value="Rangpur">Rangpur</option>
                           <option value="Sylhet">Sylhet</option>
                        </select>
                     </div>
                     <!-- Date Field -->
                     <div class="form-group">
                        <label
                           for="search-date"
                           class="form-label d-flex align-items-center"
                           >
                        <i class="fa-regular fa-calendar-days me-2"></i>
                        Date
                        </label>
                        <input
                           type="text"
                           id="search-date"
                           name="searchDate"
                           class="form-select"
                           placeholder="Date from"
                           readonly
                           />
                     </div>
                     <!-- Guest Field -->
                     <div class="form-group">
                        <label
                           for="guest-dropdown"
                           class="form-label d-flex align-items-center"
                           >
                        <i class="fa-regular fa-user-hoodie me-2"></i> Guest
                        </label>
                        <select
                           id="guest-dropdown"
                           name="guest"
                           class="form-select"
                           >
                           <option value="1">1 Guest</option>
                           <option value="2">2 Guests</option>
                           <option value="3">3 Guests</option>
                           <option value="4">4 Guests</option>
                           <option value="5">5 Guests</option>
                        </select>
                     </div>
                     <!-- Submit Button -->
                     <div class="form-group pe-0">
                        <button type="submit" class="vs-btn style4 w-100">
                        Search
                        </button>
                     </div>
                  </form>
</div>