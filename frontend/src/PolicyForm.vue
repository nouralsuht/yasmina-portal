<script setup>
import { ref, reactive } from "vue";

defineProps({
  offer: { type: Object, required: true },
  costs: { type: Object, required: true },
});
const address = reactive({
  street_name: "",
  district_name: "",
  city_name: "",
  building_number: "",
  unit_number: "",
  zip_code: "",
  additional_number: "",
});

const customerName = ref("");
const customerEmail = ref("");
const customerNameAr = ref("");
const customerPhone = ref("");
const customerBirthdate = ref("");
const customerGender = ref("");
const customerNationality = ref("");
const customerIdNumber = ref("");
const buildingAge = ref("");
const buildingType = ref("");
const buildingArea = ref("");
</script>

<template>
  <section>
    <h2>Policy details</h2>

    <p>Insurer: {{ offer.name }}</p>
    <p>Quoted price: {{ offer.price }}</p>
    <p v-if="costs.property_cost">Property value: {{ costs.property_cost }}</p>
    <p v-if="costs.contents_cost">Contents value: {{ costs.contents_cost }}</p>

    <form @submit.prevent>
      <label for="customer-name">Full name</label>
      <input id="customer-name" v-model="customerName" type="text" />

      <label for="customer-email">Email</label>
      <input id="customer-email" v-model="customerEmail" type="email" />
      <label for="customer-name-ar">Full name in Arabic</label>
      <input id="customer-name-ar" v-model="customerNameAr" type="text" required />

      <label for="customer-phone">Phone number</label>
      <input
        id="customer-phone"
        v-model="customerPhone"
        type="tel"
        placeholder="+966512345678"
        required
      />

      <label for="customer-birthdate">Date of birth</label>
      <input id="customer-birthdate" v-model="customerBirthdate" type="date" required />
      <label for="customer-gender">Gender</label>
      <select id="customer-gender" v-model="customerGender" required>
        <option disabled value="">Select gender</option>
        <option value="M">Male</option>
        <option value="F">Female</option>
      </select>

      <label for="customer-nationality">Nationality code</label>
      <input
        id="customer-nationality"
        v-model.trim="customerNationality"
        type="text"
        placeholder="JO"
        required
      />

      <label for="customer-id-number">National ID, Iqama, or passport number</label>
      <input
        id="customer-id-number"
        v-model.trim="customerIdNumber"
        type="text"
        maxlength="20"
        required
      />
      <fieldset>
        <legend>Building details</legend>

        <label for="building-age">Building age (years)</label>
        <input
          id="building-age"
          v-model.number="buildingAge"
          type="number"
          min="0"
          step="1"
          required
        />

        <label for="building-type">Building type</label>
        <select id="building-type" v-model="buildingType" required>
          <option disabled value="">Select building type</option>
          <option value="apartment">Apartment</option>
          <option value="villa">Villa</option>
          <option value="private_accommodation">Private accommodation</option>
        </select>

        <label for="building-area">Floor area (m²)</label>
        <input
          id="building-area"
          v-model.number="buildingArea"
          type="number"
          min="0"
          step="1"
          required
        />
      </fieldset>
      <fieldset>
        <legend>Property address</legend>

        <label for="street-name">Street name</label>
        <input id="street-name" v-model.trim="address.street_name" required />

        <label for="district-name">District</label>
        <input id="district-name" v-model.trim="address.district_name" required />

        <label for="city-name">City</label>
        <input id="city-name" v-model.trim="address.city_name" required />

        <label for="building-number">Building number</label>
        <input id="building-number" v-model.trim="address.building_number" required />

        <label for="unit-number">Unit number</label>
        <input id="unit-number" v-model.trim="address.unit_number" required />

        <label for="zip-code">Postal code</label>
        <input id="zip-code" v-model.trim="address.zip_code" required />

        <label for="additional-number">Additional number</label>
        <input id="additional-number" v-model.trim="address.additional_number" required />
      </fieldset>
    </form>
  </section>
</template>
